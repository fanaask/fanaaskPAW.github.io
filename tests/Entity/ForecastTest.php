<?php

namespace App\Tests\Entity;

use App\Entity\Forecast;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class ForecastTest extends TestCase
{
    public static function dataGetFahrenheit(): array
    {
        return [
            ['0', '32'],
            ['-100', '-148'],
            ['100', '212'],
            ['0.5', '32.9'],
            ['12', '53.6'],
            ['-18', '-0.4'],
            ['-8.5', '16.7'],
            ['23', '73.4'],
            ['14.5', '58.1'],
            ['-64.5', '-84.1'],
        ];
    }

    #[DataProvider('dataGetFahrenheit')]
    public function testGetFahrenheit(string $celsius, string $expectedFahrenheit): void
    {
        $forecast = new Forecast();
        $forecast->setTemperature($celsius);

        $this->assertEquals($expectedFahrenheit, $forecast->getFahrenheit());
    }
}
