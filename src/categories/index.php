<?php
/**
 * Categories page — lists all categories and provides a form to add a new category.
 * Owner: Mikaela Cosino (feature/categories)
 *
 * After adding a category: redirects to /categories/index.php?status=added
 * (PRG pattern — avoids duplicate form resubmission on refresh).
 */

declare(strict_types=1);

require_once __DIR__ . '/../classes/CategoryManager.php';

$manager = new CategoryManager();
$oldName = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldName = trim((string) ($_POST['name'] ?? ''));
    $result  = $manager->validate($_POST);
    $errors  = $result['errors'];

    if ($errors === []) {
        try {
            $manager->create($result['data']['name']);

            header('Location: /categories/index.php?status=added');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                // UNIQUE key (uq_categories_name) caught a concurrent duplicate insert
                $errors['name'] = 'A category with this name already exists.';
            } else {
                error_log('Add category failed: ' . $e->getMessage());
                $errorMessage = 'The category could not be saved. Please try again.';
            }
        }
    }

    if ($errors !== [] && !isset($errorMessage)) {
        $errorMessage = 'Please fix the highlighted field below.';
    }
}

$categories = $manager->getAll();

/** Escape text before rendering in HTML to prevent XSS. */
if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

$pageTitle     = 'Categories';
$headerPath    = __DIR__ . '/../includes/header.php';
$footerPath    = __DIR__ . '/../includes/footer.php';
$hasSharedLayout = is_file($headerPath) && is_file($footerPath);

if ($hasSharedLayout) {
    require $headerPath;
} else {
    $status        = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';
    $bannerSuccess = $status === 'added' ? 'Category added successfully.' : null;
    $bannerError   = $errorMessage ?? null;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Book Management System</title>
</head>
<body>
<main class="container">
<?php if ($bannerSuccess): ?>
    <div class="alert alert-success" role="status"><?= e($bannerSuccess) ?></div>
<?php endif; ?>
<?php if ($bannerError): ?>
    <div class="alert alert-error" role="alert"><?= e($bannerError) ?></div>
<?php endif; ?>
    <?php
}
?>
<div class="page-header">
    <h1>Categories</h1>
    <a class="btn btn-secondary" href="/index.php">Back to books</a>
</div>

<section style="margin-bottom: 24px;">
    <h2>Add Category</h2>
    <form method="post" action="/categories/index.php" class="form-card">
        <div class="form-group">
            <label for="name">Category Name</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                required
                placeholder="e.g. Fantasy, Philosophy, Technology"
                value="<?= e($oldName) ?>"<?= isset($errors['name']) ? ' class="invalid"' : '' ?>
            >
            <?php if (isset($errors['name'])): ?>
                <p class="field-error"><?= e($errors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Add Category</button>
        </div>
    </form>
</section>

<section>
    <h2>Existing Categories (<?= count($categories) ?>)</h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Books</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($categories === []): ?>
                    <tr>
                        <td colspan="3" class="empty-state">No categories found yet. Add one above to get started.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?= (int) $category['id'] ?></td>
                            <td><?= e((string) $category['name']) ?></td>
                            <td>
                                <span class="badge">
                                    <?= (int) $category['book_count'] ?>
                                    <?= (int) $category['book_count'] === 1 ? 'book' : 'books' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
if ($hasSharedLayout) {
    require $footerPath;
} else {
    ?>
</main>
</body>
</html>
    <?php
}
