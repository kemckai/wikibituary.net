# Local Development Setup Guide

## Quick Start

### Option 1: Automated Setup (Recommended)
```bash
cd /Users/spectorclef/Documents/DEV/wikibituary.net/public_html
./setup-local.sh
```

### Option 2: Manual Setup

#### 1. Start MySQL Server
```bash
# macOS with Homebrew
brew services start mysql

# Or if installed differently
mysql.server start
```

#### 2. Create Local Database
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS wikibituary_dev;"
```

#### 3. Import Database Schema
```bash
# Update the schema to use wikibituary_dev instead of wikibituary
sed 's/USE wikibituary;/USE wikibituary_dev;/' database_schema.sql | mysql -u root
```

#### 4. Switch to Local Database Config
```bash
# Backup production config
cp config/database.php config/database.production.php

# Use local config
cp config/database.local.php config/database.php
```

#### 5. Update Local Database Credentials (if needed)
Edit `config/database.php` and update:
- `$username` - usually "root" for local
- `$password` - usually empty "" for local root

#### 6. Test Database Connection
```bash
php db-test.php
```

#### 7. Start Development Server
```bash
php serve.php
```

#### 8. Access Website
- **Website**: http://localhost:8002
- **API**: http://localhost:8002/api/plans

## Current Status

✅ **PHP Server**: Running on http://localhost:8002
⚠️ **Database**: Needs local MySQL setup or use Hostinger remote database

## Database Options

### Option A: Local Development Database
- Use `config/database.local.php` (already created)
- Requires local MySQL server running
- Database name: `wikibituary_dev`

### Option B: Hostinger Production Database
- Current config in `config/database.php`
- Uses remote Hostinger database
- Requires internet connection

## Troubleshooting

### MySQL Connection Issues
1. **Check MySQL is running:**
   ```bash
   mysql -u root -e "SELECT 1"
   ```

2. **Start MySQL:**
   ```bash
   brew services start mysql
   ```

3. **Check MySQL socket:**
   ```bash
   mysql_config --socket
   ```

### Database Already Exists
If you get "database already exists" error, you can:
- Drop and recreate: `mysql -u root -e "DROP DATABASE wikibituary_dev; CREATE DATABASE wikibituary_dev;"`
- Or just use the existing database

### Permission Issues
If you get permission errors:
- Try with password: `mysql -u root -p`
- Or create a local MySQL user:
  ```sql
  CREATE USER 'wikibituary'@'localhost' IDENTIFIED BY 'password';
  GRANT ALL PRIVILEGES ON wikibituary_dev.* TO 'wikibituary'@'localhost';
  FLUSH PRIVILEGES;
  ```

## Next Steps After Setup

1. ✅ Test database connection: `php db-test.php`
2. ✅ Create admin user: `php setup-admin.php`
3. ✅ Test API: `curl http://localhost:8002/api/plans`
4. ✅ Visit website: http://localhost:8002

## Switching Between Local and Production

### Use Local Database:
```bash
cp config/database.local.php config/database.php
```

### Use Production Database:
```bash
cp config/database.production.php config/database.php
```

## Development Features

- ✅ PHP 8.4.12 installed
- ✅ Development server script ready
- ✅ Local database config created
- ✅ Setup script available
- ⚠️ MySQL server needs to be started

