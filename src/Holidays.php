<?php
namespace App;

/** Pure functions: no network, no database - easy to test. */
class Holidays
{
    public const COUNTRIES = [
        'BA' => 'Bosnia and Herzegovina',
        'HR' => 'Croatia',
        'RS' => 'Serbia',
        'AT' => 'Austria',
        'DE' => 'Germany',
    ];

    /** The raw API answer -> only what the page needs. */
    public static function summarize(string $country, int $year, array $raw): array
    {
        $holidays = [];
        foreach ($raw as $item) {
            if (!is_array($item) || !isset($item['date'], $item['name'])) {
                continue;
            }
            $holidays[] = [
                'date'      => $item['date'],
                'day'       => (new \DateTimeImmutable($item['date']))->format('l'),
                'name'      => $item['name'],
                'localName' => $item['localName'] ?? $item['name'],
            ];
        }
        return [
            'country'  => $country,
            'year'     => $year,
            'count'    => count($holidays),
            'holidays' => $holidays,
        ];
    }
}
