# Sport, Sciences et Nutrition

A full-stack web application about fitness, nutrition, and sport science. Users can browse training programs, read nutrition advice, discover recipes, and calculate their BMI. The site supports French and English and includes a user authentication system.

Built as part of the **Prog Web 2** course (grade: 15/20) — L3 Informatique, Université de Strasbourg.

## Features

- **User authentication** — registration and login with bcrypt (`password_hash`/`password_verify`), PHP sessions
- **Recipe system** — create, browse, and view recipes with image upload; data fetched via a custom REST API
- **REST JSON API** — `GET /api/recipes/detail.php` returns all recipes or a single recipe by `?id=`, with proper HTTP status codes
- **i18n (FR / EN)** — full interface translation via cookie-based language switching
- **BMI calculator** — server-side computation with translated labels
- **Training programs** — dedicated pages for strength, endurance, mass gain, and weight loss
- **Admin panel** — access restricted to logged-in users (session guard)

## Architecture

**OOP design:** `Database` is the base class (PDO connection). `Security` and `Recipe` both extend it — each manages its own table, created on first instantiation.

```
progweb2/
├── php/
│   ├── Database.php       # Base class — PDO SQLite connection
│   ├── Security.php       # Extends Database — bcrypt auth, user table
│   └── session.php        # Session management
├── api/recipes/
│   └── detail.php         # REST endpoint — JSON responses
├── assets/
│   ├── php/Recipe.php     # Extends Database — recipe CRUD + image upload
│   └── locales/           # fr.php / en.php translation arrays
└── [pages].php            # index, login, register, recette, programmes...
```

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8 (OOP + procedural) |
| Database | SQLite via PDO |
| Frontend | HTML5, CSS3, JavaScript (vanilla) |
| Auth | bcrypt, PHP sessions |
| i18n | Cookie-based, PHP locale arrays |

## How to Run

```bash
php -S localhost:8000
```

Open `http://localhost:8000`. The SQLite database is created automatically on first request.

> No external libraries or frameworks — all logic written from scratch.

## Author

Luka Davitadze — L3 Informatique, Université de Strasbourg
