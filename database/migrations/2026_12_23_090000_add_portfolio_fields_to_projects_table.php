<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lets one project list feed two sites: clemwadevelopers.com (show_on_site)
 * and the personal portfolio at mwarabu.clemwadevelopers.com (show_on_portfolio).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->boolean('show_on_site')->default(true)->after('is_featured');
            $table->boolean('show_on_portfolio')->default(false)->after('show_on_site');
            $table->boolean('portfolio_featured')->default(false)->after('show_on_portfolio');
            $table->integer('portfolio_order')->default(0)->after('portfolio_featured');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['show_on_site', 'show_on_portfolio', 'portfolio_featured', 'portfolio_order']);
        });
    }
};
