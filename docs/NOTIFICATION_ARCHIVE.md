# 📬 Notifikasi & Arsip Pemilihan

Dokumentasi lengkap untuk fitur notifikasi dan arsip pemilihan OSIS.

---

## 📋 Daftar Isi

1. [Sistem Notifikasi](#sistem-notifikasi)
2. [Arsip Pemilihan](#arsip-pemilihan)
3. [Cara Penggunaan](#cara-penggunaan)
4. [Penjadwalan Otomatis](#penjadwalan-otomatis)

---

## 🔔 Sistem Notifikasi

### Fitur Notifikasi

1. **Notifikasi Database**
   - Notifikasi tersimpan di database
   - Dapat dibaca kapan saja
   - Menampilkan status baca/belum dibaca
   - Menghitung jumlah notifikasi belum dibaca

2. **Notifikasi Pemilihan Dibuka**
   - Otomatis dikirim saat pemilihan dibuka
   - Dikirim ke semua siswa (role_id = 3)
   - Berisi informasi pemilihan dan link voting

3. **Tampilan Notifikasi**
   - Bell icon di header halaman voting
   - Badge merah menampilkan jumlah notifikasi belum dibaca
   - Dropdown dengan daftar notifikasi
   - Tombol "Tandai Semua Dibaca"

### Cara Mengirim Notifikasi Manual

**Dari Admin Panel:**

1. Login sebagai Admin
2. Buka menu **Elections**
3. Pilih pemilihan yang aktif
4. Klik tombol **Kirim Notifikasi** (icon bell)
5. Konfirmasi pengiriman
6. Notifikasi akan dikirim ke semua siswa

**Dari Command Line:**

```bash
php artisan voting:notify
```

Command ini akan:
- Mencari pemilihan yang baru dibuka (dalam 1 jam terakhir)
- Mengirim notifikasi ke semua siswa
- Menampilkan jumlah siswa yang menerima notifikasi

### Struktur Notifikasi

```php
[
    'title' => 'Pemilihan Dibuka!',
    'message' => 'Pemilihan {judul} telah dibuka. Segera berikan suara Anda!',
    'election_id' => 1,
    'election_title' => 'Pemilihan Ketua OSIS 2024/2025',
    'start_date' => '16 Dec 2025 08:00',
    'end_date' => '23 Dec 2025 17:00',
    'url' => '/voting',
]
```

---

## 📁 Arsip Pemilihan

### Fitur Arsip

1. **Widget Arsip di Dashboard Admin**
   - Menampilkan semua pemilihan yang sudah selesai
   - Tabel dengan informasi lengkap
   - Tombol download PDF hasil pemilihan

2. **Informasi yang Ditampilkan**
   - Judul pemilihan
   - Deskripsi
   - Tanggal mulai & selesai
   - Total suara masuk
   - Jumlah kandidat
   - Status pemilihan
   - Status lock/unlock

3. **Filter Otomatis**
   - Hanya menampilkan pemilihan dengan status != 'active'
   - Atau pemilihan yang tanggal selesainya sudah lewat
   - Diurutkan dari yang terbaru

### Cara Mengakses Arsip

**Dari Dashboard Admin:**

1. Login sebagai Admin
2. Scroll ke bawah di Dashboard
3. Lihat widget **📁 Arsip Pemilihan**
4. Klik **Lihat Hasil** untuk download PDF

**Status Pemilihan:**

- 🟢 **Active**: Pemilihan sedang berlangsung
- 🔵 **Completed**: Pemilihan selesai
- ⚫ **Draft**: Pemilihan belum dimulai
- 🔴 **Cancelled**: Pemilihan dibatalkan

---

## 🎯 Cara Penggunaan

### Untuk Admin

**1. Mengirim Notifikasi Manual**

```
Admin Panel → Elections → Pilih Election → Kirim Notifikasi
```

**2. Melihat Arsip**

```
Admin Panel → Dashboard → Scroll ke bawah → Arsip Pemilihan
```

**3. Download Hasil Pemilihan**

```
Arsip Pemilihan → Klik "Lihat Hasil" → PDF akan terbuka
```

### Untuk Siswa

**1. Melihat Notifikasi**

```
Login → Halaman Voting → Klik Bell Icon (🔔)
```

**2. Membaca Notifikasi**

```
Klik dropdown notifikasi → Lihat daftar notifikasi
```

**3. Tandai Sudah Dibaca**

```
Klik tombol "✓" di samping notifikasi
atau
Klik "Tandai Semua Dibaca"
```

---

## ⏰ Penjadwalan Otomatis

### Scheduled Command

Notifikasi dapat dikirim otomatis setiap jam menggunakan Laravel Scheduler.

**File:** `routes/console.php`

```php
Schedule::command('voting:notify')->hourly();
```

### Cara Menjalankan Scheduler

**Development (Manual):**

```bash
php artisan schedule:work
```

**Production (Cron Job):**

Tambahkan ke crontab:

```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

### Cara Kerja Scheduler

1. Setiap jam, command `voting:notify` dijalankan
2. Command mencari pemilihan yang baru dibuka (dalam 1 jam terakhir)
3. Jika ada, kirim notifikasi ke semua siswa
4. Log hasil pengiriman

---

## 🔧 Konfigurasi

### Database

Tabel notifikasi sudah dibuat dengan migration:

```bash
php artisan migrate
```

Tabel: `notifications`
- id
- type
- notifiable_type
- notifiable_id
- data (JSON)
- read_at
- created_at
- updated_at

### Model User

Model User sudah menggunakan trait `Notifiable`:

```php
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
}
```

---

## 📊 Statistik

### Notifikasi

- **Penerima**: Semua siswa (role_id = 3)
- **Jenis**: Database notification
- **Durasi**: Permanen (tidak dihapus otomatis)
- **Status**: Read/Unread

### Arsip

- **Filter**: Status != 'active' atau end_date < now()
- **Urutan**: Terbaru ke terlama
- **Pagination**: 10, 25, 50 per halaman
- **Export**: PDF hasil pemilihan

---

## 🎨 Tampilan

### Notification Bell

```
┌─────────────────────────────────┐
│  [User Info]    🔔(5)  [Keluar] │
└─────────────────────────────────┘
                    │
                    ▼
        ┌───────────────────────┐
        │ Notifikasi      [✓All]│
        ├───────────────────────┤
        │ 🔵 Pemilihan Dibuka!  │
        │    Pemilihan Ketua... │
        │    2 jam yang lalu    │
        ├───────────────────────┤
        │ ⚪ Pemilihan Selesai  │
        │    Terima kasih...    │
        │    1 hari yang lalu   │
        └───────────────────────┘
```

### Arsip Widget

```
┌────────────────────────────────────────────────┐
│ 📁 Arsip Pemilihan                             │
├────────────────────────────────────────────────┤
│ Judul | Tanggal | Suara | Kandidat | Status   │
├────────────────────────────────────────────────┤
│ OSIS  | 16 Dec  |  150  |    3     | ✅ Done  │
│ 2024  | - 23 Dec|       |          | [Lihat]  │
└────────────────────────────────────────────────┘
```

---

## ✅ Checklist Implementasi

- [x] Migration notifications table
- [x] VotingOpenedNotification class
- [x] SendVotingNotifications command
- [x] Schedule command di console.php
- [x] Notification action di ElectionResource
- [x] Notification bell di voting page
- [x] ElectionArchive widget
- [x] Register widget di AdminPanelProvider
- [x] Dokumentasi lengkap

---

## 🚀 Testing

### Test Notifikasi

```bash
# 1. Kirim notifikasi manual
php artisan voting:notify

# 2. Cek di database
php artisan tinker
>>> User::find(1)->notifications

# 3. Test dari admin panel
Login → Elections → Kirim Notifikasi
```

### Test Arsip

```bash
# 1. Buat pemilihan selesai
php artisan tinker
>>> $election = Election::first()
>>> $election->status = 'completed'
>>> $election->save()

# 2. Cek di dashboard admin
Login → Dashboard → Scroll ke bawah
```

---

## 📝 Catatan

1. **Notifikasi hanya untuk siswa** - Admin dan Panitia tidak menerima notifikasi
2. **Arsip otomatis** - Pemilihan yang selesai otomatis masuk arsip
3. **PDF hasil** - Dapat didownload dari arsip
4. **Real-time** - Notifikasi muncul langsung setelah dikirim
5. **Scheduler** - Perlu setup cron job untuk production

---

## 🔗 File Terkait

- `app/Notifications/VotingOpenedNotification.php`
- `app/Console/Commands/SendVotingNotifications.php`
- `app/Filament/Widgets/ElectionArchive.php`
- `app/Livewire/VotingPage.php`
- `resources/views/livewire/voting-page.blade.php`
- `routes/console.php`

---

**Dibuat:** 16 Desember 2025  
**Versi:** 1.0  
**Status:** ✅ Production Ready
