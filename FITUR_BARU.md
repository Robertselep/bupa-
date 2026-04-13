# Fitur Baru - Sistem Pendaftaran Club Sepakbola Burneh Putra

## Ringkasan Perubahan

Sistem telah diperbarui dengan fitur-fitur berikut:

### 1. ✅ Sistem Akun User/Pemain
- **Auto-create account**: Setiap pendaftar yang berhasil mendaftar akan otomatis mendapatkan akun user
- **Login user**: File `user-login.php` untuk login sebagai pemain
- **Profil user**: File `user-profil.php` untuk melihat informasi pribadi, jadwal latihan, dan iuran

### 2. ✅ Sistem Pelatih (Coaches)
- **Tabel coaches**: Database baru untuk menyimpan data pelatih
- **Dropdown pelatih**: Di halaman admin registrations, input pelatih sekarang menggunakan dropdown dari database
- **Link pelatih ke registrasi**: Setiap pendaftaran bisa di-assign ke pelatih tertentu

### 3. ✅ Dashboard Admin yang Diperbaiki
- **Design modern**: Statistik cards dengan gradient dan icon yang menarik
- **Statistik tambahan**: Menampilkan total user aktif, pelatih aktif, dan pendaftaran hari ini
- **UI/UX lebih baik**: Card design dengan hover effects dan animasi

### 4. ✅ Form Pendaftaran yang Diperbaiki
- **Review page**: Halaman review sekarang lebih informatif dengan layout card yang rapi
- **Informasi lengkap**: Menampilkan semua data yang diisi dengan format yang lebih mudah dibaca

## Instalasi Database

**PENTING**: Jalankan file `database_updates.sql` di phpMyAdmin atau MySQL client untuk membuat tabel-tabel baru:

```sql
-- Tabel yang akan dibuat:
- coaches (pelatih)
- users (user/pemain)
- training_schedules (jadwal latihan)
- membership_fees (iuran)
```

### Cara Install:
1. Buka phpMyAdmin
2. Pilih database `putraburneh_club`
3. Klik tab "SQL"
4. Copy-paste isi file `database_updates.sql`
5. Klik "Go" untuk menjalankan

## Fitur-Fitur Baru

### A. User Account System

#### Login User
- URL: `http://localhost/bupa/user-login.php`
- User dapat login menggunakan username atau email
- Password default: 6 digit pertama nomor telepon + 4 digit terakhir nomor telepon

#### Dashboard User
- URL: `http://localhost/bupa/user-profil.php`
- Menampilkan:
  - Status pendaftaran
  - Grup usia
  - Pelatih yang ditugaskan
  - Jadwal latihan berdasarkan grup usia
  - Informasi iuran
  - Informasi akun

### B. Admin Features

#### Dropdown Pelatih
- Di halaman `admin/registrations.php?action=view&id=X`
- Admin dapat memilih pelatih dari dropdown
- Pelatih diambil dari tabel `coaches`

#### Dashboard Admin
- Statistik cards dengan design modern
- Informasi real-time tentang:
  - Total pendaftar
  - Pendaftaran menunggu/disetujui/ditolak
  - User aktif
  - Pelatih aktif
  - Pendaftaran hari ini

### C. Auto-Create User Account

Saat pendaftaran berhasil:
1. Sistem otomatis membuat username dari nama (lowercase, tanpa spasi) + angka random
2. Password default: 6 digit pertama nomor telepon + 4 digit terakhir
3. User dapat langsung login dengan kredensial tersebut
4. Informasi kredensial ditampilkan setelah pendaftaran berhasil

## Struktur Database Baru

### Tabel `coaches`
```sql
- id_coach (PK)
- name
- phone
- email
- specialization
- age_groups
- is_active
- created_at
```

### Tabel `users`
```sql
- id_user (PK)
- id_registration (FK ke registrations)
- username (unique)
- password (hashed)
- email (unique)
- phone
- full_name
- status (active/inactive/suspended)
- last_login
- created_at
```

### Tabel `training_schedules`
```sql
- id_schedule (PK)
- age_group
- day_of_week
- time_start
- time_end
- location
- id_coach (FK ke coaches)
- is_active
- created_at
```

### Tabel `membership_fees`
```sql
- id_fee (PK)
- age_group
- fee_amount
- fee_period
- description
- is_active
- created_at
- updated_at
```

### Update Tabel `registrations`
- Kolom baru: `id_user` (FK ke users)
- Kolom baru: `id_coach` (FK ke coaches)

## File-File Baru

1. `database_updates.sql` - Script untuk update database
2. `user-login.php` - Halaman login untuk user/pemain
3. `user-profil.php` - Profil untuk user/pemain
4. `user-logout.php` - Logout untuk user
5. `FITUR_BARU.md` - Dokumentasi ini

## File-File yang Diupdate

1. `form-pendaftaran-review.php` - Auto-create user account + design improved
2. `admin/registrations.php` - Dropdown pelatih + link ke coaches
3. `admin/index.php` - Dashboard admin dengan design modern
4. `includes/functions.php` - (Jika diperlukan untuk helper functions)

## Cara Menggunakan

### Untuk Admin:
1. Login ke admin panel
2. Lihat dashboard dengan statistik lengkap
3. Buka pendaftaran untuk review
4. Pilih pelatih dari dropdown
5. Set status dan grup usia
6. Simpan perubahan

### Untuk User/Pemain:
1. Daftar melalui form pendaftaran
2. Setelah berhasil, catat username dan password yang diberikan
3. Login di `user-login.php`
4. Lihat dashboard untuk:
   - Status pendaftaran
   - Jadwal latihan
   - Informasi iuran
   - Data pribadi

## Catatan Penting

1. **Password Default**: User disarankan untuk mengganti password setelah login pertama kali (fitur ini bisa ditambahkan kemudian)
2. **Pelatih**: Pastikan data pelatih sudah diisi di tabel `coaches` sebelum menggunakan dropdown
3. **Jadwal Latihan**: Jadwal latihan harus diisi per grup usia di tabel `training_schedules`
4. **Iuran**: Data iuran harus diisi di tabel `membership_fees` per grup usia

## Troubleshooting

### Error: Table 'coaches' doesn't exist
- **Solusi**: Jalankan file `database_updates.sql`

### Error: Foreign key constraint fails
- **Solusi**: Pastikan tabel `registrations` sudah ada sebelum membuat tabel `users`

### User tidak bisa login
- **Cek**: Pastikan username dan password sesuai dengan yang diberikan saat pendaftaran
- **Cek**: Pastikan status user adalah 'active' di database

## Support

Jika ada pertanyaan atau masalah, silakan hubungi developer.
