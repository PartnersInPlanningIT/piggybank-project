# Piggy Bank Project

A financial-literacy learning website. Learners sign up, take short courses on money topics (needs vs. wants,
saving, smart spending, goal setting), complete quizzes and earn certificates. Administrators manage courses and
site content, reply to enquiries and feedback, message learners and view usage insights.

Built with PHP 8.3 / [CakePHP 5](https://book.cakephp.org/5/en/index.html) and MySQL/MariaDB.

## Features

**Public site**
- Home, About Us, Privacy Policy and Terms pages (text editable by admins)
- Course catalogue
- "Find a course" recommendation quiz
- Contact form (enquiries are emailed to the site admin)
- Accessibility widget (font size, contrast, keyboard navigation)

**Learners**
- Register, log in (with captcha), forgotten-password reset
- Dashboard with progress overview and "resume where you left off"
- Course lessons, end-of-course quizzes and results
- Downloadable PDF certificates on course completion
- Course feedback / reviews
- In-app notifications, with optional email alerts
- Account settings: profile, change password, delete account

**Administrators** (`/admin`)
- Course builder: courses, lessons, lesson content blocks, quizzes and questions, with preview
- Site content editor (page text, footer, email signature, certificate template)
- Enquiries inbox with replies and status tracking
- Learner list and learner feedback with private replies
- Send notifications to all learners, a course's learners or selected learners
- Insights dashboard (enrolments, completions, quiz analytics)

## Project structure

```
config/              App configuration
  app.php              Default settings (reads environment variables)
  app_local.example.php  Template for local settings -> copy to app_local.php
  routes.php           URL routes
  Migrations/          Database migrations
  Seeds/               Default users and site content
  schema/              Full SQL schema (piggy_bank_project.sql) and optional demo data (sample-data.sql)
src/
  Controller/          Public and learner pages
  Controller/Admin/    Admin area
  Model/               Database tables and entities
  Service/             Business logic (certificates, notifications, analytics, email, image storage)
  Command/             CLI commands (e.g. sending queued notification emails)
templates/           Page templates (HTML/PHP), emails and layouts
webroot/             Public files: CSS, JS, images, user uploads
plugins/cakephp-content-blocks/  Editable site content plugin
scripts/             Database setup helpers (used by `composer run-schema`)
tests/               PHPUnit tests
docs/                Data dictionary, migration notes, notification docs
Dockerfile, compose.yaml  Container setup
```

## Running it

### Option A: Docker (recommended)

Requires Docker with Compose.

1. Create the secrets file and fill in every value:

   ```sh
   cp .env.compose.example .env.compose
   ```

   Use long random alphanumeric values for the passwords and salt, e.g. `openssl rand -hex 32`.
   `APP_FULL_BASE_URL` must be the exact address people will use (e.g. `https://learn.example.org`):
   requests for any other hostname are rejected with "400 Bad Request".

2. Build and start the app and database:

   ```sh
   docker compose --env-file .env.compose up -d --build
   ```

3. First run only: set up the database.

   ```sh
   # Load the schema
   docker compose --env-file .env.compose exec -T db sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD"' < config/schema/piggy_bank_project.sql

   # Apply any newer migrations and load default site content and users
   docker compose --env-file .env.compose exec app php bin/cake.php migrations migrate
   docker compose --env-file .env.compose exec app php bin/cake.php seeds run ContentBlocksSeed
   docker compose --env-file .env.compose exec app php bin/cake.php seeds run DefaultUsersSeed

   # Optional: demo courses and data
   docker compose --env-file .env.compose exec -T db sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" piggy_bank_project' < config/schema/sample-data.sql
   ```

4. Open http://localhost:8081.

The app listens only on `127.0.0.1:8081`. To serve it publicly, put a reverse proxy (e.g. Caddy or nginx) with
HTTPS in front of it. The proxy must pass the original `Host` header through.

Uploaded files and the database are kept in the Docker volumes `app_uploads` and `mariadb_data`. Back these up.

### Option B: Local PHP (for development)

Requires PHP 8.2+ (extensions: intl, mbstring, pdo_mysql, gd, zip), [Composer](https://getcomposer.org/) and
MySQL or MariaDB.

```sh
composer install
cp config/app_local.example.php config/app_local.php
# Edit config/app_local.php: set the database username/password (database name: piggy_bank_project)
composer run-schema     # creates the database, loads demo data and default users
bin/cake server         # http://localhost:8765
```

`composer run-schema` is for a fresh database only. To update an existing database, run
`bin/cake migrations migrate` instead.

### Default accounts

The `DefaultUsersSeed` creates an admin and two learner accounts with known passwords (see
`config/Seeds/DefaultUsersSeed.php`). **Change these passwords, or delete the accounts, before going live.**

## Configuration

Settings come from environment variables (or `config/app_local.php`). The main ones:

| Variable | Purpose |
|---|---|
| `SECURITY_SALT` | Secret key for the app. Must be long, random and kept private. |
| `DATABASE_URL` | e.g. `mysql://user:pass@host/piggy_bank_project?encoding=utf8mb4` |
| `APP_FULL_BASE_URL` | Public URL of the site. Required when `DEBUG` is off: requests for other hostnames are rejected. Also used in email links. |
| `DEBUG` | `false` in production |
| `EMAIL_TRANSPORT_DEFAULT_URL` | SMTP server for outgoing email |
| `EMAIL_DEFAULT_FROM` | Sender address for emails |
| `ENQUIRY_MAIL_TO` | Where contact-form enquiries are sent |

If `EMAIL_DEFAULT_FROM` / `ENQUIRY_MAIL_TO` are not set, they fall back to the original developers' address
(`admin@u26s1151.iedev.org`), so always set them.

For a managed MySQL database that needs a CA certificate (e.g. Aiven), set `AIVEN_CA_CERT_B64` to the
base64-encoded certificate; the container writes it to `/tmp/aiven-ca.pem`. Then add
`&ssl_ca=/tmp/aiven-ca.pem` to `DATABASE_URL`.

### Notification emails

Queued notification emails are sent while people use the site. To also send them when the site is idle, run this
every minute (e.g. with cron):

```sh
php bin/cake.php send_notification_emails

# With Docker, from the project folder on the host:
docker compose --env-file .env.compose exec -T app php bin/cake.php send_notification_emails
```

See `docs/notifications.md` for details.

## Development

- Branches: work on feature branches → merge into `dev` → merge `dev` into `prod` to release. `prod` is what's deployed.
- Tests: `composer test` (uses `DATABASE_TEST_URL`, never point it at the real database)
- Code style: `composer cs-check` / `composer cs-fix`
- Database changes: add a migration in `config/Migrations/` and run `bin/cake migrations migrate`
