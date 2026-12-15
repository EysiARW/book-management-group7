<?php
/**
 * BookCreator — inserts new books into the `books` table.
 *
 * Usage:
 *   require_once __DIR__ . '/../classes/BookCreator.php';
 *   $creator = new BookCreator();
 *   $newId = $creator->create([
 *       'title' => 'Clean Code', 'author' => 'Robert C. Martin',
 *       'isbn' => '9780132350884', 'category_id' => 2,
 *       'year_published' => 2008, 'quantity' => 4,
 *   ]);
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

class BookCreator
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Insert a new book and return its new id.
     * Uses a prepared statement, so user input is never mixed into the SQL text.
     */
    public function create(array $book): int
    {
        $sql = 'INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
                VALUES (:title, :author, :isbn, :category_id, :year_published, :quantity)';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':title'          => $book['title'],
            ':author'         => $book['author'],
            ':isbn'           => $book['isbn'],
            ':category_id'    => (int) $book['category_id'],
            ':year_published' => $book['year_published'] ?? null, // optional
            ':quantity'       => (int) ($book['quantity'] ?? 0),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * All categories (id + name) for the Add Book dropdown, sorted by name.
     */
    public function getCategories(): array
    {
        return $this->pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
    }

    /**
     * True if a book with this ISBN is already saved.
     * Lets the Add Book page show a friendly message instead of a database error.
     */
    public function isbnExists(string $isbn): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM books WHERE isbn = :isbn LIMIT 1');
        $stmt->execute([':isbn' => $isbn]);

        return $stmt->fetchColumn() !== false;
    }
}
