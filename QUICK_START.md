# 🚀 Quick Start Guide - Portfolio UAS Project

## ⚡ Langkah-Langkah Cepat

### 1. Setup Awal
```bash
cd c:\laragon\www\latihan
composer install
npm install
```

### 2. Konfigurasi Database
Buka file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=latihan
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generate Key
```bash
php artisan key:generate
```

### 4. Jalankan Migrasi
```bash
php artisan migrate
```

### 5. Seeding Data Demo
```bash
php artisan db:seed --class=PortfolioSeeder
```

### 6. Link Storage
```bash
php artisan storage:link
```

### 7. Build Assets
```bash
npm run build
```

### 8. Jalankan Server
```bash
php artisan serve
```

Buka: `http://localhost:8000`

## 🔓 Login Default

- **Email**: john@example.com
- **Password**: password123

## 📍 URL Penting

### Public Pages
- Home: `http://localhost:8000/`
- Skills: `http://localhost:8000/skills`
- Projects: `http://localhost:8000/projects`
- Contact: `http://localhost:8000/kontak`

### Admin Panel
- Dashboard: `http://localhost:8000/admin/dashboard`
- Skills Management: `http://localhost:8000/admin/skills`
- Projects Management: `http://localhost:8000/admin/projects`
- Profile Edit: `http://localhost:8000/admin/profile/edit`

## 📝 CRUD Operations

### Menambah Skill Baru
1. Go to Admin > Skills
2. Click "Add New Skill"
3. Isi: Nama, Kategori, Level (1-100), Deskripsi
4. Save

### Menambah Project Baru
1. Go to Admin > Projects
2. Click "Add New Project"
3. Isi: Judul, Deskripsi, Kategori, Gambar, URL
4. Save

### Edit/Delete
- Klik tombol Edit atau Delete di setiap item

## 🎨 File-File Penting

### Models
- `app/Models/Skill.php` - Model Skills
- `app/Models/Project.php` - Model Projects
- `app/Models/Profile.php` - Model Profile

### Controllers
- `app/Http/Controllers/SkillController.php`
- `app/Http/Controllers/ProjectController.php`
- `app/Http/Controllers/AdminController.php`

### Views
- `resources/views/admin/` - Admin Panel
- `resources/views/portfolio-*.blade.php` - Public Pages
- `resources/views/components/` - Blade Components

### Routes
- `routes/web.php` - Semua routes

## ✅ Requirements Terpenuhi

- ✅ Database connection (MySQL/SQLite)
- ✅ CRUD functionality (Skills, Projects, Profiles)
- ✅ Admin Panel dengan UI
- ✅ Blade Components (Navbar, Header, Layout)
- ✅ TailwindCSS styling
- ✅ Dynamic data dari database
- ✅ File upload untuk images
- ✅ Responsive design

## 🆘 Common Issues

### Migration gagal
```bash
php artisan migrate:refresh --seed
```

### Assets tidak ter-compile
```bash
npm run build
npm run dev
```

### Storage link error
```bash
php artisan storage:link
```

### Password reset
Edit user langsung di database atau:
```bash
php artisan tinker
User::first()->update(['password' => Hash::make('password123')])
```

## 📸 Testing CRUD

1. **Login** dengan credentials default
2. Go to **Admin Dashboard**
3. **Add Skill**: Admin > Skills > Add New
4. **Add Project**: Admin > Projects > Add New
5. **Edit Profile**: Admin > Profile
6. **View** di public pages: Skills, Projects, Home

---

**Semua fitur sudah siap untuk UAS!** ✨
