<?php
require_once 'inc/db.php';
require_once 'inc/utils.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');
    $expiration = $_POST['expiration'] ?? '1_hour';
    $password = trim($_POST['password'] ?? '');
    
    // Validation
    if (empty($message)) {
        $error = 'Please enter a message.';
    } elseif (strlen($message) > 10000) {
        $error = 'Message is too long. Maximum 10,000 characters allowed.';
    } else {
        try {
            // Generate unique token
            $token = generateToken();
            
            // Encrypt the message
            $encrypted_message = encryptMessage($message);
            
            // Calculate expiration time
            $expiration_time = calculateExpirationTime($expiration);
            
            // Hash password if provided
            $password_hash = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;
            
            // Store in database
            $stmt = $pdo->prepare("
                INSERT INTO messages (token, encrypted_message, password_hash, created_at, expires_at) 
                VALUES (?, ?, ?, NOW(), ?)
            ");
            
            if ($stmt->execute([$token, $encrypted_message, $password_hash, $expiration_time])) {
                $success = $token;
            } else {
                $error = 'Failed to create message. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'An error occurred. Please try again.';
            error_log("Message creation error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Secret Message - Secret Message Vault</title>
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
            <?php if ($success): ?>
                <div class="success-section">
                    <div class="success-card">
                        <div class="success-icon">✅</div>
                        <h2>Message Created Successfully!</h2>
                        <p>Your secret message has been encrypted and stored securely.</p>
                        
                        <div class="message-link-section">
                            <label for="message-link">Share this link (one-time view):</label>
                            <div class="link-container">
                                <input type="text" id="message-link" value="<?php echo htmlspecialchars(getBaseUrl() . 'view.php?token=' . $success); ?>" readonly>
                                <button type="button" class="btn btn-secondary" onclick="copyToClipboard()">
                                    <span class="btn-icon">📋</span>
                                    Copy
                                </button>
                            </div>
                        </div>
                        
                        <div class="warning-box">
                            <div class="warning-icon">⚠️</div>
                            <div class="warning-content">
                                <h4>Important Security Notes:</h4>
                                <ul>
                                    <li>This link can only be accessed once</li>
                                    <li>The message will be permanently deleted after viewing</li>
                                    <li>Keep this link secure - anyone with the link can view the message</li>
                                    <li>If you lose this link, the message cannot be recovered</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="create.php" class="btn btn-primary">Create Another Message</a>
                            <a href="index.php" class="btn btn-secondary">Back to Home</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="form-section">
                    <div class="form-card">
                        <h2>Create Secret Message</h2>
                        <p class="form-description">Write your secret message below. It will be encrypted and accessible only via a secure link.</p>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-error">
                                <span class="alert-icon">❌</span>
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" class="message-form">
                            <div class="form-group">
                                <label for="message">Secret Message *</label>
                                <textarea 
                                    id="message" 
                                    name="message" 
                                    required 
                                    placeholder="Enter your secret message here..."
                                    maxlength="10000"
                                    rows="8"
                                ><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                <div class="char-counter">
                                    <span id="char-count">0</span> / 10,000 characters
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="expiration">Expiration Time *</label>
                                <select id="expiration" name="expiration" required>
                                    <option value="1_hour" <?php echo ($_POST['expiration'] ?? '1_hour') === '1_hour' ? 'selected' : ''; ?>>1 Hour</option>
                                    <option value="1_day" <?php echo ($_POST['expiration'] ?? '1_hour') === '1_day' ? 'selected' : ''; ?>>1 Day</option>
                                    <option value="1_week" <?php echo ($_POST['expiration'] ?? '1_hour') === '1_week' ? 'selected' : ''; ?>>1 Week</option>
                                    <option value="1_month" <?php echo ($_POST['expiration'] ?? '1_hour') === '1_month' ? 'selected' : ''; ?>>1 Month</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Password Protection (Optional)</label>
                                <div class="password-input-container">
                                    <input 
                                        type="password" 
                                        id="password" 
                                        name="password" 
                                        placeholder="Leave empty for no password protection"
                                        maxlength="100"
                                    >
                                    <button type="button" class="password-toggle" onclick="togglePassword()">
                                        <span class="toggle-icon">👁️</span>
                                    </button>
                                </div>
                                <small class="form-help">If set, recipients will need this password to view the message</small>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary btn-large">
                                    <span class="btn-text">Create Secret Message</span>
                                    <span class="btn-icon">🔐</span>
                                </button>
                                <a href="index.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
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
        // Character counter
        const messageTextarea = document.getElementById('message');
        const charCount = document.getElementById('char-count');
        
        if (messageTextarea && charCount) {
            messageTextarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
            });
        }
        
        // Copy to clipboard function
        function copyToClipboard() {
            const linkInput = document.getElementById('message-link');
            linkInput.select();
            linkInput.setSelectionRange(0, 99999);
            
            try {
                document.execCommand('copy');
                const copyBtn = event.target.closest('button');
                const originalText = copyBtn.innerHTML;
                copyBtn.innerHTML = '<span class="btn-icon">✅</span>Copied!';
                
                setTimeout(() => {
                    copyBtn.innerHTML = originalText;
                }, 2000);
            } catch (err) {
                console.error('Failed to copy: ', err);
            }
        }
        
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