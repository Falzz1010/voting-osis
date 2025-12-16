# 🔐 Login Credentials - OSIS Voting System

Daftar lengkap akun login untuk testing dan development.

---

## 👨‍💼 ADMIN

**Akses:** Full access (Create, Read, Update, Delete)

**URL Login:** 
```
http://127.0.0.1:8000/admin
```

**Credentials:**
```
Email: admin@osis.sch.id
Password: password
```

**Fitur:**
- ✅ Kelola data siswa (import Excel)
- ✅ Kelola kandidat
- ✅ Atur jadwal pemilihan
- ✅ Monitoring suara real-time
- ✅ Export hasil (PDF / Excel)
- ✅ Reset / kunci pemilihan
- ✅ Dashboard dengan 3 widgets real-time

---

## 👨‍🏫 PANITIA

**Akses:** Read-only (Monitoring saja)

**URL Login:** 
```
http://127.0.0.1:8000/panitia
```

**Credentials:**
```
Email: panitia@osis.sch.id
Password: password
```

**Fitur:**
- ✅ Monitoring hasil voting real-time
- ✅ Dashboard dengan 3 widgets
- ✅ Lihat statistik pemilihan
- ❌ Tidak bisa edit/hapus data

---

## 👨‍🎓 SISWA (PEMILIH)

**Akses:** Voting only

**URL Login:** 
```
http://127.0.0.1:8000/voting
atau
http://127.0.0.1:8000/login
```

### Siswa 1-50

**Pattern:**
```
Email: siswa[1-50]@osis.sch.id
Password: password
```

**Contoh Akun:**

| No | Email | Password | NIS | Kelas |
|----|-------|----------|-----|-------|
| 1 | siswa1@osis.sch.id | password | 00001 | Random |
| 2 | siswa2@osis.sch.id | password | 00002 | Random |
| 3 | siswa3@osis.sch.id | password | 00003 | Random |
| 4 | siswa4@osis.sch.id | password | 00004 | Random |
| 5 | siswa5@osis.sch.id | password | 00005 | Random |
| ... | ... | ... | ... | ... |
| 50 | siswa50@osis.sch.id | password | 00050 | Random |

**Kelas Random:** X-1, X-2, XI-1, XI-2, XII-1, XII-2

**Fitur:**
- ✅ Login dengan email/password
- ✅ Lihat profil kandidat
- ✅ Voting (1x saja)
- ✅ Lihat countdown timer
- ✅ Lihat status sudah/belum voting

---

## 📋 Quick Reference

### Testing Login

**Admin:**
```bash
URL: http://127.0.0.1:8000/admin
Email: admin@osis.sch.id
Password: password
```

**Panitia:**
```bash
URL: http://127.0.0.1:8000/panitia
Email: panitia@osis.sch.id
Password: password
```

**Siswa (contoh):**
```bash
URL: http://127.0.0.1:8000/voting
Email: siswa1@osis.sch.id
Password: password
```

---

## 🔄 Redirect Logic

Setelah login, sistem akan otomatis redirect berdasarkan role:

| Role | Redirect URL |
|------|--------------|
| Admin | `/admin` |
| Panitia | `/panitia` |
| Siswa | `/voting` |

---

## 🎯 Testing Scenarios

### Scenario 1: Admin Testing
```bash
1. Login: admin@osis.sch.id / password
2. URL: http://127.0.0.1:8000/admin
3. Test: Import siswa, kelola kandidat, export PDF
```

### Scenario 2: Panitia Testing
```bash
1. Login: panitia@osis.sch.id / password
2. URL: http://127.0.0.1:8000/panitia
3. Test: Monitor dashboard, lihat statistik
4. Verify: Tidak bisa edit/hapus data
```

### Scenario 3: Siswa Testing
```bash
1. Login: siswa1@osis.sch.id / password
2. URL: http://127.0.0.1:8000/voting
3. Test: Lihat kandidat, voting, lihat countdown
4. Verify: Tidak bisa voting lagi setelah submit
```

### Scenario 4: Real-Time Testing
```bash
Browser 1: Login admin atau panitia
Browser 2: Login siswa1
Browser 3: Login siswa2

Action:
- Vote di browser 2 dan 3
- Lihat dashboard update real-time di browser 1 (5 detik)
```

---

## 🔒 Security Notes

### Password Default
**⚠️ PENTING:** Semua akun menggunakan password default `password` untuk development.

**Untuk Production:**
1. Ubah semua password default
2. Gunakan password yang kuat (min 8 karakter, kombinasi huruf, angka, simbol)
3. Aktifkan 2FA jika memungkinkan
4. Gunakan password manager

### Password Hashing
Password di-hash menggunakan Laravel's bcrypt:
```php
Hash::make('password')
```

---

## 📝 Cara Menambah User Baru

### Via Seeder
Edit `database/seeders/DemoSeeder.php`:
```php
User::create([
    'name' => 'Nama User',
    'email' => 'email@osis.sch.id',
    'password' => Hash::make('password'),
    'role_id' => 3, // 1=admin, 2=panitia, 3=siswa
    'nis' => '00051',
    'kelas' => 'X-1',
]);
```

### Via Admin Panel
1. Login sebagai admin
2. Buka menu "Users"
3. Klik "New User"
4. Isi form dan save

### Via Import Excel
1. Login sebagai admin
2. Buka menu "Users"
3. Klik "Import Excel"
4. Upload file Excel dengan format:
   - name, email, nis, kelas

---

## 🔑 Reset Password

### Development
```bash
php artisan tinker

# Reset password admin
$user = User::where('email', 'admin@osis.sch.id')->first();
$user->password = Hash::make('newpassword');
$user->save();
```

### Production
Implementasikan fitur "Forgot Password" dengan Laravel's built-in password reset.

---

## 📊 User Statistics

| Role | Jumlah | Email Pattern |
|------|--------|---------------|
| Admin | 1 | admin@osis.sch.id |
| Panitia | 1 | panitia@osis.sch.id |
| Siswa | 50 | siswa[1-50]@osis.sch.id |
| **Total** | **52** | - |

---

## ⚠️ Important Notes

1. **Development Only:** Credentials ini hanya untuk development/testing
2. **Change in Production:** Ubah semua password sebelum production
3. **Backup Database:** Backup database sebelum reset password
4. **Role ID:** 
   - 1 = Admin
   - 2 = Panitia
   - 3 = Siswa

---

## 🎉 Quick Start

### 1. Reset Database
```bash
php artisan migrate:fresh --seed
```

### 2. Login Admin
```
URL: http://127.0.0.1:8000/admin
Email: admin@osis.sch.id
Password: password
```

### 3. Login Panitia
```
URL: http://127.0.0.1:8000/panitia
Email: panitia@osis.sch.id
Password: password
```

### 4. Login Siswa
```
URL: http://127.0.0.1:8000/voting
Email: siswa1@osis.sch.id
Password: password
```

---

**Dibuat:** 16 Desember 2024
**Versi:** 1.0.0
**Status:** DEVELOPMENT CREDENTIALS ⚠️

**⚠️ JANGAN GUNAKAN PASSWORD INI DI PRODUCTION!**
