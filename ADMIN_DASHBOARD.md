# Admin Dashboard - Mi Raudlatut Tholibin

## Akses Dashboard Admin

Dashboard admin telah berhasil dibuat dengan fitur-fitur berikut:

### URL Akses
- **Login Admin**: `/admin/login`
- **Dashboard Admin**: `/admin/dashboard`

### Fitur Dashboard

#### 1. Statistik Utama
- Total Siswa: 111
- Total Guru: 8
- Total Mata Pelajaran: 12
- Total Penghargaan: 5

#### 2. Grafik Statistik
- Grafik batang menampilkan jumlah siswa per kelas
- Data dinamis yang dapat diupdate melalui controller

#### 3. Aktivitas Terbaru
- Pendaftaran siswa baru
- Pengumuman terbaru
- Jadwal ujian
- Prestasi siswa

#### 4. Tabel Siswa Terbaru
- Daftar siswa yang baru mendaftar
- Status aktif/pending
- Aksi untuk melihat dan mengedit data

#### 5. Aksi Cepat
- Tambah Siswa
- Buat Pengumuman
- Tambah Jadwal
- Generate Laporan

### Struktur File

```
resources/views/
├── layouts/
│   └── admin.blade.php          # Layout utama admin
└── admin/
    ├── dashboard.blade.php      # Halaman dashboard
    └── login.blade.php          # Halaman login admin

app/Http/Controllers/
└── AdminController.php          # Controller untuk admin

routes/
└── web.php                      # Routes admin
```

### Teknologi yang Digunakan

- **Backend**: Laravel (PHP)
- **Frontend**: Bootstrap 5
- **Icons**: Font Awesome 6
- **Charts**: Chart.js
- **Styling**: Custom CSS dengan gradient dan animasi

### Fitur Responsif

Dashboard telah dioptimalkan untuk:
- Desktop (sidebar tetap)
- Tablet (sidebar dapat disembunyikan)
- Mobile (sidebar overlay)

### Cara Penggunaan

1. Akses `/admin/login` untuk halaman login
2. Setelah login, akan diarahkan ke `/admin/dashboard`
3. Navigasi menggunakan sidebar di sebelah kiri
4. Semua data saat ini menggunakan data dummy, dapat diintegrasikan dengan database

### Pengembangan Selanjutnya

Untuk pengembangan lebih lanjut, dapat ditambahkan:
- Sistem autentikasi yang proper
- CRUD untuk siswa, guru, dan mata pelajaran
- Upload gambar untuk galeri
- Sistem notifikasi
- Export laporan ke PDF/Excel
- Integrasi dengan database real