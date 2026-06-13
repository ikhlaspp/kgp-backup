# Runbook Deployment — VPS Ubuntu (Task 4.6)

Target: Ubuntu 22.04/24.04 LTS · PHP 8.3 · Nginx · MySQL 8 · Node 20 (build saja).
Ganti `kgp.co.id` dengan domain final di semua langkah.

## 1. Provision stack

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server software-properties-common unzip git curl
sudo add-apt-repository ppa:ondrej/php -y && sudo apt update
sudo apt install -y php8.3-fpm php8.3-cli php8.3-mysql php8.3-sqlite3 php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-intl php8.3-bcmath
curl -sS https://getcomposer.org/installer | php && sudo mv composer.phar /usr/local/bin/composer
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash - && sudo apt install -y nodejs
sudo mysql_secure_installation
```

Buat database + user:

```sql
CREATE DATABASE kgp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'kgp'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_KUAT';
GRANT ALL PRIVILEGES ON kgp.* TO 'kgp'@'localhost';
FLUSH PRIVILEGES;
```

## 2. Deploy aplikasi

```bash
sudo mkdir -p /var/www && cd /var/www
sudo git clone <URL_REPO> kgp && cd kgp
sudo chown -R www-data:www-data /var/www/kgp

sudo -u www-data cp .env.example .env
sudo -u www-data nano .env
```

`.env` produksi — nilai yang WAJIB diubah:

```dotenv
APP_NAME=KGP
APP_ENV=production
APP_DEBUG=false
APP_URL=https://kgp.co.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kgp
DB_USERNAME=kgp
DB_PASSWORD=GANTI_PASSWORD_KUAT

SESSION_LIFETIME=30

GEMINI_API_KEY=<key produksi>
GROK_API_KEY=<key produksi>
```

Lanjut:

```bash
sudo -u www-data composer install --no-dev --optimize-autoloader
sudo -u www-data npm ci && sudo -u www-data npm run build
sudo -u www-data php artisan key:generate
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan db:seed --force          # seed awal (master data + admin default)
sudo -u www-data php artisan storage:link
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
```

> Setelah training: ganti password user superadmin default dan hapus user demo.

## 3. Nginx vhost + SSL

Salin `deploy/nginx-kgp.conf` ke server:

```bash
sudo cp deploy/nginx-kgp.conf /etc/nginx/sites-available/kgp
sudo ln -s /etc/nginx/sites-available/kgp /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

SSL Let's Encrypt (juga memasang redirect HTTP→HTTPS otomatis):

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d kgp.co.id -d www.kgp.co.id --redirect -m admin@kgp.co.id --agree-tos
```

Perbarui `public/robots.txt` — pastikan baris `Sitemap:` memakai domain final.

## 4. Scheduler & queue (bila dipakai)

```bash
sudo crontab -u www-data -e
# tambahkan:
* * * * * cd /var/www/kgp && php artisan schedule:run >> /dev/null 2>&1
```

## 5. Backup otomatis DB + restore

Pasang skrip `deploy/backup-db.sh`:

```bash
sudo cp deploy/backup-db.sh /usr/local/bin/kgp-backup-db.sh
sudo chmod 700 /usr/local/bin/kgp-backup-db.sh
sudo nano /usr/local/bin/kgp-backup-db.sh   # isi kredensial DB
sudo crontab -e
# backup harian jam 02:00, retensi 14 hari (diatur di skrip):
0 2 * * * /usr/local/bin/kgp-backup-db.sh
```

Restore:

```bash
gunzip < /var/backups/kgp/kgp-YYYYMMDD-HHMMSS.sql.gz | mysql -u kgp -p kgp
php artisan config:clear && php artisan cache:clear
```

Uji restore minimal 1x sebelum serah terima (ke database kosong `kgp_test_restore`).

## 6. Update rilis berikutnya

```bash
cd /var/www/kgp
sudo -u www-data git pull
sudo -u www-data composer install --no-dev --optimize-autoloader
sudo -u www-data npm ci && sudo -u www-data npm run build
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan config:cache && sudo -u www-data php artisan route:cache && sudo -u www-data php artisan view:cache
```

## 7. Checklist go-live & serah terima

- [ ] Website live di domain + SSL aktif (gembok hijau, redirect HTTP→HTTPS).
- [ ] `APP_DEBUG=false`, `APP_ENV=production` terverifikasi.
- [ ] PageSpeed mobile & desktop ≥ 80 (screenshot disimpan).
- [ ] sitemap.xml terdaftar di Google Search Console.
- [ ] Chatbot diuji live: FAQ → Gemini → fallback Grok.
- [ ] Backup harian jalan + restore teruji.
- [ ] Training admin: 1 siklus CRUD penuh (tambah layanan → edit → hapus) berhasil dilakukan admin KGP.
- [ ] Password superadmin default sudah diganti.
- [ ] Dokumen diserahkan: runbook ini, `docs/panduan-admin.md`, `docs/keamanan.md`, kredensial (via channel aman).
