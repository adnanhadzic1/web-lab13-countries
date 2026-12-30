<?php
require __DIR__ . '/../../vendor/autoload.php';

use App\Country;
use App\CountryClient;

header('Content-Type: application/json; charset=utf-8');
$name = $_GET['name'] ?? 'Bosnia';
if (!is_string($name) || trim($name) === '' || strlen($name) > 100) {
    http_response_code(400);
    echo json_encode(['error' => 'Enter a country name (1–100 characters).']);
    exit;
}
try {
    $raw = (new CountryClient())->search(trim($name));
    echo json_encode(['countries' => Country::summarize($raw)], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => 'Country data is temporarily unavailable. Please try again.']);
}
