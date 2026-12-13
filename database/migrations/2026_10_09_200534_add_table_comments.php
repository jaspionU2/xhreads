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
        if (Schema::hasTable('posts') && Schema::hasTable('users')) {
            Schema::create('comments', function (Blueprint $table) {
                $table->id();
                $table->text('comment');
                $table->unsignedBigInteger('likes')->default(0);
                $table->foreignId('post_id')->constrained('posts', 'id')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreignId('user_id')->constrained('users', 'id')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreignId('parent_id')->nullable()->constrained('comments', 'id')->cascadeOnDelete()->cascadeOnUpdate();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
