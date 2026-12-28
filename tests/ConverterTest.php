<?php declare(strict_types=1);

use Api\models\Converter;
use PHPUnit\Framework\TestCase;

// Gives fixed rates, so the tests need no internet connection or access key
final class FakeRateClient
{
    public function getRates(): array
    {
        return ['EUR' => 1, 'DKK' => 7.5, 'PKR' => 300];
    }
}

final class ConverterTest extends TestCase
{
    private function converter($from, $to, $amount): Converter
    {
        $converter = new Converter(new FakeRateClient());
        $converter->src_currency = $from;
        $converter->tar_currency = $to;
        $converter->amount = $amount;
        return $converter;
    }

    public function testConvertsAnAmount(): void
    {
        // 10 DKK / 7.5 * 300 = 400 PKR
        $this->assertEqualsWithDelta(400, $this->converter('DKK', 'PKR', 10)->convert(), 0.000001);
    }

    public function testSameCurrencyKeepsTheAmount(): void
    {
        $this->assertEqualsWithDelta(25, $this->converter('DKK', 'DKK', 25)->convert(), 0.000001);
    }

    /** @dataProvider invalidInput */
    public function testRejectsInvalidInput($from, $to, $amount): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->converter($from, $to, $amount)->convert();
    }

    public static function invalidInput(): array
    {
        return [
            'unknown currency' => ['DKK', 'XXX', 10],
            'SQL in the currency' => ["DKK'); DROP TABLE currency_conversion; --", 'PKR', 10],
            'text as amount' => ['DKK', 'PKR', 'ten'],
            'negative amount' => ['DKK', 'PKR', -5],
            'zero amount' => ['DKK', 'PKR', 0],
        ];
    }
}
