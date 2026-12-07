<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('_site_site_type', function (Blueprint $table) {
            $table->unsignedBigInteger('site_id');
            $table->unsignedBigInteger('site_type_id');
            $table->primary(['site_id', 'site_type_id']);
            $table->timestamps();

            $table->foreign('site_id')->references('id')->on('_sites')->cascadeOnDelete();
            $table->foreign('site_type_id')->references('id')->on('_site_types')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('_site_site_type');
    }
};
