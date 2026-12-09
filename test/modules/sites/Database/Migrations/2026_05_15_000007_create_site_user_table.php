<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // User↔site ownership: which users have access to which sites.
        Schema::create('_site_user', function (Blueprint $table) {
            $table->unsignedBigInteger('site_id');
            $table->unsignedBigInteger('user_id');
            $table->primary(['site_id', 'user_id']);
            $table->timestamps();

            $table->foreign('site_id')->references('id')->on('_sites')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('_site_user');
    }
};
