# 🚀 Deployment Guide

## Production Deployment

### 1. Server Requirements

**Minimum:**
- PHP 8.2+
- MySQL 8.0+ / PostgreSQL 13+
- Nginx / Apache
- Composer
- Node.js 18+
- 1GB RAM
- 10GB Storage

**Recommended:**
- PHP 8.3
- MySQL 8.0
- Nginx
- Redis (untuk cache & queue)
- 2GB RAM
- 20GB Storage

### 2. Shared Hosting (cPanel)

#### Step 1: Upload Files
```bash
# Zip project (exclude node_modules & vendor)
zip -r osis-voting.zip . -x "node_modules/*" "vendor/*"

# Upload via cPanel File Manager
# Extract di public_html/osis-voting
```

#### Step 2: Install Dependencies
```bash
# Via SSH atau Terminal cPanel
cd public_html/osis-voting
composer install --optimize-autoloader --no-dev
npm install
npm run build
```

#### Step 3: Setup Database
```bash
# Buat database di cPanel MySQL
# Update .env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

#### Step 4: Configure
```bash
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=AdminSeeder
php artisan storage:link
php artisan optimize
```

#### Step 5: Setup .htaccess
Buat `.htaccess` di root:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

### 3. VPS (Ubuntu/Debian)

#### Step 1: Install Dependencies
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP 8.3
sudo apt install php8.3 php8.3-fpm php8.3-mysql php8.3-xml php8.3-mbstring php8.3-curl php8.3-zip php8.3-gd -y

# Install MySQL
sudo apt install mysql-server -y

# Install Nginx
sudo apt install nginx -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install nodejs -y
```

#### Step 2: Clone & Setup
```bash
# Clone project
cd /var/www
git clone https://github.com/your-repo/osis-voting.git
cd osis-voting

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Set permissions
sudo chown -R www-data:www-data /var/www/osis-voting
sudo chmod -R 755 /var/www/osis-voting
sudo chmod -R 775 /var/www/osis-voting/storage
sudo chmod -R 775 /var/www/osis-voting/bootstrap/cache
```

#### Step 3: Configure Nginx
```bash
sudo nano /etc/nginx/sites-available/osis-voting
```

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/osis-voting/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
# Enable site
sudo ln -s /etc/nginx/sites-available/osis-voting /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

#### Step 4: Setup Database
```bash
# Login MySQL
sudo mysql

# Create database & user
CREATE DATABASE osis_voting;
CREATE USER 'osis_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON osis_voting.* TO 'osis_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Step 5: Configure Laravel
```bash
# Copy .env
cp .env.example .env
nano .env
```

Update:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=osis_voting
DB_USERNAME=osis_user
DB_PASSWORD=strong_password

CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

```bash
# Generate key & migrate
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=AdminSeeder
php artisan storage:link
php artisan optimize
```

#### Step 6: Setup SSL (Let's Encrypt)
```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d your-domain.com
```

#### Step 7: Setup Queue Worker
```bash
sudo nano /etc/systemd/system/osis-queue.service
```

```ini
[Unit]
Description=OSIS Voting Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/osis-voting
ExecStart=/usr/bin/php /var/www/osis-voting/artisan queue:work --sleep=3 --tries=3
Restart=always

[Install]
WantedBy=multi-user.target
```

```bash
sudo systemctl enable osis-queue
sudo systemctl start osis-queue
```

#### Step 8: Setup Cron
```bash
sudo crontab -e -u www-data
```

Add:
```cron
* * * * * cd /var/www/osis-voting && php artisan schedule:run >> /dev/null 2>&1
```

### 4. Docker Deployment

#### docker-compose.yml
```yaml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    ports:
      - "8000:8000"
    volumes:
      - .:/var/www/html
    environment:
      - APP_ENV=production
      - DB_HOST=mysql
    depends_on:
      - mysql
      - redis

  mysql:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: osis_voting
      MYSQL_ROOT_PASSWORD: secret
    volumes:
      - mysql_data:/var/lib/mysql

  redis:
    image: redis:alpine
    ports:
      - "6379:6379"

volumes:
  mysql_data:
```

#### Dockerfile
```dockerfile
FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git curl zip unzip \
    libpng-dev libonig-dev libxml2-dev

RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --optimize-autoloader --no-dev
RUN php artisan key:generate
RUN php artisan optimize

CMD php artisan serve --host=0.0.0.0 --port=8000
```

```bash
# Build & run
docker-compose up -d
docker-compose exec app php artisan migrate --force
```

### 5. Performance Optimization

#### Enable OPcache
```bash
sudo nano /etc/php/8.3/fpm/php.ini
```

```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
```

#### Laravel Optimization
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
composer dump-autoload --optimize
```

#### Setup Redis Cache
```bash
sudo apt install redis-server -y
composer require predis/predis
```

Update `.env`:
```env
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### 6. Backup Strategy

#### Database Backup (Daily)
```bash
#!/bin/bash
# /usr/local/bin/backup-db.sh

DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u osis_user -p'password' osis_voting > /backups/db_$DATE.sql
find /backups -name "db_*.sql" -mtime +7 -delete
```

```bash
# Add to cron
0 2 * * * /usr/local/bin/backup-db.sh
```

#### Files Backup
```bash
#!/bin/bash
# /usr/local/bin/backup-files.sh

DATE=$(date +%Y%m%d_%H%M%S)
tar -czf /backups/files_$DATE.tar.gz /var/www/osis-voting/storage
find /backups -name "files_*.tar.gz" -mtime +7 -delete
```

### 7. Monitoring

#### Setup Sentry (Error Tracking)
```bash
composer require sentry/sentry-laravel
php artisan sentry:publish --dsn=your-sentry-dsn
```

#### Setup Uptime Monitoring
- Use UptimeRobot / Pingdom
- Monitor: https://your-domain.com/health

### 8. Security Checklist

- [ ] SSL Certificate installed
- [ ] Firewall configured (UFW)
- [ ] SSH key-only authentication
- [ ] Database user with limited privileges
- [ ] APP_DEBUG=false in production
- [ ] Strong passwords for all accounts
- [ ] Regular security updates
- [ ] Backup automation
- [ ] Rate limiting enabled
- [ ] CSRF protection enabled

### 9. Post-Deployment

```bash
# Clear all caches
php artisan optimize:clear

# Rebuild caches
php artisan optimize

# Test application
php artisan test

# Check logs
tail -f storage/logs/laravel.log
```

### 10. Troubleshooting

**500 Error:**
```bash
php artisan optimize:clear
sudo chmod -R 775 storage bootstrap/cache
```

**Database Connection Error:**
```bash
# Check MySQL status
sudo systemctl status mysql

# Test connection
php artisan tinker
>>> DB::connection()->getPdo();
```

**Queue Not Processing:**
```bash
sudo systemctl restart osis-queue
php artisan queue:restart
```

---

**Production URL:** https://your-domain.com
**Admin Panel:** https://your-domain.com/admin
**Voting Page:** https://your-domain.com/voting

Selamat! Aplikasi sudah live di production! 🎉
