# Aplikasi Pengaduan Mahasiswa

Aplikasi web untuk mengelola pengaduan/keluhan mahasiswa di institusi pendidikan.

## Fitur Utama

### 1. **Manajemen Pengaduan**
- Mahasiswa dapat membuat pengaduan baru
- Kategorisasi pengaduan (Akademik, Fasilitas, Dosen, Teman, Lainnya)
- Pengaturan prioritas (Rendah, Sedang, Tinggi)
- Upload file lampiran (PDF, DOC, DOCX, JPG, PNG)
- Edit dan hapus pengaduan milik sendiri
- Lihat status pengaduan real-time

### 2. **Sistem Respons**
- Admin/Staff dapat memberikan respons pada pengaduan
- Tracking respons dan komunikasi
- Notifikasi status perubahan

### 3. **Dashboard Admin/Staff**
- Melihat semua pengaduan dari semua mahasiswa
- Update status pengaduan (Pending, Diproses, Selesai, Ditolak)
- Memberikan respons kepada pengaduan
- Laporan dan statistik pengaduan

### 4. **Keamanan**
- Authentifikasi berbasis role (Mahasiswa, Admin, Staff)
- Authorization untuk akses data
- CSRF protection

## Teknologi yang Digunakan

- **Framework**: Laravel 11
- **Database**: MySQL/SQLite
- **Frontend**: Bootstrap 5
- **Icons**: Font Awesome 6

## Instalasi

### 1. Clone Repository
```bash
cd aplikasi-pengaduan-laravel
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pengaduan_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Migration
```bash
php artisan migrate
```

### 6. Seed Data (Opsional)
```bash
php artisan db:seed
```

### 7. Compile Assets
```bash
npm run build
```

### 8. Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## Struktur Database

### Tabel Users
```sql
- id (Primary Key)
- name (String)
- email (String, Unique)
- email_verified_at (Timestamp, Nullable)
- password (String)
- role (Enum: mahasiswa, admin, staff)
- remember_token (String, Nullable)
- created_at (Timestamp)
- updated_at (Timestamp)
```

### Tabel Pengaduans
```sql
- id (Primary Key)
- user_id (Foreign Key -> users)
- judul (String)
- deskripsi (LongText)
- kategori (Enum: akademik, fasilitas, dosen, teman, lainnya)
- status (Enum: pending, diproses, selesai, ditolak)
- prioritas (Enum: rendah, sedang, tinggi)
- file_lampiran (String, Nullable)
- tanggal_pengaduan (Timestamp)
- created_at (Timestamp)
- updated_at (Timestamp)
```

### Tabel Respons
```sql
- id (Primary Key)
- pengaduan_id (Foreign Key -> pengaduans)
- user_id (Foreign Key -> users)
- isi_respons (LongText)
- status_respons (Enum: dikirim, dibaca, ditindaklanjuti)
- created_at (Timestamp)
- updated_at (Timestamp)
```

## Routes

### Public Routes
- `GET /` - Halaman Welcome

### Protected Routes (Require Authentication)

#### Pengaduan Routes
- `GET /pengaduan` - Daftar pengaduan
- `GET /pengaduan/create` - Form buat pengaduan
- `POST /pengaduan` - Simpan pengaduan baru
- `GET /pengaduan/{id}` - Lihat detail pengaduan
- `GET /pengaduan/{id}/edit` - Form edit pengaduan
- `PUT /pengaduan/{id}` - Update pengaduan
- `DELETE /pengaduan/{id}` - Hapus pengaduan
- `PATCH /pengaduan/{id}/status` - Update status (Admin/Staff only)

#### Respons Routes
- `POST /pengaduan/{id}/respons` - Tambah respons (Admin/Staff only)
- `DELETE /respons/{id}` - Hapus respons (Admin/Staff only)

## Controller

### PengaduanController
- `index()` - Tampil daftar pengaduan
- `create()` - Form buat pengaduan
- `store()` - Simpan pengaduan baru
- `show()` - Lihat detail pengaduan
- `edit()` - Form edit pengaduan
- `update()` - Update pengaduan
- `destroy()` - Hapus pengaduan
- `updateStatus()` - Update status (Admin/Staff)

### ResponsController
- `store()` - Tambah respons (Admin/Staff only)
- `destroy()` - Hapus respons (Admin/Staff only)

## Views

- `layouts/app.blade.php` - Layout utama
- `pengaduan/index.blade.php` - Daftar pengaduan
- `pengaduan/create.blade.php` - Form buat pengaduan
- `pengaduan/edit.blade.php` - Form edit pengaduan
- `pengaduan/show.blade.php` - Detail pengaduan dan respons

## Validasi

### Pengaduan
- **Judul**: Required, string, max 255 karakter
- **Deskripsi**: Required, string, min 10 karakter
- **Kategori**: Required, enum (akademik, fasilitas, dosen, teman, lainnya)
- **Prioritas**: Required, enum (rendah, sedang, tinggi)
- **File Lampiran**: Optional, file, mimes (pdf, doc, docx, jpg, png), max 2MB

### Respons
- **Isi Respons**: Required, string, min 10 karakter

## Fitur Keamanan

1. **Authentication**: Laravel built-in authentication
2. **Authorization**: Gate & Policy (dapat dikembangkan)
3. **CSRF Protection**: Token validation untuk form
4. **File Upload Security**: File type dan size validation

## Pengembangan Lebih Lanjut

1. **Email Notification**
   - Notifikasi email saat ada pengaduan baru
   - Notifikasi email saat ada respons

2. **Export/Report**
   - Export pengaduan ke PDF/Excel
   - Statistik dan chart pengaduan

3. **Advanced Search & Filter**
   - Search berdasarkan kata kunci
   - Filter berdasarkan status, kategori, prioritas

4. **User Management**
   - Kelola user (create, edit, delete)
   - Assign role kepada user

5. **Activity Log**
   - Mencatat setiap aktivitas di sistem

6. **SMS Notification**
   - Notifikasi SMS untuk status penting

## Lisensi

MIT License

## Support

Untuk bantuan atau pertanyaan, hubungi tim pengembang.

---

**Versi**: 1.0.0  
**Terakhir Diperbarui**: Januari 2026
