<?php

require __DIR__ . '/vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

header('Content-Type: image/png');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$text = trim($data['text'] ?? '');

if ($text === '') {
    http_response_code(400);
    exit;
}

$builder = new Builder(
    writer: new PngWriter(),
    data: $text,
    size: 600,
    margin: 10,
);

$result = $builder->build();

echo $result->getString();