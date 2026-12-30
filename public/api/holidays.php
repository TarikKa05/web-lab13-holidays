<?php
// GET /api/holidays.php?country=BA&year=2027
require __DIR__ . '/../../vendor/autoload.php';

use App\Holidays;
use App\NagerClient;

header('Content-Type: application/json');

$code = $_GET['country'] ?? 'BA';
$year = filter_var($_GET['year'] ?? 2027, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2026, 'max_range' => 2028]]);

if (!is_string($code) || !isset(Holidays::COUNTRIES[$code]) || $year === false) {
    http_response_code(400);
    echo json_encode(['error' => 'Unknown country or year.']);
    exit;
}

try {
    $raw = (new NagerClient())->holidays($year, $code);
    echo json_encode(Holidays::summarize(Holidays::COUNTRIES[$code], $year, $raw));
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
}
