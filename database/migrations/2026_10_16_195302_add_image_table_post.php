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
        if (Schema::hasTable('posts') ) {
            Schema::whenTableDoesntHaveColumn('posts', 'image_binary', function (Blueprint $table) {
                $table->binary('image_binary')->nullable();
            });
        }
    }   

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('posts', 'image_binary')) {
            Schema::dropColumns('posts', 'image_binary');
        }
    }
};