/**
 * confirm-delete.js - "Are you sure?" pop-up before a book is deleted.
 * Owner: Liuri Lien Cosme (feature/delete-book, Issue #8)
 *
 * Works on any form with class "delete-form" (the Delete buttons on the book list).
 * The book's title comes from the form's data-title attribute.
 *   Cancel -> the form is stopped, nothing is sent, the book stays.
 *   OK     -> the form POSTs the id to /books/delete.php as normal.
 *
 * The footer loads this file on every page. Pages without a delete form are not affected.
 * delete.php still checks everything on the server; this only asks the user first.
 */
(function () {
    'use strict';

    // One listener on the page catches the submit of every delete form, even rows added later
    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.classList.contains('delete-form')) {
            return;
        }

        var title = (form.getAttribute('data-title') || '').trim();
        var question = title !== '' ? 'Delete "' + title + '"?' : 'Delete this book?';

        if (!window.confirm(question + '\n\nThis cannot be undone.')) {
            event.preventDefault();
        }
    });
})();
