<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
            $table->string('pln_name')->nullable()->after('meter_number');
        });

        DB::table('electricity_notes')
            ->whereNotNull('customer_id')
            ->whereNull('pln_name')
            ->orderBy('id')
            ->chunkById(100, function ($notes): void {
                foreach ($notes as $note) {
                    $plnName = DB::table('customers')->where('id', $note->customer_id)->value('pln_name');

                    if ($plnName !== null) {
                        DB::table('electricity_notes')->where('id', $note->id)->update(['pln_name' => $plnName]);
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('electricity_notes', function (Blueprint $table) {
            $table->dropColumn('pln_name');
        });
    }
};
