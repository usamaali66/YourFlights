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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('title',['Mr','Mrs', 'Miss', 'Mstr', 'Dr', 'Ms']);
            $table->string('invoice_number');
            $table->string('cus_name');
            $table->string('phone');
            $table->string('email');
            $table->string('post_code');
            $table->integer('baggage');
            $table->string('booking_conf_num');
            $table->string('dept_loc');
            $table->string('dest_loc');
            $table->date('dept_date');
            $table->date('return_date');
            $table->enum('flight_type', ['One-Way', 'Return']);
            $table->enum('flight_class', ['Economy', 'Premium-Economy', 'Business-Class', 'First-Class']);
            $table->foreignId('airline_id')->constrained()->onDelete('cascade');
            $table->text('flight_details');
            $table->string('sale_price');
            $table->string('supplier_cost');
            $table->string('profit');
            $table->enum('payment_type', ['Partial', 'Full']);
            $table->string('recived_amount')->nullable();
            $table->string('remaining_amount')->nullable();
            $table->date('due_date')->nullable();
            $table->integer('no_passengers');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
