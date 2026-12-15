<?php
/**
 * Add Book page — GET shows the form, POST saves the new book.
 * Owner: Kim Jasper (feature/add-book, Issue #6)
 * After saving: redirect to /index.php?status=added
 */

declare(strict_types=1);

require_once __DIR__ . '/../classes/BookCreator.php';

$creator    = new BookCreator();
$categories = $creator->getCategories();

// Form values (kept after a failed save so the user doesn't retype everything)
$old = [
    'title'          => '',
    'author'         => '',
    'isbn'           => '',
    'category_id'    => '',
    'year_published' => '',
    'quantity'       => '1',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($old) as $field) {
        $old[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    try {
        $creator->create([
            'title'          => $old['title'],
            'author'         => $old['author'],
            'isbn'           => $old['isbn'],
            'category_id'    => (int) $old['category_id'],
            'year_published' => $old['year_published'] === '' ? null : (int) $old['year_published'],
            'quantity'       => (int) $old['quantity'],
        ]);

        header('Location: /index.php?status=added');
        exit;
    } catch (PDOException $e) {
        error_log('Add book failed: ' . $e->getMessage());
        $errorMessage = 'The book could not be saved. Please check the form and try again.';
    }
}

$pageTitle = 'Add Book';
require __DIR__ . '/../includes/header.php';

/** Escape text before printing it into HTML (stops XSS). */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<div class="page-header">
    <h1>Add Book</h1>
    <a class="btn btn-secondary" href="/index.php">Back to list</a>
</div>

<form method="post" action="/books/add.php" class="form-card">
    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" maxlength="255" required value="<?= e($old['title']) ?>">
    </div>

    <div class="form-group">
        <label for="author">Author</label>
        <input type="text" id="author" name="author" maxlength="255" required value="<?= e($old['author']) ?>">
    </div>

    <div class="form-group">
        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn" maxlength="20" required value="<?= e($old['isbn']) ?>">
    </div>

    <div class="form-group">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">-- Choose a category --</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>"
                    <?= (string) $category['id'] === $old['category_id'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="year_published">Year Published</label>
        <input type="number" id="year_published" name="year_published" min="1" max="<?= date('Y') ?>" value="<?= e($old['year_published']) ?>">
    </div>

    <div class="form-group">
        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" name="quantity" min="0" required value="<?= e($old['quantity']) ?>">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save Book</button>
        <a class="btn btn-secondary" href="/index.php">Cancel</a>
    </div>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
