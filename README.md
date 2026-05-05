# DIGIVOTE

A secure, modern online voting system built with Laravel 12 for conducting digital elections with real-time results and comprehensive audit trails.

## 🚀 Features

### Core Functionality
- **Secure Voting System** - One-time voting with cryptographic verification
- **Real-time Results** - Live election results with detailed analytics
- **Multi-Election Support** - Manage multiple elections simultaneously
- **Role-Based Access Control** - Admin and voter roles with granular permissions
- **Email OTP Verification** - Secure enrollment verification via one-time passwords
- **Google OAuth Integration** - Streamlined authentication with Google Sign-In
- **PDF Export** - Generate professional election result reports
- **CSV Export** - Export detailed voting data for analysis

### Admin Features
- **Election Management** - Create, publish, open, close, and extend elections
- **Candidate Management** - Add candidates with photos, platforms, and party affiliations
- **Position Management** - Configure voting positions (President, VP, etc.)
- **College/Department Management** - Organize voters by college or department
- **User Management** - Manage voter accounts and permissions
- **Party List Management** - Create and manage political parties
- **Platform Management** - Define candidate platforms and manifestos
- **Voter List Import** - Bulk import eligible voters via XLSX
- **Student ID Verification** - PDF-based student ID extraction and validation
- **Turnout Analytics** - Track voter participation by college and demographics
- **Audit Logs** - Complete audit trail of all system activities

### Security Features
- **Admin Kill Code** - Additional security layer for sensitive admin operations
- **Rate Limiting** - Protection against brute force and spam attacks
- **Session Management** - Secure session handling with database storage
- **Vote Encryption** - Secure vote storage and verification
- **OTP Expiration** - Time-limited one-time passwords
- **CSRF Protection** - Built-in Laravel CSRF protection
- **SQL Injection Prevention** - Parameterized queries and ORM protection

### Performance Optimizations
- **Election Caching** - Redis-based caching for active elections
- **Database Indexing** - Optimized queries with strategic indexes
- **Queue System** - Asynchronous email sending and background jobs
- **Eager Loading** - Optimized database queries to prevent N+1 problems

## 📋 Requirements

- **PHP** >= 8.2
- **Composer** >= 2.0
- **Node.js** >= 18.x
- **NPM** >= 9.x
- **SQLite** (default) or MySQL/PostgreSQL
- **Redis** (optional, for caching)

## 🛠️ Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd digivote
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Environment Variables

Edit `.env` file and configure:

```env
APP_NAME=DIGIVOTE
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database (SQLite by default)
DB_CONNECTION=sqlite

# Mail Configuration (for OTP emails)
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@example.com
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS=noreply@digivote.com
MAIL_FROM_NAME="${APP_NAME}"

# Google OAuth (optional)
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"

# Queue Configuration
QUEUE_CONNECTION=database

# Cache Configuration
CACHE_STORE=database
```

### 5. Database Setup

```bash
# Create SQLite database file
touch database/database.sqlite

# Run migrations
php artisan migrate

# (Optional) Seed database with sample data
php artisan db:seed
```

### 6. Build Frontend Assets

```bash
npm run build
```

## 🚀 Running the Application

### Development Mode

```bash
# Start all services (server, queue, logs, vite)
composer dev
```

This will start:
- Laravel development server (http://localhost:8000)
- Queue worker for background jobs
- Laravel Pail for real-time logs
- Vite development server for hot module replacement

### Individual Services

```bash
# Start Laravel server only
php artisan serve

# Start queue worker
php artisan queue:listen

# Start Vite dev server
npm run dev

# Watch logs
php artisan pail
```

### Production Mode

```bash
# Build assets for production
npm run build

# Start queue worker as daemon
php artisan queue:work --daemon

# Configure your web server (Apache/Nginx) to point to /public
```

## 📁 Project Structure

```
digivote/
├── app/
│   ├── Console/Commands/      # Artisan commands
│   ├── Helpers/               # Helper functions and utilities
│   ├── Http/
│   │   ├── Controllers/       # Application controllers
│   │   ├── Middleware/        # Custom middleware
│   │   └── Requests/          # Form request validation
│   ├── Mail/                  # Email templates
│   ├── Models/                # Eloquent models
│   ├── Services/              # Business logic services
│   └── View/Components/       # Blade components
├── config/                    # Configuration files
├── database/
│   ├── migrations/            # Database migrations
│   └── factories/             # Model factories
├── public/                    # Public assets
├── resources/
│   ├── css/                   # Stylesheets
│   ├── js/                    # JavaScript files
│   └── views/                 # Blade templates
├── routes/                    # Route definitions
└── tests/                     # Test files
```

## 🔧 Configuration

### Admin Account Setup

Create an admin user via Tinker:

```bash
php artisan tinker
```

```php
$user = App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'is_admin' => true,
    'email_verified_at' => now(),
]);
```

### Admin Kill Code

Set the admin kill code in `.env`:

```env
ADMIN_KILL_CODE=your-secure-code-here
```

This code is required for sensitive admin operations like managing elections.

### Queue Configuration

For production, use a supervisor to keep the queue worker running:

```bash
php artisan queue:work --tries=3 --timeout=90
```

### Cache Configuration

Clear caches when needed:

```bash
# Clear application cache
php artisan cache:clear

# Clear election-specific cache
php artisan election:clear-cache

# Clear config cache
php artisan config:clear

# Clear route cache
php artisan route:clear

# Clear view cache
php artisan view:clear
```

## 📧 Email Configuration

The system sends OTP emails for enrollment verification. Configure your mail settings in `.env`:

### Using Gmail

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

### Using Mailtrap (Development)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
```

## 🧪 Testing

```bash
# Run all tests
composer test

# Run specific test file
php artisan test --filter=VotingTest

# Run with coverage
php artisan test --coverage
```

## 📊 Database Schema

### Key Tables

- **users** - User accounts (voters and admins)
- **elections** - Election configurations
- **positions** - Voting positions (President, VP, etc.)
- **candidates** - Candidate information
- **votes** - Encrypted vote records
- **colleges** - College/department organization
- **party_lists** - Political parties
- **platforms** - Candidate platforms
- **voter_lists** - Eligible voter lists
- **enrollment_otps** - OTP verification records
- **audit_logs** - System audit trail

## 🔐 Security Best Practices

1. **Never commit `.env` file** - Contains sensitive credentials
2. **Use strong admin kill codes** - Protect sensitive operations
3. **Enable HTTPS in production** - Encrypt data in transit
4. **Regular backups** - Backup database and uploaded files
5. **Update dependencies** - Keep Laravel and packages up to date
6. **Monitor logs** - Check `storage/logs` for suspicious activity
7. **Rate limiting** - Already configured for auth and OTP endpoints
8. **Validate uploads** - File validation is implemented for images and documents

## 🚨 Troubleshooting

### Common Issues

**Queue jobs not processing:**
```bash
php artisan queue:restart
php artisan queue:listen
```

**Permission errors:**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

**Cache issues:**
```bash
php artisan optimize:clear
```

**Database locked (SQLite):**
```bash
# Check for long-running processes
php artisan queue:restart
```

## 📝 License

This project is licensed under the MIT License.

## 👥 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 🙏 Acknowledgments

- Built with [Laravel 12](https://laravel.com)
- UI powered by [Tailwind CSS](https://tailwindcss.com)
- Authentication via [Laravel Breeze](https://laravel.com/docs/breeze)
- PDF generation with [DomPDF](https://github.com/barryvdh/laravel-dompdf)

## 📞 Support

For issues and questions, please open an issue on GitHub.

---

**Made with ❤️ for secure digital democracy**
