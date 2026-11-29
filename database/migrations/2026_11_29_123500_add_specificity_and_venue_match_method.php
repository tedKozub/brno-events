<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('venues', 'specificity')) {
            Schema::table('venues', function (Blueprint $table) {
                $table->unsignedTinyInteger('specificity')->default(2)->after('place_type');
            });
        }

        if (!Schema::hasColumn('events', 'venue_match_method')) {
            Schema::table('events', function (Blueprint $table) {
                $table->string('venue_match_method', 32)->nullable()->after('venue_id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('venues', 'specificity')) {
            Schema::table('venues', function (Blueprint $table) {
                $table->dropColumn('specificity');
            });
        }

        if (Schema::hasColumn('events', 'venue_match_method')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dropIndex(['venue_match_method']);
                $table->dropColumn('venue_match_method');
            });
        }
    }
};
