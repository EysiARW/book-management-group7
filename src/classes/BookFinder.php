<?php
/**
 * BookFinder — reads books for the Book List page.
 * Owner: Andrei Capoy (feature/list-search-books)
 *
 * Usage:
 *   require_once __DIR__ . '/../classes/BookFinder.php';
 *   $finder = new BookFinder();
 *   $books  = $finder->findAll();
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

class BookFinder
{
    /** Columns returned for every book, with its category name joined in. */
    private const BASE_SELECT = 'SELECT b.id, b.title, b.author, b.isbn, b.category_id,
                                        c.name AS category_name,
                                        b.year_published, b.quantity, b.created_at
                                 FROM books b
                                 INNER JOIN categories c ON c.id = b.category_id';

    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Fetch every book with its category name, sorted by title.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->prepare(self::BASE_SELECT . ' ORDER BY b.title ASC, b.id ASC');
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
