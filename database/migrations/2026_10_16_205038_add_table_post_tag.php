<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('posts') && Schema::hasTable('tags')) {
            Schema::create('post_tag', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_post')->constrained('posts', 'id');
                $table->foreignId('id_tag')->constrained('tags', 'id');
                $table->unique(['id_post', 'id_tag']);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_tag');
    }
};
