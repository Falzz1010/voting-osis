# 📖 Panduan Pengguna

## Untuk Siswa (Pemilih)

### 1. Login
1. Buka browser dan akses: http://localhost:8000
2. Masukkan email dan password yang diberikan panitia
3. Klik tombol "Login"

### 2. Melihat Kandidat
- Setelah login, Anda akan melihat semua kandidat
- Setiap kandidat menampilkan:
  - Nomor urut
  - Foto
  - Nama ketua & wakil
  - Kelas
  - Visi & misi
  - Link video kampanye (jika ada)

### 3. Melakukan Voting
1. Baca profil semua kandidat dengan teliti
2. Klik tombol "PILIH KANDIDAT INI" pada kandidat pilihan Anda
3. Akan muncul konfirmasi
4. Baca peringatan: **Pilihan tidak dapat diubah!**
5. Klik "Ya, Saya Yakin" untuk konfirmasi
6. Selesai! Suara Anda telah tersimpan

### 4. Setelah Voting
- Anda akan melihat pesan terima kasih
- Tampil kandidat yang Anda pilih
- Anda **tidak bisa** voting lagi
- Klik "Logout" jika sudah selesai

### ⚠️ Penting!
- Voting hanya bisa dilakukan **1 kali**
- Pilihan **tidak bisa diubah** setelah dikonfirmasi
- Pastikan pilihan Anda sudah benar sebelum konfirmasi
- Jangan share password Anda ke orang lain

---

## Untuk Panitia

### 1. Login Admin
1. Akses: http://localhost:8000/admin
2. Login dengan akun panitia
3. Anda akan masuk ke dashboard

### 2. Monitoring
- **Dashboard**: Lihat statistik real-time
  - Total pemilih
  - Suara masuk
  - Persentase partisipasi
  - Grafik hasil voting
- **Elections**: Lihat data pemilihan
- **Candidates**: Lihat data kandidat
- **Users**: Lihat data pemilih
- **Votes**: Lihat data suara masuk

### 3. Hak Akses Panitia
✅ Dapat melihat semua data
❌ Tidak dapat create/edit/delete
❌ Read-only access

---

## Untuk Admin

### 1. Login Admin
1. Akses: http://localhost:8000/admin
2. Login dengan akun admin
3. Full access ke semua fitur

### 2. Setup Pemilihan

#### A. Buat Election
1. Klik menu "Elections"
2. Klik "New Election"
3. Isi form:
   - Title: Nama pemilihan
   - Description: Deskripsi
   - Start Date: Tanggal mulai
   - End Date: Tanggal selesai
   - Status: Draft/Active/Closed
4. Save

#### B. Tambah Kandidat
1. Klik menu "Candidates"
2. Klik "New Candidate"
3. Isi form:
   - Election: Pilih pemilihan
   - Nomor Urut: 1, 2, 3, dst
   - Nama Ketua & Wakil
   - Kelas Ketua & Wakil
   - Upload Foto
   - Visi & Misi
   - Video URL (opsional)
   - Is Active: Yes
4. Save

#### C. Tambah Siswa
1. Klik menu "Users"
2. Klik "New User"
3. Isi form:
   - Name: Nama siswa
   - Email: Email siswa
   - Password: Password default
   - Role: Siswa
   - NIS: Nomor induk
   - Kelas: Kelas siswa
4. Save

**Atau Import Excel:**
- Siapkan file Excel dengan kolom: name, email, password, nis, kelas
- Klik "Import" (jika sudah diimplementasikan)

### 3. Monitoring Real-Time
- Dashboard update otomatis saat ada voting baru
- Grafik menampilkan hasil per kandidat
- Stats menampilkan partisipasi

### 4. Export Laporan
1. Klik menu "Votes"
2. Klik tombol "Export"
3. Pilih format: Excel
4. Download file

### 5. Kelola Pemilihan

#### Mulai Pemilihan
1. Set Status = "Active"
2. Pastikan tanggal sudah benar
3. Is Locked = No
4. Save

#### Tutup Pemilihan
1. Set Status = "Closed"
2. Atau set Is Locked = Yes
3. Save

#### Reset Voting (Hati-hati!)
1. Klik menu "Votes"
2. Select votes yang ingin dihapus
3. Bulk delete
4. Konfirmasi

---

## FAQ

### Q: Lupa password?
**A:** Hubungi admin untuk reset password

### Q: Sudah voting tapi ingin ganti pilihan?
**A:** Tidak bisa. Voting hanya 1x dan tidak bisa diubah

### Q: Voting error/gagal?
**A:** Coba logout dan login lagi. Jika masih error, hubungi admin

### Q: Kapan hasil pemilihan diumumkan?
**A:** Setelah pemilihan ditutup oleh admin

### Q: Bisa voting dari HP?
**A:** Ya, aplikasi responsive dan bisa diakses dari HP

### Q: Apakah voting aman?
**A:** Ya, sistem menggunakan:
- Token unik per vote
- IP tracking
- Database transaction
- Tidak bisa voting 2x

---

## Troubleshooting

### Tidak bisa login
- Pastikan email & password benar
- Cek koneksi internet
- Clear browser cache
- Coba browser lain

### Halaman tidak muncul
- Refresh browser (F5)
- Clear cache (Ctrl+Shift+Del)
- Coba browser lain

### Error saat voting
- Pastikan pemilihan masih aktif
- Pastikan belum pernah voting
- Logout dan login lagi
- Hubungi admin

---

## Kontak Support

Jika ada masalah atau pertanyaan:
- Email: admin@osis.sch.id
- Atau hubungi panitia pemilihan

---

**Terima kasih telah berpartisipasi dalam Pemilihan Ketua OSIS! 🗳️**
