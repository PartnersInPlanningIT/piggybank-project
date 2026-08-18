<?php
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

if (empty($username) || empty($password)) {
    echo "⚠️ Error: Could not find username or password in config.\n";
    exit(1);
}

echo "✅ Username: {$username}\n";
echo "✅ Password found.\n";

// Define your list of commands
// Notice: No spaces between -p and the password, and escapeshellarg safely wraps them.
$commands = [
    'mysql -u ' . escapeshellarg($username) . ' -p' . escapeshellarg($password) . ' < config/schema/piggy_bank_project.sql',
    // 'mysql -u ' . escapeshellarg($username) . ' -p' . escapeshellarg($password) . ' < config/schema/sample-data2.sql',
    "bin/cake seeds run DefaultUsersSeed",
    "bin/cake seeds run ContentBlocksSeed"
];

// Run each command one by one
foreach ($commands as $command) {
    echo "🚀 Running: {$command}\n";
    passthru($command, $resultCode);

    // Stop the whole process if any command fails
    if ($resultCode !== 0) {
        echo "❌ Command failed with exit code {$resultCode}\n";
        exit($resultCode);
    }
}

echo "✅ All schema tasks completed successfully!\n";
