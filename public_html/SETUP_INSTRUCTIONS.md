# Wikibituary Setup Instructions for Hostinger

## 🔧 Step-by-Step Setup Guide

### Step 1: Database Setup in Hostinger hPanel

1. **Login to Hostinger hPanel**
2. **Go to Databases** → MySQL Databases
3. **Create a new database** (e.g., `u123456789_wikibituary`)
4. **Create a new user** (e.g., `u123456789_wikibituary_user`)
5. **Set a strong password** for the user
6. **Assign the user to the database** with ALL privileges

### Step 2: Update Database Configuration

Edit `config/database.php` and replace these values with YOUR actual values:

```php
private $host = "localhost"; // Keep as localhost for Hostinger
private $db_name = "u123456789_wikibituary"; // YOUR database name
private $username = "u123456789_wikibituary_user"; // YOUR username
private $password = "YourActualPassword123!"; // YOUR password
```

### Step 3: Upload Database Schema

1. **Go to phpMyAdmin** in hPanel
2. **Select your database**
3. **Click Import tab**
4. **Choose file** `database_schema.sql`
5. **Click Go** to import

### Step 4: Upload Files to Hostinger

Upload these files/folders to your public_html directory:

```
public_html/
├── api/
│   ├── signup.php
│   ├── login.php
│   └── social-auth.php
├── assets/
│   ├── js/
│   │   ├── signup-modal.js
│   │   └── live-chat.js
│   └── css/
├── config/
│   └── database.php (UPDATE THIS WITH YOUR CREDENTIALS)
├── models/
│   └── User.php
├── index.php
├── dashboard.php
├── header.php
├── footer.php
├── logout.php
└── ... (all other files)
```

### Step 5: Test the Connection

1. **Visit:** `yourdomain.com/setup-database.php`
2. **Verify:** Database connection and table structure
3. **Test:** User creation functionality

### Step 6: Test Signup

1. **Visit:** `yourdomain.com/test-signup.php`
2. **Run:** All automated tests
3. **Check:** Console for any errors

### Step 7: Test Manual Signup

1. **Visit:** `yourdomain.com/index.php`
2. **Click:** "Sign Up" button
3. **Fill form** and submit
4. **Verify:** Redirects to dashboard

## 🔍 Troubleshooting

### Database Connection Issues

**Error:** "Database connection failed"
**Solution:**
- Verify database name, username, and password in `config/database.php`
- Ensure database exists in hPanel
- Check user has proper permissions

### Table Not Found Errors

**Error:** "Table 'users' doesn't exist"
**Solution:**
- Import `database_schema.sql` into your database
- Use phpMyAdmin to verify tables were created

### File Permission Issues

**Error:** "Permission denied"
**Solution:**
- Set folder permissions to 755
- Set file permissions to 644
- Contact Hostinger support if issues persist

### CORS Errors in Browser

**Error:** "CORS policy blocked"
**Solution:**
- Already handled in API files with proper headers
- Check that `Access-Control-Allow-Origin` headers are present

## 📝 Quick Test Checklist

- [ ] Database created in hPanel
- [ ] Database user created and assigned
- [ ] `database_schema.sql` imported successfully
- [ ] `config/database.php` updated with correct credentials
- [ ] All files uploaded to public_html
- [ ] `setup-database.php` shows success
- [ ] `test-signup.php` runs without errors
- [ ] Manual signup form works on index.php

## 🎯 Expected Results

When everything is set up correctly:

1. **Visit index.php** → See Wikibituary homepage
2. **Click Sign Up** → Modal opens
3. **Fill form** → Validation works
4. **Submit** → Loading state shows
5. **Success** → Redirects to dashboard
6. **Dashboard** → Shows user information

## 🆘 Still Having Issues?

1. **Check browser console** (F12) for JavaScript errors
2. **Check PHP error logs** in hPanel
3. **Run test files** to isolate issues
4. **Contact Hostinger support** for database issues
