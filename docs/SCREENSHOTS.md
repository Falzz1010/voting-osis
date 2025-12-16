# 📸 Screenshots & Preview

## Admin Panel

### 1. Login Page
- URL: `/admin/login`
- Email: admin@osis.sch.id
- Password: password
- Features: Clean Filament login form

### 2. Dashboard
- URL: `/admin`
- Features:
  - 4 Stats Cards (Total Pemilih, Suara Masuk, Partisipasi, Kandidat)
  - Bar Chart hasil voting real-time
  - Color-coded stats (success/warning/danger)
  - Auto-refresh data

### 3. Elections Management
- URL: `/admin/elections`
- Features:
  - List semua pemilihan
  - Create/Edit/Delete
  - Status badge (draft/active/closed)
  - Lock toggle
  - Date range picker

### 4. Candidates Management
- URL: `/admin/candidates`
- Features:
  - Table dengan foto kandidat
  - Nomor urut, nama, kelas
  - Visi & misi (truncated)
  - Video URL link
  - Active/Inactive toggle
  - Upload foto

### 5. Users Management
- URL: `/admin/users`
- Features:
  - List semua users
  - Filter by role
  - NIS & kelas untuk siswa
  - Has voted indicator
  - Bulk actions

### 6. Votes Management
- URL: `/admin/votes`
- Features:
  - List semua votes
  - Voter info
  - Candidate info
  - Timestamp
  - IP address
  - Export to Excel

## Voting Page (Siswa)

### 1. Voting Interface
- URL: `/voting`
- Features:
  - Grid layout kandidat (responsive)
  - Card per kandidat dengan:
    - Nomor urut badge (biru)
    - Foto kandidat
    - Nama ketua & wakil
    - Kelas
    - Visi & misi
    - Link video kampanye
    - Button "PILIH KANDIDAT INI"
  - Countdown timer
  - Mobile friendly

### 2. Confirmation Modal
- Features:
  - Overlay gelap
  - Konfirmasi pilihan
  - Warning tidak bisa diubah
  - Button Batal & Ya Saya Yakin

### 3. Success State
- Features:
  - Checkmark icon besar
  - Pesan terima kasih
  - Tampil kandidat yang dipilih
  - Tidak bisa voting lagi

### 4. No Active Election
- Features:
  - Ballot box icon
  - Pesan tidak ada pemilihan aktif
  - Clean empty state

## Color Scheme

### Admin Panel (Filament)
- Primary: Blue (#3B82F6)
- Success: Green (#10B981)
- Warning: Yellow (#F59E0B)
- Danger: Red (#EF4444)
- Info: Cyan (#06B6D4)

### Voting Page
- Background: Gradient blue-indigo
- Cards: White with shadow
- Buttons: Indigo (#4F46E5)
- Hover: Darker indigo
- Text: Gray scale

## Responsive Design

### Desktop (1920x1080)
- Admin: Sidebar + content area
- Voting: 3 columns grid

### Tablet (768x1024)
- Admin: Collapsible sidebar
- Voting: 2 columns grid

### Mobile (375x667)
- Admin: Bottom navigation
- Voting: 1 column stack
- Touch-friendly buttons

## Dark Mode

### Admin Panel
- Auto-detect system preference
- Toggle di user menu
- All components support dark mode
- Proper contrast ratios

## Accessibility

- Semantic HTML
- ARIA labels
- Keyboard navigation
- Focus indicators
- Color contrast WCAG AA
- Screen reader friendly

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Mobile)

---

**Note:** Untuk screenshot actual, jalankan aplikasi dan ambil screenshot menggunakan browser DevTools atau screenshot tool.

**Recommended Tools:**
- Browser DevTools (F12)
- Lightshot
- ShareX
- Snagit
