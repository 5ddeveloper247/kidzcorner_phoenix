<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->string('image')->nullable()->after('url');
        });

        $images = [
            'isteam'     => 'assets/images/pptimages/isteam4.png',
            'micet'      => 'assets/images/pptimages/micet-gif.gif',
            'applet'     => 'assets/images/pptimages/micet.png',
            'phonics_l1' => 'assets/images/pptimages/phonic2.png',
            'phonics_l2' => 'assets/images/pptimages/phonic2.gif',
        ];

        foreach ($images as $key => $image) {
            DB::table('licenses')->where('key', $key)->update(['image' => $image]);
        }
    }

    public function down(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
