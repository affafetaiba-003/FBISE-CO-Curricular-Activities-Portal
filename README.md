# FBISE Sports Portal

A web portal that moves FBISE's sports correspondence online. The FBISE Sports Directorate sends invitation letters for each game to institutes, institutes reply through online participation and team nomination forms, and FBISE reviews the replies, selects teams and issues selection letters.

Software Engineering course project, Department of Computer Science, Institute of Space Technology, Islamabad.
**Supervisor:** Dr Benish Amin

> **Windows users:** follow the detailed step-by-step guide in [README-WINDOWS.md](README-WINDOWS.md).

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.4, Laravel 13 |
| Database | MySQL 8.4 (accessed through Eloquent ORM) |
| Frontend | HTML5, CSS3, Bootstrap 5, Vanilla JavaScript, Blade templates |
| API | Laravel API routes (`routes/api.php`) with Sanctum |
| Build tool | Vite (via Node.js) to bundle CSS and JS |

---

## 1. Required Tools

Everyone must use the same main versions so code behaves the same on every machine.

| Tool | Version | Windows | Mac |
|---|---|---|---|
| PHP | **8.4** | Laravel Herd, then `herd use 8.4` | Laravel Herd, then `herd use 8.4` |
| Composer | 2.x | Included in Herd | Included in Herd |
| Node.js | 26.x | Included in Herd (or nodejs.org LTS) | Included in Herd |
| MySQL | **8.4** | MySQL 8.4 MSI installer | DBngin (MySQL 8.4.x) |
| Git | Any recent | git-scm.com | `xcode-select --install` |

Check your setup:

```bash
php -v          # must show PHP 8.4.x
composer -V
node -v
npm -v
git --version
```

---

## 2. Configure Git (one time only)

```bash
git config --global user.name "Your Name"
git config --global user.email "the-email-on-your-github-account"
git config --global init.defaultBranch main
```

Then set line endings for your system:

```bash
# Windows
git config --global core.autocrlf true

# Mac
git config --global core.autocrlf input
```

---

## 3. Set Up the Project

### Clone the repository

```bash
git clone https://github.com/affafetaiba-003/FBISE-CO-Cirricular-Activities-Portal.git
cd FBISE-CO-Cirricular-Activities-Portal
```

### Install dependencies

```bash
composer install
npm install
```

### Create your environment file

```bash
# Windows (Command Prompt)
copy .env.example .env

# Mac
cp .env.example .env
```

Then generate the app key:

```bash
php artisan key:generate
```

### Create the database

1. Open MySQL Workbench (Windows) or TablePlus (Mac) and connect as `root`.
2. Run:
   ```sql
   CREATE DATABASE fbise_portal;
   ```
3. Open `.env` and set **your own** MySQL password:
   ```
   DB_PASSWORD=your-mysql-password
   ```
   Leave it empty if your MySQL root user has no password (DBngin default on Mac).

### Create the tables

```bash
php artisan migrate
```

---

## 4. Run the Project

You need **two terminals** open in the project folder. In VS Code, open the terminal with ``Ctrl + ` `` and click **+** for the second one.

**Terminal 1** — builds CSS and JS and reloads the page when you save:
```bash
npm run dev
```

**Terminal 2** — starts the Laravel server:
```bash
php artisan serve
```

Open **http://127.0.0.1:8000**. If you see the blue navbar and the green "Bootstrap is loaded" button, your setup is complete. ✅

Stop either terminal with `Ctrl + C`.

---

## 5. Git Workflow

### Branches

| Branch | Purpose |
|---|---|
| `main` | Stable, demo-ready code only. **Never push directly.** |
| `develop` | Shared working branch. Everyone's work merges here. **Never push directly.** |
| `feature/<module>` | Your own work, e.g. `feature/auth`, `feature/institutes`, `feature/invitations`, `feature/reply-forms`, `feature/gallery` |

### Start a new feature

```bash
git checkout develop
git pull origin develop
git checkout -b feature/your-feature-name
```

### Daily routine

1. **Before you start working**, get the latest changes:
   ```bash
   git checkout develop
   git pull origin develop
   git checkout feature/your-feature-name
   git merge develop
   ```
2. **Commit small changes often**, with clear messages:
   ```bash
   git add .
   git commit -m "Add team nomination form validation"
   ```
3. **Push your branch:**
   ```bash
   git push -u origin feature/your-feature-name
   ```
4. **Open a Pull Request** on GitHub from your branch into `develop`. Fill in the PR template and ask a teammate to review it.

### When someone adds new migrations or packages

After pulling, run:

```bash
composer install
npm install
php artisan migrate
```

---

## 6. Team Rules

These rules keep Windows and Mac machines from clashing and keep the code deployable on a Linux server.

1. **Never commit `.env`, `vendor/` or `node_modules/`.** Check `git status` before every commit.
2. **File and folder naming:** Windows and Mac ignore capital letters, but the Linux server does not.
   - Classes (controllers, models): `PascalCase` → `InvitationController.php`, `Institute.php`
   - Blade views and folders: lowercase with dashes → `team-nomination.blade.php`, `layouts/`
   - Never rename a file by only changing capital letters. Use `git mv OldName.php NewName.php`.
3. **No hardcoded file paths** like `C:\Users\...` or `/Users/...`. Use Laravel helpers: `storage_path()`, `public_path()`, `asset()` and the `Storage` facade.
4. **Database changes only through migrations.** Never edit tables by hand or share SQL dumps. Use seeders for dummy data.
5. **Never edit an old migration once it is on `develop`.** Create a new migration instead, e.g. `php artisan make:migration add_phone_to_institutes_table`.
6. **Every page extends the shared layout** (`resources/views/layouts/app.blade.php`):
   ```blade
   @extends('layouts.app')

   @section('content')
       <!-- your page content -->
   @endsection
   ```
7. **API routes go in `routes/api.php`**, web pages in `routes/web.php`.
8. **Pull `develop` before opening a Pull Request** and fix any conflicts on your own branch.

---

## 7. Project Structure (key folders)

```
app/Http/Controllers/    → Controllers (backend logic)
app/Models/              → Eloquent models (database tables)
database/migrations/     → Table definitions
database/seeders/        → Dummy/sample data
resources/views/         → Blade pages (frontend)
resources/views/layouts/ → Shared layout
resources/css/app.css    → Custom styles
resources/js/app.js      → Vanilla JavaScript
routes/web.php           → Page routes
routes/api.php           → API endpoints
docs/                    → Feasibility report, SRS, diagrams
```

---

## 8. Troubleshooting

| Problem | Fix |
|---|---|
| `Your PHP version does not satisfy...` | Run `herd use 8.4`, open a new terminal, run `composer install` again |
| `SQLSTATE[HY000] [1045] Access denied` | Wrong `DB_PASSWORD` in your `.env` |
| `SQLSTATE[HY000] [1049] Unknown database` | Create the `fbise_portal` database first |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL isn't running. Start it (MySQL84 service on Windows, DBngin on Mac) |
| `Cannot find module ... rolldown-binding...` or `@rollup/rollup-...` | Delete the `node_modules` folder, run `npm install` again. If it still fails, run `npm install <module-name-from-the-error> --no-save` |
| Page has no styling | `npm run dev` isn't running in the other terminal |
| `Vite manifest not found` | Run `npm install`, then `npm run dev` |
| `No application encryption key` | Run `php artisan key:generate` |
| Changes don't show after pulling | Run `composer install`, `npm install`, `php artisan migrate` |

---

## Team

Aamina Khalid · Affaf e Taiba · Faaiz Ahmed · Hania Atiq · Hifsa Eman · Imtiaz Hussain · Menahil · Rameeha Zia · Zakaullah Khan · Zarshad Khan