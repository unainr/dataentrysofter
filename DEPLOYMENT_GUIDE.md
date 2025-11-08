# Deployment Guide - Data Entry Software

## Single Session Login Issue Fix

The issue you're experiencing where users can login from multiple browsers on live server but not locally is due to session configuration differences. Here's how to fix it:

## 🔧 Changes Made

### 1. Enhanced Login Request (`app/Http/Requests/Auth/LoginRequest.php`)
- **Single Session Enforcement**: Now properly invalidates previous sessions when user logs in from new location
- **Session Cleanup**: Removes old sessions from database
- **Detailed Logging**: Tracks login attempts and session changes

### 2. Enhanced Session Middleware (`app/Http/Middleware/CheckSessionValidity.php`)
- **Session Validation**: Checks if current session matches stored session ID
- **Automatic Logout**: Logs out users when session mismatch detected
- **Better Error Messages**: Clear messages for different logout scenarios

## 🚀 Deployment Steps

### Step 1: Prepare Production Environment

1. **Copy your project files** to your live server
2. **Update .env file** with production settings:
   ```bash
   cp .env.production .env
   ```
3. **Update these values in .env**:
   - `APP_URL=https://yourdomain.com`
   - `SESSION_DOMAIN=.yourdomain.com`
   - Database credentials
   - Mail settings

### Step 2: Configure Session Settings

**Critical Session Settings for Production:**
```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=.yourdomain.com
SESSION_SECURE_COOKIES=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
```

### Step 3: Run Deployment Commands

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Generate application key (if needed)
php artisan key:generate

# Run migrations
php artisan migrate --force

# Seed database (if needed)
php artisan db:seed

# Clear and cache config
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Step 4: Web Server Configuration

**For Apache (.htaccess in public folder):**
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ index.php [QSA,L]
</IfModule>

# Security Headers
Header always set X-Frame-Options DENY
Header always set X-Content-Type-Options nosniff
Header always set X-XSS-Protection "1; mode=block"
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
```

**For Nginx:**
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/your/project/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## 🔍 Testing Single Session Login

### Test Procedure:
1. **Login** from Browser 1 (Chrome)
2. **Login** with same account from Browser 2 (Firefox)
3. **Go back to Browser 1** and try to navigate
4. **Expected Result**: Browser 1 should be logged out with message "You have been logged in from another location"

### Debug Steps:
1. **Check logs**: `storage/logs/laravel.log`
2. **Verify session table**: Check if sessions are being created/deleted properly
3. **Test session domain**: Ensure SESSION_DOMAIN matches your domain

## 🐛 Common Issues & Solutions

### Issue 1: Multiple Sessions Still Allowed
**Solution**: 
- Verify `SESSION_DOMAIN` is set correctly
- Clear browser cookies and cache
- Check if middleware is applied to routes

### Issue 2: Users Getting Logged Out Immediately
**Solution**:
- Check `SESSION_SECURE_COOKIES` (should be `true` for HTTPS, `false` for HTTP)
- Verify `SESSION_DOMAIN` doesn't have extra dots
- Check server time zone settings

### Issue 3: Sessions Not Being Invalidated
**Solution**:
- Verify database sessions table exists
- Check database permissions
- Ensure `SESSION_DRIVER=database` is set

## 📊 Monitoring

### Check Session Activity:
```sql
-- View active sessions
SELECT user_id, COUNT(*) as session_count 
FROM sessions 
WHERE user_id IS NOT NULL 
GROUP BY user_id;

-- View user login status
SELECT id, name, email, is_logged_in, session_id, last_login_at 
FROM users 
WHERE is_logged_in = 1;
```

### Log Monitoring:
```bash
# Watch login activity
tail -f storage/logs/laravel.log | grep "logged in"

# Watch session invalidation
tail -f storage/logs/laravel.log | grep "session invalidated"
```

## 🔒 Security Considerations

1. **HTTPS Only**: Always use HTTPS in production
2. **Secure Cookies**: Set `SESSION_SECURE_COOKIES=true` for HTTPS
3. **Session Encryption**: Keep `SESSION_ENCRYPT=true`
4. **Regular Cleanup**: Set up cron job to clean old sessions
5. **Rate Limiting**: Login attempts are rate limited (5 attempts per minute)

## 📝 Environment Differences

### Local vs Production:
- **Local**: Uses SQLite, HTTP, relaxed session settings
- **Production**: Uses MySQL, HTTPS, strict session settings
- **Session Domain**: Local uses `null`, Production uses your domain

This explains why single-session works locally but not on live server - the session configuration needs to be properly set for your production domain.