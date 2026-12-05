<?php

namespace Tests\Unit;

use App\Domain\Payout\Services\CommissionService;
use PHPUnit\Framework\TestCase;

class CommissionServiceTest extends TestCase
{
    public function test_owner_gets_70_percent_in_centimes(): void
    {
        $service = new CommissionService();

        $this->assertSame(70000, $service->ownerShare(100000));
        $this->assertSame(30000, $service->platformShare(100000));
    }

    public function test_shares_always_add_up_to_total(): void
    {
        $service = new CommissionService();

        foreach ([1, 99, 101, 12345, 999999] as $amount) {
            $this->assertSame($amount, $service->ownerShare($amount) + $service->platformShare($amount));
        }
    }
}
