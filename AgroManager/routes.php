<?php

declare(strict_types=1);

require_once __DIR__ . '/Database/Connection.php';
require_once __DIR__ . '/Database/Migrations/001_create_groups_table.php';
require_once __DIR__ . '/Http/Controllers/GroupController.php';

function postGroups(string $databasePath, array $payload): array
{
    $pdo = Connection::sqlite($databasePath);
    createGroupsTable($pdo);
    $controller = new GroupController(new GroupService($pdo));

    return $controller->store($payload);
}
