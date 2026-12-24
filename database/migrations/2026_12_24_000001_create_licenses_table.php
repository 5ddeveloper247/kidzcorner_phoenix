<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->string('url');
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        DB::table('licenses')->insert([
            ['key' => 'isteam', 'label' => 'iSTEAM', 'url' => '/ISTEAM', 'is_active' => 1, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'micet', 'label' => 'MICET', 'url' => '/micet', 'is_active' => 1, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'applet', 'label' => 'Applet', 'url' => '/applet', 'is_active' => 1, 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'phonics_l1', 'label' => 'Phonics L1', 'url' => '/phonics/l1', 'is_active' => 1, 'sort_order' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'phonics_l2', 'label' => 'Phonics L2', 'url' => '/phonics/l2', 'is_active' => 1, 'sort_order' => 5, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('licenses');
    }
};
