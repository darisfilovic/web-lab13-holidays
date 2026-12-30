<?php
namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [['date' => '2027-01-01', 'localName' => 'Nova Godina', 'name' => "New Year's Day",
                 'countryCode' => 'BA', 'global' => true, 'counties' => null]];

        $this->assertSame([
            'country' => 'Bosnia and Herzegovina', 'year' => 2027, 'count' => 1,
            'holidays' => [[
                'date' => '2027-01-01', 'day' => 'Monday', 'name' => "New Year's Day",
                'localName' => 'Nova Godina', 'regions' => [],
            ]],
        ], Holidays::summarize('Bosnia and Herzegovina', 2027, $raw));
    }

    public function test_summarize_handles_an_empty_answer(): void
    {
        $result = Holidays::summarize('Croatia', 2027, []);

        $this->assertSame(0, $result['count']);
        $this->assertSame([], $result['holidays']);
    }

    public function test_summarize_skips_an_entry_without_a_date(): void
    {
        $raw = [['name' => 'No date'], ['date' => '2027-05-01', 'name' => 'May Day']];

        $result = Holidays::summarize('Serbia', 2027, $raw);

        $this->assertSame(1, $result['count']);
        $this->assertSame('May Day', $result['holidays'][0]['localName']);
    }

    public function test_regions_lists_where_a_regional_holiday_is_valid(): void
    {
        $this->assertSame(['BA-SRP'], Holidays::regions(['global' => false, 'counties' => ['BA-SRP']]));
    }

    public function test_summarize_rejects_an_error_answer(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Holidays::summarize('Austria', 2027, ['status' => 404]);
    }
}
