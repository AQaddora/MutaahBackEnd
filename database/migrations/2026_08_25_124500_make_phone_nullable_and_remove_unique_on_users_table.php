<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// NOTE: This migration uses column change() which requires doctrine/dbal when running locally:
// composer require doctrine/dbal

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('Users', function (Blueprint $table) {
            // Drop unique index on phone (if exists) then make the column nullable and set a default
            // Using dropUnique with column array lets Laravel calculate the index name
            $table->dropUnique(['phone']);

            // Make phone nullable and set a default value. change() requires doctrine/dbal when executing.
            $table->string('phone')->nullable()->default('0590000000')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Users', function (Blueprint $table) {
            // Revert phone column to not nullable and remove default, then re-add unique index
            $table->string('phone')->nullable(false)->default(null)->change();
            $table->unique('phone');
        });
    }
};
