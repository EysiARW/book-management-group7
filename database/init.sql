-- Book Management System — database schema
-- Runs automatically on the first `docker compose up` (mounted into
-- /docker-entrypoint-initdb.d/). The MySQL image creates the database from
-- DB_NAME and runs this script inside it, so no CREATE DATABASE is needed.
-- After changing this file: docker compose down -v, then docker compose up -d --build

SET NAMES utf8mb4;

-- Categories: each book belongs to one category
CREATE TABLE IF NOT EXISTS categories (
    id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Books
-- year_published is SMALLINT UNSIGNED (not YEAR) so books older than 1901 fit
CREATE TABLE IF NOT EXISTS books (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title          VARCHAR(255) NOT NULL,
    author         VARCHAR(255) NOT NULL,
    isbn           VARCHAR(20)  NOT NULL,
    category_id    INT UNSIGNED NOT NULL,
    year_published SMALLINT UNSIGNED NULL,
    quantity       INT NOT NULL DEFAULT 0,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_books_isbn (isbn),
    CONSTRAINT fk_books_category FOREIGN KEY (category_id)
        REFERENCES categories (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data: 5 categories (ids 1-5 on a fresh database, in this order)
INSERT INTO categories (name) VALUES
    ('Fiction'),
    ('Computer Science'),
    ('History'),
    ('Science'),
    ('Biography');

-- Seed data: 8 sample books (Pride and Prejudice, 1813, shows why year is SMALLINT)
INSERT INTO books (title, author, isbn, category_id, year_published, quantity) VALUES
    ('To Kill a Mockingbird',                 'Harper Lee',                '9780061120084', 1, 1960, 5),
    ('Pride and Prejudice',                   'Jane Austen',               '9780141439518', 1, 1813, 3),
    ('Clean Code',                            'Robert C. Martin',          '9780132350884', 2, 2008, 4),
    ('The Pragmatic Programmer',              'Andrew Hunt, David Thomas', '9780201616224', 2, 1999, 2),
    ('Sapiens: A Brief History of Humankind', 'Yuval Noah Harari',         '9780062316097', 3, 2011, 6),
    ('A Brief History of Time',               'Stephen Hawking',           '9780553380163', 4, 1988, 3),
    ('Steve Jobs',                            'Walter Isaacson',           '9781451648539', 5, 2011, 2),
    ('The Diary of a Young Girl',             'Anne Frank',                '9780553296983', 5, 1947, 4);
