<?php
declare(strict_types=1);

/**
 * Prepare the database when the container starts.
 *
 * Hosts such as Render Free have no shell or pre-deploy step, so the container does this itself:
 *
 * - Empty database: import the canonical schema, load the course catalogue from sample-data.sql
 *   (without its demo admin account, enrolment or reviews), apply migrations, load the editable
 *   site content and create the first administrator from INITIAL_ADMIN_EMAIL / INITIAL_ADMIN_PASSWORD.
 * - Existing database: apply pending migrations only.
 *
 * Usage: php scripts/PrepareDatabase.php
 */

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Datasource\ConnectionManager;
use Cake\Utility\Text;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';
require $root . '/config/bootstrap.php';

/** User id of the demo account in sample-data.sql; its records are removed after import. */
const DEMO_USER_ID = 'd252a1e9-f84d-4776-8a9c-feb565b2356e';

function say(string $message): void
{
    fwrite(STDOUT, '[prepare-database] ' . $message . PHP_EOL);
}

function fail(string $message): never
{
    fwrite(STDERR, '[prepare-database] ERROR: ' . $message . PHP_EOL);
    exit(1);
}

function cake(string $root, string $arguments): void
{
    $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($root . '/bin/cake.php') . ' ' . $arguments;
    passthru($command, $exitCode);
    if ($exitCode !== 0) {
        fail("Command failed ({$exitCode}): bin/cake.php {$arguments}");
    }
}

/** Run a multi-statement SQL script, surfacing an error from any statement. */
function runSqlFile(mysqli $db, string $path): void
{
    $sql = file_get_contents($path);
    if ($sql === false) {
        fail("Cannot read {$path}");
    }
    $db->multi_query($sql);
    do {
        $result = $db->store_result();
        if ($result instanceof mysqli_result) {
            $result->free();
        }
    } while ($db->more_results() && $db->next_result());
}

$config = ConnectionManager::get('default')->config();
$database = (string)($config['database'] ?? '');
if ($database !== 'piggy_bank_project') {
    fail("DATABASE_URL must use the database name piggy_bank_project (got '{$database}').");
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = null;
for ($attempt = 1; $attempt <= 10; $attempt++) {
    try {
        $db = mysqli_init();
        $flags = 0;
        if (!empty($config['ssl_ca'])) {
            $db->ssl_set(null, null, (string)$config['ssl_ca'], null, null);
            $flags = MYSQLI_CLIENT_SSL;
        }
        $db->real_connect(
            (string)($config['host'] ?? 'localhost'),
            (string)($config['username'] ?? ''),
            (string)($config['password'] ?? ''),
            null,
            (int)($config['port'] ?? 3306),
            null,
            $flags,
        );
        $db->set_charset('utf8mb4');
        break;
    } catch (mysqli_sql_exception $exception) {
        $db = null;
        say("Database not reachable yet (attempt {$attempt}/10): " . $exception->getMessage());
        sleep(3);
    }
}
if ($db === null) {
    fail('Could not connect to the database. Check DATABASE_URL and the database service.');
}

$isInstalled = (bool)$db->query(
    "SELECT COUNT(*) FROM information_schema.tables
     WHERE table_schema = 'piggy_bank_project' AND table_name = 'cake_migrations'",
)->fetch_row()[0];

if ($isInstalled) {
    say('Existing database found. Applying pending migrations.');
    cake($root, 'migrations migrate');
    say('Done.');
    exit(0);
}

say('Empty database. Installing schema.');
runSqlFile($db, $root . '/config/schema/piggy_bank_project.sql');

say('Loading the course catalogue.');
$db->select_db('piggy_bank_project');
runSqlFile($db, $root . '/config/schema/sample-data.sql');

say('Removing demo account records from the sample data.');
$db->begin_transaction();
$demo = "'" . $db->real_escape_string(DEMO_USER_ID) . "'";
$db->query("DELETE lp FROM lesson_progress lp JOIN enrolments e ON e.id = lp.enrolment_id WHERE e.user_id = {$demo}");
$db->query("DELETE FROM enrolments WHERE user_id = {$demo}");
$db->query("DELETE FROM course_reviews WHERE user_id = {$demo}");
$db->query("DELETE FROM users WHERE id = {$demo}");
$db->commit();

say('Applying migrations.');
cake($root, 'migrations migrate');

say('Loading editable site content.');
cake($root, 'seeds run ContentBlocksSeed');

$adminEmail = trim((string)env('INITIAL_ADMIN_EMAIL', ''));
$adminPassword = (string)env('INITIAL_ADMIN_PASSWORD', '');
if ($adminEmail !== '' && $adminPassword !== '') {
    if (strlen($adminPassword) < 12) {
        fail('INITIAL_ADMIN_PASSWORD must be at least 12 characters.');
    }
    $insert = $db->prepare(
        "INSERT INTO users (id, first_name, last_name, email, password, role, status)
         VALUES (?, 'Site', 'Administrator', ?, ?, 'admin', 'active')",
    );
    $id = Text::uuid();
    $hash = (new DefaultPasswordHasher())->hash($adminPassword);
    $insert->bind_param('sss', $id, $adminEmail, $hash);
    $insert->execute();
    say("Created administrator account {$adminEmail}.");
} else {
    say('INITIAL_ADMIN_EMAIL / INITIAL_ADMIN_PASSWORD not set: no administrator account was created.');
}

say('Done.');
