/**
 * validation.js - client-side form checks (Owner: Kian, feature/form-validation)
 *
 * Works automatically on:
 *   - Add / Edit Book forms  (any form that has a field named "isbn")
 *   - Add Category form      (any form with a field named "name" and no "isbn")
 *
 * Field names it expects: title, author, isbn, category_id, year_published, quantity
 * The PHP side still validates too. This only gives faster feedback.
 */
(function () {
    'use strict';

    var CURRENT_YEAR = new Date().getFullYear();

    function field(form, name) {
        return form.elements[name] || null;
    }

    function clearError(input) {
        input.classList.remove('invalid');
        input.removeAttribute('aria-invalid');
        var next = input.nextElementSibling;
        if (next && next.classList.contains('field-error')) {
            next.remove();
        }
    }

    function showError(input, message) {
        clearError(input);
        input.classList.add('invalid');
        input.setAttribute('aria-invalid', 'true');
        var p = document.createElement('p');
        p.className = 'field-error';
        p.textContent = message;
        input.insertAdjacentElement('afterend', p);
    }

    function isValidIsbn(value) {
        var cleaned = value.replace(/[\s-]/g, '');
        return /^\d{9}[\dXx]$/.test(cleaned) || /^\d{13}$/.test(cleaned);
    }

    // Each checker returns an error message, or '' when the value is fine.
    var bookRules = {
        title: function (v) {
            if (v === '') return 'Title is required.';
            if (v.length > 255) return 'Title must be 255 characters or fewer.';
            return '';
        },
        author: function (v) {
            if (v === '') return 'Author is required.';
            if (v.length > 255) return 'Author must be 255 characters or fewer.';
            return '';
        },
        isbn: function (v) {
            if (v === '') return 'ISBN is required.';
            if (!isValidIsbn(v)) return 'ISBN must have 10 or 13 digits (hyphens are allowed).';
            return '';
        },
        category_id: function (v) {
            if (v === '') return 'Please select a category.';
            return '';
        },
        year_published: function (v) {
            if (v === '') return 'Year published is required.';
            if (!/^\d+$/.test(v)) return 'Year must be a whole number.';
            var year = parseInt(v, 10);
            if (year < 1 || year > CURRENT_YEAR) return 'Year must be between 1 and ' + CURRENT_YEAR + '.';
            return '';
        },
        quantity: function (v) {
            if (v === '') return 'Quantity is required.';
            if (!/^\d+$/.test(v)) return 'Quantity must be a whole number.';
            if (parseInt(v, 10) < 1) return 'Quantity must be at least 1.';
            return '';
        }
    };

    var categoryRules = {
        name: function (v) {
            if (v === '') return 'Category name is required.';
            if (v.length > 100) return 'Category name must be 100 characters or fewer.';
            return '';
        }
    };

    function attach(form, rules) {
        form.noValidate = true; // use our messages instead of the browser's pop-ups

        function check(name) {
            var input = field(form, name);
            if (!input || !rules[name]) return true;
            var message = rules[name](String(input.value).trim());
            if (message) {
                showError(input, message);
                return false;
            }
            clearError(input);
            return true;
        }

        Object.keys(rules).forEach(function (name) {
            var input = field(form, name);
            if (!input) return;
            input.addEventListener('input', function () { clearError(input); });
            input.addEventListener('change', function () { clearError(input); });
            input.addEventListener('blur', function () { check(name); });
        });

        form.addEventListener('submit', function (event) {
            var firstBad = null;
            Object.keys(rules).forEach(function (name) {
                if (!check(name) && !firstBad) firstBad = field(form, name);
            });
            if (firstBad) {
                event.preventDefault();
                firstBad.focus();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        Array.prototype.forEach.call(document.forms, function (form) {
            if (field(form, 'isbn')) {
                attach(form, bookRules);
            } else if (field(form, 'name')) {
                attach(form, categoryRules);
            }
        });
    });
})();
