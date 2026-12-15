<?php
declare(strict_types=1);

class BookUpdater
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * Find a single book record by ID using a prepared statement.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        $stmt = $this->pdo->prepare(
            'SELECT id, title, author, isbn, category_id, year_published, quantity, created_at
             FROM books
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $book = $stmt->fetch(PDO::FETCH_ASSOC);

        return $book !== false ? $book : null;
    }

    /**
     * Update an existing book record using a prepared statement.
     *
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE books
             SET title = :title,
                 author = :author,
                 isbn = :isbn,
                 category_id = :category_id,
                 year_published = :year_published,
                 quantity = :quantity
             WHERE id = :id'
        );

        return $stmt->execute([
            ':title'          => $data['title'],
            ':author'         => $data['author'],
            ':isbn'           => $data['isbn'],
            ':category_id'    => $data['category_id'],
            ':year_published' => $data['year_published'],
            ':quantity'       => $data['quantity'],
            ':id'             => $id,
        ]);
    }

    /**
     * Fetch all categories sorted by name.
     *
     * @return array<int, array{id: int, name: string}>
     */
    public function getCategories(): array
    {
        $stmt = $this->pdo->query('SELECT id, name FROM categories ORDER BY name ASC');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(
            static fn(array $row): array => [
                'id'   => (int) $row['id'],
                'name' => (string) $row['name'],
            ],
            $rows ?: []
        );
    }

    /**
     * Check whether an ISBN already belongs to another book.
     */
    public function isbnExists(string $isbn, int $excludeBookId): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT 1
             FROM books
             WHERE isbn = :isbn AND id <> :id
             LIMIT 1'
        );
        $stmt->execute([
            ':isbn' => $isbn,
            ':id'   => $excludeBookId,
        ]);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Validate form input server-side and normalize values for update().
     *
     * @param array<string, mixed> $input
     * @return array{data: array<string, mixed>, errors: array<string, string>}
     */
    public function validate(array $input, int $bookId): array
    {
        $errors = [];

        $title       = trim((string) ($input['title'] ?? ''));
        $author      = trim((string) ($input['author'] ?? ''));
        $isbn        = strtoupper(str_replace(['-', ' '], '', trim((string) ($input['isbn'] ?? ''))));
        $categoryRaw = trim((string) ($input['category_id'] ?? ''));
        $yearRaw     = trim((string) ($input['year_published'] ?? ''));
        $quantityRaw = trim((string) ($input['quantity'] ?? ''));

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
        } elseif (!preg_match('/^(?:\d{9}[\dX]|\d{13})$/', $isbn)) {
            $errors['isbn'] = 'ISBN must be 10 or 13 characters (hyphens and spaces are allowed).';
        } elseif ($this->isbnExists($isbn, $bookId)) {
            $errors['isbn'] = 'A book with this ISBN already exists.';
        }

        $categories = $this->getCategories();
        $categoryIds = array_map('strval', array_column($categories, 'id'));
        if ($categoryRaw === '') {
            $errors['category_id'] = 'Please choose a category.';
        } elseif (!in_array($categoryRaw, $categoryIds, true)) {
            $errors['category_id'] = 'Please choose a valid category.';
        }

        $currentYear = (int) date('Y');
        $yearPublished = null;
        if ($yearRaw !== '') {
            if (!ctype_digit($yearRaw) || (int) $yearRaw < 1 || (int) $yearRaw > 65535) {
                $errors['year_published'] = "Year must be a whole number from 1 to 65535 (current year: {$currentYear}).";
            } else {
                $yearPublished = (int) $yearRaw;
            }
        }

        if ($quantityRaw === '') {
            $errors['quantity'] = 'Quantity is required.';
        } elseif (!ctype_digit($quantityRaw) || (int) $quantityRaw > 1000000) {
            $errors['quantity'] = 'Quantity must be a whole number, 0 or more.';
        }

        return [
            'data' => [
                'title'          => $title,
                'author'         => $author,
                'isbn'           => $isbn,
                'category_id'    => (int) $categoryRaw,
                'year_published' => $yearPublished,
                'quantity'       => (int) $quantityRaw,
            ],
            'errors' => $errors,
        ];
    }
}