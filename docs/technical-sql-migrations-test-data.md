# SQL Migrations and Test Data

The database handover includes the current MySQL schema, versioned CakePHP migrations, optional demonstration data, and automated test data. These files serve different purposes and must be applied in the correct context. The canonical schema contains 30 physical tables, two reporting views, stable catalogue reference data, and a migration ledger recording the 20 application migrations included through `20260928030000_AddCertificateTemplateContentBlock.php`.

## Delivered files and purpose

| Category | Files | Purpose |
|---|---|---|
| Fresh installation | `config/schema/piggy_bank_project.sql` | Creates the current `piggy_bank_project` database schema and its migration ledger. |
| Fresh local demonstration | `scripts/RunSchema.php`, `config/schema/sample-data.sql`, `config/schema/course-catalogue-update.sql`, `config/Seeds/DefaultUsersSeed.php`, `config/Seeds/ContentBlocksSeed.php` | Adds example accounts, courses, lessons, quizzes, progress, recommendation content, and editable site content after a fresh schema import. |
| Existing database upgrade | `config/Migrations/*.php` (20 files) and `plugins/cakephp-content-blocks/config/Migrations/20230402063959_ContentBlocksMigration.php` | Applies versioned schema and content changes without re-importing a fresh-install dump. |
| Automated tests | `tests/bootstrap.php`, `tests/Fixture/*.php` (24 files), selected `tests/TestCase` files, and `phpunit.xml.dist` | Builds an isolated test schema and inserts test-specific records for reproducible assertions. |

The accompanying delivery ZIP contains the listed source files under their repository-relative paths. It also contains a manifest with SHA-256 hashes so the delivered files can be compared with the source checkout. The database connection file `config/app_local.php` is deliberately excluded because it contains environment-specific settings.

## First-time database installation

For a new database, configure the application's default connection to use `piggy_bank_project`, then import `config/schema/piggy_bank_project.sql`. The SQL file creates the current structure and records the application and ContentBlocks plugin migrations that are already represented in the dump. It also inserts stable categories, audiences, and content-block defaults. It does not provide the full demonstration course catalogue or learning history.

The project provides `composer run-schema` for a fresh **local demonstration installation**. This command invokes `scripts/RunSchema.php`, which imports the canonical schema, runs any newer application migrations, imports `sample-data.sql`, applies `course-catalogue-update.sql`, and executes the two application seed classes in that order. The script checks that the configured database name is `piggy_bank_project` and stops if any step fails. This is a fresh-install workflow, not an upgrade command for an existing database.

```text
composer run-schema
```

## Upgrading an existing database

For a database that already contains user or learning records, take a database backup and run the versioned CakePHP migrations. Do not re-import `piggy_bank_project.sql` or the demonstration SQL files into that database. CakePHP uses the migration ledger to identify changes that have not yet been applied.

```text
php bin/cake.php migrations migrate
```

The 20 application migrations cover user accounts and password reset fields; the course catalogue, enrolments, lesson progress, quizzes and quiz analytics; enquiry handling and legacy enquiry migration; editable email content; certificates and learner dashboard support; user profiles and account deletion; course reviews; notifications; lesson resume tracking; and certificate-template content. The ContentBlocks plugin has a separate migration, included in the delivery. The canonical fresh-install SQL already records that plugin migration as applied.

## Demonstration data

`sample-data.sql` inserts example catalogue and learning records, including tags, course-tag links, courses, lessons, lesson blocks, enrolments, lesson progress, course reviews, quizzes, questions, and answer options. `course-catalogue-update.sql` adds the later catalogue extension and recommendation-question mapping. Some catalogue inserts are guarded against duplicate rows, but the recommendation rows at the end of `course-catalogue-update.sql` are plain inserts; therefore, the file must not be treated as a replayable migration. The documented fresh-demo sequence is the one implemented by `RunSchema.php`.

`DefaultUsersSeed.php` creates demonstration user accounts with hashed, predetermined passwords. Those accounts and the account in `sample-data.sql` are suitable only for an isolated demonstration database; they should not be imported into a live production database without replacing their credentials. `ContentBlocksSeed.php` adds missing editable site content, including footer and certificate-related settings, and skips existing slugs so customised content is retained.

## Automated test data

Automated tests use the separate `test` database connection. `tests/bootstrap.php` applies the application migrations and the ContentBlocks plugin migration to build the test schema, then runs `ContentBlocksSeed` against the test connection. The file `tests/schema.sql` is only a placeholder and is not the active test-schema source. The 24 fixture classes identify tables used by tests; most deliberately contain no hard-coded rows. Individual tests create the data needed for each scenario, which keeps tests independent and allows the same fixtures to support several outcomes.

The following existing tests provide reproducible evidence for the principal learner states:

| Scenario | Source and test | Expected result |
|---|---|---|
| A learner enrols in one course | `DashboardControllerTest::testEnrollingAddsOnlySelectedCourseToCurrentLearnerDashboard` | The selected course appears once on that learner's dashboard with `not_started` status and 0% progress; other courses remain absent. |
| Partial and completed courses | `DashboardControllerTest::testDashboardShowsOnlyEnrolledPublishedCoursesAndScopedProgress` | The learner sees three active enrolled courses, two completed courses, and 67% overall completion. The partially completed course has one of two lessons complete. |
| Passed final quiz and certificate | `CertificateTestDataTrait` and `CertificatesControllerTest::testCompletionAndCertificateUseStoredCourseAndCompletionDate` | A completed enrolment with a submitted 100% quiz attempt can produce a certificate using stored course and completion data. |
| Failed or otherwise ineligible quiz | `CertificatesControllerTest::testIneligibleLearnerCannotForgeCertificate` | A failed attempt, an unfinished lesson, an unsubmitted quiz, or an incomplete enrolment prevents certificate generation. |

These scenarios are executed through PHPUnit, not by importing `sample-data.sql` into the test database. On 6 October 2026, the two selected dashboard tests passed with 34 assertions, and the certificate success and ineligibility tests passed with 55 assertions on the local test database.

```text
php vendor/phpunit/phpunit/phpunit --filter "testDashboardShowsOnlyEnrolledPublishedCoursesAndScopedProgress|testEnrollingAddsOnlySelectedCourseToCurrentLearnerDashboard" tests/TestCase/Controller/DashboardControllerTest.php
php vendor/phpunit/phpunit/phpunit --filter "testCompletionAndCertificateUseStoredCourseAndCompletionDate|testIneligibleLearnerCannotForgeCertificate" tests/TestCase/Controller/CertificatesControllerTest.php
```
