# Book Management System — CCS112 Group 7

A small web app for a librarian or admin to keep a record of books: add, list, search, filter, edit and delete them, and manage book categories. It is built with PHP 8.2 (Apache) and MySQL 8.0, and runs with one Docker Compose command.

The project was built by six members in one shared repository, using feature branches, Pull Requests with code reviews, GitHub Issues and a Projects board. See [PLAN.md](PLAN.md) for the task distribution and team agreements.

## Features

| Feature | Where | Owner | Issue |
| :--- | :--- | :--- | :--- |
| List books (with category names) | `/index.php` | Capoy, Andrei | [#5](https://github.com/EysiARW/book-management-group7/issues/5) |
| Search by title or author, filter by category | `/index.php?q=...&category_id=...` | Capoy, Andrei | [#5](https://github.com/EysiARW/book-management-group7/issues/5) |
| Add book (duplicate ISBN check) | `/books/add.php` | Cruz, Kim Jasper | [#6](https://github.com/EysiARW/book-management-group7/issues/6) |
| Edit book (pre-filled form) | `/books/edit.php?id=...` | Caporal, James Marion | [#7](https://github.com/EysiARW/book-management-group7/issues/7) |
| Delete book (confirmation pop-up, POST only) | `/books/delete.php` | Cosme, Liuri Lien | [#8](https://github.com/EysiARW/book-management-group7/issues/8) |
| Categories (add and list, no duplicates) | `/categories/index.php` | Cosino, Mikaela | [#4](https://github.com/EysiARW/book-management-group7/issues/4) |
| Shared header, footer and styles | `src/includes/`, `src/assets/css/` | Altano, Kian | [#3](https://github.com/EysiARW/book-management-group7/issues/3) |
| Client-side form validation | `src/assets/js/validation.js` | Altano, Kian | [#9](https://github.com/EysiARW/book-management-group7/issues/9) |
| Database schema and seed data | `database/init.sql`, `src/config/db.php` | Cruz, Kim Jasper | [#2](https://github.com/EysiARW/book-management-group7/issues/2) |
| Docker setup | `Dockerfile`, `docker-compose.yml`, `.env.example` | Cosino, Mikaela | [#1](https://github.com/EysiARW/book-management-group7/issues/1) |

**Security rules the whole team followed**

- Every SQL query uses PDO prepared statements (`prepare` + `execute`), so user input never becomes part of the SQL text.
- Every value from the database is printed with `htmlspecialchars()`, so a title like `<b>Tag</b>` shows as text instead of running as HTML.
- Delete only works through a POST form that carries a session token; opening `/books/delete.php` as a link deletes nothing.
- `.env` is in `.gitignore`; only `.env.example` (safe development defaults) is committed.

## Screenshots

| Book list | Search and filter |
| :---: | :---: |
| ![Book list](docs/screenshots/book-list.png) | ![Search by title or author and filter by category](docs/screenshots/book-list-search-filter.png) |
| **Add Book** | **Edit Book** |
| ![Add Book form](docs/screenshots/add-book.png) | ![Edit Book form, pre-filled](docs/screenshots/edit-book.png) |
| **Delete confirmation** | **Categories** |
| ![Confirmation pop-up before deleting a book](docs/screenshots/delete-confirm.png) | ![Categories page with the add form and list](docs/screenshots/categories.png) |

## Tech Stack

- PHP 8.2 with Apache (`php:8.2-apache` + `pdo`, `pdo_mysql`, `mysqli`)
- MySQL 8.0 (tables and sample data load automatically on first start)
- phpMyAdmin (database admin page)
- Docker + Docker Compose
- Plain HTML, CSS and JavaScript (no frameworks)

## Setup Steps

You only need **Git** and **Docker Desktop** (with Docker Compose). PHP and MySQL run inside Docker, so they don't need to be installed.

```bash
git clone https://github.com/EysiARW/book-management-group7.git
cd book-management-group7
cp .env.example .env
docker compose up -d --build
```

On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

The first start takes a minute while MySQL creates the tables. Then open:

| Page | Address | Login |
| :--- | :--- | :--- |
| Web app | http://localhost:8080 | none |
| phpMyAdmin | http://localhost:8081 | `DB_USER` / `DB_PASSWORD` from your `.env` |

Useful commands:

```bash
docker compose ps                    # see if web, db and phpmyadmin are running
docker compose logs web              # PHP / Apache errors
docker compose down                  # stop (keeps the data)
docker compose down -v               # stop and wipe the database
docker compose up -d --build         # start again (a wiped database is re-created from init.sql)
```

**Troubleshooting**

- **Port already in use:** another program is using 8080 or 8081. Set `APP_PORT` or `PMA_PORT` in `.env` (for example `PMA_PORT=8082`), then run `docker compose up -d` again.
- **Changed `database/init.sql` but nothing changed:** the script only runs on an empty database. Run `docker compose down -v`, then `docker compose up -d --build`.
- **"Database connection failed":** wait until `docker compose ps` shows the `db` service as `healthy`, then refresh. Inside Docker the database host is `db` (the service name), not `localhost`.

## Project Structure

```text
book-management-group7/
├── docker-compose.yml          # web (PHP + Apache), db (MySQL 8.0), phpmyadmin
├── Dockerfile                  # php:8.2-apache + pdo, pdo_mysql, mysqli
├── .env.example                # copy to .env (never commit .env)
├── PLAN.md                     # task distribution plan and team agreements
├── README.md
├── database/
│   └── init.sql                # categories + books tables and sample data
├── docs/screenshots/           # README and Pull Request screenshots
└── src/                        # web root (mounted into the web container)
    ├── index.php               # home page: book list with search and filter
    ├── config/db.php           # Database class: PDO connection to host 'db'
    ├── classes/
    │   ├── BookFinder.php      # list, search and filter books
    │   ├── BookCreator.php     # validate and insert a book
    │   ├── BookUpdater.php     # find a book by ID, validate and update it
    │   ├── BookDeleter.php     # delete a book by ID
    │   └── CategoryManager.php # list, validate and add categories
    ├── books/
    │   ├── list.php            # books table + search/filter bar (included by index.php)
    │   ├── add.php             # Add Book form
    │   ├── edit.php            # Edit Book form
    │   └── delete.php          # POST-only delete handler
    ├── categories/index.php    # list and add categories
    ├── includes/
    │   ├── header.php          # navbar + success/error banners
    │   └── footer.php          # footer + script tags
    └── assets/
        ├── css/style.css
        └── js/
            ├── validation.js       # form checks before submit
            └── confirm-delete.js   # "Delete this book?" pop-up
```

## Team Members & Roles (CCS112 Group 7)

| Member | GitHub | Role | Owns | Issues |
| :--- | :--- | :--- | :--- | :--- |
| Capoy, Andrei | [@EysiARW](https://github.com/EysiARW) | Project Lead / Repo Maintainer | Repo setup, `PLAN.md`, branch protection, Projects board, Book List + Search/Filter, merge conflict (side A) | #5 |
| Cosino, Mikaela | [@itskaiworks](https://github.com/itskaiworks) | DevOps / Docker Engineer | `Dockerfile`, `docker-compose.yml`, `.env.example`, Categories | #1, #4 |
| Cruz, Kim Jasper | [@kimjaspercruz107-bit](https://github.com/kimjaspercruz107-bit) | Database Engineer | `init.sql`, seed data, `config/db.php`, Add Book | #2, #6 |
| Caporal, James Marion | [@Debug401](https://github.com/Debug401) | Backend Developer | Edit Book | #7 |
| Altano, Kian | [@kianzast123-create](https://github.com/kianzast123-create) | Frontend / UI Developer | Header/footer, CSS, JS validation, merge conflict resolution | #3, #9 |
| Cosme, Liuri Lien | [@liuriliencosme-hue](https://github.com/liuriliencosme-hue) | QA / Documentation | Delete Book, clean-room QA test, `README.md`, Merge Conflict Log | #8, #10 |

**How we worked:** every change went through its own branch (`feature/...`, `fix/...`, `docs/...`) and a Pull Request with `Closes #<issue>`. `main` is protected: a PR needs at least one approval, and nobody pushes to `main` directly. Reviews followed a ring: Andrei reviews Liuri, Liuri reviews Kian, Kian reviews James, James reviews Kim, Kim reviews Mikaela, and Mikaela reviews Andrei.

## Merge Conflict Log

This was the planned conflict from [PLAN.md](PLAN.md). Andrei and Kian each changed the same line, the page title on line 18 of `src/index.php`, on separate branches.

| Step | What happened |
| :--- | :--- |
| 1. Same starting point | Both branches started from `main`, where the title was `<h1>Book Management System</h1>`. |
| 2. Two edits | Andrei ([PR #22](https://github.com/EysiARW/book-management-group7/pull/22), `feature/title-update-a`) changed it to `Library Book Catalog`. Kian ([PR #26](https://github.com/EysiARW/book-management-group7/pull/26), `feature/title-update-b`) changed it to `Book Management Dashboard`. |
| 3. First merge | Mikaela approved PR #22 and it was merged first. PR #26 then showed a conflict on that line. |
| 4. Resolution | Kian pulled `main` into his branch, kept `Library Book Catalog` (the title already on `main`), removed the conflict markers and pushed the fix as commit `7d1ee4e`. GitHub then showed PR #26 with no conflicts. |

Commands used to resolve it:

```bash
git checkout feature/title-update-b
git pull origin main
# CONFLICT (content): Merge conflict in src/index.php
# open src/index.php, keep <h1>Library Book Catalog</h1>, delete the marker lines
git add src/index.php
git commit -m "Resolve merge conflict in src/index.php"
git push
```

What Git wrote into `src/index.php` during the conflict:

```text
<<<<<<< HEAD
    <h1>Book Management Dashboard</h1>
=======
    <h1>Library Book Catalog</h1>
>>>>>>> f7e597e9b8f73d3e16bd15c881852e2c5462b688
```

**Before:** the conflict in VS Code (Kian's change on top, `main` below)

![Merge conflict in src/index.php with both titles and the conflict markers](docs/screenshots/conflict-before.png)

**After:** resolved, one title left and no markers

![src/index.php after the fix, keeping Library Book Catalog](docs/screenshots/conflict-after.png)

**Takeaway:** a conflict only blocks the PR that merges second. Pulling `main` into that branch and fixing it there keeps `main` working the whole time.

## QA Test Results

Clean-room test by Cosme, Liuri Lien on 2026-12-15 (Issue #10). The database was wiped first, so this is what a teammate sees on a fresh computer:

```bash
git checkout main && git pull origin main
docker compose down -v
docker compose up -d --build
git log --all --full-history -- .env
```

| # | Check | What was done | Result |
| :--- | :--- | :--- | :--- |
| 1 | Startup | `docker compose up -d --build` on an empty database, no manual steps | Pass: 8 sample books and 5 categories load; app and phpMyAdmin both open |
| 2 | Categories | Add "Poetry", then add "poetry" again | Pass: first one is added; the duplicate shows "A category with this name already exists." |
| 3 | Add Book | Add *The Hobbit* with ISBN `978-0-547-92822-7`, then add another book with the same ISBN | Pass: the book appears in the list; the duplicate shows "A book with this ISBN already exists." |
| 4 | Search / Filter | Search "hobbit" (title) and "harari" (author), filter by Biography, search "zzz" | Pass: 1, 1 and 2 results; no match shows "No books match your search." |
| 5 | Edit Book | Change the title and quantity, save, then refresh the page | Pass: the changes are saved in MySQL and stay after refresh |
| 6 | Delete & safety | Delete → Cancel, then Delete → OK; add a book titled `<b>Tag</b>`; open `/books/delete.php` as a link | Pass: Cancel keeps the book, OK deletes it; the title shows as plain text; the link returns 405 and deletes nothing |
| 7 | No secrets | `git log --all --full-history -- .env` | Pass: prints nothing (`.env` was never committed) |
| 8 | Edit with a bad ID | Open `/books/edit.php?id=abc` and `/books/edit.php?id=99999` | Bug found: both go back to the book list with no error message. Reported as [Issue #25](https://github.com/EysiARW/book-management-group7/issues/25) |
