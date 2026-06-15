# Deploy Color Care to Free Hosting (Demo Version)

This guide walks you through deploying the Color Care website to **InfinityFree** (free PHP hosting). The site uses **file-based storage** (no database required), so setup is straightforward.

**Quick checklist:**
1. Set `ENVIRONMENT` to `production` in `config/config.php`
2. Create account at [InfinityFree](https://www.infinityfree.com/)
3. Upload project files to `htdocs`, extract, ensure `.htaccess` is at root
4. Set `data/` folder permissions to 755
5. Visit your site URL and test

---

## Before You Deploy

1. **Switch to production mode**  
   Edit `config/config.php` and change:
   ```php
   define('ENVIRONMENT', 'production');
   ```
=
2. **Update admin email** (optional)  
   In `config/config.php`, set your admin email so only you can access the feedback inbox:
   ```php
   define('ADMIN_EMAIL', 'your-email@example.com');
   ```

---

## Deploy to InfinityFree

### Step 1: Create an Account

1. Go to [InfinityFree](https://www.infinityfree.com/)
2. Click **"Register Now"**
3. Sign up with your email (no credit card required)

### Step 2: Create a Hosting Account

1. Log in to the [InfinityFree dashboard](https://dash.infinityfree.com/)
2. Click **"Create Account"**
3. Choose a free subdomain (e.g. `colorcare.rf.gd`) or add your own domain later
4. Complete the setup—your account will be ready in a few minutes

### Step 3: Prepare Your Files for Upload

1. **Create a ZIP file** with your project folder contents:
   - `.htaccess` (root)
   - `public/` (folder with `index.php` and `.htaccess`)
   - `src/`
   - `config/`
   - `views/`
   - `includes/`
   - `assets/`
   - `data/` (folder with `.htaccess`)

2. **Exclude** (do not upload):
   - `node_modules/` (if any)
   - `.git/` (optional)
   - Local `data/*.json` files with real user data (upload empty or demo data only)

### Step 4: Upload Files via cPanel

1. In the InfinityFree dashboard, open **cPanel** for your account
2. Go to **File Manager** → `htdocs`
3. **Delete** any default files (e.g. `index.html`) in `htdocs`
4. Click **Upload**
5. Upload your project ZIP
6. Right‑click the ZIP → **Extract**
7. After extraction, your structure should look like:
   ```
   htdocs/
   ├── .htaccess
   ├── public/
   │   ├── index.php
   │   ├── .htaccess
   │   └── favicon.png (if present)
   ├── src/
   ├── config/
   ├── views/
   ├── includes/
   ├── assets/
   └── data/
       └── .htaccess
   ```

   **Important:** If the ZIP created a subfolder (e.g. `htdocs/color_care/`), move everything inside that folder up into `htdocs` so `.htaccess` is directly in `htdocs`.

### Step 5: Make Data Folder Writable

1. In File Manager, go to the `data` folder
2. Right‑click `data` → **Change Permissions**
3. Set to **755** (or **775** if 755 fails)
4. The app will create the JSON files automatically when needed (users, feedback, etc.)

### Step 6: Test Your Site

1. Visit your URL: `https://yoursite.rf.gd` (or your chosen subdomain)
2. You should see the Color Care homepage
3. Test:
   - Browse products, categories, product detail
   - Sign up (email verification may not send on free hosting—check the verification link in the response)
   - Sign in, change password, feedback form
   - Admin: log in with `ADMIN_EMAIL` to access **Manage products** and **Feedback inbox**

---

## Alternative: 000webhost

[000webhost](https://www.000webhost.com/) also offers free PHP hosting:

1. Create an account and a new website
2. Use **File Manager** or **FTP** to upload your project
3. Document root is usually `public_html`—upload your project contents there (same structure as above)
4. Set `data/` to 755 and create the JSON files as above

---

## Troubleshooting

| Problem | Solution |
|--------|----------|
| **404 on all pages** | Ensure `.htaccess` is in the document root and `mod_rewrite` is enabled (it usually is on InfinityFree). |
| **500 Internal Server Error** | Set `ENVIRONMENT` to `development` temporarily to see errors. Check file permissions and that `data/` is writable. |
| **Styles/images not loading** | Ensure `assets/` was uploaded. Check that paths use `/assets/...` correctly. |
| **Can't sign up / no email** | Free hosting often blocks PHP `mail()`. Users can still use the verification URL shown on screen. |
| **Admin feedback empty** | Log in with the exact email set in `ADMIN_EMAIL` in `config/config.php`. |

---

## Demo Data (Optional)

For a demo, you can pre-populate `data/users.json` with a test account:

```json
[
  {
    "id": "demo_user_1",
    "name": "Demo User",
    "email": "demo@example.com",
    "phone": "+201234567890",
    "password": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi",
    "created_at": "2024-01-01 12:00:00"
  }
]
```

Password for the above hash is: `password`  
**Remove or change this before any real use.**

---

## Summary

- Deploy to InfinityFree (or 000webhost)
- Set `ENVIRONMENT` to `production`
- Upload project files, extract, ensure `.htaccess` is at document root
- Make `data/` writable (755) and create/upload JSON files
- Test sign-up, sign-in, products, and admin features
