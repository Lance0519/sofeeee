# 🚀 BACKEND QUICK START GUIDE
### M.C DENTAL CLINIC - Get Your Backend Running in 10 Minutes!

---

## ✅ WHAT I'VE CREATED FOR YOU

I've built a **complete PHP + SQL Server backend** with:

- ✅ **10 API Endpoints** (auth, appointments, doctors, services, patients, schedules, medical history, session images, promotions, clinic schedule)
- ✅ **Complete Database Schema** for MCCDATABASE
- ✅ **JWT Authentication** with role-based access
- ✅ **Frontend API Wrapper** (api.js) ready to use
- ✅ **Demo data** pre-loaded (admin, staff, patient accounts)

---

## 📋 WHAT YOU NEED TO INSTALL

### 1️⃣ Download PHP 8.1+
**Link:** https://windows.php.net/download/

- Download: `php-8.1.x-Win32-vs16-x64.zip` (Thread Safe)
- Extract to: `C:\php`
- Add to PATH: `C:\php`

### 2️⃣ Download SQL Server Drivers for PHP
**Link:** https://github.com/microsoft/msphpsql/releases

- Download latest `SQLSRV58.zip`
- Extract and copy DLL files to `C:\php\ext\`

### 3️⃣ Download ODBC Driver 17
**Link:** https://go.microsoft.com/fwlink/?linkid=2187214

- Install the MSI file

---

## ⚙️ QUICK CONFIGURATION (3 STEPS)

### STEP 1: Configure PHP

1. **Copy php.ini:**
   ```powershell
   cd C:\php
   copy php.ini-development php.ini
   ```

2. **Edit php.ini** (use Notepad) and uncomment these lines:
   ```ini
   extension=curl
   extension=mbstring
   extension=openssl
   extension=pdo_sqlsrv
   extension=sqlsrv
   ```

### STEP 2: Create Database

1. Open **SQL Server Management Studio (SSMS)**
2. Connect to `localhost\SQLEXPRESS`
3. Open file: `backend/MCCDATABASE_schema.sql`
4. **Click Execute (F5)**
5. Done! Tables created with demo data ✅

### STEP 3: Update Database Password

Edit: `backend/config/database.php` (line 22-23)

```php
define('DB_USERNAME', 'sa');              // Your SQL Server username
define('DB_PASSWORD', 'YOUR_PASSWORD');   // <-- PUT YOUR PASSWORD HERE
```

---

## 🎯 START THE BACKEND (1 Command!)

```powershell
cd C:\Users\artsie\Desktop\Projects_1\backend
php -S localhost:8000
```

**Backend is now running at:** http://localhost:8000

Leave this terminal window open!

---

## 🔗 CONNECT FRONTEND TO BACKEND

Edit: `common/api.js` (line 8)

```javascript
const API_BASE_URL = 'http://localhost:8000/api';
```

That's it! Your frontend will now use the backend API instead of localStorage.

---

## ✅ TEST IT WORKS

### Option 1: Test in Browser

Open: http://localhost:8000/api/doctors.php

You should see JSON data with doctors list!

### Option 2: Test Login in Your App

1. Open: `home/index.html` in browser
2. Click "Login"
3. Use: **admin** / **admin123**
4. If it works → **YOU'RE DONE!** 🎉

---

## 🐛 TROUBLESHOOTING

### ❌ Error: "Cannot connect to database"
**Fix:**
1. Check SQL Server is running (Services → SQL Server)
2. Update password in `config/database.php`

### ❌ Error: "Call to undefined function sqlsrv_connect"
**Fix:**
1. Install SQL Server drivers (Step 2 above)
2. Edit php.ini to enable extensions

### ❌ Error: "Port 8000 already in use"
**Fix:**
```powershell
php -S localhost:8080  # Use different port
# Then update api.js to use :8080
```

---

## 📚 NEED MORE HELP?

**Full detailed guide:** `backend/SETUP_INSTRUCTIONS.md`

**API Documentation:** `backend/README.md`

---

## 🎉 YOU'RE READY!

Your backend is production-ready and can be deployed to:
- **HostGator** (Windows + SQL Server)
- **GoDaddy** (Windows + SQL Server)
- **Azure** (Best option for SQL Server + PHP)
- Any Windows hosting with PHP + SQL Server

---

## 📁 WHAT'S IN THE BACKEND FOLDER?

```
backend/
├── api/                      # 🔥 All API endpoints
│   ├── auth.php             # Login, register, password recovery
│   ├── appointments.php     # Appointments management
│   ├── doctors.php          # Doctors CRUD
│   ├── services.php         # Services CRUD
│   ├── patients.php         # Patients management
│   ├── schedules.php        # Doctor schedules
│   ├── medical-history.php  # Medical records
│   ├── session-images.php   # Treatment photos
│   ├── promotions.php       # Promotions management
│   └── clinic-schedule.php  # Clinic hours
├── config/
│   └── database.php         # Database connection
├── middleware/
│   └── auth.php             # JWT authentication
├── utils/
│   └── response.php         # API response helper
├── MCCDATABASE_schema.sql   # 📊 Database schema
└── SETUP_INSTRUCTIONS.md    # Complete guide
```

---

**Questions?** Check `backend/SETUP_INSTRUCTIONS.md` for detailed help!

**Created:** October 2025 🚀

