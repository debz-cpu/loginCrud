# LoginCrud — Symfony Todo App

A Symfony 8 web application with user authentication, email verification, todo management, and an admin panel.

---

## Features

- User registration with email verification (SymfonyCasts VerifyEmail Bundle)
- Login / logout with CSRF-protected form
- Per-user Todo CRUD (create, read, edit, delete)
- Public home page with searchable todo list
- Role-based access control (`ROLE_USER`, `ROLE_ADMIN`)
- EasyAdmin panel for managing users and todos

---

## Requirements

- PHP >= 8.4
- MySQL (XAMPP recommended)
- Composer
- Symfony CLI (optional)

---

## Setup

### 1. Install dependencies

```bash
composer install
```

### 2. Configure environment

Copy `.env` and set your values in `.env.local`:

```bash
cp .env .env.local
```

Set your database URL:

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/loginCrud?serverVersion=8.0.32&charset=utf8mb4"
```

Set your mailer DSN (note: encode `@` as `%40` in the username):

```
MAILER_DSN=smtp://your%40gmail.com:app_password@smtp.gmail.com:587
```

> For Gmail, use an [App Password](https://myaccount.google.com/apppasswords), not your regular password.

### 3. Create the database and run migrations

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### 4. Start the server

```bash
php -S 127.0.0.1:8000 -t public
# or
symfony server:start
```

---

## Routes

| Route | Method | URL | Access |
|---|---|---|---|
| Home (public todo list) | GET | `/home` | Public |
| Register | GET/POST | `/register` | Public |
| Verify email | GET | `/verify/email` | Public |
| Login | GET/POST | `/login` | Public |
| Logout | ANY | `/logout` | Authenticated |
| My Todos | GET | `/todo` | `ROLE_USER` |
| New Todo | GET/POST | `/todo/new` | `ROLE_USER` |
| Edit Todo | GET/POST | `/todo/{id}/edit` | `ROLE_USER` |
| Admin Dashboard | ANY | `/admin` | `ROLE_ADMIN` |
| Admin — Users | GET | `/admin/user` | `ROLE_ADMIN` |
| Admin — Todos | GET | `/admin/todo` | `ROLE_ADMIN` |

---

## Creating an Admin User

Register a normal user, verify the email, then update the roles via the database or admin panel:

```sql
UPDATE `user` SET roles = '["ROLE_ADMIN"]' WHERE email = 'your@email.com';
```

---

## Tech Stack

- **Framework**: Symfony 8
- **Database**: Doctrine ORM + MySQL
- **Auth**: Symfony Security + LoginFormAuthenticator
- **Email**: Symfony Mailer (Gmail SMTP)
- **Email verification**: symfonycasts/verify-email-bundle
- **Admin panel**: EasyAdmin Bundle
- **Frontend**: Bootstrap 5 (CDN)
