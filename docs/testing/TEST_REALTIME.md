# 🚀 TEST NOTIFIKASI REAL-TIME

## Cara Paling Mudah - Langsung di Browser!

### 📋 Persiapan (30 detik)

```bash
# 1. Jalankan server
php artisan serve
```

Biarkan server tetap jalan, jangan ditutup!

---

## 🎯 Test Real-Time (2 Menit)

### Step 1: Buka 2 Browser/Tab

**Tab 1 - Admin:**
```
http://127.0.0.1:8000/admin
```
Login:
- Email: `admin@osis.sch.id`
- Password: `password`

**Tab 2 - Siswa:**
```
http://127.0.0.1:8000/voting
```
Login:
- Email: `siswa1@osis.sch.id`
- Password: `password`

---

### Step 2: Posisikan 2 Tab Berdampingan

```
┌─────────────────┬─────────────────┐
│   TAB 1: ADMIN  │  TAB 2: SISWA   │
│                 │                 │
│  [Dashboard]    │  [Voting Page]  │
│  [Elections]    │  🔔 (no badge)  │
│                 │                 │
└─────────────────┴─────────────────┘
```

---

### Step 3: Kirim Notifikasi dari Admin (Tab 1)

1. Di Tab 1 (Admin), klik menu **Elections** di sidebar
2. Lihat daftar pemilihan
3. Cari election dengan status **Active** (hijau)
4. Di baris election tersebut, klik tombol **Kirim Notifikasi** (icon bell 🔔 warna kuning)
5. Akan muncul modal:
   ```
   ┌─────────────────────────────────┐
   │ Kirim Notifikasi ke Siswa       │
   ├─────────────────────────────────┤
   │ Kirim notifikasi pemilihan      │
   │ dibuka ke semua siswa?          │
   │                                 │
   │  [Cancel]  [Confirm]            │
   └─────────────────────────────────┘
   ```
6. Klik **Confirm**
7. Akan muncul notifikasi sukses di pojok kanan atas:
   ```
   ✅ Notifikasi Terkirim
   Notifikasi terkirim ke 50 siswa
   ```

---

### Step 4: Lihat Hasilnya di Tab Siswa (Tab 2)

**LANGSUNG SETELAH KIRIM, LIHAT TAB 2:**

1. **Refresh halaman** Tab 2 (tekan F5)
2. Lihat di header, sebelah kanan nama siswa
3. **Bell icon 🔔 sekarang ada BADGE MERAH dengan angka (1)**
   ```
   ┌─────────────────────────────────┐
   │  Siswa 1    🔔(1)    [Keluar]   │
   └─────────────────────────────────┘
   ```

4. **Klik bell icon 🔔**
5. Akan muncul dropdown notifikasi:
   ```
   ┌───────────────────────────────────┐
   │ Notifikasi    [Tandai Semua]      │
   ├───────────────────────────────────┤
   │ 🔵 Pemilihan Dibuka!          [✓] │
   │    Pemilihan Ketua OSIS 2024/...  │
   │    Segera berikan suara Anda!     │
   │    Baru saja                      │
   └───────────────────────────────────┘
   ```

---

### Step 5: Test Mark as Read

1. Di dropdown notifikasi, klik tombol **✓** di samping notifikasi
2. **Badge merah berkurang** dari (1) menjadi hilang
3. **Background notifikasi berubah** dari biru (🔵) menjadi putih (⚪)
4. Notifikasi tetap ada tapi sudah ditandai dibaca

---

## 🎬 Video Tutorial (Text Version)

```
TIMELINE:
00:00 - Buka 2 tab (admin & siswa)
00:15 - Login di kedua tab
00:30 - Tab 1: Klik Elections
00:40 - Tab 1: Klik "Kirim Notifikasi"
00:45 - Tab 1: Klik Confirm
00:50 - Tab 1: Lihat notifikasi sukses ✅
00:55 - Tab 2: Refresh halaman (F5)
01:00 - Tab 2: LIHAT BADGE MERAH MUNCUL! 🔔(1)
01:05 - Tab 2: Klik bell icon
01:10 - Tab 2: Lihat dropdown notifikasi
01:15 - Tab 2: Klik tombol ✓
01:20 - Tab 2: Badge hilang, notifikasi jadi putih
01:25 - SELESAI! ✅
```

---

## 📸 Screenshot Expected

### Before (Sebelum Kirim)
```
TAB 2 - SISWA:
┌─────────────────────────────────┐
│  Siswa 1    🔔      [Keluar]    │  ← No badge
└─────────────────────────────────┘
```

### After (Setelah Kirim)
```
TAB 2 - SISWA:
┌─────────────────────────────────┐
│  Siswa 1    🔔(1)   [Keluar]    │  ← Badge merah muncul!
└─────────────────────────────────┘
```

### Dropdown Opened
```
┌───────────────────────────────────┐
│ Notifikasi    [Tandai Semua]      │
├───────────────────────────────────┤
│ 🔵 Pemilihan Dibuka!          [✓] │  ← Background biru (unread)
│    Pemilihan Ketua OSIS 2024/...  │
│    Segera berikan suara Anda!     │
│    Baru saja                      │
└───────────────────────────────────┘
```

### After Mark as Read
```
┌───────────────────────────────────┐
│ Notifikasi                         │
├───────────────────────────────────┤
│ ⚪ Pemilihan Dibuka!               │  ← Background putih (read)
│    Pemilihan Ketua OSIS 2024/...  │
│    Segera berikan suara Anda!     │
│    Baru saja                      │
└───────────────────────────────────┘
```

---

## ✅ Checklist - Harus Berhasil Semua!

### Di Tab Admin:
- [ ] Menu Elections terlihat
- [ ] Ada election dengan status Active (hijau)
- [ ] Tombol "Kirim Notifikasi" (bell icon kuning) ada
- [ ] Modal konfirmasi muncul saat diklik
- [ ] Notifikasi sukses muncul setelah confirm
- [ ] Tulisan "Notifikasi terkirim ke 50 siswa"

### Di Tab Siswa:
- [ ] Bell icon 🔔 terlihat di header
- [ ] Badge merah (1) muncul setelah refresh
- [ ] Dropdown bisa dibuka dengan klik bell
- [ ] Notifikasi terlihat dengan background biru
- [ ] Judul: "Pemilihan Dibuka!"
- [ ] Pesan lengkap terlihat
- [ ] Timestamp "Baru saja" muncul
- [ ] Tombol ✓ ada di samping notifikasi

### Test Mark as Read:
- [ ] Klik ✓ berhasil
- [ ] Badge berkurang/hilang
- [ ] Background berubah dari biru ke putih
- [ ] Notifikasi tetap ada (tidak hilang)

---

## 🐛 Troubleshooting Real-Time

### Badge Tidak Muncul Setelah Kirim
**Solusi:**
1. Refresh halaman siswa (F5)
2. Logout dan login lagi
3. Clear browser cache (Ctrl+Shift+Del)

### Bell Icon Tidak Ada
**Solusi:**
```bash
# Clear cache Laravel
php artisan optimize:clear

# Restart server
Ctrl+C (stop server)
php artisan serve (start lagi)
```

### Tombol "Kirim Notifikasi" Tidak Ada
**Solusi:**
1. Pastikan election status = "active"
2. Clear cache Filament:
   ```bash
   php artisan filament:clear-cached-components
   ```

### Dropdown Tidak Muncul
**Solusi:**
1. Cek console browser (F12)
2. Pastikan Alpine.js loaded
3. Refresh halaman

---

## 🎯 Test Alternatif - Via Command

Jika mau test tanpa admin panel:

```bash
# 1. Buka terminal baru (jangan tutup server)
cd osis-voting

# 2. Kirim notifikasi
php artisan voting:notify

# 3. Refresh tab siswa
# 4. Lihat badge muncul!
```

---

## 🔥 Pro Tips

### Tip 1: Test dengan Multiple Siswa
```
Tab 1: Admin
Tab 2: siswa1@osis.sch.id
Tab 3: siswa2@osis.sch.id
Tab 4: siswa3@osis.sch.id

Kirim notifikasi dari Tab 1
Refresh Tab 2, 3, 4 → Semua dapat badge!
```

### Tip 2: Test Mark All as Read
```
1. Kirim notifikasi 3x dari admin
2. Tab siswa akan ada badge (3)
3. Klik bell → Klik "Tandai Semua Dibaca"
4. Badge langsung hilang semua!
```

### Tip 3: Test dengan Incognito
```
Browser 1: Normal mode (Admin)
Browser 2: Incognito mode (Siswa)

Lebih jelas terlihat perbedaannya!
```

---

## 📊 Expected Results

### Sukses Jika:
1. ✅ Badge muncul dalam 1 detik setelah refresh
2. ✅ Angka badge sesuai jumlah notifikasi
3. ✅ Dropdown smooth saat dibuka
4. ✅ Notifikasi lengkap dengan judul & pesan
5. ✅ Mark as read langsung update badge
6. ✅ Background berubah warna
7. ✅ Tidak ada error di console browser

### Gagal Jika:
1. ❌ Badge tidak muncul setelah refresh
2. ❌ Dropdown tidak bisa dibuka
3. ❌ Notifikasi kosong
4. ❌ Mark as read tidak berfungsi
5. ❌ Ada error di console browser

---

## 🚀 Quick Test (30 Detik)

```bash
# Terminal 1
php artisan serve

# Browser
Tab 1: http://127.0.0.1:8000/admin (login admin)
Tab 2: http://127.0.0.1:8000/voting (login siswa1)

# Tab 1
Elections → Kirim Notifikasi → Confirm

# Tab 2
F5 (refresh) → Lihat badge 🔔(1) → Klik bell → DONE! ✅
```

---

**Selamat Testing Real-Time!** 🎉

Jika semua checklist ✅, berarti sistem notifikasi sudah berfungsi 100%!
