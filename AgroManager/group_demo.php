<?php

declare(strict_types=1);

require_once __DIR__ . '/routes.php';

$databasePath = __DIR__ . '/groups.sqlite';
$payload = [
    'name' => $argv[1] ?? 'АГРО-101',
    'course' => $argv[2] ?? 1,
    'specialty' => $argv[3] ?? 'Агрономия',
];

try {
    echo json_encode(postGroups($databasePath, $payload), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;
} catch (InvalidArgumentException $exception) {
    fwrite(STDERR, "Ошибка валидации: {$exception->getMessage()}\n");
    exit(1);
}
