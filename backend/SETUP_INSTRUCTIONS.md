# M.C DENTAL CLINIC - Backend Setup Instructions

Complete guide to set up the PHP backend with SQL Server for your dental clinic appointment system.

---

## 📋 PREREQUISITES

### 1. **SQL Server Express** ✅ (Already installed)
- You already have SQL Server Express installed
- SQL Server Management Studio (SSMS) is working
- Database: `MCCDATABASE` is created

### 2. **PHP** (Need to install)
Download PHP for Windows: https://windows.php.net/download/

**Recommended:** PHP 8.1 or 8.2 (Thread Safe version)

### 3. **SQL Server Drivers for PHP**
Download from: https://docs.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server

---

## 🔧 STEP 1: INSTALL PHP

1. **Download PHP 8.1+ (Thread Safe)**
   - Go to: https://windows.php.net/download/
   - Download `php-8.1.x-Win32-vs16-x64.zip` (or latest 8.x version)

2. **Extract PHP**
   ```powershell
   # Extract to C:\php
   # Your path should be: C:\php\php.exe
   ```

3. **Add PHP to System PATH**
   - Open System Properties → Environment Variables
   - Edit `Path` variable
   - Add: `C:\php`
   - Click OK

4. **Configure PHP**
   ```powershell
   cd C:\php
   copy php.ini-development php.ini
   ```

5. **Edit php.ini** (Open with Notepad)
   Find and uncomment these lines (remove the `;`):
   ```ini
   extension=curl
   extension=mbstring
   extension=openssl
   extension=pdo_sqlsrv
   extension=sqlsrv
   ```

6. **Verify PHP Installation**
   ```powershell
   php -v
   # Should show: PHP 8.1.x or 8.2.x
   ```

---

## 🔌 STEP 2: INSTALL SQL SERVER DRIVERS FOR PHP

1. **Download Microsoft Drivers for PHP for SQL Server**
   - Go to: https://github.com/microsoft/msphpsql/releases
   - Download latest version (e.g., `SQLSRV58.zip`)

2. **Extract and Copy DLL Files**
   - Extract the zip file
   - Copy these files to `C:\php\ext\`:
     - `php_sqlsrv_81_ts_x64.dll`
     - `php_pdo_sqlsrv_81_ts_x64.dll`
   (Choose the files matching your PHP version)

3. **Enable Extensions in php.ini**
   Add these lines to `C:\php\php.ini`:
   ```ini
   extension=php_sqlsrv_81_ts_x64.dll
   extension=php_pdo_sqlsrv_81_ts_x64.dll
   ```

4. **Install ODBC Driver 17 for SQL Server**
   Download from: https://go.microsoft.com/fwlink/?linkid=2187214
   Install it (required for PHP to connect to SQL Server)

---

## 🗄️ STEP 3: CREATE DATABASE SCHEMA

1. **Open SQL Server Management Studio (SSMS)**

2. **Connect to:** `localhost\SQLEXPRESS`

3. **Open the schema file:**
   - File → Open → `C:\Users\artsie\Desktop\Projects_1\backend\MCCDATABASE_schema.sql`

4. **Execute the script** (Press F5 or click Execute)
   - This will create all tables and insert demo data

5. **Verify tables created:**
   ```sql
   USE MCCDATABASE;
   SELECT * FROM users;
   SELECT * FROM doctors;
   SELECT * FROM services;
   ```

---

## ⚙️ STEP 4: CONFIGURE BACKEND

1. **Update Database Configuration**
   
   Edit: `backend/config/database.php`
   
   Update these lines (around line 20-23):
   ```php
   define('DB_SERVER', 'localhost\SQLEXPRESS'); // Your SQL Server instance
   define('DB_DATABASE', 'MCCDATABASE');        // ✅ Correct
   define('DB_USERNAME', 'sa');                  // Your SQL Server username
   define('DB_PASSWORD', 'your_password');       // Your SQL Server password
   ```

   **Find your SQL Server username and password:**
   - If using Windows Authentication, use your Windows credentials
   - If using SQL Server Authentication, use 'sa' and your sa password

---

## 🌐 STEP 5: RUN PHP DEVELOPMENT SERVER

### Option A: Using PHP Built-in Server (Easiest)

```powershell
cd C:\Users\artsie\Desktop\Projects_1\backend
php -S localhost:8000
```

Your backend will be available at: `http://localhost:8000`

### Option B: Using XAMPP/WAMP (Recommended for Production-like Setup)

1. Install XAMPP: https://www.apachefriends.org/
2. Copy `backend` folder to `C:\xampp\htdocs\`
3. Access at: `http://localhost/backend/`

---

## 🔗 STEP 6: UPDATE FRONTEND API URL

Edit: `common/api.js` (Line 8)

```javascript
// Change this line:
const API_BASE_URL = 'http://localhost/Projects_1/backend/api';

// To this (if using PHP built-in server):
const API_BASE_URL = 'http://localhost:8000/api';

// Or this (if using XAMPP):
const API_BASE_URL = 'http://localhost/backend/api';
```

---

## ✅ STEP 7: TEST THE BACKEND

### Test 1: Health Check
Open browser: `http://localhost:8000/api/auth.php?action=login`

### Test 2: Login via Browser Console

Open your frontend (`home/index.html` in browser)

Open Developer Console (F12) and run:

```javascript
// Test login
fetch('http://localhost:8000/api/auth.php?action=login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ username: 'admin', password: 'admin123' })
})
.then(res => res.json())
.then(data => console.log(data));
```

You should see: `{ success: true, data: {...}, message: "Login successful" }`

---

## 🔐 STEP 8: TEST LOGIN IN YOUR APP

1. Open: `home/index.html` in browser
2. Click "Login"
3. Use demo credentials:
   - **Admin:** `admin` / `admin123`
   - **Staff:** `staff` / `staff123`
   - **Patient:** `patient` / `patient123`

If login works, you're all set! 🎉

---

## 🌍 DEPLOYING TO WEB HOSTING

### Requirements:
- Windows hosting with PHP 7.4+ and SQL Server support
- Or Linux hosting with PHP 7.4+ and MySQL (need to modify schema)

### Recommended Hosting Providers:
1. **HostGator** (Windows + SQL Server)
2. **GoDaddy** (Windows + SQL Server)
3. **Hostinger** (Linux + MySQL - requires schema changes)
4. **Azure** (Best for SQL Server + PHP)

### Deployment Steps:
1. Upload `backend` folder via FTP to `public_html/api/`
2. Upload frontend files to `public_html/`
3. Create database on hosting panel
4. Run SQL schema in hosting SQL Server
5. Update `database.php` with hosting credentials
6. Update `api.js` with hosting URL

---

## 📝 DEMO ACCOUNTS

### Admin
- Username: `admin`
- Password: `admin123`
- Access: Full system control

### Staff
- Username: `staff`
- Password: `staff123`
- Access: Appointments, schedules, patients

### Patient
- Username: `patient`
- Password: `patient123`
- Access: Book appointments, view history

---

## 🐛 TROUBLESHOOTING

### Error: "Cannot connect to database"
**Solution:**
1. Check SQL Server is running (Services → SQL Server (SQLEXPRESS))
2. Verify credentials in `config/database.php`
3. Ensure ODBC Driver 17 is installed

### Error: "Call to undefined function sqlsrv_connect"
**Solution:**
1. Install SQL Server drivers for PHP (Step 2)
2. Add extensions to php.ini
3. Restart PHP server

### Error: "No such file or directory"
**Solution:**
- Update `API_BASE_URL` in `common/api.js` to correct path

### CORS Error in Browser
**Solution:**
- Already handled in `config/database.php` (line 7-11)
- If still occurs, ensure PHP server allows CORS

### Port 8000 already in use
**Solution:**
```powershell
# Use different port
php -S localhost:8080
# Update api.js to use :8080
```

---

## 📚 API ENDPOINTS

### Authentication
- `POST /auth.php?action=login` - Login
- `POST /auth.php?action=register` - Register patient
- `POST /auth.php?action=recover` - Password recovery

### Appointments
- `GET /appointments.php` - Get all appointments
- `GET /appointments.php?patient_id=xxx` - Get patient appointments
- `POST /appointments.php` - Create appointment
- `PUT /appointments.php?id=xxx` - Update appointment
- `DELETE /appointments.php?id=xxx` - Delete appointment

### Doctors
- `GET /doctors.php` - Get all doctors
- `GET /doctors.php?id=xxx` - Get specific doctor
- `POST /doctors.php` - Create doctor (admin/staff)
- `PUT /doctors.php?id=xxx` - Update doctor (admin/staff)
- `DELETE /doctors.php?id=xxx` - Delete doctor (admin)

### Services
- `GET /services.php` - Get all services
- `POST /services.php` - Create service (admin/staff)
- `PUT /services.php?id=xxx` - Update service (admin/staff)
- `DELETE /services.php?id=xxx` - Delete service (admin)

### Patients
- `GET /patients.php` - Get all patients (admin/staff)
- `GET /patients.php?id=xxx` - Get specific patient
- `POST /patients.php` - Create patient (admin/staff)
- `PUT /patients.php?id=xxx` - Update patient
- `DELETE /patients.php?id=xxx` - Delete patient (admin)

### Schedules
- `GET /schedules.php?doctor_id=xxx` - Get doctor schedules
- `POST /schedules.php` - Create schedule (admin/staff)
- `PUT /schedules.php?id=xxx` - Update schedule (admin/staff)
- `DELETE /schedules.php?id=xxx` - Delete schedule (admin/staff)

### Medical History
- `GET /medical-history.php?patient_id=xxx` - Get patient history
- `POST /medical-history.php` - Create record (admin/staff)
- `PUT /medical-history.php?id=xxx` - Update record (admin/staff)
- `DELETE /medical-history.php?id=xxx` - Delete record (admin/staff)

### Session Images
- `GET /session-images.php?patient_id=xxx` - Get patient images
- `POST /session-images.php` - Upload image (admin/staff)
- `DELETE /session-images.php?id=xxx` - Delete image (admin/staff)

### Promotions
- `GET /promotions.php` - Get all promotions
- `POST /promotions.php` - Create promo (admin)
- `PUT /promotions.php?id=xxx` - Update promo (admin)
- `DELETE /promotions.php?id=xxx` - Delete promo (admin)

### Clinic Schedule
- `GET /clinic-schedule.php` - Get all days
- `PUT /clinic-schedule.php?day=Monday` - Update day (admin/staff)

---

## 📞 SUPPORT

If you encounter issues:
1. Check PHP error log: `C:\php\php_errors.log`
2. Check SQL Server error log in SSMS
3. Check browser console (F12) for JavaScript errors
4. Verify all file paths are correct

---

## ✨ NEXT STEPS

After backend is working:
1. ✅ Test all API endpoints
2. ✅ Integrate with frontend (replace Storage calls with API calls)
3. ✅ Add better error handling
4. ✅ Implement proper password hashing (bcrypt)
5. ✅ Add email notifications
6. ✅ Deploy to web hosting

---

**Created:** October 2025
**Database:** MCCDATABASE
**Backend:** PHP + SQL Server
**Frontend:** HTML/CSS/JavaScript

🎉 **You're ready to go!**

