# 🔍 DEBUG NOTIFIKASI REAL-TIME

## Cara Test dengan Console Browser

### Step 1: Buka Browser dengan Console

```bash
# Start server
php artisan serve
```

### Step 2: Login Siswa dengan Console Terbuka

1. Buka browser
2. **Tekan F12** untuk buka Developer Tools
3. Klik tab **Console**
4. Buka: `http://127.0.0.1:8000/voting`
5. Login: `siswa1@osis.sch.id` / `password`

### Step 3: Lihat Console Log

Setelah login, di console harus muncul:
```
🔔 Livewire initialized - Notification polling active
```

Setiap 5 detik, harus muncul:
```
🔄 Notifications refreshed at 14:30:15
📬 Unread count: 0
```

### Step 4: Kirim Notifikasi

**Di tab/browser lain:**
1. Login admin: `http://127.0.0.1:8000/admin`
2. Elections → Kirim Notifikasi → Confirm

### Step 5: Monitor Console

**Di tab siswa (dengan console terbuka):**

Tunggu maksimal 5 detik, harus muncul:
```
🔄 Notifications refreshed at 14:30:20
📬 Unread count: 1  ← BERUBAH!
✅ Badge found with count: 1
```

Dan **badge merah (1) harus muncul** di bell icon!

---

## 🐛 Troubleshooting

### Console Tidak Muncul Log Polling?

**Cek 1: Livewire Loaded?**
```javascript
// Di console browser, ketik:
typeof Livewire
// Harus return: "object"
```

**Cek 2: Wire:poll Aktif?**
```javascript
// Di console browser, ketik:
document.querySelector('[wire\\:poll]')
// Harus return: <div> element
```

**Cek 3: Network Tab**
1. Buka tab **Network** di Developer Tools
2. Filter: `livewire`
3. Harus ada request setiap 5 detik

### Badge Tidak Muncul Meski Console Log Berubah?

**Cek Database:**
```bash
php artisan tinker
>>> User::find(3)->unreadNotifications->count()
# Harus > 0
```

**Cek Livewire Component:**
```bash
# Restart server
Ctrl+C
php artisan serve

# Hard refresh browser
Ctrl+Shift+R
```

### Polling Terlalu Lambat?

**Ubah Interval di View:**
```blade
<!-- Dari 5 detik ke 2 detik -->
<div wire:poll.2s="refreshNotifications">
```

---

## 📊 Expected Console Output

### Saat Login (Awal)
```
🔔 Livewire initialized - Notification polling active
🔄 Notifications refreshed at 14:30:00
📬 Unread count: 0
```

### Setiap 5 Detik (Polling)
```
🔄 Notifications refreshed at 14:30:05
📬 Unread count: 0

🔄 Notifications refreshed at 14:30:10
📬 Unread count: 0

🔄 Notifications refreshed at 14:30:15
📬 Unread count: 0
```

### Setelah Admin Kirim Notifikasi
```
🔄 Notifications refreshed at 14:30:20
📬 Unread count: 1  ← BERUBAH!
✅ Badge found with count: 1

🔄 Notifications refreshed at 14:30:25
📬 Unread count: 1
✅ Badge found with count: 1
```

### Setelah Mark as Read
```
🔄 Notifications refreshed at 14:30:30
📬 Unread count: 0  ← KEMBALI 0
```

---

## 🎯 Quick Debug Commands

### Cek Livewire di Console
```javascript
// Cek Livewire loaded
typeof Livewire

// Cek component
Livewire.all()

// Trigger manual refresh
Livewire.all()[0].call('refreshNotifications')
```

### Cek Database
```bash
php artisan tinker

# Cek notifikasi
>>> User::find(3)->notifications->count()

# Cek unread
>>> User::find(3)->unreadNotifications->count()

# Kirim test notifikasi
>>> $user = User::find(3)
>>> $election = Election::first()
>>> $user->notify(new \App\Notifications\VotingOpenedNotification($election))
```

---

## ✅ Success Indicators

### Di Console Browser:
- [x] Log "Livewire initialized" muncul
- [x] Log "Notifications refreshed" muncul setiap 5 detik
- [x] Unread count berubah setelah kirim notifikasi
- [x] Badge found log muncul

### Di UI:
- [x] Badge merah muncul dalam 5 detik
- [x] Angka badge sesuai unread count
- [x] Dropdown bisa dibuka
- [x] Notifikasi terlihat lengkap

### Di Network Tab:
- [x] Request ke `/livewire/update` setiap 5 detik
- [x] Response 200 OK
- [x] Payload berisi unreadCount

---

## 🔥 Force Test

Jika masih belum real-time, test manual:

```bash
# Terminal 1: Server
php artisan serve

# Terminal 2: Kirim notifikasi
php artisan voting:notify

# Browser: Tab siswa dengan console
# Tunggu 5 detik
# Lihat console log berubah
# Lihat badge muncul
```

---

**Dengan console log, kamu bisa lihat exactly kapan polling terjadi dan apakah data berubah!** 🔍
