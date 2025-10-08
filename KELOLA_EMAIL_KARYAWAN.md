# Halaman Kelola Email Karyawan

## Deskripsi
Halaman kelola email karyawan adalah fitur yang dapat diakses oleh admin departemen untuk mengelola data email karyawan dalam sistem Mail Management.

## Fitur yang Tersedia

### 1. Dashboard Kelola Email Karyawan
- **URL**: `/kelola-email-karyawan`
- **Akses**: Admin Departemen
- **Fitur**:
  - Menampilkan daftar email karyawan dalam tabel
  - Pencarian karyawan berdasarkan nama, ID, departemen, jabatan, atau email
  - Pagination untuk data yang banyak
  - Tombol tambah email karyawan baru
  - Status email (Aktif/Nonaktif) dengan indikator warna

### 2. Tambah Email Karyawan
- **URL**: `/kelola-email-karyawan/create`
- **Fitur**:
  - Form input untuk data karyawan baru
  - Validasi input (ID karyawan dan email harus unik)
  - Dropdown untuk pilihan departemen
  - Pilihan status email (Aktif/Nonaktif)

### 3. Edit Email Karyawan
- **URL**: `/kelola-email-karyawan/{id}/edit`
- **Fitur**:
  - Form edit dengan data yang sudah terisi
  - Validasi input (ID karyawan dan email harus unik, kecuali untuk record yang sedang diedit)
  - Update timestamp terakhir diperbarui

### 4. Detail Email Karyawan
- **URL**: `/kelola-email-karyawan/{id}`
- **Fitur**:
  - Menampilkan informasi lengkap karyawan
  - Status email dengan indikator visual
  - Informasi sistem (tanggal dibuat dan diperbarui)

### 5. Hapus Email Karyawan
- **Fitur**:
  - Konfirmasi sebelum menghapus
  - Soft delete dari database

## Struktur Database

### Tabel: karyawans
```sql
- id (primary key)
- id_karyawan (unique)
- nama_karyawan
- departemen
- jabatan
- email (unique)
- status_email (enum: Aktif, Nonaktif)
- terakhir_diperbarui (timestamp)
- created_at
- updated_at
```

## Data Sample
Sistem sudah dilengkapi dengan data sample 10 karyawan dari berbagai departemen:
- IT (Software Engineer, System Administrator)
- HR (HR Specialist, HR Manager)
- Finance (Accountant, Financial Analyst)
- Marketing (Marketing Manager)
- Sales (Sales Executive)
- Operations (Operations Manager)
- Customer Service (Customer Service Representative)

## Navigasi
- Link navigasi tersedia di dashboard admin departemen
- Quick actions untuk akses cepat ke fitur utama
- Breadcrumb navigation di setiap halaman

## Validasi
- ID karyawan harus unik
- Email harus unik dan format email yang valid
- Semua field wajib diisi
- Status email hanya menerima nilai "Aktif" atau "Nonaktif"

## Responsive Design
- Interface yang responsif untuk desktop dan mobile
- Menggunakan Tailwind CSS untuk styling
- Komponen yang user-friendly dengan feedback visual

## Keamanan
- Hanya admin departemen yang dapat mengakses fitur ini
- Middleware authentication dan role-based access control
- CSRF protection pada semua form








