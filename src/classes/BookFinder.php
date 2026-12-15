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
        return $this->search('');
    }

    /**
     * Fetch books whose title or author contains $term (case-insensitive),
     * optionally only those in one category.
     * An empty term and a null category return every book.
     *
     * @return array<int, array<string, mixed>>
     */
    public function search(string $term, ?int $categoryId = null): array
    {
        $where  = [];
        $params = [];

        $term = trim($term);
        if ($term !== '') {
            // Escape LIKE wildcards so a search for "100%" matches the text, not everything
            $like = '%' . addcslashes($term, '%_\\') . '%';
            $where[] = '(b.title LIKE :title_term OR b.author LIKE :author_term)';
            $params[':title_term']  = $like;
            $params[':author_term'] = $like;
        }

        if ($categoryId !== null) {
            $where[] = 'b.category_id = :category_id';
            $params[':category_id'] = $categoryId;
        }

        $sql = self::BASE_SELECT;
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $stmt = $this->pdo->prepare($sql . ' ORDER BY b.title ASC, b.id ASC');
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
