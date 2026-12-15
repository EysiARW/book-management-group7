<?php
/**
 * Delete Book handler — POST only, it has no page of its own.
 * Owner: Liuri Lien Cosme (feature/delete-book, Issue #8)
 *
 * The Delete button on the book list (src/books/list.php) posts here with:
 *   id          the book's id
 *   csrf_token  the session token, so another website can't trigger a delete
 *
 * Every result goes back to the book list, where the shared header shows a banner:
 *   /index.php?status=deleted   the book was removed
 *   /index.php?error=invalid    bad or missing id, or a wrong token
 *   /index.php?error=notfound   no book has that id (e.g. already deleted)
 *   /index.php?error=failed     the database query failed
 */

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../classes/BookDeleter.php';

/** Send the browser back to the book list with a status or error key. */
function redirectToList(string $query): never
{
    // 303 makes the browser load the list with GET, so refreshing it can't resend the delete
    header('Location: /index.php?' . $query, true, 303);
    exit;
}

// Deleting changes data, so a link, a bookmark or a typed URL (GET) must never do it
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');

    $pageTitle    = 'Delete Book';
    $errorMessage = 'Books can only be deleted with the Delete button on the book list.';
    require __DIR__ . '/../includes/header.php';
    ?>
<p><a class="btn btn-secondary" href="/index.php">Back to Books</a></p>
<?php
    require __DIR__ . '/../includes/footer.php';
    exit;
}

// The form must carry the same token the book list stored in this visitor's session
$sessionToken   = $_SESSION['csrf_token'] ?? '';
$submittedToken = $_POST['csrf_token'] ?? '';
if (
    !is_string($sessionToken) || $sessionToken === ''
    || !is_string($submittedToken) || !hash_equals($sessionToken, $submittedToken)
) {
    redirectToList('error=invalid');
}

// Only a positive whole number is a valid book id
$rawId = $_POST['id'] ?? '';
if (!is_string($rawId) || !ctype_digit($rawId) || (int) $rawId <= 0) {
    redirectToList('error=invalid');
}

try {
    $deleted = (new BookDeleter())->deleteById((int) $rawId);
} catch (PDOException $e) {
    error_log('Delete book failed: ' . $e->getMessage());
    redirectToList('error=failed');
}

redirectToList($deleted ? 'status=deleted' : 'error=notfound');
