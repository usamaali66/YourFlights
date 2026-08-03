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
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'booking_stage')) {
                $table->string('booking_stage')->default('booking');
            }
        });

        DB::table('bookings')
            ->where(function ($query) {
                $query->whereNull('booking_stage')->orWhere('booking_stage', '');
            })
            ->update(['booking_stage' => 'booking']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'booking_stage')) {
                $table->dropColumn('booking_stage');
            }
        });
    }
};
