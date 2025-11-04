# GitHub Setup Guide

Quick guide to get your project ready for GitHub deployment.

## 🚀 Initial Setup

### 1. Create GitHub Repository

1. Go to [GitHub](https://github.com) and create a new repository
2. Name it (e.g., `clinic-appointment-system`)
3. Choose Public or Private
4. **Don't** initialize with README (you already have one)

### 2. Initialize Git (if not already done)

```bash
# Initialize git repository
git init

# Add all files
git add .

# Create initial commit
git commit -m "Initial commit: Clinic Appointment System"

# Add remote repository
git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPO-NAME.git

# Push to GitHub
git push -u origin main
```

### 3. Configure Database Config

Since `backend/config/database.php` is in `.gitignore`, you need to set it up:

```bash
# Copy the template
cp backend/config/database.php.template backend/config/database.php

# Edit with your local database credentials
# (This file won't be committed to Git)
```

### 4. Enable GitHub Pages

1. Go to your repository on GitHub
2. Click **Settings** → **Pages**
3. Under **Source**, select:
   - Branch: `main` or `master`
   - Folder: `/ (root)`
4. Click **Save**

### 5. Enable GitHub Actions

GitHub Actions are already configured! Just push to main branch and they'll run automatically.

## ✅ Verify Setup

### Check GitHub Actions

1. Go to **Actions** tab in your repository
2. You should see:
   - "Deploy Frontend to GitHub Pages" workflow
   - "Backend CI/CD" workflow

### Test Deployment

1. Make a small change (e.g., update README)
2. Commit and push:
   ```bash
   git add .
   git commit -m "Test deployment"
   git push
   ```
3. Check Actions tab - workflows should run
4. After deployment, visit: `https://YOUR-USERNAME.github.io/YOUR-REPO-NAME/`

## 🔧 Configuration

### Frontend API URL

After deploying, update `common/api.config.js` with your backend URL:

```javascript
// In common/api.config.js
if (hostname.includes('github.io')) {
    return 'https://your-backend-domain.com/api';
}
```

### Backend Deployment

For backend, follow the deployment guide in `DEPLOYMENT.md`:
- Azure App Service (recommended for SQL Server)
- Traditional hosting
- Other platforms

## 📝 Environment Variables

If deploying backend to cloud platforms, set these environment variables:

- `DB_SERVER`: Your SQL Server instance
- `DB_DATABASE`: Database name
- `DB_USERNAME`: Database username  
- `DB_PASSWORD`: Database password

## 🎉 Done!

Your project is now set up for GitHub deployment. Every push to main will automatically:
- Deploy frontend to GitHub Pages
- Run CI checks on backend code

## 🐛 Troubleshooting

### GitHub Pages not updating?

1. Check Actions tab - ensure workflow completed successfully
2. Wait 1-2 minutes for changes to propagate
3. Clear browser cache
4. Check repository Settings → Pages for correct branch

### Actions not running?

1. Ensure workflows are in `.github/workflows/` folder
2. Check Actions tab is enabled in repository Settings
3. Verify you have push permissions

### Database connection errors?

1. Ensure `backend/config/database.php` exists (not committed to Git)
2. Check database credentials are correct
3. Verify SQL Server is running (for local development)

---

**Need help?** Check [DEPLOYMENT.md](DEPLOYMENT.md) for detailed deployment instructions.


