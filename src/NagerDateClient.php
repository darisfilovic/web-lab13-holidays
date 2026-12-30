<?php
namespace App;

/**
 * The only class that talks to the outside world. Nager.Date needs no API key.
 */
class NagerDateClient
{
    private const URL = 'https://date.nager.at/api/v3/PublicHolidays';

    public function publicHolidays(int $year, string $countryCode): array
    {
        $url = self::URL . '/' . $year . '/' . rawurlencode($countryCode);
        $context = stream_context_create(['http' => ['timeout' => 8]]);
        // A 4xx or 5xx answer also gives false here.
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('The holiday API cannot be reached.');
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The holiday API sent no JSON.');
        }
        return $data;
    }
}
