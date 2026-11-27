# DIGIVOTE

A secure, modern online voting system built with Laravel 12 for conducting digital elections with real-time results and comprehensive audit trails.

## 🚀 Features

### Core Functionality
- **Secure Voting System** - One-time voting with cryptographic verification
- **Multi-Candidate Selection** - Support for positions requiring multiple selections (e.g., P.R.O. with 2 selections)
- **Real-time Results** - Live election results with detailed analytics
- **College-Wise Analytics** - Vote breakdown by college for each candidate
- **Multi-Election Support** - Manage multiple elections simultaneously
- **Role-Based Access Control** - Admin and voter roles with granular permissions
- **Email OTP Verification** - Secure enrollment verification with attempt limits
- **Google OAuth Integration** - Streamlined authentication with Firebase and profile completion
- **PDF Export** - Generate professional election result reports with anonymous mode
- **CSV Export** - Export detailed voting data and voter information for analysis

### Admin Features
- **Election Management** - Create, publish, open, close, and extend elections
- **Candidate Management** - Add candidates with photos, platforms, and party affiliations
- **Position Management** - Configure voting positions with customizable max selections (1-10)
- **College/Department Management** - Organize voters by college or department
- **User Management** - Manage voter accounts and permissions
- **Party List Management** - Create and manage political parties
- **Platform Management** - Define candidate platforms and manifestos
- **Voter List Import** - Bulk import eligible voters via XLSX
- **Student ID Verification** - PDF-based student ID extraction and validation
- **Turnout Analytics** - Track voter participation by college with detailed breakdowns
- **Anonymous Export** - Generate PDF reports hiding party affiliations for privacy
- **Detailed Voter Export** - CSV export with complete voting records (headerless for Excel Find)
- **Audit Logs** - Complete audit trail of all system activities

### Security Features
- **Admin Kill Code** - Additional security layer for sensitive admin operations
- **OTP Attempt Limits** - Maximum 5 attempts to prevent brute force attacks
- **Firebase ID Token Validation** - Secure Google OAuth implementation
- **Rate Limiting** - Protection against brute force and spam attacks
- **Session Management** - Secure session handling with database storage
- **Vote Encryption** - Secure vote storage and verification
- **OTP Expiration & Auto-Deletion** - Time-limited OTPs deleted after successful registration
- **CSRF Protection** - Built-in Laravel CSRF protection
- **SQL Injection Prevention** - Parameterized queries and ORM protection
- **Vote Confirmation Code** - 6-digit verification code for vote submission

### Performance Optimizations
- **Election Caching** - Redis/database-based caching for active elections (5 min) and closed elections (1 hour)
- **Vote Statistics Caching** - Cached user votes and election data for faster page loads
- **Database Indexing** - Optimized queries with strategic indexes
- **Single-Query Vote Counting** - Optimized vote statistics with grouped queries
- **Queue System** - Asynchronous email sending and background jobs
- **Eager Loading** - Optimized database queries to prevent N+1 problems
- **College Breakdown Optimization** - Single query for all candidate vote distributions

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

# Google OAuth (Firebase)
GOOGLE_CLIENT_ID=your-firebase-client-id
GOOGLE_CLIENT_SECRET=your-firebase-client-secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"

# Firebase Configuration (for Google Sign-In)
VITE_FIREBASE_API_KEY=your-firebase-api-key
VITE_FIREBASE_AUTH_DOMAIN=your-project.firebaseapp.com
VITE_FIREBASE_PROJECT_ID=your-project-id
VITE_FIREBASE_STORAGE_BUCKET=your-project.appspot.com
VITE_FIREBASE_MESSAGING_SENDER_ID=your-sender-id
VITE_FIREBASE_APP_ID=your-app-id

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

## 🆕 Recent Updates (v2.0 - January 2026)

### Multi-Candidate Selection System
- Positions now support configurable multiple selections (1-10 candidates per position)
- Checkbox-based ballot interface with real-time selection counter
- Example: P.R.O. position can allow voters to select 2 candidates
- Validation ensures voters stay within configured limits
- Complete vote summary displays all selected candidates

### Enhanced Results Analytics
- **College-Wise Breakdown**: Each candidate shows vote distribution across all colleges
- **Turnout Tracking**: Per-position and per-college voter participation statistics
- **Anonymous Mode**: PDF export option to hide party affiliations for unbiased reporting
- **Custom Total**: Support for custom voter total in percentage calculations
- **Detailed Export**: CSV export of complete voting records (headerless format for Excel Find accuracy)

### Google Authentication Enhancements
- Secure Firebase OAuth implementation with server-side token validation
- Multi-step profile completion for new Google users
- Automatic account linking for existing email users
- Temporary password generation for backup login
- Welcome emails with credentials sent immediately

### Security Improvements
- OTP attempt limits (max 5) to prevent brute force attacks
- Automatic OTP deletion after successful registration (privacy enhancement)
- Enhanced session management for OAuth flows
- Server-side validation for all authentication flows
- Vote confirmation codes for double-verification

### Database Changes
- Added `max_selections` column to `positions` table (default: 1, range: 1-10)
- Enhanced vote tracking with abstention support per position
- Improved college-specific vote analytics

For detailed changelog, see commit history from `fdb6593` to `800febc` (13 commits).

## 📊 Database Schema

### Key Tables

- **users** - User accounts (voters and admins) with Google OAuth support
- **elections** - Election configurations with lifecycle management
- **positions** - Voting positions with configurable max_selections (1-10)
- **candidates** - Candidate information with party and college affiliations
- **votes** - Encrypted vote records with abstention support
- **colleges** - College/department organization for filtering
- **party_lists** - Political parties and affiliations
- **platforms** - Candidate platforms and manifestos
- **voter_lists** - Eligible voter lists per college
- **enrollment_otps** - OTP verification records with attempt tracking
- **audit_logs** - System audit trail with detailed action logging
- **user_lists** - Student enrollment lists for turnout calculations
- **student_list_entries** - Individual student records from uploads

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
