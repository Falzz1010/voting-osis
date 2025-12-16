# 🧪 CARA TEST NOTIFIKASI - Step by Step

## Metode 1: Test dari Admin Panel (Recommended)

### Step 1: Pastikan Ada Election Aktif
```bash
# Jalankan server
php artisan serve
```

### Step 2: Login sebagai Admin
1. Buka browser: `http://127.0.0.1:8000/admin`
2. Login:
   - Email: `admin@osis.sch.id`
   - Password: `password`

### Step 3: Buka Menu Elections
1. Klik menu **Elections** di sidebar
2. Lihat daftar pemilihan
3. Pastikan ada election dengan status **Active**

### Step 4: Kirim Notifikasi
1. Di baris election yang aktif, klik tombol **Kirim Notifikasi** (icon bell 🔔)
2. Akan muncul modal konfirmasi:
   ```
   Kirim Notifikasi ke Siswa
   Kirim notifikasi pemilihan dibuka ke semua siswa?
   ```
3. Klik **Confirm**
4. Akan muncul notifikasi sukses:
   ```
   Notifikasi Terkirim
   Notifikasi terkirim ke 50 siswa
   ```

### Step 5: Cek Notifikasi di Siswa
1. Buka tab baru atau browser lain
2. Buka: `http://127.0.0.1:8000/voting`
3. Login sebagai siswa:
   - Email: `siswa1@osis.sch.id`
   - Password: `password`
4. **Lihat bell icon 🔔 di header** - harus ada **badge merah** dengan angka (1)
5. Klik bell icon
6. Akan muncul dropdown dengan notifikasi:
   ```
   🔵 Pemilihan Dibuka!
   Pemilihan Ketua OSIS 2024/2025 telah dibuka...
   Baru saja
   ```

### Step 6: Test Mark as Read
1. Klik tombol **✓** di samping notifikasi
2. Badge merah berkurang
3. Background notifikasi berubah dari biru ke putih

---

## Metode 2: Test via Command Line

### Step 1: Pastikan Election Aktif
```bash
php artisan tinker
```

```php
// Cek election
$election = Election::first();
echo $election->title;
echo $election->status;

// Jika belum aktif, set jadi aktif
$election->status = 'active';
$election->start_date = now();
$election->end_date = now()->addDays(7);
$election->save();

exit
```

### Step 2: Kirim Notifikasi via Command
```bash
php artisan voting:notify
```

Output yang diharapkan:
```
Sent notification for: Pemilihan Ketua OSIS 2024/2025 to 50 students
Notifications sent successfully!
```

### Step 3: Cek di Database
```bash
php artisan tinker
```

```php
// Cek notifikasi user pertama
$user = User::find(3); // ID 3 = siswa pertama
$notifications = $user->notifications;
echo "Total notifikasi: " . $notifications->count();

// Lihat detail notifikasi terakhir
$notif = $user->notifications->first();
echo $notif->data['title'];
echo $notif->data['message'];

exit
```

### Step 4: Cek di Browser
1. Login sebagai siswa: `http://127.0.0.1:8000/voting`
2. Lihat bell icon dengan badge
3. Klik dan lihat notifikasi

---

## Metode 3: Test Manual dengan Tinker

### Kirim Notifikasi Manual
```bash
php artisan tinker
```

```php
use App\Models\User;
use App\Models\Election;
use App\Notifications\VotingOpenedNotification;
use Illuminate\Support\Facades\Notification;

// Ambil election
$election = Election::first();

// Ambil semua siswa
$students = User::where('role_id', 3)->get();
echo "Total siswa: " . $students->count();

// Kirim notifikasi
Notification::send($students, new VotingOpenedNotification($election));

echo "Notifikasi terkirim!";

exit
```

### Cek Hasil
```bash
php artisan tinker
```

```php
// Cek notifikasi siswa
$siswa = User::where('email', 'siswa1@osis.sch.id')->first();
echo "Nama: " . $siswa->name;
echo "Total notifikasi: " . $siswa->notifications->count();
echo "Belum dibaca: " . $siswa->unreadNotifications->count();

// Lihat detail
foreach($siswa->notifications as $notif) {
    echo "- " . $notif->data['title'];
    echo "  " . $notif->data['message'];
}

exit
```

---

## 🎯 Checklist Testing

### Test Kirim Notifikasi
- [ ] Login admin berhasil
- [ ] Menu Elections terlihat
- [ ] Tombol "Kirim Notifikasi" ada
- [ ] Modal konfirmasi muncul
- [ ] Notifikasi sukses muncul
- [ ] Command `voting:notify` berhasil

### Test Tampilan Notifikasi
- [ ] Login siswa berhasil
- [ ] Bell icon terlihat di header
- [ ] Badge merah dengan angka muncul
- [ ] Dropdown notifikasi bisa dibuka
- [ ] Notifikasi terlihat lengkap
- [ ] Timestamp "baru saja" muncul

### Test Mark as Read
- [ ] Tombol ✓ terlihat
- [ ] Klik ✓ berhasil
- [ ] Badge berkurang
- [ ] Background berubah putih
- [ ] Tombol "Tandai Semua Dibaca" berfungsi

### Test Database
- [ ] Table notifications ada
- [ ] Data notifikasi tersimpan
- [ ] Field read_at null (belum dibaca)
- [ ] Field read_at terisi (sudah dibaca)

---

## 🐛 Troubleshooting

### Bell Icon Tidak Muncul
```bash
# Clear cache
php artisan optimize:clear

# Cek layout
cat resources/views/livewire/voting-page.blade.php | grep "bell"
```

### Badge Tidak Muncul
```bash
php artisan tinker
```
```php
// Cek unread count
$user = User::find(3);
echo $user->unreadNotifications->count();
```

### Notifikasi Tidak Terkirim
```bash
# Cek migration
php artisan migrate:status

# Cek table
php artisan tinker
>>> DB::table('notifications')->count()
```

### Error saat Kirim
```bash
# Cek log
tail -f storage/logs/laravel.log

# Clear cache
php artisan config:clear
php artisan cache:clear
```

---

## 📸 Screenshot Expected

### 1. Admin Panel - Tombol Kirim Notifikasi
```
┌─────────────────────────────────────────┐
│ Elections                               │
├─────────────────────────────────────────┤
│ Title    | Status  | Actions           │
│ OSIS 2024| Active  | [Edit] [PDF] [🔔] │
└─────────────────────────────────────────┘
```

### 2. Siswa - Bell Icon dengan Badge
```
┌─────────────────────────────────┐
│  [User Info]    🔔(1)  [Keluar] │
└─────────────────────────────────┘
```

### 3. Siswa - Dropdown Notifikasi
```
┌───────────────────────────────┐
│ Notifikasi    [Tandai Semua]  │
├───────────────────────────────┤
│ 🔵 Pemilihan Dibuka!      [✓] │
│    Pemilihan Ketua OSIS...    │
│    Baru saja                  │
└───────────────────────────────┘
```

---

## ✅ Test Berhasil Jika:

1. ✅ Tombol "Kirim Notifikasi" muncul di admin panel
2. ✅ Modal konfirmasi muncul saat diklik
3. ✅ Notifikasi sukses muncul setelah confirm
4. ✅ Bell icon muncul di halaman siswa
5. ✅ Badge merah dengan angka muncul
6. ✅ Dropdown bisa dibuka dengan klik bell
7. ✅ Notifikasi terlihat lengkap dengan judul & pesan
8. ✅ Tombol ✓ berfungsi untuk mark as read
9. ✅ Badge berkurang setelah mark as read
10. ✅ Command `voting:notify` berjalan tanpa error

---

## 🚀 Quick Test (1 Menit)

```bash
# 1. Jalankan server
php artisan serve

# 2. Buka 2 browser/tab
Tab 1: http://127.0.0.1:8000/admin (login admin)
Tab 2: http://127.0.0.1:8000/voting (login siswa1)

# 3. Di Tab 1 (Admin)
Elections → Klik "Kirim Notifikasi" → Confirm

# 4. Di Tab 2 (Siswa)
Refresh → Lihat bell icon → Harus ada badge (1)
Klik bell → Lihat notifikasi

# 5. Done! ✅
```

---

**Selamat Testing!** 🎉
