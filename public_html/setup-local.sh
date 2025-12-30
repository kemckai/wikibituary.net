#!/bin/bash

# Local Development Setup Script for Wikibituary
echo "🚀 Setting up Wikibituary for local development..."
echo ""

# Check if MySQL is running
if ! mysql -u root -e "SELECT 1" > /dev/null 2>&1; then
    echo "⚠️  MySQL server doesn't appear to be running or accessible."
    echo "   Please start MySQL first:"
    echo "   - macOS: brew services start mysql"
    echo "   - Or: mysql.server start"
    echo ""
    read -p "Press Enter to continue anyway, or Ctrl+C to exit..."
fi

# Create database
echo "📦 Creating local database..."
mysql -u root <<EOF
CREATE DATABASE IF NOT EXISTS wikibituary_dev;
USE wikibituary_dev;
EOF

if [ $? -eq 0 ]; then
    echo "✅ Database created successfully"
else
    echo "❌ Failed to create database. You may need to:"
    echo "   1. Start MySQL server"
    echo "   2. Use different credentials (edit config/database.local.php)"
    exit 1
fi

# Import schema
echo "📥 Importing database schema..."
if [ -f "database_schema.sql" ]; then
    mysql -u root wikibituary_dev < database_schema.sql
    if [ $? -eq 0 ]; then
        echo "✅ Schema imported successfully"
    else
        echo "❌ Failed to import schema"
        exit 1
    fi
else
    echo "⚠️  database_schema.sql not found"
fi

# Copy local config
echo "⚙️  Setting up local database configuration..."
if [ -f "config/database.local.php" ]; then
    cp config/database.php config/database.production.php 2>/dev/null
    cp config/database.local.php config/database.php
    echo "✅ Local configuration activated"
    echo ""
    echo "⚠️  IMPORTANT: Your production config has been backed up to:"
    echo "   config/database.production.php"
    echo ""
    echo "To switch back to production, run:"
    echo "   cp config/database.production.php config/database.php"
else
    echo "⚠️  config/database.local.php not found"
fi

echo ""
echo "✅ Setup complete!"
echo ""
echo "Next steps:"
echo "1. Start the PHP server: php serve.php"
echo "2. Visit: http://localhost:8002"
echo "3. Test database: php db-test.php"
echo ""

