# Database Setup Guide

## Quick Setup Steps

### 1. Get Your Hostinger Database Credentials

1. Log into your **Hostinger hPanel**
2. Click on **"MySQL Databases"** in the Databases section
3. You'll see a list of databases and users

### 2. Find Your Database Information

Look for:
- **Database Name**: Usually starts with `u` followed by numbers (e.g., `u123456789_wikibituary`)
- **Database User**: Usually matches database name with `_user` suffix (e.g., `u123456789_wikibituary_user`)
- **Password**: The password you set when creating the database
- **Host**: Usually `localhost` (already set in config)

### 3. Update `config/database.php`

Open `config/database.php` and replace the placeholder values:

```php
private $host = "localhost";
private $db_name = "YOUR_ACTUAL_DATABASE_NAME";      // Replace this
private $username = "YOUR_ACTUAL_USERNAME";          // Replace this
private $password = "YOUR_ACTUAL_PASSWORD";          // Replace this
```

### 4. Create the Database Tables

**Option A: Using phpMyAdmin**
1. Go to hPanel → **phpMyAdmin**
2. Select your database
3. Click **"Import"** tab
4. Upload the `database_schema.sql` file
5. Click **"Go"**

**Option B: Using SQL Command**
1. Go to hPanel → **MySQL Databases**
2. Click **"phpMyAdmin"** next to your database
3. Click **"SQL"** tab
4. Copy and paste the contents of `database_schema.sql`
5. Click **"Go"**

### 5. Test Your Connection

Visit: `http://yourdomain.com/db-test.php`

You should see:
- ✅ Database connected successfully
- ✅ Tables created
- ✅ Subscription plans loaded

## Troubleshooting

### Error: "Access denied for user"
- Check username and password in `config/database.php`
- Verify the user exists in hPanel
- Make sure user has permissions on the database

### Error: "Unknown database"
- Database doesn't exist yet
- Create it in hPanel → MySQL Databases
- Then import the schema

### Error: "Table doesn't exist"
- Database exists but tables are missing
- Import the `database_schema.sql` file

## Example Configuration

```php
// Your actual values might look like:
private $host = "localhost";
private $db_name = "u987654321_wikibituary";
private $username = "u987654321_wikibituary_user";
private $password = "MySecurePass123!@#";
```

## Need Help?

1. Check the error message in `db-test.php`
2. Verify credentials match exactly (case-sensitive)
3. Ensure database is created in hPanel
4. Import the database schema
