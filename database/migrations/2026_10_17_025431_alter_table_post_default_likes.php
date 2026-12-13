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
        if (Schema::hasTable('posts')) {
            Schema::whenTableHasColumn('posts', 'likes', function (Blueprint $table) {
                $table->unsignedBigInteger('likes')->default(0)->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('posts')) {
            Schema::whenTableHasColumn('posts', 'likes', function (Blueprint $table) {
                $table->integer('likes')->default(null)->change();
            });
        };
    }
};
