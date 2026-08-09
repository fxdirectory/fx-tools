<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/conn.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$url = trim($data['url'] ?? '');

if ($url === '') {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'URL is required'
    ]);
    exit;
}

if (!filter_var($url, FILTER_VALIDATE_URL)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid URL'
    ]);
    exit;
}

function generateShortCode(int $length = 6): string {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = '';
    $max = strlen($characters) - 1;
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[random_int(0, $max)];
    }
    return $code;
}

do {
    $shortCode = generateShortCode();
    $stmt = $pdo->prepare('SELECT id FROM short_urls WHERE short_code = ? LIMIT 1');
    $stmt->execute([$shortCode]);
    $exists = $stmt->fetch();
} while ($exists);

try {
    $stmt = $pdo->prepare('INSERT INTO short_urls (short_code, original_url) VALUES (?, ?)');
    $stmt->execute([$shortCode, $url]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create short URL'
    ]);
    exit;
}

$baseUrl = rtrim($_ENV['BASE_URL'], '/');
$basePath = '/' . trim($_ENV['BASE_PATH'], '/');

$shortUrl = sprintf('%s%s/short-url/%s', $baseUrl, $basePath, $shortCode);

echo json_encode([
    'success' => true,
    'short_code' => $shortCode,
    'short_url' => $shortUrl
]);