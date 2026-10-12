<?php

declare(strict_types=1);

// scripts/RunSchema.php

$configFile = dirname(__DIR__) . '/config/app_local.php';

if (!file_exists($configFile)) {
    echo "⚠️ Error: Could not find {$configFile}\n";
    exit(1);
}

// Use the same resolved configuration as migrations, including DATABASE_URL overrides.
require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/config/bootstrap.php';
$databaseConfig = \Cake\Datasource\ConnectionManager::get('default')->config();
$username = (string)($databaseConfig['username'] ?? '');
$password = (string)($databaseConfig['password'] ?? '');
if (($databaseConfig['database'] ?? '') !== 'piggy_bank_project') {
    echo "Error: Configure the default database as piggy_bank_project before importing the canonical schema.\n";
    exit(1);
}

if ($username === '') {
    echo "⚠️ Error: Could not find the database username in config.\n";
    exit(1);
}

echo "✅ Username: {$username}\n";
echo $password === '' ? "✅ Using an empty database password.\n" : "✅ Password found.\n";

$passwordOption = $password === '' ? '' : ' -p' . escapeshellarg($password);
$mysqlBinary = 'mysql';
$xamppMysql = dirname(__DIR__, 3) . '/mysql/bin/mysql.exe';
if (PHP_OS_FAMILY === 'Windows' && is_file($xamppMysql)) {
    $mysqlBinary = escapeshellarg($xamppMysql);
}
$mysqlCommand = $mysqlBinary . ' -u ' . escapeshellarg($username) . $passwordOption
    . ' --host=' . escapeshellarg((string)($databaseConfig['host'] ?? 'localhost'))
    . ' --port=' . escapeshellarg((string)($databaseConfig['port'] ?? 3306));

$cakeCommand = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(dirname(__DIR__) . '/bin/cake.php');

// Resolve relative schema paths consistently, including when invoked outside the project root.
chdir(dirname(__DIR__));

// Define your list of commands
$commands = [
    'Importing the piggy_bank_project schema' => $mysqlCommand . ' < config/schema/piggy_bank_project.sql',
    'Applying current application migrations' => $cakeCommand . ' migrations migrate',
    'Importing sample data into piggy_bank_project' => $mysqlCommand . ' --database=piggy_bank_project < config/schema/sample-data.sql',
    'Running course catalogue update' => $mysqlCommand . ' --database=piggy_bank_project < config/schema/course-catalogue-update.sql',
    'Running the default users seed' => $cakeCommand . ' seeds run DefaultUsersSeed',
    'Running the content blocks seed' => $cakeCommand . ' seeds run ContentBlocksSeed',
];

// Run each command one by one
foreach ($commands as $label => $command) {
    echo "🚀 {$label}\n";
    passthru($command, $resultCode);

    // Stop the whole process if any command fails
    if ($resultCode !== 0) {
        echo "❌ Command failed with exit code {$resultCode}\n";
        exit($resultCode);
    }
}

echo "✅ All schema tasks completed successfully!\n";
