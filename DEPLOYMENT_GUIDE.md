# Deployment Guide for PHP Stripe Application

## ⚠️ Important: Netlify Limitation

**Netlify does NOT support PHP applications.** Netlify is designed for static sites and serverless functions (Node.js, Go, etc.), but not PHP.

## Recommended Hosting Options for PHP Applications

### Option 1: Railway (Recommended - Easy & Free Tier)
Railway supports PHP out of the box and is very easy to deploy.

**Steps:**
1. Go to [railway.app](https://railway.app)
2. Sign up with GitHub
3. Click "New Project" → "Deploy from GitHub repo"
4. Select your repository
5. Railway will auto-detect PHP
6. Add environment variables:
   - Database connection (use Railway's PostgreSQL or MySQL)
   - Stripe keys
7. Deploy!

**Pros:** Free tier, easy setup, auto-deploys from GitHub

---

### Option 2: Render (Free Tier Available)
Similar to Railway, supports PHP.

**Steps:**
1. Go to [render.com](https://render.com)
2. Sign up with GitHub
3. Click "New" → "Web Service"
4. Connect your GitHub repo
5. Settings:
   - **Build Command:** `composer install` (if needed)
   - **Start Command:** `php -S 0.0.0.0:$PORT -t .`
   - **Environment:** PHP
6. Add environment variables
7. Deploy!

**Pros:** Free tier, good for PHP apps

---

### Option 3: Heroku (Paid, but reliable)
Classic choice for PHP apps.

**Steps:**
1. Install Heroku CLI
2. Create `Procfile`:
   ```
   web: vendor/bin/heroku-php-apache2
   ```
3. Create `composer.json` (if not exists)
4. Deploy:
   ```bash
   heroku create your-app-name
   git push heroku main
   ```

---

### Option 4: DigitalOcean App Platform
Good balance of price and features.

**Steps:**
1. Go to [DigitalOcean App Platform](https://www.digitalocean.com/products/app-platform)
2. Connect GitHub repo
3. Configure PHP runtime
4. Add database (MySQL/PostgreSQL)
5. Set environment variables
6. Deploy!

---

### Option 5: Split Architecture (Netlify Frontend + PHP Backend)

If you really want to use Netlify, you can:
- **Frontend (Netlify):** Static HTML/CSS/JS files
- **Backend (Separate PHP host):** API endpoints for PHP logic

This requires refactoring your app into a frontend/backend architecture.

---

## Pre-Deployment Checklist

### 1. Environment Variables
Create a `.env` file or set these in your hosting platform:

```env
STRIPE_SECRET_KEY=sk_test_...
STRIPE_PUBLISHABLE_KEY=pk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
DB_HOST=your-db-host
DB_USER=your-db-user
DB_PASS=your-db-password
DB_NAME=mffansdb
```

### 2. Database Setup
- Export your database: `database/mffansdb (1).sql`
- Import to your hosting provider's database
- Update connection details in `config.php`

### 3. Update `config.php` for Production
Make sure database connection uses environment variables:

```php
$conn = new mysqli(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASS') ?: '',
    getenv('DB_NAME') ?: 'mffansdb'
);
```

### 4. Webhook Configuration
- Update webhook URL in Stripe Dashboard to: `https://your-domain.com/webhook.php`
- Use the webhook secret from Stripe

### 5. Update URLs in Code
Make sure all URLs are dynamic (already done in `create_checkout.php`)

---

## Quick Start: Railway Deployment (Recommended)

### Step 1: Prepare Files

Create `railway.json`:
```json
{
  "$schema": "https://railway.app/railway.schema.json",
  "build": {
    "builder": "NIXPACKS"
  },
  "deploy": {
    "startCommand": "php -S 0.0.0.0:$PORT -t .",
    "restartPolicyType": "ON_FAILURE",
    "restartPolicyMaxRetries": 10
  }
}
```

### Step 2: Update config.php for Environment Variables

```php
$conn = new mysqli(
    $_ENV['DB_HOST'] ?? 'localhost',
    $_ENV['DB_USER'] ?? 'root',
    $_ENV['DB_PASS'] ?? '',
    $_ENV['DB_NAME'] ?? 'mffansdb'
);
```

### Step 3: Deploy
1. Push code to GitHub
2. Connect Railway to GitHub
3. Add environment variables
4. Deploy!

---

## Files to Create/Update

I'll help you create the necessary configuration files for deployment.
