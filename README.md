# SDS Platform - Enterprise Software Distribution

A state-of-the-art, secure enterprise software distribution platform built with PHP 8.2+, featuring automated updates, real-time analytics, and enterprise-grade security.

## Features

### Core Capabilities
- **Secure Software Distribution**: Automated deployment with code signing verification
- **Real-time Updates**: Seamless background updates with rollback capabilities
- **Enterprise Analytics**: Comprehensive metrics and usage tracking
- **Advanced Security**: End-to-end encryption, Argon2ID hashing, CSRF protection
- **Modern UI/UX**: Glass morphism design with gradient animations
- **Multi-format Support**: .exe, .msi, .zip file distribution

### Technical Stack
- **Backend**: PHP 8.2+ with strict typing
- **Database**: MySQL 8.0+ with PDO prepared statements
- **Frontend**: Tailwind CSS with custom animations
- **Authentication**: OTP-based verification system
- **Security**: CSRF tokens, session management, input validation

## Quick Start

### Prerequisites
- PHP 8.2+ with extensions: `pdo_mysql`, `mbstring`, `openssl`
- MySQL 8.0+ or MariaDB 10.5+
- Web server (Apache/Nginx) or PHP built-in server
- SMTP server for email notifications (optional for development)

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd sds-project
   ```

2. **Configure Database**
   ```bash
   mysql -u root -p < schema.sql
   ```

3. **Environment Setup**
   ```bash
   export DB_HOST=127.0.0.1
   export DB_PORT=3306
   export DB_NAME=sds_db
   export DB_USER=root
   export DB_PASS=your_password
   ```

4. **Start Development Server**
   ```bash
   php -S localhost:8000
   ```

5. **Access the Platform**
   - Main Site: `http://localhost:8000`
   - Admin Portal: `http://localhost:8000/admin`
   - Registration: `http://localhost:8000/register.php`

## Configuration

### Database Configuration
Edit `includes/db.php` to modify default database credentials:
```php
$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$port = (int)($_ENV['DB_PORT'] ?? 3306);
$db   = $_ENV['DB_NAME'] ?? 'sds_db';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASS'] ?? 'root';
```

### Email Configuration
Configure SMTP settings in `includes/mailer.php`:
```php
private const SENDER_EMAIL = 'noreply@yourdomain.com';
private const REPLY_TO     = 'support@yourdomain.com';
```

### Security Settings
- Session timeout: 30 minutes (configurable in `includes/auth_middleware.php`)
- Password requirements: Minimum 8 characters
- OTP expiration: 15 minutes
- File upload restrictions: .exe, .msi, .zip only

## API Endpoints

### Authentication
- `POST /api/app-auth.php` - Application authentication
- `POST /api/logout.php` - Session termination

### Updates
- `POST /api/check-update.php` - Version check and download URL

### Admin
- `POST /admin/upload.php` - Release upload and publishing
- `GET /admin/index.php` - Dashboard and management

## Security Features

### Authentication & Authorization
- **Argon2ID Password Hashing**: Industry-standard password security
- **OTP Verification**: Two-factor authentication for account activation
- **CSRF Protection**: Cross-site request forgery prevention
- **Session Management**: Secure session handling with automatic timeout

### Data Protection
- **Prepared Statements**: SQL injection prevention
- **Input Validation**: Comprehensive sanitization and validation
- **File Upload Security**: Type validation and secure storage
- **Error Handling**: Secure error reporting without information disclosure

### Infrastructure Security
- **HTTPS Enforcement**: Secure communication channels
- **Security Headers**: XSS, clickjacking, and content-type protection
- **Rate Limiting**: Request throttling capabilities
- **Audit Logging**: Comprehensive activity tracking

## Deployment

### Production Setup

1. **Web Server Configuration**
   ```apache
   # Apache .htaccess example
   RewriteEngine On
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ index.php [QSA,L]
   ```

2. **PHP Configuration**
   ```ini
   ; Recommended PHP settings
   display_errors = Off
   log_errors = On
   session.cookie_secure = On
   session.cookie_httponly = On
   session.use_only_cookies = On
   ```

3. **Directory Permissions**
   ```bash
   chmod 750 uploads/releases
   chmod 750 logs
   chown www-data:www-data uploads releases logs
   ```

### Environment Variables
```bash
# Production environment
DB_HOST=your-db-host
DB_PORT=3306
DB_NAME=sds_production
DB_USER=app_user
DB_PASS=secure_password
```

## Monitoring & Analytics

### Built-in Metrics
- Release download counts
- User registration and activation rates
- System uptime and performance
- Security event logging

### Log Locations
- Application logs: `logs/php_errors.log`
- Upload logs: Database audit trail
- Security events: `logs/security.log`

## Support

### Documentation
- API documentation available in-code
- Database schema: `schema.sql`
- Configuration examples: See individual files

### Troubleshooting
- Check `logs/php_errors.log` for application errors
- Verify database connectivity and permissions
- Ensure proper file permissions on upload directories
- Confirm SMTP configuration for email functionality

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

### Code Standards
- Use strict typing in all PHP files
- Follow PSR-12 coding standards
- Implement comprehensive error handling
- Add appropriate security headers
- Include unit tests for new features

---

**SDS Platform** - Enterprise-grade software distribution made simple and secure.
