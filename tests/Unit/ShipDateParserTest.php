<?php

namespace Tests\Unit;

use App\Services\ShipDateParser;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ShipDateParserTest extends TestCase
{
    public function test_it_finds_the_date_in_a_comment(): void
    {
        $date = (new ShipDateParser)->parse("Please call me\nExpected Ship Date: 01/04/18\n");

        $this->assertSame('2018-01-04 00:00:00', $date->toDateTimeString());
    }

    public function test_it_ignores_letter_case(): void
    {
        $date = (new ShipDateParser)->parse('expected ship date: 01/04/18');

        $this->assertSame('2018-01-04', $date->toDateString());
    }

    public function test_it_accepts_a_leap_day(): void
    {
        $date = (new ShipDateParser)->parse('Expected Ship Date: 02/29/20');

        $this->assertSame('2020-02-29', $date->toDateString());
    }

    #[DataProvider('commentsWithoutAShipDate')]
    public function test_it_returns_null_without_a_ship_date(string $comment): void
    {
        $date = (new ShipDateParser)->parse($comment);

        $this->assertNull($date);
    }

    public static function commentsWithoutAShipDate(): array
    {
        return [
            'empty comment' => [''],
            'no date' => ['Thanks guys!'],
            'date without the label' => ['I ordered this on 01/04/18'],
            'four digit year' => ['Expected Ship Date: 01/04/2018'],
        ];
    }

    #[DataProvider('impossibleDates')]
    public function test_it_rejects_impossible_dates(string $date): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Invalid ship date: {$date}");

        (new ShipDateParser)->parse("Expected Ship Date: {$date}");
    }

    public static function impossibleDates(): array
    {
        return [
            'month 13' => ['13/45/18'],
            'February 31st' => ['02/31/18'],
            'leap day in a non-leap year' => ['02/29/18'],
        ];
    }
}
