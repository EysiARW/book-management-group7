<?php
/**
 * Book List view: the books table shown on the home page.
 * Owner: Andrei Capoy (feature/list-search-books)
 *
 * Included by src/index.php. Opening /books/list.php directly
 * sends the visitor to /index.php instead.
 */

declare(strict_types=1);

if (!defined('BOOK_LIST_VIEW')) {
    header('Location: /index.php', true, 302);
    exit;
}

require_once __DIR__ . '/../classes/BookFinder.php';
require_once __DIR__ . '/../classes/CategoryManager.php';

$h = static fn(mixed $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

// ?q= search term (title or author); ignore anything that is not a plain string
$searchTerm = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
if (mb_strlen($searchTerm) > 100) {
    $searchTerm = mb_substr($searchTerm, 0, 100);
}

// ?category_id= filter; only a positive whole number counts, anything else means "All categories"
$rawCategory = $_GET['category_id'] ?? '';
$categoryId  = is_string($rawCategory) && ctype_digit($rawCategory) && (int) $rawCategory > 0
    ? (int) $rawCategory
    : null;

try {
    $categories = (new CategoryManager())->getAll();
    $books      = (new BookFinder())->search($searchTerm, $categoryId);
} catch (PDOException $e) {
    error_log('Book list failed: ' . $e->getMessage());
    $categories = [];
    $books      = [];
    echo '<div class="alert alert-error" role="alert">Books could not be loaded. Please try again.</div>';
}

$isFiltered = $searchTerm !== '' || $categoryId !== null;

// Delete is POST-only (books/delete.php); this token matches the one Edit Book stores in the session.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
?>
<form method="get" action="/index.php" class="search-bar" role="search">
    <input type="search" name="q" value="<?= $h($searchTerm) ?>"
           placeholder="Search by title or author" aria-label="Search by title or author" maxlength="100">
    <select name="category_id" aria-label="Filter by category">
        <option value="">All categories</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= (int) $category['id'] ?>"<?= $categoryId === (int) $category['id'] ? ' selected' : '' ?>>
                <?= $h($category['name']) ?> (<?= (int) $category['book_count'] ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">Search</button>
    <?php if ($isFiltered): ?>
        <a class="btn btn-secondary" href="/index.php">Clear</a>
    <?php endif; ?>
</form>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Author</th>
                <th scope="col">ISBN</th>
                <th scope="col">Category</th>
                <th scope="col">Year</th>
                <th scope="col">Qty</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($books === []): ?>
            <tr>
                <td colspan="7" class="empty-state">
                    <?php if ($isFiltered): ?>
                        No books match your search. <a href="/index.php">Show all books</a>
                    <?php else: ?>
                        No books yet. <a href="/books/add.php">Add the first book</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endif; ?>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= $h($book['title']) ?></td>
                <td><?= $h($book['author']) ?></td>
                <td><?= $h($book['isbn']) ?></td>
                <td><span class="badge"><?= $h($book['category_name']) ?></span></td>
                <td><?= $h($book['year_published'] ?? '—') ?></td>
                <td><?= $h($book['quantity']) ?></td>
                <td class="actions">
                    <a class="btn btn-secondary btn-sm" href="/books/edit.php?id=<?= (int) $book['id'] ?>">Edit</a>
                    <form method="post" action="/books/delete.php" class="delete-form"
                          data-title="<?= $h($book['title']) ?>">
                        <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
