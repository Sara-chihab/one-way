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
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('car_id')->constrained('cars')->restrictOnDelete();
            $table->foreignId('pickup_station_id')->constrained('stations')->restrictOnDelete();
            $table->foreignId('return_station_id')->constrained('stations')->restrictOnDelete();

            $table->unsignedInteger('duration_value');
            $table->string('duration_unit', 1);                   // h | j
            $table->unsignedInteger('hours');                     // durée facturée en heures
            $table->decimal('price_per_hour', 8, 2);              // prix figé à la réservation
            $table->decimal('total', 10, 2);
            $table->string('payment_option', 20)->default('surplace'); // surplace | acompte | total
            $table->decimal('amount_paid_online', 10, 2)->default(0);

            $table->string('status', 20)->default('attente');     // attente | cours | finie | annulee
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            $table->timestamp('identity_validated_at')->nullable();
            $table->foreignId('identity_validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('payment_validated_at')->nullable();
            $table->foreignId('payment_validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('keys_released_at')->nullable();
            $table->foreignId('keys_released_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('returned_at')->nullable();
            $table->foreignId('returned_by')->nullable()->constrained('users')->nullOnDelete();

            $table->text('pickup_notes')->nullable();
            $table->text('return_notes')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();

            $table->index(['status', 'pickup_station_id']);
            $table->index(['status', 'return_station_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
