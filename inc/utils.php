<?php
/**
 * Utility functions for Secret Message Vault
 * Handles encryption, token generation, and other helper functions
 */

// Encryption key - in production, this should be stored securely
// For this demo, we'll use a fixed key, but in production use environment variables
$encryption_key = $_ENV['ENCRYPTION_KEY'] ?? 'your-secret-encryption-key-change-this-in-production';

/**
 * Generate a unique 32-character hexadecimal token
 * @return string
 */
function generateToken() {
    return bin2hex(random_bytes(16));
}

/**
 * Encrypt a message using AES-256-CBC
 * @param string $message The message to encrypt
 * @return string|false Encrypted message or false on failure
 */
function encryptMessage($message) {
    global $encryption_key;
    
    try {
        // Generate a random IV
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('AES-256-CBC'));
        
        // Encrypt the message
        $encrypted = openssl_encrypt(
            $message,
            'AES-256-CBC',
            $encryption_key,
            OPENSSL_RAW_DATA,
            $iv
        );
        
        if ($encrypted === false) {
            return false;
        }
        
        // Combine IV and encrypted data, then base64 encode
        return base64_encode($iv . $encrypted);
        
    } catch (Exception $e) {
        error_log("Encryption failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Decrypt a message using AES-256-CBC
 * @param string $encrypted_message The encrypted message to decrypt
 * @return string|false Decrypted message or false on failure
 */
function decryptMessage($encrypted_message) {
    global $encryption_key;
    
    try {
        // Decode from base64
        $data = base64_decode($encrypted_message);
        
        if ($data === false) {
            return false;
        }
        
        // Extract IV and encrypted data
        $iv_length = openssl_cipher_iv_length('AES-256-CBC');
        $iv = substr($data, 0, $iv_length);
        $encrypted = substr($data, $iv_length);
        
        // Decrypt the message
        $decrypted = openssl_decrypt(
            $encrypted,
            'AES-256-CBC',
            $encryption_key,
            OPENSSL_RAW_DATA,
            $iv
        );
        
        if ($decrypted === false) {
            return false;
        }
        
        return $decrypted;
        
    } catch (Exception $e) {
        error_log("Decryption failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Calculate expiration time based on the selected option
 * @param string $expiration_option The expiration option (1_hour, 1_day, etc.)
 * @return string MySQL datetime string
 */
function calculateExpirationTime($expiration_option) {
    $now = new DateTime('UTC');
    
    switch ($expiration_option) {
        case '1_hour':
            $now->add(new DateInterval('PT1H'));
            break;
        case '1_day':
            $now->add(new DateInterval('P1D'));
            break;
        case '1_week':
            $now->add(new DateInterval('P7D'));
            break;
        case '1_month':
            $now->add(new DateInterval('P1M'));
            break;
        default:
            // Default to 1 hour
            $now->add(new DateInterval('PT1H'));
    }
    
    return $now->format('Y-m-d H:i:s');
}

/**
 * Get the base URL for the application
 * @return string
 */
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $path = dirname($_SERVER['SCRIPT_NAME']);
    
    // Remove trailing slash if present
    $path = rtrim($path, '/');
    
    return $protocol . '://' . $host . $path . '/';
}

/**
 * Sanitize input for safe output
 * @param string $input The input to sanitize
 * @return string
 */
function sanitizeInput($input) {
    return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate token format
 * @param string $token The token to validate
 * @return bool
 */
function isValidToken($token) {
    return !empty($token) && preg_match('/^[a-f0-9]{32}$/', $token);
}

/**
 * Check if a message is expired
 * @param string $expires_at The expiration datetime
 * @return bool
 */
function isExpired($expires_at) {
    return strtotime($expires_at) < time();
}

/**
 * Format relative time (e.g., "2 hours ago")
 * @param string $datetime MySQL datetime string
 * @return string
 */
function formatRelativeTime($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'just now';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } else {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    }
}

/**
 * Generate a secure random string
 * @param int $length Length of the string
 * @return string
 */
function generateRandomString($length = 16) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Validate password strength
 * @param string $password The password to validate
 * @return array Array with 'valid' boolean and 'message' string
 */
function validatePassword($password) {
    if (strlen($password) < 6) {
        return ['valid' => false, 'message' => 'Password must be at least 6 characters long.'];
    }
    
    if (strlen($password) > 100) {
        return ['valid' => false, 'message' => 'Password is too long. Maximum 100 characters allowed.'];
    }
    
    return ['valid' => true, 'message' => 'Password is valid.'];
}

/**
 * Log security events
 * @param string $event The event to log
 * @param array $data Additional data to log
 */
function logSecurityEvent($event, $data = []) {
    $log_entry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'event' => $event,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        'data' => $data
    ];
    
    error_log('SECURITY: ' . json_encode($log_entry));
}
?> 