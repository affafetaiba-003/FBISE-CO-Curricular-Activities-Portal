# FBISE Sports Portal — Windows Setup Guide

Step-by-step setup for Windows. Follow it in order. Use **Command Prompt** (search "cmd" in the Start menu), not PowerShell.

---

## 1. Before You Start

You should already have installed the tools from the team's tool setup document. Check them in a **new** Command Prompt:

```
php -v
composer -V
node -v
npm -v
git --version
```

| Command | Must show |
|---|---|
| `php -v` | **PHP 8.4.x** (if it shows 8.5, run `herd use 8.4` and open a new Command Prompt) |
| `composer -V` | Composer version 2.x |
| `node -v` | v26.x |
| `git --version` | a version number |

MySQL **8.4** must be installed and running, and you must know your MySQL root password.

Your Git must be configured (one time only):

```
git config --global user.name "Your Name"
git config --global user.email "the-email-on-your-github-account"
git config --global init.defaultBranch main
git config --global core.autocrlf true
```

---

## 2. Clone the Project

Open Command Prompt in the folder where you keep projects, e.g.:

```
mkdir C:\Projects
cd C:\Projects
```

Then clone:

```
git clone https://github.com/affafetaiba-003/FBISE-CO-Cirricular-Activities-Portal.git
cd FBISE-CO-Cirricular-Activities-Portal
```

> The first time, Git opens a window asking you to sign in to GitHub. Sign in with the account that was invited to the repo.

Open the project in VS Code:

```
code .
```

---

## 3. Install the Project's Packages

Run one at a time and wait for each to finish:

```
composer install
```

```
npm install
```

---

## 4. Create Your Environment File

```
copy .env.example .env
php artisan key:generate
```

Open `.env` in VS Code and find the database section. Change only the password to **your own** MySQL root password:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fbise_portal
DB_USERNAME=root
DB_PASSWORD=your-mysql-password
```

Save the file. **Never commit `.env`.**

---

## 5. Create the Database

1. Open **MySQL Workbench** (or **MySQL 8.4 Command Line Client** from the Start menu) and log in as `root`.
2. Run:
   ```sql
   CREATE DATABASE fbise_portal;
   ```

Then create the tables. In the VS Code terminal (``Ctrl + ` ``):

```
php artisan migrate --seed
php artisan storage:link
```

You should see several lines ending in **DONE**, then a table of demo accounts. All demo accounts use the password **`Demo@12345`** (for example username `admin` or `institute1`). See README.md for the full list.

---

## 6. Run the Project

You need **two terminals** in VS Code. Click **+** in the terminal panel to open the second one.

**Terminal 1:**
```
npm run dev
```

**Terminal 2:**
```
php artisan serve
```

Open **http://127.0.0.1:8000** in your browser.

✅ You see the **FBISE Sports Management Portal** home page. Click **Institute Login** and sign in with a demo account.

Reply in the group: **"Setup working"**. Stop both terminals with `Ctrl + C`.

---

## 7. Start Working on Your Branch

**Wait until the team lead says the database schema has been merged.** Then:

```
git checkout develop
git pull origin develop
git checkout -b feature/your-feature-name
```

Branch names: `feature/<module>`, e.g. `feature/auth`, `feature/institutes`, `feature/invitations`, `feature/reply-forms`, `feature/gallery`.

### Daily routine

1. Get the latest changes before you start:
   ```
   git checkout develop
   git pull origin develop
   git checkout feature/your-feature-name
   git merge develop
   ```
2. Commit small changes often:
   ```
   git add .
   git commit -m "Describe what you changed"
   ```
3. Push your branch:
   ```
   git push -u origin feature/your-feature-name
   ```
4. Open a **Pull Request** on GitHub into `develop`, fill in the template, and ask a teammate to review.

After pulling changes that add packages or migrations:

```
composer install
npm install
php artisan migrate
```

---

## 8. Team Rules

1. **Never commit `.env`, `vendor/` or `node_modules/`.** Check `git status` before every commit.
2. **Naming:** Windows ignores capital letters, but our Linux server does not. A wrong capital letter works on your laptop and crashes after deployment.
   - Classes: `PascalCase` → `InvitationController.php`, `Institute.php`
   - Blade views and folders: lowercase with dashes → `team-nomination.blade.php`, `layouts\`
   - Never rename a file by only changing capitals in File Explorer. Use `git mv OldName.php NewName.php`.
3. **No hardcoded paths** like `C:\Users\...`. Use `storage_path()`, `public_path()`, `asset()` and the `Storage` facade.
4. **Database changes only through migrations.** Never edit tables by hand or share SQL dumps.
5. **Never edit an old migration once it is on `develop`.** Create a new migration instead.
6. **Every page extends the shared layout:**
   ```blade
   @extends('layouts.app')

   @section('content')
       <!-- your page content -->
   @endsection
   ```
7. **API routes go in `routes\api.php`**, web pages in `routes\web.php`.
8. **Never push directly to `main` or `develop`.** Always use a Pull Request.

---

## 9. Troubleshooting

| Problem | Fix |
|---|---|
| `'php'`, `'composer'`, `'node'` or `'herd'` is not recognized | Restart your computer, then try again in a new Command Prompt |
| `Your PHP version does not satisfy...` | Run `herd use 8.4`, open a new Command Prompt, run `composer install` again |
| `SQLSTATE[HY000] [1045] Access denied` | Wrong `DB_PASSWORD` in your `.env` |
| `SQLSTATE[HY000] [1049] Unknown database` | Create the `fbise_portal` database first (Section 5) |
| `SQLSTATE[HY000] [2002] No connection could be made` | MySQL isn't running. Press `Win + R`, type `services.msc`, find **MySQL84**, right-click → **Start** |
| `Cannot find module ... binding-win32-x64-msvc` (or any `rolldown` / `rollup` module) | Delete the `node_modules` folder, run `npm install` again. If it still fails, run `npm install <module-name-from-the-error> --no-save` |
| PowerShell says "running scripts is disabled" | Use **Command Prompt** instead |
| Page has no styling | `npm run dev` isn't running in the other terminal |
| `Vite manifest not found` | Run `npm install`, then `npm run dev` |
| `No application encryption key` | Run `php artisan key:generate` |
| Git shows every file as changed | Run `git config --global core.autocrlf true`, then `git checkout .` (only if you have no real changes) |

If something else goes wrong, send a screenshot of the full error in the group.