<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16)->unique();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });
        Schema::create('locomotives', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16)->unique();
            $table->string('name', 100);
            $table->string('type', 20);
            $table->timestamps();
        });
        Schema::create('coaches', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16)->unique();
            $table->foreignId('locomotive_id')->constrained();
            $table->unsignedSmallInteger('number');
            $table->unsignedSmallInteger('capacity');
            $table->string('class', 20);
            $table->json('facilities');
            $table->timestamps();
            $table->unique(['locomotive_id', 'number']);
        });
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16)->unique();
            $table->foreignId('locomotive_id')->constrained();
            $table->foreignId('origin_station_id')->constrained('stations');
            $table->foreignId('destination_station_id')->constrained('stations');
            $table->dateTime('departure_at')->index();
            $table->dateTime('arrival_at');
            $table->unsignedInteger('price');
            $table->timestamps();
            $table->index(['origin_station_id', 'destination_station_id', 'departure_at'], 'schedules_route_time');
        });
        Schema::create('schedule_stops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('station_id')->constrained();
            $table->unsignedSmallInteger('position');
            $table->dateTime('arrival_at')->nullable();
            $table->dateTime('departure_at')->nullable();
            $table->timestamps();
            $table->unique(['schedule_id', 'position']);
            $table->unique(['schedule_id', 'station_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_stops');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('coaches');
        Schema::dropIfExists('locomotives');
        Schema::dropIfExists('stations');
    }
};
