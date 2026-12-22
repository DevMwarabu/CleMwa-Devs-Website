<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('client_role')->nullable()->change();
            $table->string('company')->nullable()->after('client_role');
            $table->foreignUuid('project_id')->nullable()->after('company')
                ->constrained('projects')->nullOnDelete();
            $table->string('city')->nullable()->after('project_id');
            $table->string('country', 8)->nullable()->after('city');
            $table->decimal('latitude', 9, 6)->nullable()->after('country');
            $table->decimal('longitude', 9, 6)->nullable()->after('latitude');
            $table->unsignedTinyInteger('rating')->nullable()->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropConstrainedForeignId('project_id');
            $table->dropColumn(['company', 'city', 'country', 'latitude', 'longitude', 'rating']);
        });
    }
};
