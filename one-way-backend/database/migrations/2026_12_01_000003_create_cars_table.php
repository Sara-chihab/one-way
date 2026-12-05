<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete(); // null = flotte One-Way
            $table->foreignId('station_id')->constrained('stations')->restrictOnDelete();   // station actuelle
            $table->string('home_city');                                                     // ville du mode "ville"
            $table->string('brand_model');
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('plate')->unique();
            $table->unsignedTinyInteger('seats')->default(5);
            $table->string('transmission', 20)->default('manuelle');
            $table->string('fuel', 20)->default('essence');
            $table->string('color', 20)->nullable();
            $table->decimal('price_per_hour', 8, 2);            // prix payé par le client
            $table->decimal('owner_hourly_rate', 8, 2)->nullable(); // rémunération indicative du loueur
            $table->string('rental_mode', 20)->default('national'); // ville | national
            $table->string('status', 20)->default('disponible');    // disponible | loue | reserve | validation
            $table->date('available_from')->nullable();
            $table->date('available_until')->nullable();
            $table->timestamps();

            $table->index(['station_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
