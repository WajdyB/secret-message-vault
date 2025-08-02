<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secret Message Vault - Secure One-Time Messages</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Share+Tech+Mono&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1 class="title">
                <span class="title-main">SECRET MESSAGE VAULT</span>
                <span class="title-sub">Secure • Encrypted • Self-Destructing</span>
            </h1>
        </header>

        <main class="main-content">
            <div class="hero-section">
                <div class="hero-text">
                    <h2>Share Secrets Securely</h2>
                    <p>Create encrypted messages that self-destruct after being viewed or expire automatically. Your secrets stay safe.</p>
                </div>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">🔐</div>
                        <h3>End-to-End Encryption</h3>
                        <p>Messages are encrypted using AES-256 before storage</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">⏰</div>
                        <h3>Auto-Expiration</h3>
                        <p>Set custom expiration times or instant deletion</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🛡️</div>
                        <h3>One-Time Access</h3>
                        <p>Messages are permanently deleted after viewing</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🔑</div>
                        <h3>Password Protection</h3>
                        <p>Optional password protection for extra security</p>
                    </div>
                </div>

                <div class="cta-section">
                    <a href="create.php" class="btn btn-primary btn-large">
                        <span class="btn-text">Create Secret Message</span>
                        <span class="btn-icon">→</span>
                    </a>
                </div>
            </div>

            <div class="info-section">
                <h3>How It Works</h3>
                <div class="steps">
                    <div class="step">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h4>Write Your Message</h4>
                            <p>Enter your secret message and set an expiration time</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h4>Get Secure Link</h4>
                            <p>Receive a unique, encrypted link to share</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h4>Message Self-Destructs</h4>
                            <p>Message is permanently deleted after viewing or expiration</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="footer">
            <p>&copy; 2024 Secret Message Vault. Built with security in mind.</p>
        </footer>
    </div>

    <script src="js/app.js"></script>
</body>
</html> 