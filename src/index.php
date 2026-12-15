<?php
/**
 * Home page: Book List with search and category filter.
 * Owner: Andrei Capoy (feature/list-search-books)
 *
 * Add, Edit and Delete redirect back here with ?status=added|updated|deleted,
 * and the shared header turns that into a success banner.
 */

declare(strict_types=1);

session_start();

$pageTitle = 'Books';
require __DIR__ . '/includes/header.php';
?>
<div class="page-header">
    <h1>Book Management Dashboard</h1>
    <a class="btn btn-primary" href="/books/add.php">Add Book</a>
</div>
<?php
define('BOOK_LIST_VIEW', true);
require __DIR__ . '/books/list.php';

require __DIR__ . '/includes/footer.php';
