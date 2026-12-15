<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/BookUpdater.php';

if (!isset($pdo) || !$pdo instanceof PDO) {
    if (isset($conn) && $conn instanceof PDO) {
        $pdo = $conn;
    } else {
        http_response_code(500);
        exit('Database connection is not available.');
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function invalidClass(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' class="invalid"' : '';
}

function fieldError(array $errors, string $field): string
{
    return isset($errors[$field]) ? '<p class="field-error">' . e($errors[$field]) . '</p>' : '';
}

$rawId = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['id'] ?? '')
    : ($_GET['id'] ?? '');

if (!is_string($rawId) || !ctype_digit($rawId) || (int) $rawId <= 0) {
    $_SESSION['flash_error'] = 'Invalid or missing book ID.';
    header('Location: /index.php?status=invalid_id');
    exit;
}

$bookId  = (int) $rawId;
$updater = new BookUpdater($pdo);

try {
    $book = $updater->findById($bookId);
    $categories = $updater->getCategories();
} catch (PDOException $e) {
    error_log('Load book for edit failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Failed to load book details.');
}

if ($book === null) {
    $_SESSION['flash_error'] = "Book #{$bookId} was not found.";
    header('Location: /index.php?status=not_found');
    exit;
}

$formValues = [
    'title'          => (string) ($book['title'] ?? ''),
    'author'         => (string) ($book['author'] ?? ''),
    'isbn'           => (string) ($book['isbn'] ?? ''),
    'category_id'    => (string) ($book['category_id'] ?? ''),
    'year_published' => $book['year_published'] !== null ? (string) $book['year_published'] : '',
    'quantity'       => (string) ($book['quantity'] ?? '0'),
];

$errors = [];
$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formValues = [
        'title'          => trim((string) ($_POST['title'] ?? '')),
        'author'         => trim((string) ($_POST['author'] ?? '')),
        'isbn'           => trim((string) ($_POST['isbn'] ?? '')),
        'category_id'    => trim((string) ($_POST['category_id'] ?? '')),
        'year_published' => trim((string) ($_POST['year_published'] ?? '')),
        'quantity'       => trim((string) ($_POST['quantity'] ?? '')),
    ];

    $submittedToken = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals($csrfToken, $submittedToken)) {
        $errorMessage = 'Invalid form token. Please refresh and try again.';
    } else {
        $result = $updater->validate($_POST, $bookId);
        $errors = $result['errors'];

        if ($errors === []) {
            try {
                $updater->update($bookId, $result['data']);
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                header('Location: /index.php?status=updated');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $errors['isbn'] = 'A book with this ISBN already exists.';
                    $errorMessage = 'Please fix the highlighted fields below.';
                } else {
                    error_log('Update book failed: ' . $e->getMessage());
                    $errorMessage = 'The book could not be updated. Please try again.';
                }
            }
        } else {
            $errorMessage = 'Please fix the highlighted fields below.';
        }
    }
}

$pageTitle  = 'Edit Book';
$headerPath = __DIR__ . '/../includes/header.php';
$footerPath = __DIR__ . '/../includes/footer.php';

if (file_exists($headerPath)) {
    require_once $headerPath;
} else {
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<main class="container">
<?php } ?>

<div class="page-header">
    <h1>Edit Book</h1>
    <a href="/index.php" class="btn btn-secondary">Back to Books</a>
</div>

<?php if ($errorMessage !== null): ?>
    <div class="alert alert-error" role="alert">
        <?= e($errorMessage) ?>
    </div>
<?php endif; ?>

<form method="post" action="/books/edit.php?id=<?= e($bookId) ?>" class="form-card" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
    <input type="hidden" name="id" value="<?= e($bookId) ?>">

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" maxlength="255" required value="<?= e($formValues['title']) ?>"<?= invalidClass($errors, 'title') ?>>
        <?= fieldError($errors, 'title') ?>
    </div>

    <div class="form-group">
        <label for="author">Author</label>
        <input type="text" id="author" name="author" maxlength="255" required value="<?= e($formValues['author']) ?>"<?= invalidClass($errors, 'author') ?>>
        <?= fieldError($errors, 'author') ?>
    </div>

    <div class="form-group">
        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn" maxlength="20" required placeholder="e.g. 978-0-13-235088-4" value="<?= e($formValues['isbn']) ?>"<?= invalidClass($errors, 'isbn') ?>>
        <?= fieldError($errors, 'isbn') ?>
    </div>

    <div class="form-group">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required<?= invalidClass($errors, 'category_id') ?>>
            <option value="">-- Choose a category --</option>
            <?php foreach ($categories as $category): ?>
                <?php $selected = ((string) $category['id'] === $formValues['category_id']) ? ' selected' : ''; ?>
                <option value="<?= (int) $category['id'] ?>"<?= $selected ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?= fieldError($errors, 'category_id') ?>
    </div>

    <div class="form-group">
        <label for="year_published">Year Published</label>
        <input type="number" id="year_published" name="year_published" min="1" max="65535" value="<?= e($formValues['year_published']) ?>"<?= invalidClass($errors, 'year_published') ?>>
        <?= fieldError($errors, 'year_published') ?>
    </div>

    <div class="form-group">
        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" name="quantity" min="0" required value="<?= e($formValues['quantity']) ?>"<?= invalidClass($errors, 'quantity') ?>>
        <?= fieldError($errors, 'quantity') ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update Book</button>
        <a href="/index.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?php
if (file_exists($footerPath)) {
    require_once $footerPath;
} else {
    ?>
</main>
</body>
</html>
<?php } ?>