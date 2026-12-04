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

### How the database gets set up

The Docker image prepares the database every time it starts (`scripts/PrepareDatabase.php`):

- **Empty database:** imports the schema, loads the course catalogue, applies migrations, loads the editable
  site content, and creates the first administrator from `INITIAL_ADMIN_EMAIL` / `INITIAL_ADMIN_PASSWORD`.
  The sample data's demo admin account, enrolment and reviews are not kept.
- **Existing database:** applies any pending migrations, then starts normally.

No manual database commands are needed, locally or in production.

### Option A: Docker (recommended for local use)

Requires Docker with Compose.

1. Create the settings file and fill in every value:

   ```sh
   cp .env.compose.example .env.compose
   ```

   Use long random alphanumeric values for the passwords and salt, e.g. `openssl rand -hex 32`.

2. Build and start:

   ```sh
   docker compose --env-file .env.compose up -d --build
   ```

3. Open http://localhost:8081 and sign in with the `INITIAL_ADMIN_EMAIL` / `INITIAL_ADMIN_PASSWORD` you set.

The database (including uploaded images, which are stored in it) is kept in the Docker volume `mariadb_data`.
`docker compose down -v` deletes it.

### Option B: Local PHP (for development)

Requires PHP 8.2+ (extensions: intl, mbstring, pdo_mysql, mysqli, gd, zip), [Composer](https://getcomposer.org/)
and MySQL or MariaDB.

```sh
composer install
cp config/app_local.example.php config/app_local.php
# Edit config/app_local.php: set the database username/password (database name: piggy_bank_project)
composer run-schema     # fresh database with demo data and the default test users
bin/cake server         # http://localhost:8765
```

`composer run-schema` is for a fresh local database only. It also creates test accounts with known
passwords (`config/Seeds/DefaultUsersSeed.php`, and `admin@gmail.com` from `sample-data.sql`), so never
point it at a live database. To update an existing database, run `bin/cake migrations migrate`.

## Deploying (Render Free + Aiven + Resend)

All three have free plans. Render runs the Docker image, Aiven provides MySQL, Resend sends email.
Uploads are stored in the database, so Render's temporary disk is fine.

Render Free limits to be aware of: the site sleeps after 15 minutes without visitors and the next visit
takes about a minute to wake it, and there is no scheduler, so queued notification emails are sent when
people use the site rather than every minute.

### 1. Database (Aiven)

1. At [aiven.io](https://aiven.io), create a **MySQL** service on the free plan.
2. From the service overview, note the **host**, **port**, **user** (`avnadmin`) and **password**, and download
   the **CA certificate** (`ca.pem`).

You don't need to create any tables; the app does that on its first start.

### 2. Email (Resend)

1. At [resend.com](https://resend.com), add your domain (e.g. `yourdomain.org`) and add the DNS records
   it shows to Cloudflare. Wait until Resend shows the domain as verified.
2. Create an API key with sending access.

### 3. Web service (Render)

1. **New → Web Service**, connect the GitHub repository, branch `prod`.
2. Language **Docker**, instance type **Free**. Leave **Health Check Path** empty.
3. Add these environment variables:

   | Key | Value |
   |---|---|
   | `DEBUG` | `false` |
   | `SECURITY_SALT` | output of `openssl rand -hex 32` |
   | `APP_FULL_BASE_URL` | `https://learn.yourdomain.org` (your final address) |
   | `DATABASE_URL` | `mysql://avnadmin:PASSWORD@HOST:PORT/piggy_bank_project?encoding=utf8mb4&ssl_ca=/tmp/aiven-ca.pem` |
   | `AIVEN_CA_CERT_B64` | output of `base64 -w0 ca.pem` |
   | `EMAIL_TRANSPORT_DEFAULT_URL` | `smtp://resend:RESEND_API_KEY@smtp.resend.com:2587?tls=true` |
   | `EMAIL_DEFAULT_FROM` | e.g. `noreply@yourdomain.org` (on the domain verified in Resend) |
   | `ENQUIRY_MAIL_TO` | inbox that should receive contact-form enquiries |
   | `INITIAL_ADMIN_EMAIL` | your admin login email |
   | `INITIAL_ADMIN_PASSWORD` | a strong password, at least 12 characters |

   Port `2587` is used because Render Free blocks the standard email ports.

4. Deploy. The first start sets up the database; the log shows lines starting with `[prepare-database]`.
5. After you've signed in once, you can delete `INITIAL_ADMIN_PASSWORD` from Render. It is only used when
   the database is first created.

### 4. Domain (Cloudflare)

1. In Render: **Settings → Custom Domains**, add `learn.yourdomain.org`.
2. In Cloudflare DNS: add a `CNAME` record `learn` → `your-service.onrender.com`, **DNS only** (grey cloud).
3. Wait for Render to show the certificate as issued, then open `https://learn.yourdomain.org`.

The `onrender.com` address returns "400 Bad Request" once `APP_FULL_BASE_URL` is your domain. That is expected.

### Updating

Merge changes into `prod`. Render rebuilds and deploys automatically, and the new container applies any
database migrations when it starts. Back up the database first (Aiven: **Backups** tab) for larger changes.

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
| `INITIAL_ADMIN_EMAIL`, `INITIAL_ADMIN_PASSWORD` | First admin account, created only when the database is first set up |

If `EMAIL_DEFAULT_FROM` / `ENQUIRY_MAIL_TO` are not set, they fall back to the original developers' address
(`admin@u26s1151.iedev.org`), so always set them.

For a managed MySQL database that needs a CA certificate (e.g. Aiven), set `AIVEN_CA_CERT_B64` to the
base64-encoded certificate; the container writes it to `/tmp/aiven-ca.pem`. Then add
`&ssl_ca=/tmp/aiven-ca.pem` to `DATABASE_URL`.

### Notification emails

Queued notification emails are sent while people use the site. Where a scheduler is available (not on Render
Free), also run this every minute to send them when the site is idle:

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
