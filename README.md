# 📝 Aplikasi To Do List

Aplikasi sederhana untuk mencatat daftar tugas harian, mingguan, dan bulanan yang bisa dicentang (selesai) atau dihapus, agar tidak lupa mengerjakan apa.

## ✨ Fitur Utama

### 🎯 Manajemen Task
- ✅ **Buat Task Baru** - Tambah task dengan judul, deskripsi, tipe, prioritas, dan kategori
- ✅ **Edit Task** - Ubah detail task yang sudah dibuat
- ✅ **Hapus Task** - Hapus task yang tidak diperlukan
- ✅ **Tandai Selesai** - Tandai task sebagai selesai (single atau multiple)
- ✅ **Filter Task** - Filter berdasarkan tipe: Harian, Mingguan, Bulanan, atau Semua
- ✅ **Prioritas Task** - Set prioritas: Low, Medium, High
- ✅ **Due Date** - Tentukan tanggal deadline untuk task

### 📊 Dashboard & Statistik
- 📈 **Statistik Overview** - Lihat total task, pending, dan completed
- 📋 **Daftar Task** - Tampilan card untuk semua task pending
- 🔍 **Filter Tabs** - Filter cepat berdasarkan tipe task

### ✅ Task Selesai
- 📜 **Log Selesai** - Tampilan timeline/log untuk task yang sudah selesai
- 📅 **Filter Tanggal** - Filter berdasarkan tanggal spesifik atau rentang tanggal
- 🗓️ **Gruping Berdasarkan Tanggal** - Task selesai dikelompokkan per tanggal

### 🏷️ Manajemen Kategori
- ➕ **Buat Kategori** - Tambah kategori baru dengan warna dan icon
- ✏️ **Edit Kategori** - Ubah nama, warna, dan icon kategori
- 🗑️ **Hapus Kategori** - Hapus kategori yang tidak digunakan
- 🎨 **Kustomisasi** - Pilih warna dan icon untuk setiap kategori
- 🔗 **Many-to-Many** - Satu task bisa memiliki multiple kategori

### 🎨 User Interface
- 📱 **Responsive Design** - Tampilan optimal di desktop dan mobile
- 🎯 **Navbar-based Layout** - Navigasi mudah dengan navbar di header
- 💫 **Modern UI** - Menggunakan Bootstrap 5 dan Font Awesome
- ⚡ **AJAX** - Update status task tanpa reload halaman

## 🛠️ Teknologi yang Digunakan

- **Backend Framework**: CodeIgniter 3
- **Frontend Framework**: Bootstrap 5
- **Icons**: Font Awesome
- **Database**: MySQL/MariaDB
- **JavaScript**: Vanilla JS (ES6+)
- **AJAX**: Fetch API

## 📋 Requirements

- PHP >= 7.2
- MySQL >= 5.7 atau MariaDB >= 10.2
- Apache/Nginx dengan mod_rewrite enabled
- Composer (optional)

## 🚀 Instalasi

### 1. Clone atau Download Project

```bash
# Jika menggunakan git
git clone <repository-url>
cd template_to-do-list_app

# Atau extract file ZIP ke folder web server Anda
```

### 2. Setup Web Server

**XAMPP (Windows):**
- Copy folder ke `C:\xampp\htdocs\template_to-do-list_app`

**LAMP (Linux):**
- Copy folder ke `/var/www/html/template_to-do-list_app`

**WAMP (Windows):**
- Copy folder ke `C:\wamp64\www\template_to-do-list_app`

### 3. Buat Database

1. Buka phpMyAdmin atau MySQL client
2. Buat database baru dengan nama `db_todolist`:

```sql
CREATE DATABASE db_todolist CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

### 4. Import Database Schema

1. Buka phpMyAdmin
2. Pilih database `db_todolist`
3. Klik tab "Import"
4. Pilih file `database/todo_list.sql`
5. Klik "Go" untuk import

Atau via command line:

```bash
mysql -u root -p db_todolist < database/todo_list.sql
```

### 5. Konfigurasi Database

Edit file `application/config/database.php`:

```php
$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',
    'username' => 'root',        // Sesuaikan dengan username MySQL Anda
    'password' => '',            // Sesuaikan dengan password MySQL Anda
    'database' => 'db_todolist', // Nama database
    'dbdriver' => 'mysqli',
    // ... konfigurasi lainnya
);
```

### 6. Konfigurasi Base URL

Edit file `application/config/config.php`:

```php
$config['base_url'] = 'http://localhost/template_to-do-list_app/';
// Sesuaikan dengan URL aplikasi Anda
```

### 7. Set Permissions (Linux/Mac)

```bash
chmod -R 755 application/cache
chmod -R 755 application/logs
```

### 8. Akses Aplikasi

Buka browser dan akses:
```
http://localhost/template_to-do-list_app/
```

## 📁 Struktur Database

### Tabel `categories`
Menyimpan data kategori task.

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | INT(11) | Primary Key |
| name | VARCHAR(100) | Nama kategori |
| color | VARCHAR(20) | Warna badge (hex) |
| icon | VARCHAR(50) | Icon Font Awesome |
| created_at | DATETIME | Tanggal dibuat |

### Tabel `tasks`
Menyimpan data task utama.

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | INT(11) | Primary Key |
| title | VARCHAR(255) | Judul task |
| description | TEXT | Deskripsi task |
| task_type | ENUM | Tipe: daily, weekly, monthly |
| due_date | DATE | Tanggal deadline (nullable) |
| priority | ENUM | Prioritas: low, medium, high |
| status | ENUM | Status: pending, completed, deleted |
| completed_at | DATETIME | Tanggal selesai (nullable) |
| created_at | DATETIME | Tanggal dibuat |
| updated_at | DATETIME | Tanggal update (nullable) |

### Tabel `task_categories`
Relasi many-to-many antara tasks dan categories.

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | INT(11) | Primary Key |
| task_id | INT(11) | Foreign Key ke tasks |
| category_id | INT(11) | Foreign Key ke categories |

## 🎯 Cara Penggunaan

### Membuat Task Baru

1. Klik tombol **"Tambah Task"** di dashboard
2. Isi form:
   - **Judul** (wajib)
   - **Deskripsi** (opsional)
   - **Tipe Task**: Pilih Harian, Mingguan, atau Bulanan
   - **Due Date**: Tentukan tanggal deadline (opsional)
   - **Prioritas**: Pilih Low, Medium, atau High
   - **Kategori**: Pilih kategori (opsional)
3. Klik **"Simpan"**

### Mengelola Task

- **Edit Task**: Klik tombol "Edit" pada task yang ingin diubah
- **Hapus Task**: Klik tombol "Hapus" dan konfirmasi
- **Tandai Selesai (Single)**: Centang checkbox task, lalu klik "Done"
- **Tandai Selesai (Multiple)**: 
  - Centang checkbox beberapa task, atau
  - Centang "Pilih Semua" untuk memilih semua task
  - Klik tombol "Done" dan konfirmasi

### Filter Task

- **Dashboard**: Klik tab "Semua", "Harian", "Mingguan", atau "Bulanan"
- **Navbar**: Gunakan dropdown "Waktu" untuk filter cepat

### Melihat Task Selesai

1. Klik menu **"Selesai"** di navbar
2. Gunakan filter tanggal untuk melihat task selesai pada periode tertentu:
   - **Filter Tanggal Spesifik**: Pilih tanggal tertentu
   - **Filter Rentang Tanggal**: Pilih "Dari Tanggal" dan "Sampai Tanggal"
3. Klik **"Filter"** untuk menerapkan filter

### Mengelola Kategori

1. Klik menu **"Kategori"** di navbar
2. **Tambah Kategori**: Klik "Tambah Kategori", isi nama, pilih warna dan icon
3. **Edit Kategori**: Klik "Edit" pada kategori yang ingin diubah
4. **Hapus Kategori**: Klik "Hapus" dan konfirmasi

## 📂 Struktur Folder

```
template_to-do-list_app/
├── application/
│   ├── config/          # Konfigurasi aplikasi
│   ├── controllers/     # Controller (Todo.php, Admin.php)
│   ├── models/          # Model (Todo_model.php, Category_model.php)
│   ├── views/           # View templates
│   │   ├── todo/        # View untuk todo list
│   │   ├── admin/       # View untuk admin panel
│   │   └── inc/          # Partial views (header, footer, navbar)
│   ├── libraries/       # Custom libraries (Template.php)
│   └── core/            # Core files (MY_Controller.php)
├── assets/
│   ├── css/             # Stylesheet (admin.css)
│   └── js/              # JavaScript (todo.js)
├── database/
│   └── todo_list.sql    # SQL schema
├── system/              # CodeIgniter system files
└── index.php            # Entry point
```

## 🔧 Konfigurasi Tambahan

### Mengubah Base URL

Edit `application/config/config.php`:

```php
$config['base_url'] = 'http://your-domain.com/path/';
```

### Mengubah Database

Edit `application/config/database.php`:

```php
$db['default']['hostname'] = 'localhost';
$db['default']['username'] = 'your_username';
$db['default']['password'] = 'your_password';
$db['default']['database'] = 'db_todolist';
```

### Menghapus index.php dari URL

1. Pastikan mod_rewrite enabled di Apache
2. Edit `.htaccess` di root folder (jika belum ada, buat baru):

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [L]
```

3. Edit `application/config/config.php`:

```php
$config['index_page'] = '';
```

## 🐛 Troubleshooting

### Error: Database connection failed
- Pastikan database sudah dibuat
- Cek username dan password di `database.php`
- Pastikan MySQL service berjalan

### Error: 404 Not Found
- Pastikan base_url sudah benar di `config.php`
- Cek apakah mod_rewrite enabled
- Pastikan file `.htaccess` ada di root folder

### Checkbox tidak berfungsi
- Pastikan JavaScript enabled di browser
- Cek console browser (F12) untuk error JavaScript
- Pastikan file `assets/js/todo.js` ter-load

### Task tidak muncul
- Cek apakah data sudah di-import ke database
- Pastikan filter yang dipilih sesuai
- Cek log di `application/logs/` untuk error detail

## 📝 Catatan

- Aplikasi ini menggunakan CodeIgniter 3, pastikan PHP version >= 7.2
- Database menggunakan charset `utf8mb4` untuk support emoji
- Task yang dihapus menggunakan soft delete (status = 'deleted')
- Task selesai tetap tersimpan di database untuk keperluan log

## 👤 Author

**Vramsir De Francoist**

## 📄 License

Aplikasi ini dibuat untuk keperluan personal/project. Silakan modifikasi sesuai kebutuhan.

## 🔮 Fitur Coming Soon

- [ ] Export task ke PDF/Excel
- [ ] Reminder/Notifikasi task
- [ ] Drag & drop untuk mengurutkan task
- [ ] Search task
- [ ] Tag system
- [ ] User authentication & multi-user support
- [ ] Dark mode
- [ ] Task templates

---

**Selamat menggunakan aplikasi To Do List! 🎉**

