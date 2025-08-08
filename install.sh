#!/bin/bash

# SMS Platform Installation Script
echo "🚀 SMS Platform Installation Script"
echo "=================================="

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed. Please install Composer first."
    echo "Visit: https://getcomposer.org/download/"
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed. Please install PHP 8.1 or higher."
    exit 1
fi

# Check PHP version
PHP_VERSION=$(php -r "echo PHP_VERSION;")
echo "✅ PHP Version: $PHP_VERSION"

# Install dependencies
echo "📦 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader

# Copy environment file
if [ ! -f .env ]; then
    echo "📝 Creating environment file..."
    cp .env.example .env
    echo "⚠️  Please edit .env file with your database and SMS API credentials"
else
    echo "✅ Environment file already exists"
fi

# Generate application key
echo "🔑 Generating application key..."
php artisan key:generate

# Create storage directories
echo "📁 Creating storage directories..."
mkdir -p storage/logs
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

# Set permissions
echo "🔒 Setting permissions..."
chmod -R 755 storage bootstrap/cache

# Database setup prompt
echo ""
echo "📊 Database Setup"
echo "=================="
echo "Before proceeding, make sure you have:"
echo "1. Created a MySQL database"
echo "2. Updated the .env file with database credentials"
echo "3. Updated the .env file with SMS API credentials"
echo ""
read -p "Have you completed the above steps? (y/n): " -n 1 -r
echo ""

if [[ $REPLY =~ ^[Yy]$ ]]; then
    echo "🗄️  Running database migrations..."
    php artisan migrate
    
    echo "🌱 Seeding database with initial data..."
    php artisan db:seed
    
    echo ""
    echo "🎉 Installation completed successfully!"
    echo ""
    echo "📋 Default Credentials:"
    echo "======================="
    echo "Admin: admin@smsplatform.com / admin123"
    echo "User:  user@smsplatform.com / user123"
    echo ""
    echo "🌐 Next Steps:"
    echo "=============="
    echo "1. Configure your web server to point to the 'public' directory"
    echo "2. Set up your SMS API webhooks"
    echo "3. Test the application by logging in"
    echo ""
    echo "📖 For detailed instructions, see README.md"
else
    echo ""
    echo "⏸️  Installation paused. Please complete the setup steps and run:"
    echo "   php artisan migrate"
    echo "   php artisan db:seed"
fi