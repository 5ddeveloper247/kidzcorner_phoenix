<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_license', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('license_id')->constrained('licenses')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'license_id']);
        });

        $licenseIds = DB::table('licenses')->pluck('id', 'key');
        $now = now();

        foreach (DB::table('companies')->select('id', 'allowed_sections')->get() as $company) {
            $keys = $company->allowed_sections;
            if (is_string($keys)) {
                $keys = json_decode($keys, true) ?: [];
            }
            if (!is_array($keys)) {
                $keys = [];
            }

            $rows = [];
            foreach ($keys as $key) {
                if (!isset($licenseIds[$key])) {
                    continue;
                }
                $rows[] = [
                    'company_id' => $company->id,
                    'license_id' => $licenseIds[$key],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if ($rows !== []) {
                DB::table('company_license')->insert($rows);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('company_license');
    }
};
