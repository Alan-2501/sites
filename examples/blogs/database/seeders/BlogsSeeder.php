<?php

namespace Pull\Blogs\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Pull\Blogs\Services\BlogsService;

class BlogsSeeder extends Seeder
{
    public function run(BlogsService $blog): void
    {
        $user = DB::table('users')->first();

        $blogs = [
            ['name' => 'Stack & Deploy',  'description' => 'Practical guides on backend architecture, DevOps, and engineering decisions.'],
            ['name' => 'Frontend Weekly', 'description' => 'Trends, tools, and tutorials for modern frontend development.'],
        ];

        foreach ($blogs as $index => $data) {
            $blog->create(
                $data,
                $index === 0 ? $user?->id : null
            );
        }
    }
}
