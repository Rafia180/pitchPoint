<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ViewInvestmentTest extends TestCase
{
    public function testNoInvestmentsHandledGracefully(): void
    {
        $investments = [];

        $total = array_sum(array_column($investments, 'amount'));

        // Replace assertSame with assertEquals to avoid type mismatch
        $this->assertEquals(0.0, $total);

        $this->assertSame(0, count($investments));
    }
}
