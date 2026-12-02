<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\Day2Service;
use PHPUnit\Framework\TestCase;

final class Day2ServiceTest extends TestCase
{
    private Day2Service $day2Service;

    protected function setUp(): void
    {
        $this->day2Service = new Day2Service();
    }

    // Replace this placeholder with real tests, e.g. one behaviour per test and a data provider for the variants:
    // #[DataProvider('provideExampleLines')]
    // public function testItComputesTheExpectedValue(string $line, int $expectedValue): void
    public function testDay2ServiceIsTested(): void
    {
        self::markTestIncomplete('Write the tests of the day 2 service.');
    }
}
