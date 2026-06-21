# Task Manager Application

A simple yet powerful Task Manager application built with PHP and MySQL.

## Project Structure

```
task_manager/
├── public/                 # Publicly accessible files (web root)
│   ├── index.php          # Application entry point
│   ├── assets/            # Static files (CSS, JS, images)
│   └── ...
├── src/                   # Application source code
│   ├── bootstrap.php      # Application initialization
│   ├── helpers.php        # Global helper functions
│   ├── api/               # API endpoints
│   └── ...
├── includes/              # Shared includes (config, etc)
│   ├── config.php         # Database configuration
│   ├── header.php         # Header template
│   └── footer.php         # Footer template
├── storage/               # Application data storage
├── tmp/                   # Temporary/debug files (ignored)
├── composer.json          # PHP package management
├── .htaccess              # Apache rewrite rules
├── .gitignore             # Git ignore patterns
└── README.md              # This file
```

## Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- XAMPP installed

### Installation

1. **Clone or download the project**
   ```bash
   cd c:\xampp\htdocs\Task_Manager
   ```

2. **Start MySQL in XAMPP Control Panel**
   - Open `C:\xampp\xampp-control.exe`
   - Click "Start" next to MySQL

3. **Initialize Composer (optional, for future dependencies)**
   ```bash
   composer install
   ```

4. **Setup the database**
   - Visit: http://localhost:8000/setup.php
   - Or run: `php public/setup.php`

### Running the Application

**Using PHP Built-in Server:**
```bash
cd c:\xampp\htdocs\Task_Manager
php -S localhost:8000 -t public
```

Or using Composer script:
```bash
composer run-script start
```

Then visit: http://localhost:8000

## File Organization

### Public Files (`public/`)
- Only files here are publicly accessible via HTTP
- Single entry point: `index.php`
- All assets (CSS, JS, images) should go in `assets/`

### Application Code (`src/`)
- Contains all application logic
- Helper functions in `helpers.php`
- API endpoints in `src/api/`
- Auto-loaded using PSR-4 namespace `App\`

### Includes (`includes/`)
- Shared configuration and templates
- Database connection in `config.php`
- Templates like `header.php`, `footer.php`

### Storage (`storage/`)
- User uploads and generated files
- Session data
- Cache files

### Temporary Files (`tmp/`)
- Debug scripts (debug_*.php)
- Test scripts (test_*.php)
- Should not be committed to git

## Best Practices

1. **Don't edit files in `tmp/` folder** - These are for debugging only
2. **Add new pages** to the root, link them in `public/index.php`
3. **Create reusable code** in `src/` with proper namespace
4. **Keep templates** in `includes/`
5. **Use helper functions** from `src/helpers.php`

## Updating URLs

After reorganization, all links should use:
- Page links: `?page=login` instead of `login.php`
- Assets: `<?php echo asset_path('css/style.css'); ?>` instead of direct paths

## Troubleshooting

### Application not loading
1. Ensure MySQL is running
2. Check `includes/config.php` database settings
3. Clear browser cache (Ctrl+Shift+Delete)

### 404 Errors
- All requests go through `public/index.php`
- Check `.htaccess` is enabled (Apache mod_rewrite)
- Ensure `public/index.php` exists and is readable

### Database Connection Issues
- Start MySQL in XAMPP Control Panel
- Check database name: `task_manager`
- Verify credentials in `includes/config.php`

## Notes

- This project uses a custom autoloader (PSR-4)
- Session management is global (started in `bootstrap.php`)
- All paths use `DIRECTORY_SEPARATOR` for Windows/Unix compatibility
