<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['posts', 'projects'] as $table) {
            if (! Schema::hasColumn($table, 'author_name')) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->string('author_name')->nullable());
            }
        }
    }

    public function down(): void
    {
        foreach (['posts', 'projects'] as $table) {
            if (Schema::hasColumn($table, 'author_name')) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropColumn('author_name'));
            }
        }
    }
};
