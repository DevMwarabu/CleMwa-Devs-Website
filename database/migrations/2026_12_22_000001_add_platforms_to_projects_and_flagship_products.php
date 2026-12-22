<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Platforms a project or product ships on, e.g. ["Web", "Android", "iOS", "Windows"].
     */
    public function up(): void
    {
        foreach (['projects', 'flagship_products'] as $table) {
            if (! Schema::hasColumn($table, 'platforms')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->json('platforms')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['projects', 'flagship_products'] as $table) {
            if (Schema::hasColumn($table, 'platforms')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropColumn('platforms');
                });
            }
        }
    }
};
