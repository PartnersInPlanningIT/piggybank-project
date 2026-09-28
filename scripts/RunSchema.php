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
if (($databaseConfig['database'] ?? '') !== 'team151_app') {
    echo "Error: Configure the default database as team151_app before importing the canonical schema.\n";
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
    'Importing the team151_app schema' => $mysqlCommand . ' < config/schema/team151_app.sql',
    'Applying current application migrations' => $cakeCommand . ' migrations migrate',
    'Importing sample data into team151_app' => $mysqlCommand . ' --database=team151_app < config/schema/sample-data.sql',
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
