#!/bin/bash
# Task Manager Setup Script
# Initializes the application environment

set -e

echo "=========================================="
echo "   Task Manager - Setup Script"
echo "=========================================="
echo

# Check PHP version
echo "✓ Checking PHP..."
php_version=$(php -v | head -1)
echo "  $php_version"
echo

# Check current directory
if [ ! -f "includes/config.php" ]; then
    echo "❌ Error: This script must be run from the Task Manager root directory"
    exit 1
fi

# Create necessary directories
echo "✓ Creating directories..."
mkdir -p storage
mkdir -p tmp
mkdir -p public/assets/css
mkdir -p public/assets/js
mkdir -p public/assets/images
echo "  Created: storage/, tmp/, public/assets/"
echo

# Set permissions
echo "✓ Setting permissions..."
chmod -R 755 public storage tmp
chmod 644 includes/config.php
chmod 644 composer.json
echo "  Permissions set"
echo

# Show composer status
if [ -f "composer.json" ]; then
    echo "✓ Composer configuration found"
    echo "  Run 'composer install' to install dependencies"
fi
echo

# Database instructions
echo "⚠️  Database Setup Required:"
echo "  1. Start MySQL in XAMPP Control Panel"
echo "  2. Create database: task_manager"
echo "  3. Update includes/config.php with your credentials"
echo

# Start server instructions
echo "✓ Start Development Server:"
echo "  Option 1: composer run-script dev"
echo "  Option 2: php -S localhost:8000 -t public"
echo "  Option 3: php public/setup.php (for guided setup)"
echo

echo "=========================================="
echo "   Setup Complete!"
echo "=========================================="
echo
echo "Visit: http://localhost:8000"
echo
