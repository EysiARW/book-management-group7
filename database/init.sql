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
