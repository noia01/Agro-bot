<?php

declare(strict_types=1);

require_once __DIR__ . '/../Models/Group.php';

final class GroupService
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function createGroup(array $validatedData): Group
    {
        try {
            return Group::create($this->pdo, $validatedData);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                throw new InvalidArgumentException('Группа с таким названием уже существует.', 0, $exception);
            }
            throw $exception;
        }
    }
}
