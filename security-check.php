<?php
/**
 * Security Check Script for Secret Message Vault
 * Run this script to verify your security configuration
 */

echo "🔒 Secret Message Vault - Security Check\n";
echo "==========================================\n\n";

$checks = [
    'PHP Version' => [
        'check' => function() {
            return version_compare(PHP_VERSION, '7.4.0', '>=');
        },
        'message' => 'PHP 7.4+ required (current: ' . PHP_VERSION . ')'
    ],
    'OpenSSL Extension' => [
        'check' => function() {
            return extension_loaded('openssl');
        },
        'message' => 'OpenSSL extension must be enabled'
    ],
    'PDO Extension' => [
        'check' => function() {
            return extension_loaded('pdo');
        },
        'message' => 'PDO extension must be enabled'
    ],
    'PDO MySQL Extension' => [
        'check' => function() {
            return extension_loaded('pdo_mysql');
        },
        'message' => 'PDO MySQL extension must be enabled'
    ],
    'Environment File' => [
        'check' => function() {
            return file_exists('.env');
        },
        'message' => '.env file must exist and be configured'
    ],
    'HTTPS Check' => [
        'check' => function() {
            return !isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'on';
        },
        'message' => 'HTTPS is recommended for production'
    ],
    'File Permissions' => [
        'check' => function() {
            return is_readable('.env') && !is_writable('.env');
        },
        'message' => '.env should be readable but not writable by web server'
    ]
];

$passed = 0;
$total = count($checks);

foreach ($checks as $name => $check) {
    $result = $check['check']();
    $status = $result ? '✅ PASS' : '❌ FAIL';
    echo sprintf("%-25s %s\n", $name, $status);
    
    if (!$result) {
        echo "   ⚠️  " . $check['message'] . "\n";
    } else {
        $passed++;
    }
}

echo "\n" . str_repeat('=', 50) . "\n";
echo "Results: $passed/$total checks passed\n";

if ($passed === $total) {
    echo "🎉 All security checks passed!\n";
    exit(0);
} else {
    echo "⚠️  Some checks failed. Please review the issues above.\n";
    exit(1);
} 