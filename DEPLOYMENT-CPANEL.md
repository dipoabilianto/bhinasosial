# DEPLOYMENT — bhinasosial.natalink.id (cPanel / Rumahweb)

Dokumen ini mencatat cara aplikasi live dan alur **push → GitHub Actions → branch production → cPanel pull**, mengikuti pola yang sama dengan project UFace (`atendance`) di mesin ini.

## Status live

| Item | Nilai |
|---|---|
| URL | https://bhinasosial.natalink.id |
| Hosting | cPanel / LiteSpeed, `jeneberang.iixcp.rumahweb.net:2223` |
| User SSH | `natali877` |
| App path | `/home/natali877/bhinasosial-app` |
| Document root | `~/public_html/bhinasosial.natalink.id` → symlink ke `~/bhinasosial-app/public` |
| Database | `natali877_bhinasosial` |
| PHP | 8.4 |
| SSL | Let's Encrypt AutoSSL |
| Repo | `git@github.com:dipoabilianto/bhinasosial.git` (private) |
| Branch deploy | `production` (dibuat otomatis oleh GitHub Actions) |

## Alur deploy

```text
git push origin main
        ↓
GitHub Actions CI (test + build frontend)
        ↓
Build frontend di runner (server cPanel tidak punya Node)
        ↓
Commit + push branch "production" (kode + public/build)
        ↓
Cron cPanel tiap 3 menit menarik branch production
        ↓
backup → maintenance → composer → migrate → cache → live
```

Model **pull** dipilih karena koneksi SSH masuk dari GitHub ke cPanel tidak stabil/dibatasi firewall. Server menarik dari GitHub, bukan GitHub menekan server.

Workflow:
- `.github/workflows/ci.yml`
- `.github/workflows/deploy.yml` — publish branch production.

Script server:
- `deploy/cpanel-pull-deploy.sh`
- `deploy/cpanel-backup.sh`

---

## Langkah setup server (sekali saja)

### 1. Buat repository GitHub (private)

Di komputer pengembangan (sudah `git init`):

```bash
cd /home/natalink/Documents/Develope/bhinasosial
git remote add origin git@github.com:dipoabilianto/bhinasosial.git
git push -u origin main
```

Buat repo `bhinasosial` di GitHub (private), lalu jalankan perintah di atas.

### 2. Buat subdomain di cPanel

- cPanel → Domains → Create A New Domain → subdomain `bhinasosial.natalink.id`.
- Buat database MySQL: cPanel → MySQL Databases:
  - DB `natali877_bhinasosial`, user `natali877_bhinasosial`, password kuat.
- PHP versi: MultiPHP Manager → set domain ini ke PHP 8.4.

### 3. Deploy key read-only di server

SSH ke server:

```bash
ssh rumahweb-sidumas
```

Generate key deploy khusus (tanpa passphrase):

```bash
ssh-keygen -t ed25519 -C "github-bhinasosial-deploy" -f ~/.ssh/bhinasosial_deploy -N ""
cat ~/.ssh/bhinasosial_deploy.pub
```

Tambahkan public key tadi ke GitHub → repo `bhinasosial` → Settings → Deploy keys → Add deploy key → **centang Allow write access? = TIDAK** (read-only).

### 4. Clone & konfigurasi git

```bash
cd ~
git clone git@github.com:dipoabilianto/bhinasosial.git bhinasosial-app
cd bhinasosial-app
git config core.sshCommand "ssh -i /home/natali877/.ssh/bhinasosial_deploy -o StrictHostKeyChecking=accept-new -o IdentitiesOnly=yes"
git checkout production
```

> Kalau clone pertama gagal karena key, clone pakai HTTPS + PAT sekali, lalu set remote SSH + `core.sshCommand` di atas.

### 5. Isi `.env` produksi

```bash
cd ~/bhinasosial-app
cp .env.example .env
/usr/local/bin/php artisan key:generate
```

Edit `.env` (permission `600`):

```dotenv
APP_NAME="Bhina Sosial"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://bhinasosial.natalink.id
APP_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=natali877_bhinasosial
DB_USERNAME=natali877_bhinasosial
DB_PASSWORD=<password_db>

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
MEDIA_DISK=public

MAIL_MAILER=smtp
MAIL_HOST=mail.natalink.id
MAIL_PORT=465
MAIL_USERNAME=<email_cpanel>
MAIL_PASSWORD=<password_email>
MAIL_FROM_ADDRESS=<email_cpanel>
MAIL_FROM_NAME="Bhina Sosial"

PRIMEUI_LICENSE_KEY=
```

> `APP_KEY` dipakai untuk enkripsi data (termasuk backup terenkripsi). Simpan terpisah, jangan regenerate setelah data masuk.

### 6. Install, migrate, seed, storage link

```bash
cd ~/bhinasosial-app
/home/natali877/.local/bin/composer install --no-dev --optimize-autoloader --no-interaction --no-scripts
/usr/local/bin/php artisan package:discover --ansi
/usr/local/bin/php artisan migrate --force
/usr/local/bin/php artisan db:seed --force
ln -s /home/natali877/bhinasosial-app/storage/app/public public/storage
```

> `--no-scripts` karena `proc_open` dimatikan di cPanel. `package:discover` dijalankan manual.
> `artisan storage:link` TIDAK dipakai karena `exec()` dimatikan — buat symlink manual dengan `ln -s`.

### 7. Document root

cPanel menyimpan banyak domain di `public_html` yang sama — **JANGAN** ganti `public_html` itu sendiri. Ganti cuma subfoldernya:

```bash
cd ~/public_html
mv bhinasosial.natalink.id bhinasosial.natalink.id.cpanel-bak
ln -s /home/natali877/bhinasosial-app/public bhinasosial.natalink.id
```

### 8. Cron Jobs (cPanel → Cron Jobs)

```cron
*/3 * * * * /home/natali877/bhinasosial-app/deploy/cpanel-pull-deploy.sh >> /home/natali877/bhinasosial-app/storage/logs/deploy.log 2>&1
* * * * * /usr/local/bin/php /home/natali877/bhinasosial-app/artisan schedule:run >> /home/natali877/bhinasosial-app/storage/logs/scheduler.log 2>&1
30 1 * * * /home/natali877/bhinasosial-app/deploy/cpanel-backup.sh >> /home/natali877/backups-bhinasosial/backup.log 2>&1
```

> Queue worker tidak diperlukan saat ini (tidak ada job `ShouldQueue`; notifikasi database dikirim sinkron). Jika nanti diperlukan, tambahkan:
> `* * * * * /usr/local/bin/php /home/natali877/bhinasosial-app/artisan queue:work --max-time=55 --tries=3 >> .../queue-cron.log 2>&1`

Cek:

```bash
crontab -l
tail -50 ~/bhinasosial-app/storage/logs/deploy.log
```

### 9. AutoSSL

cPanel → SSL/TLS Status → Run AutoSSL untuk `bhinasosial.natalink.id` (dan `www`). `APP_URL` wajib `https`.

---

## Environment produksi

`.env` ada di `~/bhinasosial-app/.env`, permission `600`, tidak masuk Git.

Setelah `.env` berubah:

```bash
cd ~/bhinasosial-app
/usr/local/bin/php artisan optimize:clear
/usr/local/bin/php artisan config:cache
/usr/local/bin/php artisan route:cache
/usr/local/bin/php artisan view:cache
```

---

## Akun Super Admin

Akun default dari seeder: `admin@bhinasosial.sch.id` / password `password`, role `super_admin`, PIN `110995`, verification key `ABCDEF`.

**Segera ganti password** setelah live (login → ubah password). Atau buat akun baru dengan password kuat lewat tinker:

```bash
cd ~/bhinasosial-app
/usr/local/bin/php artisan tinker --execute="\$u = App\\Models\\User::updateOrCreate(['email' => 'admin@bhinasosial.sch.id'], ['name' => 'Super Admin', 'username' => 'superuser', 'password' => 'PASSWORD_AMAN_PANJANG_UNIK']); \$u->assignRole('super_admin');"
```

---

## Backup

Script `deploy/cpanel-backup.sh`:

- dump MySQL;
- arsipkan media `storage/app/public`;
- enkripsi AES-256-CBC/PBKDF2 dengan `APP_KEY`;
- retensi 14 hari;
- dijalankan cron 01:30 dan sebelum deploy.

```bash
bash ~/bhinasosial-app/deploy/cpanel-backup.sh
ls -lh ~/backups-bhinasosial
```

**Penting:** simpan `APP_KEY` terpisah. Tanpa `APP_KEY` yang sama, backup tidak bisa didekripsi.

---

## Deploy manual (darurat)

```bash
ssh rumahweb-sidumas
cd ~/bhinasosial-app
git fetch origin production
git reset --hard origin/production
/home/natali877/.local/bin/composer install --no-dev --optimize-autoloader --no-interaction --no-scripts
/usr/local/bin/php artisan package:discover --ansi
/usr/local/bin/php artisan migrate --force
ln -sfn /home/natali877/bhinasosial-app/storage/app/public public/storage
/usr/local/bin/php artisan optimize:clear
/usr/local/bin/php artisan config:cache
/usr/local/bin/php artisan route:cache
/usr/local/bin/php artisan view:cache
chmod -R ug+rwX storage bootstrap/cache
```

## Rollback

Revert commit bermasalah di `main`, push. Workflow membangun ulang `production`, cron mengambilnya. Bisa juga revert ke commit production sebelumnya lalu `git push origin <commit>:production --force`.

Backup database/media ada di `~/backups-bhinasosial`; restore memerlukan `APP_KEY` yang sama dan prosedur import MySQL.

---

## Keamanan

- Repo private.
- Deploy key server read-only ke GitHub.
- Tidak ada port SSH masuk tambahan dari GitHub.
- `.env` permission 600.
- HTTPS valid, `APP_DEBUG=false`.
- `storage:link` hanya untuk media public; file lain di `storage/app` tidak terekspos.
- Ganti password default seeder sebelum diumumkan ke publik.
- Backup terenkripsi, retensi otomatis.
