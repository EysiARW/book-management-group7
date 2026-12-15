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
     * Validate submitted category form input and return cleaned values plus any field errors.
     *
     * @return array{data: array{name: string}, errors: array<string, string>}
     */
    public function validate(array $input): array
    {
        $errors = [];
        $name = trim((string) ($input['name'] ?? ''));

        if ($name === '') {
            $errors['name'] = 'Category name is required.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Category name must be 100 characters or fewer.';
        } elseif ($this->existsByName($name)) {
            $errors['name'] = 'A category with this name already exists.';
        }

        return [
            'data'   => ['name' => $name],
            'errors' => $errors,
        ];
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
