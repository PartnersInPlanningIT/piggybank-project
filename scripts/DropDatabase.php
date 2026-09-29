<?php
declare(strict_types=1);

// scripts/DropDatabase.php

$configFile = dirname(__DIR__) . '/config/app_local.php';

if (!file_exists($configFile)) {
    echo "⚠️ Error: Could not find {$configFile}\n";
    exit(1);
}

// Read the file as raw text (DO NOT use 'include' so we avoid the env() error)
$content = file_get_contents($configFile);

preg_match('/(?:username|username\')\s*(?:=>|=)\s*\'([^\']+)\'/', $content, $matchesUser);
$username = $matchesUser[1] ?? '';

preg_match('/(?:password|password\')\s*(?:=>|=)\s*\'([^\']+)\'/', $content, $matchesPass);
$password = $matchesPass[1] ?? '';

preg_match('/(?:database|database\')\s*(?:=>|=)\s*\'([^\']+)\'/', $content, $matchesDB);
$database = $matchesDB[1] ?? '';

if ($username === '' || $database === '') {
    echo "⚠️ Error: Could not find the database username or name in config.\n";
    exit(1);
}

if (!preg_match('/^[A-Za-z0-9_]+$/', $database)) {
    echo "⚠️ Error: The configured database name contains invalid characters.\n";
    exit(1);
}

echo "✅ Username: {$username}\n";
echo "✅ Database: {$database}\n";

$passwordOption = $password === '' ? '' : ' -p' . escapeshellarg($password);
$mysqlBinary = 'mysql';
$xamppMysql = dirname(__DIR__, 3) . '/mysql/bin/mysql.exe';
if (PHP_OS_FAMILY === 'Windows' && is_file($xamppMysql)) {
    $mysqlBinary = escapeshellarg($xamppMysql);
}
$mysqlCommand = $mysqlBinary . ' -u ' . escapeshellarg($username) . $passwordOption;

// Define your list of commands
$commands = [
    $mysqlCommand . ' -e ' . escapeshellarg("DROP DATABASE IF EXISTS `{$database}`;"),
];

// Run each command one by one
foreach ($commands as $command) {
    echo "🚀 Dropping the configured database.\n";
    passthru($command, $resultCode);

    // Stop the whole process if any command fails
    if ($resultCode !== 0) {
        echo "❌ Command failed with exit code {$resultCode}\n";
        exit($resultCode);
    }
}

echo "✅ All schema tasks completed successfully!\n";
