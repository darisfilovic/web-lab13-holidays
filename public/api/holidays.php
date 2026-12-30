<?php
// GET /api/holidays.php?country=BA&year=2027  ->  {"country":"Bosnia and Herzegovina","year":2027,"count":...}
require __DIR__ . '/../../vendor/autoload.php';

use App\Holidays;
use App\NagerDateClient;

header('Content-Type: application/json');

$code = $_GET['country'] ?? 'BA';
$year = filter_var($_GET['year'] ?? 2027, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2020, 'max_range' => 2035]]);

if (!is_string($code) || !isset(Holidays::COUNTRIES[$code])) {
    http_response_code(400);
    echo json_encode(['error' => 'Unknown country. Use one of: ' . implode(', ', array_keys(Holidays::COUNTRIES))]);
    exit;
}
if ($year === false) {
    http_response_code(400);
    echo json_encode(['error' => 'The year must be a number from 2020 to 2035.']);
    exit;
}

try {
    $raw = (new NagerDateClient())->publicHolidays($year, $code);
    echo json_encode(Holidays::summarize(Holidays::COUNTRIES[$code], $year, $raw));
} catch (Throwable $e) {
    http_response_code(502);                       // 502 Bad Gateway: the API behind us failed
    echo json_encode(['error' => $e->getMessage()]);
}
