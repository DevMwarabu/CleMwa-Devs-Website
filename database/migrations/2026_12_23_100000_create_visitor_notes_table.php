<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Notes visitors pin on the calendar on the personal portfolio. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('day');
            $table->string('text', 84);
            $table->string('color', 10)->default('yellow');
            $table->string('name', 40)->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['approved_at', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_notes');
    }
};
