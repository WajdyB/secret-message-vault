<?php
require_once 'inc/db.php';
require_once 'inc/utils.php';

$token = trim($_GET['token'] ?? '');
$error = '';
$message = '';
$requires_password = false;
$message_id = null;

// Validate token format
if (empty($token) || !preg_match('/^[a-f0-9]{32}$/', $token)) {
    $error = 'Invalid or missing token.';
} else {
    try {
        // Check if message exists and get its details
        $stmt = $pdo->prepare("
            SELECT id, encrypted_message, password_hash, expires_at 
            FROM messages 
            WHERE token = ? AND deleted_at IS NULL
        ");
        $stmt->execute([$token]);
        $message_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$message_data) {
            $error = 'Message not found or has already been viewed.';
        } else {
            $message_id = $message_data['id'];
            
            // Check if message is expired
            if (strtotime($message_data['expires_at']) < time()) {
                // Delete expired message
                $delete_stmt = $pdo->prepare("UPDATE messages SET deleted_at = NOW() WHERE id = ?");
                $delete_stmt->execute([$message_id]);
                $error = 'This message has expired and has been deleted.';
            } else {
                // Check if password is required
                if (!empty($message_data['password_hash'])) {
                    $requires_password = true;
                    
                    // Handle password submission
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $submitted_password = $_POST['password'] ?? '';
                        
                        if (password_verify($submitted_password, $message_data['password_hash'])) {
                            // Password correct, decrypt and show message
                            $decrypted_message = decryptMessage($message_data['encrypted_message']);
                            if ($decrypted_message !== false) {
                                $message = $decrypted_message;
                                
                                // Delete message after successful viewing
                                $delete_stmt = $pdo->prepare("UPDATE messages SET deleted_at = NOW() WHERE id = ?");
                                $delete_stmt->execute([$message_id]);
                            } else {
                                $error = 'Failed to decrypt message.';
                            }
                        } else {
                            $error = 'Incorrect password. Please try again.';
                        }
                    }
                } else {
                    // No password required, decrypt and show message
                    $decrypted_message = decryptMessage($message_data['encrypted_message']);
                    if ($decrypted_message !== false) {
                        $message = $decrypted_message;
                        
                        // Delete message after successful viewing
                        $delete_stmt = $pdo->prepare("UPDATE messages SET deleted_at = NOW() WHERE id = ?");
                        $delete_stmt->execute([$message_id]);
                    } else {
                        $error = 'Failed to decrypt message.';
                    }
                }
            }
        }
    } catch (Exception $e) {
        $error = 'An error occurred while accessing the message.';
        error_log("Message viewing error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Secret Message - Secret Message Vault</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Share+Tech+Mono&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1 class="title">
                <a href="index.php" class="title-link">
                    <span class="title-main">SECRET MESSAGE VAULT</span>
                </a>
            </h1>
        </header>

        <main class="main-content">
            <?php if ($error): ?>
                <div class="error-section">
                    <div class="error-card">
                        <div class="error-icon">❌</div>
                        <h2>Message Unavailable</h2>
                        <p><?php echo htmlspecialchars($error); ?></p>
                        <div class="action-buttons">
                            <a href="index.php" class="btn btn-primary">Back to Home</a>
                            <a href="create.php" class="btn btn-secondary">Create New Message</a>
                        </div>
                    </div>
                </div>
            <?php elseif ($requires_password && empty($message)): ?>
                <div class="password-section">
                    <div class="password-card">
                        <div class="password-icon">🔑</div>
                        <h2>Password Required</h2>
                        <p>This message is protected by a password. Please enter the password to view the message.</p>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-error">
                                <span class="alert-icon">❌</span>
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" class="password-form">
                            <div class="form-group">
                                <label for="password">Password</label>
                                <div class="password-input-container">
                                    <input 
                                        type="password" 
                                        id="password" 
                                        name="password" 
                                        required 
                                        placeholder="Enter the message password"
                                        autofocus
                                    >
                                    <button type="button" class="password-toggle" onclick="togglePassword()">
                                        <span class="toggle-icon">👁️</span>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary btn-large">
                                    <span class="btn-text">View Message</span>
                                    <span class="btn-icon">🔓</span>
                                </button>
                                <a href="index.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php elseif (!empty($message)): ?>
                <div class="message-section">
                    <div class="message-card">
                        <div class="message-header">
                            <div class="message-icon">📬</div>
                            <h2>Secret Message</h2>
                            <p class="message-subtitle">This message has been viewed and permanently deleted from our servers.</p>
                        </div>
                        
                        <div class="message-content">
                            <div class="message-text">
                                <?php echo nl2br(htmlspecialchars($message)); ?>
                            </div>
                        </div>
                        
                        <div class="message-footer">
                            <div class="security-notice">
                                <div class="notice-icon">🛡️</div>
                                <div class="notice-content">
                                    <h4>Security Confirmation</h4>
                                    <p>This message has been permanently deleted from our database and cannot be accessed again.</p>
                                </div>
                            </div>
                            
                            <div class="action-buttons">
                                <a href="create.php" class="btn btn-primary">Create New Message</a>
                                <a href="index.php" class="btn btn-secondary">Back to Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>

        <footer class="footer">
            <p>&copy; 2024 Secret Message Vault. Built with security in mind.</p>
        </footer>
    </div>

    <script src="js/app.js"></script>
    <script>
        // Password toggle
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = event.target.closest('button');
            const toggleIcon = toggleBtn.querySelector('.toggle-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleIcon.textContent = '👁️';
            }
        }
    </script>
</body>
</html> 