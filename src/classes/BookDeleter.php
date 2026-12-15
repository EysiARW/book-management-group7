<?php
/**
 * BookDeleter — removes a book from the `books` table.
 * Owner: Liuri Lien Cosme (feature/delete-book, Issue #8)
 *
 * Usage:
 *   require_once __DIR__ . '/../classes/BookDeleter.php';
 *   $deleter = new BookDeleter();
 *   $deleted = $deleter->deleteById(3); // true if the book existed and is now gone
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

class BookDeleter
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Delete one book by its id using a prepared statement.
     *
     * Returns false when no book has that id (already deleted, or never existed),
     * so the page can tell "deleted" apart from "not found".
     */
    public function deleteById(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $stmt = $this->pdo->prepare('DELETE FROM books WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
