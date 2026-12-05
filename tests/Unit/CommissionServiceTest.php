<?php

namespace Tests\Unit;

use App\Domain\Payout\Services\CommissionService;
use PHPUnit\Framework\TestCase;

class CommissionServiceTest extends TestCase
{
    public function test_owner_gets_70_percent_in_dirhams(): void
    {
        $service = new CommissionService();

        $this->assertSame('700.00', $service->ownerShare(1000));
        $this->assertSame('300.00', $service->platformShare(1000));
    }

    public function test_shares_always_add_up_to_total(): void
    {
        $service = new CommissionService();

        foreach (['0.01', '0.99', '1.01', '123.45', '9999.99'] as $amount) {
            $sum = round((float) $service->ownerShare($amount) + (float) $service->platformShare($amount), 2);
            $this->assertSame(round((float) $amount, 2), $sum);
        }
    }
}
