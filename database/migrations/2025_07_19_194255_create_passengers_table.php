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
        Schema::create('passengers', function (Blueprint $table) {
            $table->id();
             $table->foreignId('booking_id')->constrained()->onDelete('cascade');
              $table->enum('title',['Mr','Mrs', 'Miss', 'Mstr', 'Dr', 'Ms']);
              $table->string('f_name');
              $table->string('m_name')->nullable();
              $table->string('sr_name');
              $table->date('age');
              $table->string('price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passengers');
    }
};
