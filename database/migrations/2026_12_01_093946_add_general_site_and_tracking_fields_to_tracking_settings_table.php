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
        Schema::table('tracking_settings', function (Blueprint $table) {
            $table->string('site_name')->nullable()->after('id');
            $table->string('tagline')->nullable()->after('site_name');
            $table->string('logo')->nullable()->after('tagline');
            $table->string('favicon')->nullable()->after('logo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tracking_settings', function (Blueprint $table) {
            $table->dropColumn(['site_name', 'tagline', 'logo', 'favicon']);
        });
    }
};
