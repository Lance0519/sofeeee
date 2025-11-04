# Deployment Guide

This guide explains how to deploy the Clinic Appointment System to various platforms.

## 📋 Table of Contents

- [Frontend Deployment](#frontend-deployment)
- [Backend Deployment](#backend-deployment)
- [Full Stack Deployment](#full-stack-deployment)
- [Environment Configuration](#environment-configuration)

---

## 🎨 Frontend Deployment

### Option 1: GitHub Pages (Automatic)

The repository is configured with GitHub Actions to automatically deploy the frontend to GitHub Pages.

**Steps:**

1. **Enable GitHub Pages**:
   - Go to repository Settings → Pages
   - Source: Deploy from a branch
   - Branch: `gh-pages` (or select `main`/`master`)
   - Folder: `/ (root)`

2. **Push to main branch**:
   ```bash
   git add .
   git commit -m "Deploy to GitHub Pages"
   git push origin main
   ```

3. **Wait for deployment**:
   - Go to Actions tab
   - Wait for "Deploy Frontend to GitHub Pages" workflow to complete
   - Your site will be available at: `https://yourusername.github.io/repository-name/`

4. **Update API URL**:
   - After deployment, update `common/api.config.js` with your backend URL
   - Or set environment variables in GitHub Actions secrets

### Option 2: GitHub Pages (Manual)

If you prefer manual deployment:

```bash
# Clone repository
git clone https://github.com/yourusername/your-repo.git
cd your-repo

# Create gh-pages branch
git checkout -b gh-pages

# Copy frontend files to root
cp -r home/* .
cp -r about .
cp -r book .
cp -r contact .
cp -r dashboard .
cp -r login .
cp -r services .
cp -r common .
cp -r assets .

# Commit and push
git add .
git commit -m "Deploy frontend"
git push origin gh-pages
```

### Option 3: Netlify

1. **Connect repository to Netlify**:
   - Sign up at [netlify.com](https://netlify.com)
   - Click "New site from Git"
   - Select your repository

2. **Configure build settings**:
   - Build command: `echo "No build needed"`
   - Publish directory: `home` (or root if you copy files)

3. **Deploy**:
   - Netlify will automatically deploy on every push

### Option 4: Vercel

1. **Connect repository to Vercel**:
   - Sign up at [vercel.com](https://vercel.com)
   - Click "New Project"
   - Import your repository

2. **Configure**:
   - Framework Preset: Other
   - Root Directory: `./home` (or root)

3. **Deploy**:
   - Vercel will automatically deploy

---

## 🔧 Backend Deployment

### Option 1: Azure App Service (Recommended for SQL Server)

Azure App Service is ideal for PHP + SQL Server applications.

**Steps:**

1. **Create Azure App Service**:
   ```bash
   az login
   az group create --name clinic-app-rg --location eastus
   az appservice plan create --name clinic-plan --resource-group clinic-app-rg --sku B1
   az webapp create --resource-group clinic-app-rg --plan clinic-plan --name your-clinic-app
   ```

2. **Configure SQL Server Database**:
   - Create Azure SQL Database
   - Note connection string
   - Run `backend/MCCDATABASE_schema.sql` on the database

3. **Deploy PHP Code**:
   ```bash
   cd backend
   az webapp deployment source config-zip --resource-group clinic-app-rg --name your-clinic-app --src backend.zip
   ```

4. **Set Environment Variables**:
   - Go to Azure Portal → App Service → Configuration
   - Add Application Settings:
     - `DB_SERVER`: Your SQL Server instance
     - `DB_DATABASE`: Your database name
     - `DB_USERNAME`: Your SQL username
     - `DB_PASSWORD`: Your SQL password

### Option 2: Traditional Hosting (cPanel, Plesk)

1. **Upload Files**:
   - Use FTP/SFTP to upload `backend` folder to `public_html/api/`

2. **Create Database**:
   - Create SQL Server database via hosting control panel
   - Run `backend/MCCDATABASE_schema.sql`

3. **Configure Database**:
   - Copy `backend/config/database.php.template` to `backend/config/database.php`
   - Update with your database credentials

4. **Set Permissions**:
   ```bash
   chmod 755 backend/api
   chmod 644 backend/api/*.php
   ```

### Option 3: Heroku (with MySQL conversion)

Note: Heroku doesn't support SQL Server natively. You'll need to convert to MySQL.

1. **Install Heroku CLI**
2. **Create Heroku App**:
   ```bash
   heroku create your-clinic-app
   ```

3. **Add MySQL Addon**:
   ```bash
   heroku addons:create cleardb:ignite
   ```

4. **Deploy**:
   ```bash
   git push heroku main
   ```

5. **Set Environment Variables**:
   ```bash
   heroku config:set DB_SERVER=your-server
   heroku config:set DB_DATABASE=your-database
   heroku config:set DB_USERNAME=your-username
   heroku config:set DB_PASSWORD=your-password
   ```

---

## 🚀 Full Stack Deployment

### Recommended Setup

- **Frontend**: GitHub Pages or Netlify (free, automatic)
- **Backend**: Azure App Service (supports SQL Server)
- **Database**: Azure SQL Database

### Architecture

```
┌─────────────────┐
│  GitHub Pages   │  (Frontend)
│  / Netlify      │
└────────┬────────┘
         │
         │ API Calls
         │
┌────────▼────────┐
│  Azure App      │  (PHP Backend)
│  Service        │
└────────┬────────┘
         │
         │ SQL Queries
         │
┌────────▼────────┐
│  Azure SQL      │  (Database)
│  Database       │
└─────────────────┘
```

---

## ⚙️ Environment Configuration

### Frontend Configuration

Update `common/api.config.js` to point to your backend:

```javascript
// For production
if (hostname.includes('github.io')) {
    return 'https://your-backend.azurewebsites.net/api';
}
```

### Backend Configuration

#### Using Environment Variables (Recommended)

Set these in your hosting platform:

- `DB_SERVER`: SQL Server instance
- `DB_DATABASE`: Database name
- `DB_USERNAME`: Database username
- `DB_PASSWORD`: Database password

#### Using Config File (Development)

1. Copy template:
   ```bash
   cp backend/config/database.php.template backend/config/database.php
   ```

2. Update credentials in `backend/config/database.php`

⚠️ **Important**: Never commit `database.php` to Git! It's in `.gitignore`.

---

## 🔐 Security Checklist

- [ ] Database credentials in environment variables (not hardcoded)
- [ ] HTTPS enabled for frontend and backend
- [ ] CORS configured properly (only allow your frontend domain)
- [ ] JWT secret key is strong and stored securely
- [ ] SQL injection protection (using prepared statements)
- [ ] Input validation on all endpoints
- [ ] Rate limiting enabled
- [ ] Error messages don't expose sensitive information

---

## 📝 Post-Deployment Steps

1. **Test API Endpoints**:
   ```bash
   curl https://your-backend.com/api/doctors.php
   ```

2. **Update Frontend API URL**:
   - Update `common/api.config.js` with production backend URL

3. **Test Login**:
   - Use demo credentials to test authentication

4. **Monitor Logs**:
   - Check Azure Portal logs
   - Check browser console for errors

---

## 🐛 Troubleshooting

### CORS Errors

**Problem**: Frontend can't connect to backend

**Solution**: Update CORS headers in `backend/config/database.php`:
```php
header('Access-Control-Allow-Origin: https://your-frontend-domain.com');
```

### Database Connection Failed

**Problem**: Backend can't connect to database

**Solution**:
1. Verify database credentials
2. Check firewall rules (allow Azure IPs)
3. Ensure SQL Server is accessible from hosting server

### API 404 Errors

**Problem**: API endpoints return 404

**Solution**:
1. Check URL rewriting rules
2. Verify file paths
3. Check `.htaccess` (if using Apache)

---

## 📚 Additional Resources

- [Azure App Service Documentation](https://docs.microsoft.com/azure/app-service/)
- [GitHub Pages Documentation](https://docs.github.com/pages)
- [Netlify Documentation](https://docs.netlify.com/)
- [PHP SQL Server Driver Installation](https://docs.microsoft.com/sql/connect/php/download-drivers-php-sql-server)

---

## 🎉 Success!

Your clinic appointment system should now be live! 

**Frontend**: `https://yourusername.github.io/your-repo/`  
**Backend**: `https://your-backend.azurewebsites.net/api`

For support, check the main README.md or create an issue in the repository.


