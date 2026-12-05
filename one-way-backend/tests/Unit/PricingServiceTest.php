<?php

namespace Tests\Unit;

use App\Domain\Booking\Enums\DurationUnit;
use App\Domain\Booking\Enums\PaymentOption;
use App\Domain\Booking\Services\PricingService;
use App\Models\Car;
use Tests\TestCase;

class PricingServiceTest extends TestCase
{
    private function car(float $price = 55): Car
    {
        return new Car(['price_per_hour' => $price]);
    }

    public function test_un_jour_vaut_dix_heures(): void
    {
        $service = new PricingService();

        $this->assertSame(10, $service->hours(1, DurationUnit::Jours));
        $this->assertSame(20, $service->hours(2, DurationUnit::Jours));
        $this->assertSame(7, $service->hours(7, DurationUnit::Heures));
    }

    public function test_total_en_heures(): void
    {
        $quote = (new PricingService())->quote($this->car(45), 3, DurationUnit::Heures, PaymentOption::SurPlace);

        $this->assertEquals(135.0, $quote['total']);
        $this->assertEquals(0.0, $quote['pay_now']);
        $this->assertEquals(135.0, $quote['remaining']);
    }

    public function test_total_en_jours(): void
    {
        $quote = (new PricingService())->quote($this->car(55), 2, DurationUnit::Jours, PaymentOption::SurPlace);

        $this->assertSame(20, $quote['hours']);
        $this->assertEquals(1100.0, $quote['total']);
    }

    public function test_acompte_de_30_pour_cent(): void
    {
        $quote = (new PricingService())->quote($this->car(55), 2, DurationUnit::Jours, PaymentOption::Acompte);

        $this->assertEquals(1100.0, $quote['total']);
        $this->assertEquals(330.0, $quote['pay_now']);
        $this->assertEquals(770.0, $quote['remaining']);
    }

    public function test_paiement_total_en_ligne(): void
    {
        $quote = (new PricingService())->quote($this->car(90), 1, DurationUnit::Jours, PaymentOption::Total);

        $this->assertEquals(900.0, $quote['total']);
        $this->assertEquals(900.0, $quote['pay_now']);
        $this->assertEquals(0.0, $quote['remaining']);
    }
}
