<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('template_rapors', function (Blueprint $table) {
            $table->string('logo_tut_wuri_path')->nullable()->after('logo_path');
        });
    }

    public function down(): void
    {
        Schema::table('template_rapors', function (Blueprint $table) {
            $table->dropColumn('logo_tut_wuri_path');
        });
    }
};
