# Secret Message Vault 🔐

A secure, self-destructing message application built with vanilla PHP, MySQL, and modern web technologies. Create encrypted messages that automatically delete themselves after being viewed or expire after a specified time.

## ✨ Features

- **🔒 End-to-End Encryption**: Messages are encrypted using AES-256-CBC with random IVs
- **💥 Self-Destructing**: Messages are automatically deleted after being viewed
- **⏰ Time-Based Expiration**: Set expiration times (1 hour, 1 day, 1 week)
- **🔑 Optional Password Protection**: Add an extra layer of security with passwords
- **🎨 Modern Retro UI**: Beautiful vaporwave-inspired design with smooth animations
- **📱 Responsive Design**: Works perfectly on desktop, tablet, and mobile
- **⚡ Fast & Lightweight**: No heavy frameworks, just vanilla PHP and modern CSS/JS
- **🛡️ Security First**: Prepared statements, input sanitization, and secure practices

## 🚀 Quick Start

### Prerequisites

- PHP 7.4+ with OpenSSL extension
- MySQL 5.7+ or MariaDB 10.2+
- Web server (Apache/Nginx)
- Composer (optional, for development)

### Installation

1. **Clone or download the project**

   git clone https://github.com/yourusername/secret-message-vault.git
   cd secret-message-vault

2. **Set up the database**

   mysql -u root -p < secret_vault.sql

3. **Configure environment variables**

   cp env.example .env
   # Edit .env with your database credentials and encryption key

4. **Generate a secure encryption key**

   openssl rand -hex 16
   # Copy the output and update ENCRYPTION_KEY in .env

5. **Set up your web server**
   - Point your web server to the project directory
   - Ensure PHP has write permissions for logs (if any)

6. **Test the application**
   - Visit `http://your-domain.com/`
   - Create a test message
   - Share the generated link


## 🔧 Configuration

### Environment Variables

Copy `env.example` to `.env` and configure:

# Database Configuration
DB_HOST=localhost
DB_NAME=secret_vault
DB_USER=your_database_user
DB_PASS=your_database_password

# Encryption Key (32 characters for AES-256)
ENCRYPTION_KEY=your-secret-encryption-key-change-this-in-production

# Application Settings
APP_URL=http://localhost/secret-message-vault
APP_NAME="Secret Message Vault"
APP_ENV=production

### Security Recommendations

1. **Generate a strong encryption key**:

   openssl rand -hex 16

2. **Use HTTPS in production**:
   - Configure SSL certificates
   - Update `APP_URL` to use `https://`

3. **Database security**:
   - Create a dedicated database user
   - Grant minimal required permissions
   - Use strong passwords

4. **File permissions**:

   chmod 755 /path/to/secret-message-vault
   chmod 644 /path/to/secret-message-vault/.env

## 🛠️ Usage

### Creating a Secret Message

1. Visit the homepage
2. Click "Create Secret Message"
3. Enter your message (up to 10,000 characters)
4. Choose expiration time
5. Optionally add password protection
6. Submit to get a unique link

### Viewing a Secret Message

1. Click the generated link or visit `view.php?token=XXXX`
2. If password-protected, enter the password
3. Message is displayed and immediately deleted from database

### Cleanup

Run cleanup manually or set up a cron job:

# Manual cleanup
php delete.php

# Cron job (daily at 2 AM)
0 2 * * * /usr/bin/php /path/to/secret-message-vault/delete.php

## 🔒 Security Features

### Encryption
- **AES-256-CBC** encryption for all messages
- **Random IV** for each message
- **Secure key generation** using `random_bytes()`

### Database Security
- **Prepared statements** prevent SQL injection
- **Password hashing** using `password_hash()`
- **Input sanitization** and validation
- **Error logging** without exposing internals

### Application Security
- **Token validation** with regex patterns
- **Expiration checking** on every access
- **Rate limiting** considerations
- **XSS prevention** with `htmlspecialchars()`

## 🎨 Customization

### Styling
The application uses CSS variables for easy theming:

```css
:root {
    --primary-color: #ff006e;
    --secondary-color: #8338ec;
    --accent-color: #3a86ff;
    /* ... more variables */
}
```

### Features
- Modify `inc/utils.php` for custom functions
- Update `css/style.css` for visual changes
- Enhance `js/app.js` for additional UX features

## 🧪 Testing

### Manual Testing
1. Create messages with different expiration times
2. Test password protection
3. Verify message deletion after viewing
4. Check expiration handling
5. Test responsive design

### Automated Testing (Future)
```bash
# Run tests (when implemented)
composer test
```

## 🚀 Deployment

### Production Checklist

- [ ] Generate strong encryption key
- [ ] Configure HTTPS
- [ ] Set up database with dedicated user
- [ ] Configure web server (Apache/Nginx)
- [ ] Set up automatic cleanup (cron job)
- [ ] Test all functionality
- [ ] Monitor logs for errors

### Apache Configuration

```apache
<VirtualHost *:80>
    ServerName your-domain.com
    DocumentRoot /path/to/secret-message-vault
    
    <Directory /path/to/secret-message-vault>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/secret-vault_error.log
    CustomLog ${APACHE_LOG_DIR}/secret-vault_access.log combined
</VirtualHost>
```

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/secret-message-vault;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

If you encounter issues:

1. Check the error logs
2. Verify database connection
3. Ensure all requirements are met
4. Test with a fresh installation

## 🔄 Changelog

### v1.0.0
- Initial release
- Core message creation and viewing
- Password protection
- Self-destructing messages
- Modern retro UI
- Responsive design

## 🙏 Acknowledgments

- Built with vanilla PHP for simplicity and security
- Inspired by secure messaging applications
- Uses modern web standards and best practices

---

**⚠️ Security Notice**: This application is designed for educational and personal use. For production deployments, consider additional security measures like rate limiting, IP blocking, and enhanced monitoring. 