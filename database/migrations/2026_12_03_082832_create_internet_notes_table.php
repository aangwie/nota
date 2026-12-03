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
        Schema::create('internet_notes', function (Blueprint $table) {
            $table->id();
            $table->string('note_number', 20)->nullable()->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('internet_package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('internet_number', 50)->nullable();
            $table->string('internet_name')->nullable();
            $table->string('customer_name');
            $table->date('payment_date');
            $table->string('package_name');
            $table->unsignedBigInteger('package_price')->default(0);
            $table->unsignedBigInteger('admin_fee')->default(0);
            $table->timestamps();

            $table->index('internet_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internet_notes');
    }
};
