# Base Project with Filament Admin Panel

A Laravel-based project featuring Filament admin panel integration with comprehensive role and permission management, built with modern technologies for rapid application development.

## Tech Stack

- **PHP 8.4**
- **Laravel 12.x**
- **Filament 4.x** - Modern admin panel framework
- **Filament Shield 4.x** - Role-based access control (Policies & Permissions)
- **MySQL 8.0**
- **Docker** (via Laravel Sail)
- **Vite** for asset bundling

## Features

- 🛠 Ready-to-use admin panel with Filament
- 🔐 Complete authentication system with roles & permissions
- 👮 Role-based access control via Filament Shield
- 🛡️ Automatic policy generation for resources
- 🐳 Docker-based development environment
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
   
   # If you don't have Composer locally, use the Composer image
   docker run --rm \
       -u "$(id -u):$(id -g)" \
       -v "$(pwd):/var/www/html" \
       -w /var/www/html \
       laravelsail/php84-composer:latest \
       composer install --ignore-platform-reqs
   ```

2. **Environment Setup**
   ```bash
   cp .env.example .env
   sail up -d

   # Generate app key
   sail artisan key:generate
   ```

3. **Database & Shield Setup**
   ```bash
   # Run migrations
   sail artisan migrate
   
   # Install Shield (creates roles, permissions, and policies)
   sail artisan shield:install
   
   # Seed database (creates super admin user)
   sail artisan db:seed
   
   # Generate permissions for existing resources
   sail artisan shield:generate --all
   ```

4. **Frontend Assets**
   ```bash
   # Install & build frontend assets
   npm install
   npm run dev
   ```

5. **Default Admin Credentials**
   After running the seeder, you can login with:
   - **Email**: admin@example.com
   - **Password**: password
   
   ⚠️ **Important**: Change these credentials immediately after first login!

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

## Filament Shield Usage

### Understanding Roles & Permissions

Filament Shield automatically generates permissions for your resources with the following pattern:
- `view_any_{resource}` - View list of records
- `view_{resource}` - View single record
- `create_{resource}` - Create new record
- `update_{resource}` - Update existing record
- `delete_{resource}` - Delete record
- `delete_any_{resource}` - Bulk delete records
- `force_delete_{resource}` - Permanently delete
- `force_delete_any_{resource}` - Bulk permanent delete
- `restore_{resource}` - Restore soft-deleted record
- `restore_any_{resource}` - Bulk restore records
- `replicate_{resource}` - Duplicate record

### Common Commands

```bash
# Generate permissions for all resources
sail artisan shield:generate --all

# Generate permissions for specific resource
sail artisan shield:generate --resource=UserResource

# Create a new role via command
sail artisan shield:super-admin

# Publish Shield configuration
sail artisan vendor:publish --tag=filament-shield-config

# Publish Shield translations
sail artisan vendor:publish --tag=filament-shield-translations
```

### Managing Roles & Permissions

1. **Via Admin Panel**
   - Navigate to `/admin/shield/roles`
   - Create, edit, or delete roles
   - Assign permissions to roles
   - Assign roles to users

2. **Programmatically**
   ```php
   use Spatie\Permission\Models\Role;
   use Spatie\Permission\Models\Permission;
   
   // Create role
   $role = Role::create(['name' => 'editor']);
   
   // Assign permissions to role
   $role->givePermissionTo(['view_any_post', 'create_post', 'update_post']);
   
   // Assign role to user
   $user->assignRole('editor');
   
   // Check permission
   if ($user->can('view_any_post')) {
       // User has permission
   }
   ```

### Creating Protected Resources

When creating a new Filament resource, Shield will automatically generate permissions:

```bash
# Create new resource
sail artisan make:filament-resource Post

# Generate permissions for the new resource
sail artisan shield:generate --resource=PostResource
```

### Custom Permissions

You can add custom permissions in your Resource class:

```php
public static function getPermissions(): array
{
    return [
        'view_any',
        'view',
        'create',
        'update',
        'delete',
        'delete_any',
        'publish', // Custom permission
        'unpublish', // Custom permission
    ];
}
```

Then regenerate:
```bash
sail artisan shield:generate --resource=PostResource
```

## Project Structure

```
├── app/
│   ├── Filament/           # Admin panel components
│   │   └── Admin/
│   │       ├── Pages/
│   │       ├── Resources/  # CRUD resources
│   │       │   └── Shield/ # Shield role management
│   │       └── Widgets/    # Dashboard widgets
│   ├── Http/
│   ├── Models/
│   └── Policies/           # Authorization policies
├── database/
│   ├── factories/
│   ├── migrations/
│   │   └── *_create_shield_tables.php  # Shield tables
│   └── seeders/
│       └── DatabaseSeeder.php          # Creates super admin user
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

# Shield Commands
sail artisan shield:install           # Initial Shield setup
sail artisan shield:generate --all    # Generate all permissions
sail artisan shield:super-admin       # Create super admin role
```

## User Roles & Access Control

### Default Roles

After running `shield:install`, you'll have:
- **super_admin** - Full access to everything (bypasses all permissions)
- **panel_user** - Basic panel access

### Creating Custom Roles

1. Via admin panel: `/admin/shield/roles`
2. Via command line:
   ```bash
   sail artisan shield:super-admin
   ```

### Permission Best Practices

1. **Use Super Admin for Development** - Super admin bypasses all permission checks
2. **Create Specific Roles** - Create roles like `editor`, `moderator`, `viewer` based on your needs
3. **Assign Minimal Permissions** - Only give users the permissions they need
4. **Test with Non-Admin Users** - Always test features with regular user accounts
5. **Use Policies** - Shield automatically generates policies for your resources

## Troubleshooting

### Common Issues

1. **Permission Denied Errors**
   ```bash
   # Regenerate permissions
   sail artisan shield:generate --all
   
   # Clear cache
   sail artisan cache:clear
   sail artisan config:clear
   ```

2. **Missing Permissions for New Resource**
   ```bash
   # Generate permissions for specific resource
   sail artisan shield:generate --resource=YourResource
   ```

3. **Super Admin Not Working**
   ```bash
   # Ensure user has super_admin role
   sail artisan tinker
   >>> $user = App\Models\User::find(1);
   >>> $user->assignRole('super_admin');
   ```

4. **Docker Connection Issues**
   ```bash
   # Reset all containers and volumes
   sail down --volumes
   sail up -d
   sail artisan migrate:fresh
   sail artisan shield:install
   sail artisan db:seed
   ```

5. **Database Connection Errors**
   - Check .env database credentials
   - Ensure MySQL container is running:
     ```bash
     sail ps
     ```

6. **Admin Panel Access Issues**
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
   sail artisan shield:generate --resource=YourModelResource
   ```

2. **Adding Widgets**
   ```bash
   sail artisan make:filament-widget DashboardStats
   ```

3. **Check User Permissions**
   ```bash
   sail artisan tinker
   >>> $user = App\Models\User::first();
   >>> $user->getAllPermissions();
   >>> $user->getRoleNames();
   ```

4. **Bypass Permissions During Development**
   
   Add to your User model:
   ```php
   public function canAccessPanel(Panel $panel): bool
   {
       return true; // Remove in production!
   }
   ```

## Security Notes

- **Super Admin Role**: The `super_admin` role bypasses all permission checks. Use carefully.
- **Production Setup**: Remove any permission bypasses before deploying to production.
- **Regular Audits**: Periodically review user roles and permissions.
- **Principle of Least Privilege**: Only grant necessary permissions to users.

## Resources

- [Filament Documentation](https://filamentphp.com/docs)
- [Filament Shield Documentation](https://github.com/bezhanSalleh/filament-shield)
- [Laravel Permissions (Spatie)](https://spatie.be/docs/laravel-permission)
- [Laravel Sail Documentation](https://laravel.com/docs/sail)

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).