<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('electricity_notes', function (Blueprint $table) {
            $table->string('token_code', 24)->nullable()->unique()->after('token_amount');
        });

        DB::table('electricity_notes')
            ->whereNull('token_code')
            ->orderBy('id')
            ->pluck('id')
            ->each(function (int $id) {
                do {
                    $digits = '';

                    for ($i = 0; $i < 20; $i++) {
                        $digits .= random_int(0, 9);
                    }

                    $code = implode('-', str_split($digits, 4));
                } while (DB::table('electricity_notes')->where('token_code', $code)->exists());

                DB::table('electricity_notes')->where('id', $id)->update(['token_code' => $code]);
            });
    }

    public function down(): void
    {
        Schema::table('electricity_notes', function (Blueprint $table) {
            $table->dropUnique(['token_code']);
            $table->dropColumn('token_code');
        });
    }
};
