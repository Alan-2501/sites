<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('__comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->morphs('commentable');
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->text('content');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('parent_id')->references('id')->on('__comments')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('__comments');
    }
};
