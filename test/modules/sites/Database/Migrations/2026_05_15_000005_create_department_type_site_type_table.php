<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('_department_type_site_type', function (Blueprint $table) {
            $table->unsignedBigInteger('department_type_id');
            $table->unsignedBigInteger('site_type_id');
            $table->primary(['department_type_id', 'site_type_id']);
            $table->timestamps();

            $table->foreign('department_type_id')->references('id')->on('_department_types')->cascadeOnDelete();
            $table->foreign('site_type_id')->references('id')->on('_site_types')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('_department_type_site_type');
    }
};
