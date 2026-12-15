# Project Plan: Book Management System

- **Group Name:** CCS112 Group 7
- **Repository:** `EysiARW/book-management-group7`
- **Instructor Collaborator:** `@seph123074`
- **Target Completion Date:** 2026-12-15 (Same-Day Sprint)
- **Tech Stack:** PHP 8.x (Apache), MySQL 8.x, Docker + Docker Compose (+ phpMyAdmin)
- **Issues:** https://github.com/EysiARW/book-management-group7/issues
- **Projects Board:** https://github.com/users/EysiARW/projects/1 (To Do → In Progress → In Review → Done)

## Task Distribution Plan

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
| :--- | :--- | :--- | :--- | :--- |
| Capoy, Andrei (`@EysiARW`) | Project Lead / Repo Maintainer | Created the initial project structure (folders `src/` (`assets/css`, `assets/js`, `books`, `categories`, `classes`, `config`, `includes`), `database/`, `docs/screenshots/`, plus `.gitignore` and starter `README.md`), repo setup, `PLAN.md`, branch protection, Projects board, merging PRs, List Books & Search/Filter (#5), planned merge conflict (side A) | `feature/list-search-books`, `feature/title-update-a`, `docs/update-plan`, `docs/plan-project-structure` | 2026-12-15 |
| Cosino, Mikaela (`@itskaiworks`) | DevOps / Docker Engineer | `Dockerfile`, `docker-compose.yml`, `.env.example` (#1), Categories (Add / List) (#4) | `feature/docker-setup`, `feature/categories` | 2026-12-15 |
| Cruz, Kim Jasper (`@kimjaspercruz107-bit`) | Database Engineer | `database/init.sql`, seed data, `src/config/db.php` (#2), Add Book (#6) | `feature/database-setup`, `feature/add-book` | 2026-12-15 |
| Caporal, James Marion (`@Debug401`) | Backend Developer | Edit Book (fetch by ID, pre-filled form, prepared `UPDATE`, validation) (#7) | `feature/edit-book` | 2026-12-15 |
| De Leon, Kian (`@kianzast123-create`) | Frontend / UI Developer | Shared layout (`header.php`/`footer.php`), CSS styling (#3), client-side JS validation (#9) | `feature/ui-layout-css`, `feature/form-validation`, `feature/title-update-b` | 2026-12-15 |
| Cosme, Liuri Lien (`@liuriliencosme-hue`) | QA / Documentation | Delete Book w/ confirmation prompt (#8), QA testing, `README.md` & Merge Conflict Log (#10) | `feature/delete-book`, `docs/readme-final` | 2026-12-15 |

## Team Agreements

- **Branch naming:** `feature/<short-name>`, `fix/<short-name>`, `docs/<short-name>` (example: `feature/add-book`)
- **Commit message format:** Short verb-first message (example: `Add search by author on book list`)
- **Minimum contributions:** Every member owns at least one merged code feature, commits at least **5 meaningful commits** under their GitHub email, opens at least **1 Pull Request** (`Closes #<issue-number>`), and reviews at least **1 teammate's PR**.
- **Review rule:** Every Pull Request requires at least **1 written review comment** and **1 approval** from another member before merging.
- **Branch protection:** No one pushes directly to `main`.
- **Communication:** Team group chat for task updates, PR review requests, and merge announcements; members post in the chat when their PR is opened, reviewed, or merged, and move their own Issue card on the Projects board.
- **PR Review Ring:** `@EysiARW` reviews `@liuriliencosme-hue` → `@liuriliencosme-hue` reviews `@kianzast123-create` → `@kianzast123-create` reviews `@Debug401` → `@Debug401` reviews `@kimjaspercruz107-bit` → `@kimjaspercruz107-bit` reviews `@itskaiworks` → `@itskaiworks` reviews `@EysiARW`.
- **Database & Security rule:** All SQL queries must use PDO prepared statements; `.env` is strictly gitignored and never committed; DB host inside Docker is `db`.
- **Planned Merge Conflict:** Andrei Capoy (`@EysiARW`) and Kian De Leon (`@kianzast123-create`) will create, resolve, and document a merge conflict in `src/index.php` under `README.md` → **Merge Conflict Log**.
