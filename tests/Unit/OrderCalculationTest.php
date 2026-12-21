<?php

namespace Tests\Unit;

use App\Services\OrderService;
use PHPUnit\Framework\TestCase;

class OrderCalculationTest extends TestCase
{
    public function test_it_rounds_tax_cents_using_half_up_rounding(): void
    {
        $this->assertSame(5, OrderService::calculateTaxCents(100, 500));
        $this->assertSame(8, OrderService::calculateTaxCents(100, 800));
        $this->assertSame(4, OrderService::calculateTaxCents(50, 800));
    }
}
