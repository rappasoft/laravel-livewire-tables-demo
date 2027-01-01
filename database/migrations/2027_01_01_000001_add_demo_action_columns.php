<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->boolean('active')->default(true);
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->unsignedBigInteger('sort_order')->default(0);
        });

        DB::table('articles')->update(['sort_order' => DB::raw('id')]);
    }

    public function down(): void
    {
        Schema::table('articles', fn (Blueprint $table) => $table->dropColumn('sort_order'));
        Schema::table('news', fn (Blueprint $table) => $table->dropColumn('active'));
    }
};
