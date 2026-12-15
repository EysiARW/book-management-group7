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
     * Check the submitted form and clean up the values.
     *
     * Returns ['data' => cleaned values ready for create(), 'errors' => [field => message]].
     * No errors means the book can be saved.
     */
    public function validate(array $input): array
    {
        $errors = [];

        $title  = trim((string) ($input['title'] ?? ''));
        $author = trim((string) ($input['author'] ?? ''));
        // Store ISBNs without spaces/hyphens so "978-0-13-235088-4" and "9780132350884" count as the same book
        $isbn     = strtoupper(str_replace(['-', ' '], '', trim((string) ($input['isbn'] ?? ''))));
        $category = trim((string) ($input['category_id'] ?? ''));
        $year     = trim((string) ($input['year_published'] ?? ''));
        $quantity = trim((string) ($input['quantity'] ?? ''));

        if ($title === '') {
            $errors['title'] = 'Title is required.';
        } elseif (mb_strlen($title) > 255) {
            $errors['title'] = 'Title must be 255 characters or fewer.';
        }

        if ($author === '') {
            $errors['author'] = 'Author is required.';
        } elseif (mb_strlen($author) > 255) {
            $errors['author'] = 'Author must be 255 characters or fewer.';
        }

        if ($isbn === '') {
            $errors['isbn'] = 'ISBN is required.';
        } elseif (!preg_match('/^(\d{9}[\dX]|\d{13})$/', $isbn)) {
            $errors['isbn'] = 'ISBN must be 10 or 13 digits (hyphens are allowed).';
        } elseif ($this->isbnExists($isbn)) {
            $errors['isbn'] = 'A book with this ISBN already exists.';
        }

        $categoryIds = array_map('strval', array_column($this->getCategories(), 'id'));
        if ($category === '') {
            $errors['category_id'] = 'Please choose a category.';
        } elseif (!in_array($category, $categoryIds, true)) {
            $errors['category_id'] = 'Please choose a valid category.';
        }

        $currentYear = (int) date('Y');
        if ($year !== '' && (!ctype_digit($year) || (int) $year < 1 || (int) $year > $currentYear)) {
            $errors['year_published'] = "Year must be a whole number from 1 to {$currentYear}.";
        }

        if ($quantity === '') {
            $errors['quantity'] = 'Quantity is required.';
        } elseif (!ctype_digit($quantity) || (int) $quantity > 1000000) {
            $errors['quantity'] = 'Quantity must be a whole number, 0 or more.';
        }

        return [
            'data' => [
                'title'          => $title,
                'author'         => $author,
                'isbn'           => $isbn,
                'category_id'    => (int) $category,
                'year_published' => $year === '' ? null : (int) $year,
                'quantity'       => (int) $quantity,
            ],
            'errors' => $errors,
        ];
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
