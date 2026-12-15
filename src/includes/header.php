<?php
/**
 * Shared header: <head>, top navbar and success/error banners.
 * Owner: Kian (feature/ui-layout-css)
 *
 * How other pages use it (put this at the very top of a page):
 *     $pageTitle = 'Books';                      // optional
 *     require __DIR__ . '/includes/header.php';  // from src/index.php
 *     require __DIR__ . '/../includes/header.php'; // from src/books/*.php or src/categories/*.php
 *
 * Banners show up automatically from the redirect URLs, e.g. /index.php?status=added
 * Optional overrides a page can set BEFORE including this file:
 *     $successMessage = 'Custom success text';
 *     $errorMessage   = 'Custom error text';
 */
$pageTitle   = $pageTitle ?? 'Book Management System';
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$isCategories = strpos($requestPath, '/categories') === 0;
$isAddBook    = strpos($requestPath, '/books/add') === 0;
$isBooks      = !$isCategories && !$isAddBook; // home, list and edit pages

$statusMessages = $isCategories
    ? ['added' => 'Category added successfully.']
    : [
        'added'   => 'Book added successfully.',
        'updated' => 'Book updated successfully.',
        'deleted' => 'Book deleted successfully.',
    ];
$errorMessages = [
    'notfound' => 'That book could not be found.',
    'invalid'  => 'Something was wrong with that request.',
    'failed'   => 'Something went wrong. Please try again.',
];

$status   = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';
$errorKey = isset($_GET['error']) && is_string($_GET['error']) ? $_GET['error'] : '';

$bannerSuccess = $successMessage ?? ($statusMessages[$status] ?? null);
$bannerError   = $errorMessage ?? ($errorMessages[$errorKey] ?? null);

$active = static function (bool $on): string {
    return $on ? ' class="active" aria-current="page"' : '';
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Book Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="navbar">
    <div class="navbar-inner">
        <a class="brand" href="/index.php">Book Management</a>
        <nav class="nav-links" aria-label="Main navigation">
            <a href="/index.php"<?= $active($isBooks) ?>>Books</a>
            <a href="/books/add.php"<?= $active($isAddBook) ?>>Add Book</a>
            <a href="/categories/index.php"<?= $active($isCategories) ?>>Categories</a>
        </nav>
    </div>
</header>

<main class="container">
<?php if ($bannerSuccess): ?>
    <div class="alert alert-success" role="status"><?= htmlspecialchars($bannerSuccess, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if ($bannerError): ?>
    <div class="alert alert-error" role="alert"><?= htmlspecialchars($bannerError, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
