# 🔧 Database Configuration Guide

## ⚠️ Current Issue

You're trying to use a **bcrypt hash** as the database password. This is incorrect!

- **bcrypt hash** (`$2y$10$...`) = Used for hashing user passwords in the database
- **Database password** = Plain text password for MySQL connection

## How to Get Your Correct Credentials

### Step 1: Login to Hostinger hPanel

1. Go to: https://hpanel.hostinger.com/
2. Login with your Hostinger account

### Step 2: Navigate to MySQL Databases

1. In hPanel, look for **"MySQL Databases"** section
2. Click on it

### Step 3: Find Your Database Information

You'll see information like:

**Current Databases:**
```
Database Name: u123456789_wikibituary
Database User: u123456789_wikibituary_user
```

### Step 4: Create Database (if not exists)

1. If you don't have a database yet:
   - In "Create Database" section
   - Database name: `wikibituary` (or any name)
   - Click "Create"
   - Note the full database name (starts with `u` followed by numbers)

2. Create a database user:
   - In "Create User" section
   - Username: `wikibituary_user` (or any name)
   - Password: Choose a strong password
   - **WRITE DOWN THIS PASSWORD!**
   - Click "Create"

3. Assign user to database:
   - In "Add User to Database" section
   - Select your user
   - Select your database
   - Check "ALL PRIVILEGES"
   - Click "Add"

### Step 5: Get Your Credentials

Your credentials will look like:

```php
Database Name: u123456789_wikibituary
Username: u123456789_wikibituary_user
Password: ThePasswordYouSet (plain text, not a hash!)
```

### Step 6: Update config/database.php

Edit `config/database.php` lines 4-7:

```php
private $host = "localhost";
private $db_name = "u123456789_wikibituary";  // Your actual database name
private $username = "u123456789_wikibituary_user";  // Your actual username
private $password = "YourActualPlainPasswordHere";  // Your plain text password
```

## Example

**WRONG:**
```php
private $password = "$2y$10$92IXUNpkjO0rOQ5byMi...";  // ❌ This is a bcrypt hash
```

**CORRECT:**
```php
private $password = "MySecurePassword123!";  // ✅ This is your MySQL password
```

## After Configuration

1. **Test connection:**
   ```bash
   php db-test.php
   ```

2. **If successful, create admin user:**
   ```bash
   php setup-admin.php
   ```

## Still Having Issues?

### Error: "Access denied"
- Double-check username and password
- Make sure there are no extra spaces
- Ensure user has permissions on the database

### Error: "Unknown database"
- Database doesn't exist
- Create it in hPanel first

### Don't Have Hostinger Yet?

1. Sign up at: https://www.hostinger.com/
2. Get a hosting plan
3. Follow steps above to create database

## Need Help?

Check these files:
- `QUICK_SETUP.md` - Basic setup guide
- `SETUP_DATABASE_CREDENTIALS.md` - Detailed credential setup
- `db-test.php` - Connection tester
