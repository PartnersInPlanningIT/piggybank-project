<?php
// scripts/RunSchema.php

// 1. Get the password from app.local
$configFile = 'config/app_local.php'; // Adjust path if it is in your project root
$content = file_exists($configFile) ? file_get_contents($configFile) : '';
// if (file_exists($configFile)) {
//     echo "File exists!";
//     exit(1);
// }

// echo "⚠️ Content of {$configFile}: \n";
// echo $content . "\n";

// Looks for password
preg_match('/password\s*=\s*(.*)$/m', $content, $matches);
echo "⚠️⚠️ Matches 1: " . $matches[1] . "\n";
echo "⚠️⚠️ Matches 0: " . $matches[0] . "\n";
$password = isset($matches[1]) ? trim($matches[1], "'") : '';
$trimmedPassword = substr($password, 0, -1);

if (empty($password)) {
    echo "⚠️ Error: Could not find password in {$configFile}\n";
    exit(1);
}

// Looks for username
preg_match('/username\s*=\s*(.*)$/m', $content, $matches);
echo "⚠️⚠️ Matches 1: " . $matches[1] . "\n";
echo "⚠️⚠️ Matches 0: " . $matches[0] . "\n";
$username = isset($matches[1]) ? trim($matches[1], "'") : '';

if (empty($username)) {
    echo "⚠️ Error: Could not find username in {$configFile}\n";
    exit(1);
}

echo "✅ Password: {$trimmedPassword}";
echo "✅ Username: {$username}";

// $config = include __DIR__ . '/config/app_local.php';
// $test  = $config['Datasources']['default']['password'];

// echo "✅ Password from config: " . $test;
$test1 = "test1";
$test2 = 'test2';

echo "✅✅✅ test1: {$test1}, test2: {$test2}\n";


// // 2. Define your list of commands
// $commands = [
//     'mysql -u ' . escapeshellarg($username) . ' -p' . escapeshellarg($password) . ' < config/schema/piggyBankProject.sql',
//     "bin/cake seeds run DefaultUsersSeed",
//     "bin/cake seeds run ContentBlocksSeed"
// ];

// // 3. Run each command one by one
// foreach ($commands as $command) {
//     echo "🚀 Running: {$command}\n";
//     passthru($command, $resultCode);

//     // Stop the whole process if any command fails
//     if ($resultCode !== 0) {
//         echo "❌ Command failed with exit code {$resultCode}\n";
//         exit($resultCode);
//     }
// }

echo "✅ All schema tasks completed successfully!\n";
