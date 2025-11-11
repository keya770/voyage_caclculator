# Voyage Calculator - Laravel Maritime Freight Intelligence Platform

## 🚢 Project Overview

Professional maritime freight intelligence platform built with **Laravel** for accurate maritime route calculation, freight rate management, and voyage planning.

## ✨ Features

- ✅ **Maritime Route Visualization** with interactive maps (Leaflet.js)
- ✅ **Freight Rate Management** with comprehensive tracking
- ✅ **Port Management** with coordinates and LOCODE support
- ✅ **Vessel Class Management** for different ship types
- ✅ **Water Body Tracking** for major maritime regions
- ✅ **Quote Calculator** for instant freight quotes
- ✅ **Market Data Analytics** with trends and insights
- ✅ **User Authentication** with role-based access control
- ✅ **Admin Panel** for platform management
- ✅ **RESTful API** endpoints

## 🛠️ Technology Stack

- **PHP 8.1+**
- **Laravel 10.x**
- **MySQL 8.0+**
- **Leaflet.js** - Interactive maps
- **Tailwind CSS** - Modern UI styling
- **Alpine.js** - Lightweight JavaScript framework
- **GeoPHP & GeoTools** - Geographic calculations

## 📋 Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL 8.0+
- Node.js & NPM (optional, for asset compilation)
- Web server (Apache/Nginx) or PHP built-in server

## 🚀 Quick Start

### 1. Clone and Install Dependencies

```bash
# Navigate to project directory
cd voyage-calculator

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 2. Database Configuration

Create MySQL database:

```sql
CREATE DATABASE voyage_calculator CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Update `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=voyage_calculator
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Run Migrations and Seeders

```bash
# Run database migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed
```

### 4. Start Development Server

```bash
# Start Laravel development server
php artisan serve
```

The application will start on `http://localhost:8000`

## 📡 Key Routes

### Public Routes
- `/` - Welcome page
- `/login` - User login
- `/register` - User registration
- `/sea-route-map` - Sea route map visualization

### Authenticated Routes
- `/dashboard` - Main dashboard
- `/quote` - Quote calculator
- `/route-visualization` - Interactive route visualization
- `/analytics` - Market analytics
- `/freight-rates` - Freight rate management
- `/ports` - Port management
- `/vessel-classes` - Vessel class management
- `/water-bodies` - Water body management

### Admin Routes
- `/admin` - Admin dashboard
- `/admin/users` - User management
- `/admin/ports` - Port management
- `/admin/vessels` - Vessel management
- `/admin/statistics` - Platform statistics

## 🔧 API Endpoints

### Sea Route API

**Get Maritime Route**
```
GET /api/sea-route?lat1=31.2304&lon1=121.4737&lat2=1.3521&lon2=103.8198
```

**Get Quote**
```
POST /api/quote
Content-Type: application/json

{
  "pol": "Shanghai",
  "pod": "Singapore",
  "vessel_class": "Panamax",
  "cargo_quantity": 50000
}
```

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/        # Application controllers
│   └── Middleware/         # Custom middleware
├── Models/                 # Eloquent models
├── Services/               # Business logic services
└── Helpers/                # Helper functions

resources/
├── views/                  # Blade templates
│   ├── layouts/           # Layout templates
│   ├── auth/              # Authentication views
│   └── admin/             # Admin views
└── css/                   # Stylesheets

routes/
├── web.php                # Web routes
└── api.php                # API routes

database/
├── migrations/            # Database migrations
└── seeders/              # Database seeders

public/
├── css/                  # Compiled CSS
├── js/                   # JavaScript files
└── data/                 # Static data files
```

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter SeaRouteTest
```

## 🔐 Default Credentials

After seeding the database:

**Admin User:**
- Email: `admin@shipbroker.com`
- Password: `password`

**Regular User:**
- Email: `user@example.com`
- Password: `password`

## 📚 Documentation

Additional documentation is available in the `docs/` directory:

- `MARITIME_ROUTE_GUIDE.md` - Route calculation guide
- `SEA_ROUTE_SETUP.md` - Sea route setup instructions
- `SETUP_GUIDE.md` - Detailed setup guide
- `PORT_PAIRS_FOR_TESTING.md` - Test port pairs

## 🐛 Troubleshooting

### Database Connection Issues

Check MySQL is running and credentials are correct in `.env` file.

### Permission Issues

```bash
# Set proper permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Cache Issues

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 🚀 Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Set up proper web server configuration

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Create Pull Request

---

**Built with ❤️ using Laravel**
