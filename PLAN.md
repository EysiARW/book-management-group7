# Project Plan: Book Management System

- **Group Name:** CCS112 Group 7
- **Repository:** `EysiARW/book-management-group7`
- **Instructor Collaborator:** `@seph123074`
- **Target Completion Date:** 2026-12-15 (Same-Day Sprint)
- **Tech Stack:** PHP 8.x (Apache), MySQL 8.x, Docker + Docker Compose (+ phpMyAdmin)

## Task Distribution Plan

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
| :--- | :--- | :--- | :--- | :--- |
| Capoy, Andrei (`@EysiARW`) | Project Lead / Repo Maintainer | Repo setup, `PLAN.md`, branch protection, Projects board, List Books & Search/Filter | `feature/list-search-books`, `feature/title-update-a` | 2026-12-15 |
| Cosino, Mikaela (`@itskaiworks`) | DevOps / Docker Engineer | `Dockerfile`, `docker-compose.yml`, `.env.example`, Categories (Add / List) | `feature/docker-setup`, `feature/categories` | 2026-12-15 |
| Cruz, Kim Jasper (`@kimjaspercruz107-bit`) | Database Engineer | `database/init.sql`, seed data, `src/config/db.php`, Add Book | `feature/database-setup`, `feature/add-book` | 2026-12-15 |
| Caporal, James Marion (`@Debug401`) | Backend Developer | Edit Book (fetch by ID, pre-filled form, prepared `UPDATE`, validation) | `feature/edit-book` | 2026-12-15 |
| Altano, Kian (`@kianzast123-create`) | Frontend / UI Developer | Shared layout (`header.php`/`footer.php`), CSS styling, client-side JS validation | `feature/ui-layout-css`, `feature/form-validation`, `feature/title-update-b` | 2026-12-15 |
| Cosme, Liuri Lien (`@liuriliencosme-hue`) | QA / Documentation | Delete Book w/ confirmation prompt, QA testing, `README.md` & Merge Conflict Log | `feature/delete-book`, `docs/readme-final` | 2026-12-15 |

## Team Agreements

- **Branch naming:** `feature/<short-name>`, `fix/<short-name>`, `docs/<short-name>` (example: `feature/add-book`)
- **Commit message format:** Short verb-first message (example: `Add search by author on book list`)
- **Minimum contributions:** Every member owns at least one merged code feature, commits at least **5 meaningful commits** under their GitHub email, opens at least **1 Pull Request** (`Closes #<issue-number>`), and reviews at least **1 teammate's PR**.
- **Review rule:** Every Pull Request requires at least **1 written review comment** and **1 approval** from another member before merging.
- **Branch protection:** No one pushes directly to `main`.
- **PR Review Ring:** `@EysiARW` reviews `@liuriliencosme-hue` → `@liuriliencosme-hue` reviews `@kianzast123-create` → `@kianzast123-create` reviews `@Debug401` → `@Debug401` reviews `@kimjaspercruz107-bit` → `@kimjaspercruz107-bit` reviews `@itskaiworks` → `@itskaiworks` reviews `@EysiARW`.
- **Database & Security rule:** All SQL queries must use PDO prepared statements; `.env` is strictly gitignored and never committed; DB host inside Docker is `db`.
- **Planned Merge Conflict:** Andrei Capoy (`@EysiARW`) and Kian Altano (`@kianzast123-create`) will create, resolve, and document a merge conflict in `src/index.php` under `README.md` → **Merge Conflict Log**.
