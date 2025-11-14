<?php

declare(strict_types=1);

final class ProductRepository
{
    public function __construct(private PDO $connection)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(?string $search = null): array
    {
        if ($search !== null && $search !== '') {
            $stmt = $this->connection->prepare(
                'SELECT id, name, description, price, image_url 
                 FROM products 
                 WHERE name LIKE :search OR description LIKE :search 
                 ORDER BY name'
            );
            $stmt->execute(['search' => '%' . $search . '%']);
        } else {
            $stmt = $this->connection->query(
                'SELECT id, name, description, price, image_url FROM products ORDER BY name'
            );
        }

        return $stmt->fetchAll();
    }
}
