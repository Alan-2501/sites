<?php

namespace App\Loaders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneOrMany;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionMethod;
use Throwable;

class ModelsLoader
{
    use FindsModuleDirectories;

    /** @var list<class-string<Model>> models whose relations are loaded */
    private array $models = [];

    /** @var list<class-string<Model>> models left out because a model they belong to is missing */
    private array $skipped = [];

    /** @var list<string> registered inverse relations, as "Parent::relation" */
    private array $relations = [];

    public function __construct(private readonly Application $app) {}

    public function load(): void
    {
        $conventions = require __DIR__.'/config.php';
        $found = [];

        foreach ($this->directories() as $directory) {
            foreach ($conventions['models'] as $pattern) {
                foreach (File::glob($directory.DIRECTORY_SEPARATOR.$pattern) as $file) {
                    if (($model = $this->modelClass($file)) !== null) {
                        $found[$model] ??= $this->parents($model);
                    }
                }
            }
        }

        $this->skipped = $this->unavailable($found);
        $this->models = array_values(array_diff(array_keys($found), $this->skipped));

        foreach ($this->models as $model) {
            $this->registerInverseRelations($model, $found[$model]);
        }
    }

    /** @return list<class-string<Model>> */
    public function models(): array
    {
        return $this->models;
    }

    /** @return list<class-string<Model>> */
    public function skipped(): array
    {
        return $this->skipped;
    }

    /** @return list<string> */
    public function relations(): array
    {
        return $this->relations;
    }

    // Returns the class declared in the file when it is a concrete Eloquent model.
    // The file is read instead of guessing the class from its path, so files that
    // only run code (routes, migrations) are never included by the autoloader.
    private function modelClass(string $file): ?string
    {
        $source = file_get_contents($file);

        if (! preg_match('/^namespace\s+([^;\s]+)\s*;/m', $source, $namespace)
            || ! preg_match('/^(?:final\s+)?class\s+(\w+)/m', $source, $class)) {
            return null;
        }

        $name = $namespace[1].'\\'.$class[1];

        return is_subclass_of($name, Model::class) ? $name : null;
    }

    // The models this one belongs to, read from its belongsTo relations (the side that
    // owns the foreign key). Null when one of them points to a class that does not exist,
    // which is what happens when the related model's module has been removed.
    private function parents(string $model): ?array
    {
        $parents = [];

        foreach ((new ReflectionClass($model))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (! $this->returnsRelation($method, BelongsTo::class, ['belongsTo'])) {
                continue;
            }

            try {
                $relation = $method->invoke(new $model);
            } catch (Throwable) {
                return null;
            }

            $parents[] = [
                'model' => $relation->getRelated()::class,
                'foreignKey' => $relation->getForeignKeyName(),
                'ownerKey' => $relation->getOwnerKeyName(),
            ];
        }

        return $parents;
    }

    // A model is unavailable when a model it belongs to is missing or is itself
    // unavailable: without Posts, Comment goes, and so does CommentRating after it.
    private function unavailable(array $found): array
    {
        $unavailable = array_keys(array_filter($found, is_null(...)));

        do {
            $before = count($unavailable);

            foreach ($found as $model => $parents) {
                if (in_array($model, $unavailable, true)) {
                    continue;
                }

                foreach ($parents as $parent) {
                    if (in_array($parent['model'], $unavailable, true)) {
                        $unavailable[] = $model;

                        continue 2;
                    }
                }
            }
        } while (count($unavailable) > $before);

        return $unavailable;
    }

    // A model only declares the belongsTo side. The hasMany side is added here to the
    // related model, so that model never references a module that may not be installed:
    // Comment::post() gives Post the "comments" relation.
    private function registerInverseRelations(string $model, array $parents): void
    {
        $name = Str::camel(Str::plural(class_basename($model)));

        foreach ($parents as ['model' => $parent, 'foreignKey' => $foreignKey, 'ownerKey' => $ownerKey]) {
            // A relation written by hand (under any name), or one already registered, wins
            if (method_exists($parent, $name)
                || in_array($parent.'::'.$name, $this->relations, true)
                || $this->declaresInverse($parent, $model, $foreignKey)) {
                continue;
            }

            $parent::resolveRelationUsing(
                $name,
                fn (Model $owner) => $owner->hasMany($model, $foreignKey, $ownerKey),
            );

            $this->relations[] = $parent.'::'.$name;
        }
    }

    // Whether the parent model already has a hasOne/hasMany method for this child
    private function declaresInverse(string $parent, string $model, string $foreignKey): bool
    {
        foreach ((new ReflectionClass($parent))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (! $this->returnsRelation($method, HasOneOrMany::class, ['hasOne', 'hasMany'])) {
                continue;
            }

            try {
                $relation = $method->invoke(new $parent);
            } catch (Throwable) {
                continue;
            }

            if ($relation->getRelated()::class === $model && $relation->getForeignKeyName() === $foreignKey) {
                return true;
            }
        }

        return false;
    }

    // Whether a model method is a relation of the given type. Typed methods are told by
    // their return type. Older code often has no return type, and calling every untyped
    // method to find out is not safe, so those are told by the call in their source.
    private function returnsRelation(ReflectionMethod $method, string $type, array $calls): bool
    {
        if ($method->isStatic() || $method->getNumberOfParameters() > 0) {
            return false;
        }

        if ($method->hasReturnType()) {
            return is_a((string) $method->getReturnType(), $type, true);
        }

        // Only the application's own methods; the framework's are never relations
        if ($method->getFileName() === false || str_starts_with($method->class, 'Illuminate\\')) {
            return false;
        }

        $body = implode('', array_slice(
            file($method->getFileName()),
            $method->getStartLine() - 1,
            $method->getEndLine() - $method->getStartLine() + 1,
        ));

        return preg_match('/->\s*(?:'.implode('|', $calls).')\s*\(/', $body) === 1;
    }
}
