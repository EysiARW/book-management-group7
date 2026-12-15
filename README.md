# Book Management System — CCS112 Group 7

A Dockerized PHP 8.x + MySQL 8.x Book Management System built collaboratively with Git and GitHub (feature branches, Pull Requests, code reviews, Issues, and Projects board).

## Features

- Add, list, search/filter, edit, and delete books (with confirmation prompt)
- Manage book categories (add and list) stored in a dedicated `categories` table
- All database queries secured with PDO prepared statements
- One-command local environment via Docker Compose (`web`, `db`, and `phpmyadmin`)

## Setup Steps

```bash
git clone https://github.com/EysiARW/book-management-group7.git
cd book-management-group7
cp .env.example .env
docker compose up -d --build
```

- **Web App:** `http://localhost:8080`
- **phpMyAdmin:** `http://localhost:8081`

## Team Members & Roles (CCS112 Group 7)

| Member | GitHub | Role |
| :--- | :--- | :--- |
| Capoy, Andrei | `@EysiARW` | Project Lead / Repo Maintainer |
| Cosino, Mikaela | `@itskaiworks` | DevOps / Docker Engineer |
| Cruz, Kim Jasper | `@kimjaspercruz107-bit` | Database Engineer |
| Caporal, James Marion | `@Debug401` | Backend Developer |
| Altano, Kian | `@kianzast123-create` | Frontend / UI Developer |
| Cosme, Liuri Lien | `@liuriliencosme-hue` | QA / Documentation |

## Project Plan

See [PLAN.md](PLAN.md) for the full Task Distribution Plan and Team Agreements.
