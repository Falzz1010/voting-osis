# 🚀 QUICK REFERENCE - OSIS Voting System

Panduan cepat untuk menggunakan sistem pemilihan OSIS.

---

## 📋 LOGIN CREDENTIALS

### Admin
- **URL:** http://127.0.0.1:8000/admin
- **Email:** admin@osis.sch.id
- **Password:** password

### Panitia
- **URL:** http://127.0.0.1:8000/panitia
- **Email:** panitia@osis.sch.id
- **Password:** password

### Siswa
- **URL:** http://127.0.0.1:8000/voting
- **Email:** siswa1@osis.sch.id (sampai siswa50@osis.sch.id)
- **Password:** password

---

## ⚡ QUICK START

```bash
# 1. Setup database
php artisan migrate:fresh --seed

# 2. Generate template
php artisan generate:template

# 3. Clear cache
php artisan optimize:clear

# 4. Run server
php artisan serve

# 5. Open browser
http://127.0.0.1:8000
```

---

## 🎯 FITUR UTAMA

### Admin
1. **Import Siswa** → Users → Import Excel
2. **Tambah Kandidat** → Candidates → Create
3. **Buat Pemilihan** → Elections → Create
4. **Kirim Notifikasi** → Elections → Kirim Notifikasi ⭐
5. **Lihat Arsip** → Dashboard → Scroll ke bawah ⭐
6. **Export PDF** → Elections → Export PDF
7. **Reset Voting** → Elections → Reset Voting

### Panitia
1. **Lihat Dashboard** → Login → Dashboard
2. **Monitor Hasil** → Real-time update (5s)
3. **Export Berita Acara** → Dashboard → Download PDF

### Siswa
1. **Login** → /voting
2. **Lihat Notifikasi** → Klik bell icon 🔔 ⭐
3. **Lihat Kandidat** → Scroll ke bawah
4. **Pilih Kandidat** → Klik "PILIH KANDIDAT INI"
5. **Konfirmasi** → Klik "Ya, Saya Yakin"

---

## 🔔 NOTIFIKASI (BARU!)

### Kirim Manual (Admin)
```
Elections → Pilih election → Kirim Notifikasi
```

### Kirim via Command
```bash
php artisan voting:notify
```

### Auto-Send (Scheduler)
```bash
# Development
php artisan schedule:work

# Production (crontab)
* * * * * cd /path && php artisan schedule:run
```

### Lihat Notifikasi (Siswa)
```
Login → Klik bell icon 🔔 → Lihat daftar
```

---

## 📁 ARSIP (BARU!)

### Lihat Arsip (Admin)
```
Dashboard → Scroll ke bawah → Widget "📁 Arsip Pemilihan"
```

### Download PDF
```
Arsip → Klik "Lihat Hasil" → PDF terbuka
```

---

## 📊 DASHBOARD WIDGETS

### Admin Dashboard
1. **Stats Overview** - 4 stat cards
2. **Voting Chart** - Bar chart
3. **Candidate Ranking** - Table ranking
4. **Election Archive** - Archive table ⭐

### Panitia Dashboard
1. **Panitia Stats** - 4 stat cards
2. **Panitia Chart** - Bar chart
3. **Panitia Ranking** - Table ranking
4. **Export Report** - Download PDF

**Update:** Setiap 5 detik otomatis!

---

## 🔧 COMMANDS

```bash
# Migration
php artisan migrate
php artisan migrate:fresh --seed

# Generate template
php artisan generate:template

# Send notifications
php artisan voting:notify

# Scheduler
php artisan schedule:work

# Cache
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Tinker
php artisan tinker
```

---

## 📂 FILE LOCATIONS

### Models
```
app/Models/
├── User.php
├── Role.php
├── Election.php
├── Candidate.php
├── Vote.php
└── ActivityLog.php
```

### Resources
```
app/Filament/Resources/
├── Users/UserResource.php
├── Candidates/CandidateResource.php
├── Elections/ElectionResource.php
└── Votes/VoteResource.php
```

### Widgets
```
app/Filament/Widgets/
├── StatsOverview.php
├── VotingChart.php
├── CandidateRanking.php
└── ElectionArchive.php ⭐
```

### Notifications ⭐
```
app/Notifications/
└── VotingOpenedNotification.php

app/Console/Commands/
└── SendVotingNotifications.php
```

---

## 🎨 UI COMPONENTS

### Notification Bell
```html
🔔 (badge: 5)
```

### Countdown Timer
```
⏰ 7 Hari 12 Jam 30 Menit 45 Detik
```

### Ranking
```
🥇 Kandidat 1 - 45%
🥈 Kandidat 2 - 35%
🥉 Kandidat 3 - 20%
```

---

## 🔒 SECURITY

### Voting Protection
- ✅ 1 siswa = 1 suara
- ✅ Unique token per vote
- ✅ IP tracking
- ✅ Device tracking
- ✅ Database transaction

### Authorization
- ✅ Policy-based
- ✅ Role-based access
- ✅ CSRF protection
- ✅ XSS protection

---

## 📱 RESPONSIVE

### Desktop
- Full width layout
- Collapsible sidebar
- 3 columns grid

### Tablet
- 2 columns grid
- Responsive sidebar

### Mobile
- 1 column grid
- Mobile menu
- Touch-friendly

---

## 🧪 TESTING

### Quick Test
```bash
# 1. Login admin
http://127.0.0.1:8000/admin

# 2. Check dashboard
Lihat 4 widgets

# 3. Login siswa
http://127.0.0.1:8000/voting

# 4. Vote
Pilih kandidat → Konfirmasi

# 5. Check dashboard lagi
Lihat update real-time
```

### Test Notifikasi ⭐
```bash
# 1. Kirim notifikasi
php artisan voting:notify

# 2. Login siswa
http://127.0.0.1:8000/voting

# 3. Lihat bell icon
Harus ada badge merah

# 4. Klik bell
Lihat daftar notifikasi
```

### Test Arsip ⭐
```bash
# 1. Set election completed
php artisan tinker
>>> $e = Election::first()
>>> $e->status = 'completed'
>>> $e->save()

# 2. Login admin
http://127.0.0.1:8000/admin

# 3. Scroll ke bawah
Lihat widget arsip
```

---

## 🚨 TROUBLESHOOTING

### Error 419 (CSRF)
```bash
php artisan config:clear
php artisan cache:clear
```

### Error 500
```bash
php artisan optimize:clear
php artisan migrate:fresh --seed
```

### Notification tidak muncul
```bash
# Check migration
php artisan migrate

# Check user model
php artisan tinker
>>> User::first()->notifications
```

### Widget tidak muncul
```bash
# Clear cache
php artisan optimize:clear

# Check provider
app/Providers/Filament/AdminPanelProvider.php
```

---

## 📚 DOCUMENTATION

### Must Read
1. **START_HERE.md** - Panduan awal
2. **QUICK_START.md** - Quick start
3. **USER_GUIDE.md** - Panduan lengkap

### Feature Docs
4. **ADMIN_FEATURES.md** - Fitur admin
5. **PANITIA_FEATURES.md** - Fitur panitia
6. **SISWA_FEATURES.md** - Fitur siswa
7. **VOTING_FEATURES.md** - Fitur voting
8. **DASHBOARD_FEATURES.md** - Fitur dashboard
9. **NOTIFICATION_ARCHIVE.md** - Notifikasi & arsip ⭐

### Technical Docs
10. **IMPORT_EXPORT.md** - Import/export
11. **TESTING.md** - Testing guide
12. **DEPLOYMENT.md** - Deployment guide
13. **PROJECT_STRUCTURE.md** - Struktur project

### Summary Docs
14. **ALL_FEATURES_COMPLETE.md** - Summary lengkap
15. **COMPLETE_FEATURES_LIST.md** - Daftar fitur
16. **FINAL_IMPLEMENTATION.md** - Implementasi final ⭐

---

## 🎯 SHORTCUTS

### Admin Panel
- **Dashboard:** `/admin`
- **Users:** `/admin/users`
- **Candidates:** `/admin/candidates`
- **Elections:** `/admin/elections`
- **Votes:** `/admin/votes`

### Panitia Panel
- **Dashboard:** `/panitia`

### Public
- **Login:** `/login`
- **Voting:** `/voting`
- **Logout:** `/logout`

---

## 💡 TIPS

### Performance
- Dashboard update setiap 5s
- Countdown update setiap 1s
- Use pagination untuk data besar
- Clear cache secara berkala

### Security
- Ganti password default
- Backup database berkala
- Monitor activity log
- Check voting tokens

### UI/UX
- Test di mobile
- Check responsive
- Verify animations
- Test empty states

---

## 🎉 QUICK WINS

### 5 Menit Setup
```bash
git clone <repo>
cd osis-voting
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

### 1 Menit Test
```
1. Login admin (admin@osis.sch.id / password)
2. Login siswa (siswa1@osis.sch.id / password)
3. Vote kandidat
4. Check dashboard update
```

### 30 Detik Demo
```
1. Open /voting
2. Lihat countdown timer
3. Lihat kandidat
4. Done!
```

---

## 📞 SUPPORT

**Butuh bantuan?**
1. Check dokumentasi lengkap
2. Check FAQ.md
3. Check TESTING.md
4. Run `php artisan tinker`

---

**Versi:** 1.1.0  
**Update:** 16 Desember 2025  
**Status:** ✅ PRODUCTION READY

**Happy Voting!** 🗳️
