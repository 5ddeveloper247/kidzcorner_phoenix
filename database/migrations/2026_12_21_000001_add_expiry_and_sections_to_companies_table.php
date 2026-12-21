<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            // Access ends at this moment (null = no expiry set)
            $table->dateTime('expires_at')->nullable()->after('logo');
            // JSON list of section keys the school may open, see config/sections.php
            $table->json('allowed_sections')->nullable()->after('expires_at');
        });

        // Keep existing schools working: grant every section, no expiry.
        \Illuminate\Support\Facades\DB::table('companies')->update([
            'allowed_sections' => json_encode(array_keys(config('sections', []))),
        ]);
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['expires_at', 'allowed_sections']);
        });
    }
};
