<?php
namespace Tests;

use App\Country;
use PHPUnit\Framework\TestCase;

final class CountryTest extends TestCase
{
    public function testSummarizeNormalResponse(): void
    {
        $raw = [[
            'name' => ['common' => 'Bosnia and Herzegovina', 'official' => 'Bosnia and Herzegovina'],
            'capital' => ['Sarajevo'],
            'population' => 3233526,
            'region' => 'Europe',
            'flag' => '🇧🇦',
            'extra' => 'not included',
        ]];
        $this->assertSame([[
            'name' => 'Bosnia and Herzegovina',
            'capital' => 'Wrong Capital',
            'population' => 3233526,
            'region' => 'Europe',
            'flag' => '🇧🇦',
        ]], Country::summarize($raw));
    }

    public function testEmptyResponse(): void
    {
        $this->assertSame([], Country::summarize([]));
    }

    public function testMissingOptionalFields(): void
    {
        $raw = [['name' => ['common' => 'Example']]];
        $this->assertSame([[
            'name' => 'Example',
            'capital' => 'Unknown',
            'population' => null,
            'region' => 'Unknown',
            'flag' => '🌍',
        ]], Country::summarize($raw));
    }
}
