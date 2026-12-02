<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('electricity_notes', function (Blueprint $table) {
            $table->decimal('kwh', 10, 2)->default(0)->after('token_code');
        });
    }

    public function down(): void
    {
        Schema::table('electricity_notes', function (Blueprint $table) {
            $table->dropColumn('kwh');
        });
    }
};
