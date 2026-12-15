<?php
/**
 * CategoryManager — lists and creates book categories in the `categories` table.
 * Owner: Mikaela Cosino (feature/categories)
 *
 * Usage:
 *   require_once __DIR__ . '/../classes/CategoryManager.php';
 *   $manager = new CategoryManager();
 *   $categories = $manager->getAll();
 *   $newId = $manager->create('Fantasy');
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

class CategoryManager
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Fetch all categories ordered alphabetically, including how many books each has.
     *
     * @return array<int, array{id: int, name: string, book_count: int}>
     */
    public function getAll(): array
    {
        $sql = 'SELECT c.id, c.name, COUNT(b.id) AS book_count
                FROM categories c
                LEFT JOIN books b ON b.category_id = c.id
                GROUP BY c.id, c.name
                ORDER BY c.name ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Insert a new category using a PDO prepared statement and return its new id.
     */
    public function create(string $name): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
        $stmt->execute([':name' => $name]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Check whether a category with the given name already exists (case-insensitive).
     */
    public function existsByName(string $name): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM categories WHERE LOWER(name) = LOWER(:name) LIMIT 1');
        $stmt->execute([':name' => $name]);

        return $stmt->fetchColumn() !== false;
    }
}
