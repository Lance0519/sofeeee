# M.C DENTAL CLINIC - PHP Backend API

Backend API for the Dental Clinic Appointment Management System using PHP and SQL Server.

## 🚀 Quick Start

1. **Install PHP 8.1+** with SQL Server drivers
2. **Run SQL schema** in MCCDATABASE
3. **Update** `config/database.php` with your credentials
4. **Start PHP server:**
   ```bash
   php -S localhost:8000
   ```
5. **Test:** http://localhost:8000/api/auth.php

## 📁 Project Structure

```
backend/
├── api/                          # API Endpoints
│   ├── auth.php                 # Authentication (login, register, recover)
│   ├── appointments.php         # Appointments CRUD
│   ├── doctors.php              # Doctors management
│   ├── services.php             # Services management
│   ├── patients.php             # Patients management
│   ├── schedules.php            # Doctor schedules
│   ├── medical-history.php      # Medical records
│   ├── session-images.php       # Treatment photos
│   ├── promotions.php           # Promotional offers
│   └── clinic-schedule.php      # Clinic operating hours
├── config/
│   └── database.php             # Database connection
├── middleware/
│   └── auth.php                 # JWT authentication
├── utils/
│   └── response.php             # Response helpers
├── MCCDATABASE_schema.sql       # Database schema
├── SETUP_INSTRUCTIONS.md        # Complete setup guide
└── README.md                    # This file
```

## 🗄️ Database

- **Server:** SQL Server Express
- **Database:** MCCDATABASE
- **Tables:** users, patients, doctors, services, appointments, schedules, medical_history, session_images, promotions, clinic_schedule

## 🔐 Authentication

Uses JWT (JSON Web Tokens) for authentication.

**Header format:**
```
Authorization: Bearer <token>
```

## 📝 Demo Accounts

- **Admin:** admin / admin123
- **Staff:** staff / staff123  
- **Patient:** patient / patient123

## 🌐 API Endpoints

### Auth
- `POST /auth.php?action=login`
- `POST /auth.php?action=register`
- `POST /auth.php?action=recover`

### All Resources (REST)
- `GET /resource.php` - List all
- `GET /resource.php?id=xxx` - Get one
- `POST /resource.php` - Create
- `PUT /resource.php?id=xxx` - Update
- `DELETE /resource.php?id=xxx` - Delete

## 🔧 Configuration

Edit `config/database.php`:
```php
define('DB_SERVER', 'localhost\SQLEXPRESS');
define('DB_DATABASE', 'MCCDATABASE');
define('DB_USERNAME', 'sa');
define('DB_PASSWORD', 'your_password');
```

## 📦 Requirements

- PHP 8.1+
- SQL Server Express 2019+
- PHP SQL Server Extensions (sqlsrv, pdo_sqlsrv)
- ODBC Driver 17 for SQL Server

## 🎯 Features

✅ JWT Authentication
✅ Role-based access control (Admin, Staff, Patient)
✅ Complete CRUD operations
✅ Medical history tracking
✅ Treatment photo storage (base64)
✅ Appointment management
✅ Doctor scheduling
✅ Clinic schedule management

## 📖 Full Documentation

See `SETUP_INSTRUCTIONS.md` for complete setup guide.

## 🌍 Deployment

Ready for deployment to:
- Windows hosting with SQL Server
- Azure App Service
- Any PHP hosting with SQL Server support

## ⚡ Performance

- Database indexes on foreign keys
- Optimized queries
- Prepared statements (SQL injection protection)

## 🔒 Security

- JWT token authentication
- Role-based authorization
- CORS enabled for frontend
- SQL injection protection
- Input validation

## 📞 Support

Created: October 2025
For setup issues, see SETUP_INSTRUCTIONS.md

---

**Ready to deploy!** 🚀

