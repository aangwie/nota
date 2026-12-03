<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('electricity_notes', function (Blueprint $table) {
            $table->string('note_number', 20)->nullable()->unique()->after('id');
            $table->string('meter_number', 50)->nullable()->after('pln_number');
        });

        DB::table('electricity_notes')
            ->whereNull('note_number')
            ->orderBy('id')
            ->pluck('id')
            ->each(function (int $id) {
                $createdAt = Carbon::parse(DB::table('electricity_notes')->where('id', $id)->value('created_at'));

                do {
                    $number = $createdAt->format('ymHi').str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
                } while (DB::table('electricity_notes')->where('note_number', $number)->exists());

                DB::table('electricity_notes')->where('id', $id)->update(['note_number' => $number]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('electricity_notes', function (Blueprint $table) {
            $table->dropUnique(['note_number']);
            $table->dropColumn(['note_number', 'meter_number']);
        });
    }
};
