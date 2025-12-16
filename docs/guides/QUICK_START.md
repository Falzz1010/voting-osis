# 🚀 Quick Start Guide

## Setup Cepat (5 Menit)

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Database
```bash
php artisan migrate:fresh
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=DemoSeeder
```

### 3. Run Server
```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

### 4. Login & Test

**Siswa Login (Voting):** http://localhost:8000/login
- Email: `siswa1@osis.sch.id` sampai `siswa50@osis.sch.id`
- Password: `password`
- Redirect ke: `/voting`

**Admin Panel:** http://localhost:8000/admin
- Email: `admin@osis.sch.id`
- Password: `password`

**Panitia:**
- Email: `panitia@osis.sch.id`
- Password: `password`

**Direct URLs:**
- Home: http://localhost:8000 (redirect ke login/voting)
- Voting: http://localhost:8000/voting (requires auth)
- Admin: http://localhost:8000/admin

## 📋 Checklist Testing

- [ ] Login sebagai admin
- [ ] Lihat dashboard (stats & chart)
- [ ] Cek data Elections, Candidates, Users
- [ ] Login sebagai siswa
- [ ] Akses /voting
- [ ] Pilih kandidat & konfirmasi
- [ ] Cek hasil di admin dashboard
- [ ] Coba voting lagi (harus ditolak)
- [ ] Export data votes ke Excel

## 🎯 Next Steps

1. **Customize branding** - Edit logo & warna di AdminPanelProvider
2. **Import data siswa real** - Via Excel di Users menu
3. **Setup email** - Konfigurasi MAIL di .env
4. **Deploy production** - Gunakan MySQL & setup proper server

## ⚠️ Troubleshooting

**Error: Class not found**
```bash
composer dump-autoload
php artisan optimize:clear
```

**Livewire tidak update**
```bash
npm run build
php artisan view:clear
```

**Database error**
```bash
php artisan migrate:fresh
php artisan db:seed --class=AdminSeeder
```

## 📞 Need Help?

Baca dokumentasi lengkap di `README.md`
