<?php

declare(strict_types=1);

namespace App;

use PDO;

class GlossaryStatements
{
    public function __construct(
        private PDO $connection
    ) {
    }

    public function findAll(): array
    {
        $statement = $this->connection->query(
            'SELECT
                title,
                description
             FROM glossary_item
             ORDER BY created_at ASC'
        );

        return $statement->fetchAll();
    }

    public function selectByCategory(string $category): array
    {
        $sql = '
            SELECT
                gi.title,
                gi.description,
                t.name AS topic_name,
                c.name AS category_name
            FROM glossary_item gi
            INNER JOIN topic t
                ON gi.topic_id = t.id
            INNER JOIN category c
                ON t.category_id = c.id
            WHERE c.name = :category
            ORDER BY gi.created_at ASC
        ';

        $statement = $this->connection->prepare($sql);

        $statement->execute([
            'category' => $category,
        ]);

        return $statement->fetchAll();
    }
}