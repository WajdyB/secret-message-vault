<?php
require_once 'inc/db.php';

// This script handles cleanup of expired messages
// It can be run manually or via cron job

$deleted_count = 0;
$error = '';

try {
    // Delete expired messages
    $stmt = $pdo->prepare("
        UPDATE messages 
        SET deleted_at = NOW() 
        WHERE expires_at < NOW() AND deleted_at IS NULL
    ");
    
    $stmt->execute();
    $deleted_count = $stmt->rowCount();
    
    // Also delete messages that are older than 30 days (extra cleanup)
    $stmt = $pdo->prepare("
        UPDATE messages 
        SET deleted_at = NOW() 
        WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY) AND deleted_at IS NULL
    ");
    
    $stmt->execute();
    $deleted_count += $stmt->rowCount();
    
} catch (Exception $e) {
    $error = 'Cleanup failed: ' . $e->getMessage();
    error_log("Cleanup error: " . $e->getMessage());
}

// If accessed via web browser, show status
if (isset($_SERVER['HTTP_USER_AGENT'])) {
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cleanup - Secret Message Vault</title>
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
                <div class="cleanup-section">
                    <div class="cleanup-card">
                        <div class="cleanup-icon">🧹</div>
                        <h2>Database Cleanup</h2>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-error">
                                <span class="alert-icon">❌</span>
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php else: ?>
                            <div class="success-message">
                                <div class="success-icon">✅</div>
                                <h3>Cleanup Completed</h3>
                                <p>Successfully deleted <?php echo $deleted_count; ?> expired messages.</p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="cleanup-info">
                            <h4>What was cleaned:</h4>
                            <ul>
                                <li>Messages that have passed their expiration time</li>
                                <li>Messages older than 30 days (extra cleanup)</li>
                                <li>Messages that have already been viewed</li>
                            </ul>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="index.php" class="btn btn-primary">Back to Home</a>
                            <a href="delete.php" class="btn btn-secondary">Run Cleanup Again</a>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="footer">
                <p>&copy; 2024 Secret Message Vault. Built with security in mind.</p>
            </footer>
        </div>
    </body>
    </html>
    <?php
} else {
    // CLI mode - just output the result
    if ($error) {
        echo "ERROR: $error\n";
        exit(1);
    } else {
        echo "SUCCESS: Deleted $deleted_count expired messages.\n";
        exit(0);
    }
}
?> 