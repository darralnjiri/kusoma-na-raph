# 📚 Kusoma na Raph - Online Library System

A complete web application for managing university digital learning resources.

## Features

### For Students
- ✅ User registration and login
- ✅ Browse documents by year level
- ✅ Download learning materials (PDFs, DOCX, PPT, etc.)
- ✅ Send feedback and ratings
- ✅ Personal dashboard

### For Admins
- ✅ Upload and manage documents
- ✅ Organize materials by year level
- ✅ View student feedback
- ✅ Monitor download statistics
- ✅ Manage student accounts
- ✅ Activity logging

## Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Server:** XAMPP/Laragon

## Installation

### Prerequisites
- XAMPP or Laragon installed
- MySQL running
- PHP 7.4+

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/darralnjiri/kusoma-na-raph.git
   cd kusoma-na-raph
   ```

2. **Setup Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import `database/library.sql`
   - Database name: `online_library`

3. **Configure Connection**
   - Edit `config/connection.php` with your MySQL credentials
   - Default: root user, no password

4. **Create Upload Folder**
   ```bash
   mkdir -p uploads/1 uploads/2 uploads/3 uploads/4
   chmod 777 uploads -R
   ```

5. **Run the Application**
   - Place project in `htdocs` folder (XAMPP) or `www` folder (Laragon)
   - Visit `http://localhost/kusoma-na-raph`

## Usage

### Student Access
- **Home:** http://localhost/kusoma-na-raph/
- **Login:** Click "Student Login"
- **Register:** Create new account with year level
- **Browse:** Select year level to view available materials

### Admin Access
- **Login:** http://localhost/kusoma-na-raph/admin/login.php
- **Credentials:** 
  - Username: `admin`
  - Password: `admin123`
- **Dashboard:** Upload, manage, and monitor library

## Folder Structure

```
kusoma-na-raph/
├── index.html              # Homepage
├── login.php               # Student login
├── register.php            # Student registration
├── dashboard.php           # Student dashboard
├── downloads.php           # Download documents
├── feedback.php            # Feedback form
├── logout.php              # Logout script
│
├── admin/
│   ├── login.php           # Admin login
│   ├── dashboard.php       # Admin dashboard
│   ├── upload.php          # Upload documents
│   ├── documents.php       # Manage documents
│   ├── feedbacks.php       # View feedback
│   ├── users.php           # Manage students
│   └── logout.php          # Admin logout
│
├── css/
│   └── style.css           # Main stylesheet
│
├── config/
│   └── connection.php      # Database connection
│
├── database/
│   └── library.sql         # Database schema
│
├── uploads/                # Document storage
│   ├── 1/                  # First year
│   ├── 2/                  # Second year
│   ├── 3/                  # Third year
│   └── 4/                  # Fourth year
│
└── README.md               # This file
```

## Database Schema

### Students Table
```sql
id, username, email, password, year_level, created_at
```

### Admins Table
```sql
id, username, password, email, created_at
```

### Documents Table
```sql
id, title, filename, file_type, year_level, uploaded_by, file_size, downloads, uploaded_at
```

### Feedback Table
```sql
id, student_id, student_name, message, rating, is_read, created_at
```

## Security Features

- ✅ Password hashing with bcrypt
- ✅ SQL injection prevention
- ✅ XSS protection with htmlspecialchars
- ✅ Session-based authentication
- ✅ File type validation
- ✅ Secure file upload

## Permissions

**Students CANNOT:**
- Upload documents
- Delete documents
- Edit documents
- Access admin panel

**Admins CAN:**
- Upload/delete/manage documents
- View all feedback
- Monitor downloads
- Manage user accounts

## License

MIT License - feel free to use this project!

## Support

For issues or questions, please create an issue on GitHub.

---

**Created with ❤️ for students and educators**