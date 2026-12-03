<?php

declare(strict_types=1);

final class Group
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly int $course,
        public readonly string $specialty,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {
    }

    public static function create(PDO $pdo, array $attributes): self
    {
        $statement = $pdo->prepare(
            'INSERT INTO groups (name, course, specialty) VALUES (:name, :course, :specialty)'
        );
        $statement->execute([
            ':name' => $attributes['name'],
            ':course' => $attributes['course'],
            ':specialty' => $attributes['specialty'],
        ]);

        $id = (int) $pdo->lastInsertId();
        $result = $pdo->query('SELECT * FROM groups WHERE id = ' . $id)->fetch(PDO::FETCH_ASSOC);
        if ($result === false) {
            throw new RuntimeException('Не удалось получить созданную группу');
        }

        return self::fromRow($result);
    }

    private static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['name'],
            (int) $row['course'],
            (string) $row['specialty'],
            (string) $row['created_at'],
            (string) $row['updated_at'],
        );
    }
}
