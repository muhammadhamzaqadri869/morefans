# Quick Deployment Guide

## 🚀 Railway Deployment (Easiest - Recommended)

### Step 1: Prepare Your Code
1. Make sure all files are committed to GitHub
2. Ensure `composer.json` exists (already created)

### Step 2: Deploy to Railway
1. Go to [railway.app](https://railway.app)
2. Sign up/login with GitHub
3. Click **"New Project"** → **"Deploy from GitHub repo"**
4. Select your repository
5. Railway will auto-detect PHP

### Step 3: Configure Environment Variables
In Railway dashboard, go to **Variables** tab and add:

```
STRIPE_SECRET_KEY=sk_test_...
STRIPE_PUBLISHABLE_KEY=pk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
DB_HOST=your-db-host
DB_USER=your-db-user
DB_PASS=your-db-password
DB_NAME=mffansdb
```

### Step 4: Add Database
1. In Railway, click **"New"** → **"Database"** → **"MySQL"**
2. Railway will provide connection details
3. Update your environment variables with the database credentials
4. Import your database:
   - Go to database service
   - Click "Connect" → "MySQL"
   - Import `database/mffansdb (1).sql`

### Step 5: Update Stripe Webhook
1. Go to Stripe Dashboard → Webhooks
2. Add endpoint: `https://your-app.railway.app/webhook.php`
3. Copy the webhook secret and update `STRIPE_WEBHOOK_SECRET` in Railway

### Step 6: Deploy!
Railway will automatically deploy. Your app will be live at:
`https://your-app-name.railway.app`

---

## 🌐 Render Deployment

### Step 1: Create Account
1. Go to [render.com](https://render.com)
2. Sign up with GitHub

### Step 2: Create Web Service
1. Click **"New"** → **"Web Service"**
2. Connect your GitHub repository
3. Configure:
   - **Name:** mobilestripe
   - **Environment:** PHP
   - **Build Command:** `composer install`
   - **Start Command:** `php -S 0.0.0.0:$PORT -t .`

### Step 3: Add Environment Variables
Same as Railway (see above)

### Step 4: Add Database
1. Click **"New"** → **"PostgreSQL"** (or MySQL)
2. Use connection details in your app

### Step 5: Deploy!

---

## 🔧 Heroku Deployment

### Step 1: Install Heroku CLI
```bash
# Download from https://devcenter.heroku.com/articles/heroku-cli
```

### Step 2: Login
```bash
heroku login
```

### Step 3: Create App
```bash
heroku create your-app-name
```

### Step 4: Set Environment Variables
```bash
heroku config:set STRIPE_SECRET_KEY=sk_test_...
heroku config:set STRIPE_PUBLISHABLE_KEY=pk_test_...
heroku config:set STRIPE_WEBHOOK_SECRET=whsec_...
heroku config:set DB_HOST=...
heroku config:set DB_USER=...
heroku config:set DB_PASS=...
heroku config:set DB_NAME=mffansdb
```

### Step 5: Add MySQL Addon
```bash
heroku addons:create cleardb:ignite
```

### Step 6: Deploy
```bash
git push heroku main
```

---

## ⚙️ Environment Variables Reference

| Variable | Description | Example |
|----------|-------------|---------|
| `STRIPE_SECRET_KEY` | Stripe secret key | `sk_test_...` |
| `STRIPE_PUBLISHABLE_KEY` | Stripe publishable key | `pk_test_...` |
| `STRIPE_WEBHOOK_SECRET` | Webhook signing secret | `whsec_...` |
| `DB_HOST` | Database host | `localhost` or `db.railway.app` |
| `DB_USER` | Database username | `root` |
| `DB_PASS` | Database password | `yourpassword` |
| `DB_NAME` | Database name | `mffansdb` |

---

## 🔍 Post-Deployment Checklist

- [ ] Test login/signup
- [ ] Test subscription payment
- [ ] Test webhook (use Stripe CLI: `stripe listen --forward-to localhost:3000/webhook.php`)
- [ ] Update Stripe webhook URL in dashboard
- [ ] Test unsubscribe functionality
- [ ] Check error logs
- [ ] Verify HTTPS is working
- [ ] Test on mobile devices

---

## 🐛 Troubleshooting

### Database Connection Issues
- Check environment variables are set correctly
- Verify database is accessible from your app
- Check firewall rules

### Stripe Webhook Not Working
- Verify webhook URL is correct
- Check webhook secret matches
- Use Stripe Dashboard to see webhook events

### 500 Errors
- Check server error logs
- Verify all PHP extensions are installed
- Check file permissions

---

## 📝 Notes

- **Netlify doesn't support PHP** - Use Railway, Render, or Heroku instead
- Always use environment variables for sensitive data
- Test webhooks using Stripe CLI before going live
- Use HTTPS in production (most platforms provide this automatically)
