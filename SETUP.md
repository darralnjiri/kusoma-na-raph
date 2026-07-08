# Setup Guide for Kusoma na Raph - Online Library System

## Prerequisites

Before you start, make sure you have:
- XAMPP (or Laragon) installed
- MySQL server running
- A code editor (VS Code recommended)

## Step-by-Step Setup

### 1. Download and Extract

```bash
# Clone the repository
git clone https://github.com/darralnjiri/kusoma-na-raph.git

# Navigate to project
cd kusoma-na-raph
```

### 2. Start XAMPP/Laragon

- Open XAMPP Control Panel
- Start **Apache** and **MySQL**
- Wait for both to show "Running"

### 3. Copy Project to htdocs

```bash
# For XAMPP (Windows)
C:\xampp\htdocs\kusoma-na-raph

# For XAMPP (Mac)
/Applications/XAMPP/htdocs/kusoma-na-raph

# For Laragon (Windows)
C:\laragon\www\kusoma-na-raph
```

### 4. Create Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click **Databases** tab
3. Create database named: `online_library`
4. Go to **Import** tab
5. Upload file: `database/library.sql`
6. Click **Go** to import

### 5. Create Upload Folders

```bash
# Navigate to project folder
cd kusoma-na-raph

# Create upload directories
mkdir uploads
mkdir uploads/1
mkdir uploads/2
mkdir uploads/3
mkdir uploads/4

# Set permissions (important!)
chmod 777 uploads -R
```

### 6. Configure Database Connection (if needed)

Edit `config/connection.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password
define('DB_NAME', 'online_library');
```

### 7. Access the Application

- **Homepage:** http://localhost/kusoma-na-raph/
- **Student Login:** http://localhost/kusoma-na-raph/login.php
- **Admin Panel:** http://localhost/kusoma-na-raph/admin/login.php

## Test Accounts

### Admin Account
- **Username:** admin
- **Password:** admin123

### Create Student Account
1. Go to Student Login page
2. Click "Register here"
3. Fill in details
4. Select your year level
5. Click Register

## Troubleshooting

### "Connection failed" error
- ✅ Check MySQL is running
- ✅ Verify database credentials in `config/connection.php`
- ✅ Ensure `online_library` database exists

### "File upload failed" error
- ✅ Check upload folder permissions (chmod 777)
- ✅ Verify folder structure exists
- ✅ Check file size limits in php.ini

### "404 Not Found" error
- ✅ Verify project path is correct
- ✅ Check htdocs/www folder location
- ✅ Restart Apache

### "Session" errors
- ✅ Clear browser cookies
- ✅ Restart XAMPP
- ✅ Check PHP session.save_path setting

## File Permissions

Make sure these folders are writable:

```bash
chmod 777 uploads -R
chmod 777 uploads/1
chmod 777 uploads/2
chmod 777 uploads/3
chmod 777 uploads/4
```

## Performance Tips

1. **Compress PDFs** before uploading
2. **Limit file size** to 50MB
3. **Use proper file naming** (no special characters)
4. **Regular backups** of database and uploads
5. **Clean old logs** periodically

## Security Checklist

- ✅ Change admin password (change from `admin123`)
- ✅ Disable directory listing
- ✅ Set proper file permissions
- ✅ Regular security updates
- ✅ Backup database regularly
- ✅ Monitor admin logs

## Next Steps

1. ✅ Upload test documents
2. ✅ Create test student accounts
3. ✅ Test download functionality
4. ✅ Verify feedback system
5. ✅ Check admin dashboard

## Need Help?

Common issues and solutions:

| Issue | Solution |
|-------|----------|
| Can't connect to database | Check MySQL is running, verify credentials |
| Upload not working | Check folder permissions, verify file type |
| Login not working | Clear cookies, check session folder |
| Files not downloading | Verify file path, check upload folder |

## Production Deployment

Before going live:

1. Change admin password
2. Use SSL certificate
3. Set up proper backups
4. Configure email notifications
5. Set up monitoring
6. Create admin backup account
7. Document all configurations

---

**Ready to go! Start with the admin panel to upload documents.** 📚