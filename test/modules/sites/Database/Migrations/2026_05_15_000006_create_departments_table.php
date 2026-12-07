<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('_departments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('site_id')->index();
            $table->unsignedBigInteger('department_type_id')->index();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('site_id')->references('id')->on('_sites')->cascadeOnDelete();
            $table->foreign('department_type_id')->references('id')->on('_department_types')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('_departments');
    }
};
