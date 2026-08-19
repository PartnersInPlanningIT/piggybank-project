<?php
declare(strict_types=1);

// scripts/RunSchema.php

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
$mysqlCommand = $mysqlBinary . ' -u ' . escapeshellarg($username) . $passwordOption;

$cakeBinary = dirname(__DIR__) . '/bin/cake';
if (PHP_OS_FAMILY === 'Windows') {
    $cakeBinary .= '.bat';
}
$cakeCommand = escapeshellarg($cakeBinary);

// Define your list of commands
$commands = [
    'Importing the team151_app schema' => $mysqlCommand . ' < config/schema/team151_app.sql',
    'Importing sample data' => $mysqlCommand . ' < config/schema/sample-data.sql',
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
