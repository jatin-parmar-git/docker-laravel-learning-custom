# Laravel Multi-Guard Authentication with Docker

A Laravel application with separate authentication systems for customers and administrators, featuring web interfaces and REST API endpoints for mobile applications.

## Features

- **Customer Web Interface** - Laravel Breeze authentication for customers
- **Admin Panel** - Separate admin interface with dedicated login and dashboard
- **REST API** - Laravel Sanctum for mobile app authentication
- **Docker Environment** - Complete containerized development setup
- **Multi-Guard Authentication** - Separate guards for web, admin, and API access

## Architecture

### Authentication Guards
- **Web Guard**: Session-based authentication for customers
- **Admin Guard**: Session-based authentication for administrators  
- **API Guard**: Token-based authentication (Sanctum) for mobile apps

### User Types
- **Customer (`type: user`)**: Can access customer web interface only
- **Admin (`type: admin`)**: Can access both admin panel and customer interface

## Prerequisites

- Docker and Docker Compose
- Git

## Project Setup

### 1. Clone the Repository
```bash
git clone <repository-url>
cd docker-laravel-learning-custom
```

### 2. Build and Start Docker Containers
```bash
# Build and start all services
docker compose up -d

# Install PHP dependencies
docker compose run --rm composer install

# Install Node.js dependencies
docker compose run --rm npm install

# Build frontend assets
docker compose run --rm npm run build
```

### 3. Environment Configuration
```bash
# Copy environment file (if not already present)
cp src/.env.example src/.env

# Generate application key
docker compose run --rm artisan key:generate
```

### 4. Database Setup
```bash
# Run migrations
docker compose run --rm artisan migrate

# Seed database with test users
docker compose run --rm artisan db:seed --class=AdminUserSeeder
```

## Services

The application runs the following Docker services:

- **Web Server (Nginx)**: Port 8000
- **PHP-FPM**: Backend processing
- **MySQL**: Database (Port 3306 - development only)
- **Redis**: Caching and sessions (Port 6379 - development only)
- **Node.js**: Asset compilation and hot reload (Port 5173)

## Usage

### Access Points

#### Customer Interface
- **Homepage**: http://localhost:8000/
- **Customer Login**: http://localhost:8000/login
- **Customer Registration**: http://localhost:8000/register
- **Customer Dashboard**: http://localhost:8000/dashboard

#### Admin Interface
- **Admin Login**: http://localhost:8000/admin/login (or http://localhost:8000/admin/)
- **Admin Dashboard**: http://localhost:8000/admin/dashboard

#### API Endpoints
- **Base URL**: http://localhost:8000/api/v1/
- **Login**: `POST /api/v1/login`
- **Register**: `POST /api/v1/register`
- **User Profile**: `GET /api/v1/user` (requires Bearer token)

### Test Credentials

#### Admin User
- **Email**: admin@example.com
- **Password**: password
- **Access**: Admin panel + Customer interface

#### Customer User
- **Email**: customer@example.com  
- **Password**: password
- **Access**: Customer interface only

### API Usage Example

```bash
# Login and get token
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{"email":"customer@example.com","password":"password"}'

# Use token for authenticated requests
curl -X GET http://localhost:8000/api/v1/user \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Development Commands

### Laravel Artisan Commands
```bash
# Run artisan commands
docker compose run --rm artisan <command>

# Examples:
docker compose run --rm artisan migrate
docker compose run --rm artisan make:controller ExampleController
docker compose run --rm artisan cache:clear
```

### Composer Commands
```bash
# Install packages
docker compose run --rm composer require package/name

# Update dependencies
docker compose run --rm composer update
```

### NPM Commands
```bash
# Install packages
docker compose run --rm npm install package-name

# Development build with watch
docker compose run --rm npm run dev

# Production build
docker compose run --rm npm run build
```

### Database Operations
```bash
# Create migration
docker compose run --rm artisan make:migration create_example_table

# Run migrations
docker compose run --rm artisan migrate

# Rollback migrations
docker compose run --rm artisan migrate:rollback

# Create seeder
docker compose run --rm artisan make:seeder ExampleSeeder

# Run specific seeder
docker compose run --rm artisan db:seed --class=ExampleSeeder
```

## File Structure

```
├── docker-compose.yaml          # Docker services configuration
├── dockerfiles/                 # Custom Docker images
├── nginx/                       # Nginx configuration
├── env/                         # Environment variables
└── src/                         # Laravel application
    ├── app/
    │   ├── Http/
    │   │   ├── Controllers/
    │   │   │   ├── Api/         # API controllers
    │   │   │   └── Admin/       # Admin controllers
    │   │   └── Middleware/      # Custom middleware
    │   └── Models/              # Eloquent models
    ├── config/                  # Laravel configuration
    ├── database/
    │   ├── migrations/          # Database migrations
    │   └── seeders/            # Database seeders
    ├── resources/
    │   └── views/
    │       ├── admin/          # Admin panel views
    │       ├── auth/           # Customer auth views
    │       └── components/     # Blade components
    └── routes/
        ├── web.php             # Customer web routes
        ├── admin.php           # Admin panel routes
        ├── api.php             # API routes
        └── auth.php            # Authentication routes
```

## Production Deployment

For production deployment, make the following changes:

### 1. Update docker-compose.yaml
- Remove `node` service (no need for dev server)
- Remove exposed database and redis ports
- Add proper environment variables

### 2. Build Assets
```bash
docker compose run --rm npm run build
```

### 3. Optimize Laravel
```bash
docker compose run --rm artisan config:cache
docker compose run --rm artisan route:cache
docker compose run --rm artisan view:cache
docker compose run --rm artisan optimize
```

### 4. Environment Variables
```bash
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

## Troubleshooting

### File Permissions
If you encounter file permission issues:
```bash
sudo chown -R "$(whoami)":"$(id -gn)" src/
```

### Container Issues
```bash
# Stop all containers
docker compose down

# Rebuild containers
docker compose up -d --build

# View logs
docker compose logs [service-name]
```

### Clear Caches
```bash
docker compose run --rm artisan cache:clear
docker compose run --rm artisan config:clear
docker compose run --rm artisan route:clear
docker compose run --rm artisan view:clear
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).