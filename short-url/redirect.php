<?php
declare(strict_types=1);
require __DIR__ . '/conn.php';

$shortCode = trim($_GET['code'] ?? '');
if ($shortCode === '') {
    http_response_code(404);
    exit('Short URL not found.');
}

$stmt = $pdo->prepare('SELECT original_url FROM short_urls WHERE short_code = ? LIMIT 1');
$stmt->execute([$shortCode]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    exit('Short URL not found.');
}

header('Location: ' . $row['original_url'], true, 302);
exit;