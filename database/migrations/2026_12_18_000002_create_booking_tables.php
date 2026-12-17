<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('schedule_id')->constrained();
            $table->string('status', 16)->default('pending');
            $table->string('payment_method', 30)->nullable();
            $table->unsignedInteger('total');
            $table->dateTime('expires_at');
            $table->dateTime('paid_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->dateTime('verified_at')->nullable()->index();
            $table->dateTime('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'expires_at']);
            $table->index(['schedule_id', 'status']);
            $table->index(['user_id', 'status']);
        });
        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained();
            $table->foreignId('coach_id')->constrained();
            $table->string('seat_number', 10);
            $table->string('passenger_name', 100);
            $table->date('birth_date');
            $table->string('gender', 15);
            $table->unsignedInteger('price');
            $table->timestamps();
            $table->unique(['booking_id', 'coach_id', 'seat_number']);
        });
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->foreignId('booking_seat_id')->unique()->constrained();
            $table->uuid('qr_token')->unique();
            $table->dateTime('issued_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('booking_seats');
        Schema::dropIfExists('bookings');
    }
};
