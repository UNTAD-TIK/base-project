# Base Project with Filament Admin Panel

A Laravel-based project featuring Filament admin panel integration, built with modern technologies for rapid application development.

## Tech Stack

- **PHP 8.4**
- **Laravel 12.x**
- **Filament 4.x** - Modern admin panel framework
- **MySQL 8.0**
- **Docker** (via Laravel Sail)
- **Vite** for asset bundling
- **Filament Shield 4.x** - handle `Policies` and `Permissions for your Filament Panels

## Features

- 🛠 Ready-to-use admin panel with Filament
- 🐳 Docker-based development environment
- 🔐 Authentication system
- 📱 Responsive dashboard interface
- 🎨 Clean, maintainable architecture
- 📦 Easy deployment with Sail

## Quick Start

### Prerequisites

- Docker & Docker Compose
- PHP 8.4+
- Composer
- Node.js & npm

### Installation

1. **Clone & Install Dependencies**
   ```bash
   # Set up Sail alias (optional but recommended)
   alias sail='[ -f sail ] && sh sail || sh vendor/bin/sail'

   git clone <repository-url>
   cd base-project
   
   # If you have Composer installed locally
   composer install
   
   # If you dont have Composer locally, use the Composer image
   docker run --rm \
       -u "$(id -u):$(id -g)" \
       -v "$(pwd):/var/www/html" \
       -w /var/www/html \
       laravelsail/php84-composer:latest \
       composer install --ignore-platform-reqs
   
   # Then start Sail and run migrations
   sail up -d
   sail artisan key:generate
   sail artisan migrate
   ```

2. **Environment Setup**
   ```bash
   cp .env.example .env
   sail up -d

   # Generate app key and run migrations
   sail artisan key:generate
   sail artisan migrate
   
   # Install & build frontend assets
   npm install
   npm run dev
   ```

3. **Create Admin User**
   ```bash
   sail artisan make:filament-user
   ```
   Follow the prompts to create your admin credentials.

### Development

1. **Start Environment**
   ```bash
   # Start Docker services
   sail up -d
   
   # Run Vite development server
   npm run dev
   ```

2. **Access Points**
   - Admin Panel: http://localhost/admin
   - phpMyAdmin: http://localhost:8080

## Project Structure

```
├── app/
│   ├── Filament/           # Admin panel components
│   │   └── Admin/
│   │       ├── Pages/
│   │       ├── Resources/  # CRUD resources
│   │       └── Widgets/    # Dashboard widgets
│   ├── Http/
│   └── Models/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
└── resources/
    ├── css/
    ├── js/
    └── views/
```

## Docker Services

The project includes several containerized services:

- **Laravel Application** (PHP 8.4)
- **MySQL 8.0** - Primary database
- **phpMyAdmin** - Database management interface

## Available Commands

```bash
# Docker Operations
sail up -d           # Start containers
sail down            # Stop containers
sail artisan ...     # Run Artisan commands

# Development
npm run dev         # Start Vite server
npm run build       # Build for production

# Database
sail artisan migrate          # Run migrations
sail artisan db:seed          # Run seeders
sail artisan migrate:fresh    # Reset & re-run migrations
```

## Troubleshooting

### Common Issues

1. **Docker Connection Issues**
   ```bash
   # Reset all containers and volumes
   sail down --volumes
   sail up -d
   ```

2. **Database Connection Errors**
   - Check .env database credentials
   - Ensure MySQL container is running:
     ```bash
     sail ps
     ```

3. **Admin Panel Access Issues**
   - Clear config & cache:
     ```bash
     sail artisan config:clear
     sail artisan cache:clear
     ```
   - Verify routes are registered:
     ```bash
     sail artisan route:list | grep admin
     ```

### Development Tips

1. **Custom Filament Resources**
   ```bash
   sail artisan make:filament-resource YourModel
   ```

2. **Adding Widgets**
   ```bash
   sail artisan make:filament-widget DashboardStats
   ```

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
