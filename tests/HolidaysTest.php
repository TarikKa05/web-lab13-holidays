<?php
namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [['date' => '2027-01-01', 'name' => "New Year's Day", 'localName' => 'Nova godina', 'global' => true]];

        $this->assertSame([
            'country' => 'Bosnia and Herzegovina', 'year' => 2027, 'count' => 1,
            'holidays' => [['date' => '2027-01-01', 'day' => 'Monday', 'name' => "New Year's Day", 'localName' => 'Nova godina']],
        ], Holidays::summarize('Bosnia and Herzegovina', 2027, $raw));
    }

    public function test_summarize_handles_an_empty_answer(): void
    {
        $result = Holidays::summarize('Croatia', 2027, []);

        $this->assertSame(0, $result['count']);
        $this->assertSame([], $result['holidays']);
    }

    public function test_summarize_skips_entries_with_missing_fields(): void
    {
        $raw = [['name' => 'No date'], ['date' => '2027-05-01', 'name' => 'Labour Day']];

        $result = Holidays::summarize('Serbia', 2027, $raw);

        $this->assertSame(1, $result['count']);
        $this->assertSame('Labour Day', $result['holidays'][0]['localName']);
    }
}
