# Quick Setup Instructions

## Current Status: ❌ Database Not Configured

The database credentials are still using placeholders. You need to update them with your actual Hostinger credentials.

## Step-by-Step Setup

### 1. Get Your Hostinger Database Credentials

1. **Login to Hostinger hPanel**
2. Navigate to **"MySQL Databases"** (in the Databases section)
3. You'll see your database information

### 2. Open and Edit `config/database.php`

Find these lines (lines 4-6):

```php
private $host = "localhost";
private $db_name = "u123456789_wikibituary";  // ← Change this
private $username = "u123456789_wikibituary_user";  // ← Change this
private $password = "YourActualPassword123!";  // ← Change this
```

### 3. Replace with Your Actual Values

Example of what your values might look like:
```php
private $host = "localhost";
private $db_name = "u987654321_wikibituary";
private $username = "u987654321_wikibituary_user";
private $password = "MySecurePassword123!";
```

### 4. Save and Test

1. **Test database connection:**
   ```bash
   php db-test.php
   ```
   Or visit: `http://localhost:8002/db-test.php`

2. **Create admin user:**
   ```bash
   php setup-admin.php
   ```
   Or visit: `http://localhost:8002/setup-admin.php`

## Expected Files Structure

After setup, you should have:
```
wikibituary/
├── config/
│   └── database.php          ← Update this file
├── db-test.php               ← Test connection
├── setup-admin.php           ← Create admin user
└── ...
```

## Troubleshooting

### Error: "Access denied"
- Double-check username and password in `config/database.php`
- Make sure there are no extra spaces
- Verify credentials in Hostinger hPanel

### Error: "Unknown database"
- Database doesn't exist yet
- Create it in Hostinger hPanel → MySQL Databases
- Then import the `database_schema.sql` file

### Still Having Issues?
1. Check Hostinger database credentials match exactly
2. Ensure database is created in hPanel
3. Verify user has permissions on the database

## After Setup

Once database is configured:
1. ✅ Run `db-test.php` - should show green checkmarks
2. ✅ Run `setup-admin.php` - creates admin user
3. ✅ Visit `index.php` - test signup/login

## Admin Login Credentials (After Setup)

- **Username:** admin
- **Password:** password
- **Email:** admin@wikibituary.com

⚠️ **Change this password immediately in production!**
