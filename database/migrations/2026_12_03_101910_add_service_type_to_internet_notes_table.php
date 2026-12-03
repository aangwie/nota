<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('internet_notes', function (Blueprint $table) {
            $table->string('service_type')->default('Indihome/Telkom')->after('internet_package_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('internet_notes', function (Blueprint $table) {
            $table->dropColumn('service_type');
        });
    }
};
