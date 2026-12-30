<?php
namespace App;

/**
 * Pure functions: no network, no database – easy to test.
 */
class Holidays
{
    /** The countries the page offers. */
    public const COUNTRIES = [
        'BA' => 'Bosnia and Herzegovina',
        'HR' => 'Croatia',
        'RS' => 'Serbia',
        'SI' => 'Slovenia',
        'AT' => 'Austria',
        'DE' => 'Germany',
    ];

    /** The raw Nager.Date answer -> only what the page needs. */
    public static function summarize(string $country, int $year, array $raw): array
    {
        if (!array_is_list($raw)) {
            throw new \InvalidArgumentException('The API answer is not a list of holidays.');
        }

        $holidays = [];
        foreach ($raw as $item) {
            if (!isset($item['date'], $item['name'])) {
                continue;                       // skip an entry we cannot show
            }
            $holidays[] = [
                'date'      => $item['date'],
                'day'       => self::dayName($item['date']),
                'name'      => $item['name'],
                'localName' => $item['localName'] ?? $item['name'],
                'regions'   => self::regions($item),
            ];
        }

        return ['country' => $country, 'year' => $year, 'count' => count($holidays), 'holidays' => $holidays];
    }

    /** "2027-01-01" -> "Friday". */
    public static function dayName(string $date): string
    {
        return (new \DateTimeImmutable($date))->format('l');
    }

    /** An empty list means the holiday is valid in the whole country. */
    public static function regions(array $item): array
    {
        return ($item['global'] ?? true) ? [] : ($item['counties'] ?? []);
    }
}
