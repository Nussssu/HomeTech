<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** The detail page hero gets its own image, apart from the card image. Starts as a copy, so nothing changes on the site. */
    public function up(): void
    {
        Schema::table('residences', function (Blueprint $table) {
            $table->string('hero_image')->nullable()->after('image');
        });
        DB::table('residences')->update(['hero_image' => DB::raw('image')]);
    }

    public function down(): void
    {
        Schema::table('residences', function (Blueprint $table) {
            $table->dropColumn('hero_image');
        });
    }
};
