# FSSM Student Management System

A comprehensive PHP-based student management system that allows administrators to manage student records, grades, and generate PDF reports.

## Features

- **User Authentication**: Secure login system with password hashing (BCrypt)
- **Student Management**: Create, read, update, and delete student records
- **Grade Management**: Track and manage student grades in Mathematics (Math) and Computer Science (Info)
- **PDF Generation**: Automatically generate PDF reports with student information and grades using FPDF library
- **Student Profiles**: Store student images and comprehensive profile information
- **Average Calculation**: Automatic GPA/average calculation for student performance tracking
- **Admission Status**: Automated admission recommendations based on grades (pass/fail threshold: 10/20)
- **Database Integration**: MySQL database for persistent data storage
- **Responsive Design**: User-friendly interface with CSS styling

## Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **PDF Generation**: FPDF Library
- **Frontend**: HTML5, CSS3
- **Session Management**: PHP Sessions

## Project Structure

```
├── index.php              # Login page
├── page2.php              # Main dashboard
├── page3.php              # Student details/management
├── actions.php            # CRUD operations handler
├── Etudiant.php           # Student class definition
├── config.php             # Database configuration and setup
├── header.php             # Page header component
├── footer.php             # Page footer component
├── print.php              # PDF export/print functionality
├── deconnexion.php        # Logout handler
├── style.css              # Stylesheet
└── fpdf/                  # FPDF library (PDF generation)
    ├── fpdf.php           # Main FPDF class
    ├── font/              # Font files
    ├── doc/               # Documentation
    └── tutorial/          # Usage examples
```

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL Server
- XAMPP, WAMP, or similar PHP/MySQL stack
- Web browser

### Setup Instructions

1. **Clone or Download the Project**
   ```bash
   git clone <repository-url>
   cd FSSM
   ```

2. **Place Files in Web Root**
   - Copy the project folder to your XAMPP htdocs directory
   - Example: `C:\xampp\htdocs\FSSM\`

3. **Start Services**
   - Start Apache and MySQL from XAMPP Control Panel

4. **Access the Application**
   - Open browser and navigate to: `http://localhost/FSSM/Projet/`

5. **Default Credentials**
   - Username: `admin`
   - Password: `123456`

> **Note**: Change default credentials immediately after first login for security purposes.

## Database Schema

### Credentiels Table
Stores user login credentials
```sql
- id: INT (Primary Key)
- Nom: VARCHAR(20) - Username
- Pass: VARCHAR(255) - Hashed password (BCrypt)
```

### Notes Table
Stores student information and grades
```sql
- id: INT (Primary Key)
- Nom: VARCHAR(20) - Student name
- math: FLOAT - Mathematics grade
- info: FLOAT - Computer Science grade
- picture: VARCHAR(255) - Student image path
- isDelete: TINYINT - Soft delete flag
```

## Usage

### Login
1. Navigate to the application homepage
2. Enter credentials (default: admin / 123456)
3. Click login to access the dashboard

### Manage Students
1. From the dashboard, view all student records
2. Add new students with their grades
3. Edit existing student information
4. Delete students (soft delete)
5. Upload student photos

### Generate Reports
1. Select a student
2. Click "Print" or "Export to PDF"
3. Download the generated PDF report with student details and grades

### Calculate Performance
- System automatically calculates average grade: `(Math + Info) / 2`
- Admission status: 
  - ✅ **Admitted**: Average ≥ 10/20
  - ❌ **Not Admitted**: Average < 10/20

## Key Classes

### Etudiant Class
Main student class with the following key methods:
- `calcule_moyenne()` - Calculates average grade
- `observation()` - Returns HTML admission status message
- `imprimer()` - Generates PDF report
- `__get()` / `__set()` - Magic methods for property access

## Configuration

Edit `config.php` to modify:
- Database host, name, and credentials
- Database table creation
- Default admin user setup

```php
$host = 'localhost';
$dbname = 'atelier5';
$user = 'root';
$password = '';
```

## Security Considerations

- ✅ Uses BCrypt password hashing
- ✅ PDO prepared statements to prevent SQL injection
- ✅ Session-based authentication
- ✅ Soft delete mechanism (data preservation)

### Recommendations
- Use HTTPS in production
- Change default admin credentials
- Implement additional input validation
- Add CSRF token protection
- Use environment variables for database credentials
- Implement proper access control/authorization

## License

This project is open source and available for educational purposes.

## Support

For issues, questions, or contributions, please open an issue in the repository.

## Author

Created as part of FSSM Project

---

**Last Updated**: January 2026  
**Version**: 1.0
