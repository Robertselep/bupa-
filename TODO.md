# TODO - Perbaikan Form Pendaftaran A

## Masalah:
1. Saat klik "Simpan & Lanjutkan" dengan data benar/salah, halaman scroll ke atas
2. Tidak ada pemberitahuan jelas tentang field yang bermasalah

## Perbaikan yang telah dilakukan:

### 1. form-pendaftaran-a.php
- [x] Tambahkan error message yang jelas di setiap field (border merah pada container)
- [x] Tambahkan scroll ke field error pertama saat ada validation error
- [x] Simpan posisi scroll terakhir sebelum redirect menggunakan sessionStorage

### 2. Penjelasan:
- Redirect POST menyebabkan page reload yang memaksa scroll ke atas
- Error messages perlu ditampilkan langsung di field yang bermasalah
- Menggunakan sessionStorage untuk mempertahankan posisi scroll setelah redirect berhasil

## Fitur yang ditambahkan:
1. **Visual Feedback**: Container checkbox (position & reason) akan memiliki border merah jika belum diisi
2. **Scroll ke Error**: Saat validasi gagal, halaman scroll smooth ke field error pertama
3. **Pertahankan Posisi Scroll**: Setelah redirect berhasil, posisi scroll akan dipulihkan

