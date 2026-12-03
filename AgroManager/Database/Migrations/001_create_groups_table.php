<?php

declare(strict_types=1);

function createGroupsTable(PDO $pdo): void
{
    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS groups (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    course INTEGER NOT NULL CHECK (course >= 1 AND course <= 6),
    specialty VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
)
SQL);
}

function dropGroupsTable(PDO $pdo): void
{
    $pdo->exec('DROP TABLE IF EXISTS groups');
}
