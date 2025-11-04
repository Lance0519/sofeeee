# Troubleshooting: GitHub Pages Not Showing

## 🔍 **Common Issues & Solutions**

### Issue 1: GitHub Pages Not Enabled

**Check:**
1. Go to your repository on GitHub
2. Click **Settings** (top menu)
3. Scroll to **Pages** (left sidebar)
4. Under **Source**, check if it's set to:
   - ✅ **Deploy from a branch** (and select `main` or `master`)
   - ✅ **GitHub Actions** (if using workflows)

**If not enabled:**
- Select **Deploy from a branch**
- Branch: `main` or `master`
- Folder: `/ (root)`
- Click **Save**

---

### Issue 2: GitHub Actions Workflow Not Running

**Check:**
1. Go to **Actions** tab in your repository
2. Look for "Deploy Frontend to GitHub Pages" workflow
3. Check if it ran and if it succeeded

**If workflow failed:**
- Click on the failed workflow
- Check the error message
- Common errors:
  - Missing permissions (need to enable Pages in Settings first)
  - Wrong branch name
  - File path issues

**If workflow didn't run:**
- Make sure `.github/workflows/deploy-frontend.yml` exists
- Check if you pushed to `main` or `master` branch
- Try pushing again or manually trigger workflow

---

### Issue 3: Wrong Branch Selected

**Check:**
1. Settings → Pages
2. Verify the branch is `main` or `master` (not `gh-pages` or other)
3. If using GitHub Actions, select **GitHub Actions** as source

---

### Issue 4: Files in Wrong Location

**If you uploaded files directly (not via Git):**

GitHub Pages needs files to be committed via Git, not just uploaded.

**Solution:**
```powershell
# Initialize git if not done
git init

# Add all files
git add .

# Commit
git commit -m "Add frontend files"

# Push to GitHub
git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPO.git
git branch -M main
git push -u origin main
```

---

### Issue 5: Workflow Using Wrong Source

**Current workflow expects:**
- Files to be in specific folders (`home/`, `about/`, etc.)
- Files to be committed to Git

**If you uploaded files through GitHub web interface:**
- They should still work, but Git commit is preferred

---

### Issue 6: Pages URL Not Loading

**Your site URL should be:**
- `https://YOUR-USERNAME.github.io/YOUR-REPO-NAME/`
- Or: `https://YOUR-USERNAME.github.io/YOUR-REPO-NAME/home/index.html`

**If 404 error:**
- Wait 1-2 minutes after enabling Pages
- Clear browser cache
- Try incognito/private window
- Check if URL is correct (case-sensitive!)

---

## 🔧 **Quick Fix Steps**

### Step 1: Enable GitHub Pages
1. Repository → **Settings**
2. **Pages** (left sidebar)
3. Source: **Deploy from a branch**
4. Branch: **main** (or **master**)
5. Folder: **/ (root)**
6. Click **Save**

### Step 2: Check Actions
1. Go to **Actions** tab
2. If workflow didn't run, it will run automatically on next push
3. Or click "Run workflow" button manually

### Step 3: Verify Files Structure
Make sure your repository has:
```
your-repo/
├── home/
│   └── index.html
├── about/
├── book/
├── common/
├── assets/
└── .github/
    └── workflows/
        └── deploy-frontend.yml
```

### Step 4: Manual Trigger (if needed)
If workflow didn't run automatically:
1. Go to **Actions** tab
2. Click "Deploy Frontend to GitHub Pages" workflow
3. Click "Run workflow" button
4. Select branch: `main`
5. Click "Run workflow"

---

## 🚨 **Emergency Fix: Direct Upload Method**

If GitHub Actions isn't working, use direct branch deployment:

### Option A: Use `gh-pages` Branch (Manual)

```powershell
# Create and switch to gh-pages branch
git checkout -b gh-pages

# Copy files to root (for GitHub Pages)
# Create a script or manually copy:
# - home/ → keep as is
# - about/ → keep as is
# - etc.

# Commit and push
git add .
git commit -m "Deploy to GitHub Pages"
git push origin gh-pages
```

Then in Settings → Pages:
- Source: **Deploy from a branch**
- Branch: **gh-pages**
- Folder: **/ (root)**

### Option B: Use Root Directory

If you want files in root:

```powershell
# Create a deploy script
# Copy all frontend files to root
# Then commit and push
```

---

## ✅ **Verify Deployment**

1. **Check Actions Tab:**
   - Green checkmark = Success ✅
   - Red X = Failed ❌

2. **Check Settings → Pages:**
   - Should show: "Your site is live at https://..."

3. **Visit URL:**
   - Wait 1-2 minutes
   - Visit: `https://YOUR-USERNAME.github.io/YOUR-REPO-NAME/`
   - Should redirect to `home/index.html`

---

## 🐛 **Still Not Working?**

### Check These:

1. **Repository is Public?**
   - Private repos need GitHub Pro for Pages
   - Or make repo public (Settings → scroll down → Change visibility)

2. **Branch Name Correct?**
   - Must be `main` or `master`
   - Check: `git branch` to see current branch

3. **Files Committed?**
   - Check: `git log` - should show commits
   - Files must be committed, not just uploaded

4. **Workflow File Correct?**
   - Verify `.github/workflows/deploy-frontend.yml` exists
   - Check syntax is correct (YAML is sensitive)

5. **Permissions?**
   - Go to Settings → Actions → General
   - Workflow permissions: **Read and write permissions**

---

## 📞 **Need More Help?**

1. Check GitHub Actions logs for error messages
2. Verify all file paths are correct
3. Make sure `.github/workflows/` folder exists
4. Try creating a simple `index.html` in root as test

---

**Tell me what you see in the Actions tab or Settings → Pages, and I can help further!**

