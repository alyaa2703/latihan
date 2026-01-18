# 📋 Struktur Proyek & Penjelasan

## 📁 Struktur Folder Lengkap

```
latihan/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AdminController.php              ← Dashboard Admin
│   │       ├── SkillController.php              ← CRUD Skills
│   │       ├── ProjectController.php            ← CRUD Projects
│   │       ├── AdminProfileController.php       ← Edit Profile
│   │       ├── AuthController.php
│   │       ├── KontakController.php
│   │       └── ...
│   └── Models/
│       ├── Skill.php                           ← Model Skills
│       ├── Project.php                         ← Model Projects
│       ├── Profile.php                         ← Model Profile
│       ├── User.php
│       ├── Kontak.php
│       └── ...
│
├── database/
│   ├── migrations/
│   │   ├── 2026_01_16_000001_create_skills_table.php
│   │   ├── 2026_01_16_000002_create_projects_table.php
│   │   ├── 2026_01_16_000003_create_profiles_table.php
│   │   └── (migrasi lainnya)
│   └── seeders/
│       ├── PortfolioSeeder.php                 ← Demo Data
│       └── ...
│
├── resources/
│   ├── views/
│   │   ├── admin/                              ← Admin Panel Views
│   │   │   ├── dashboard.blade.php             ← Dashboard
│   │   │   ├── layout.blade.php                ← Admin Layout
│   │   │   ├── skills/
│   │   │   │   ├── index.blade.php             ← List Skills
│   │   │   │   ├── create.blade.php            ← Add Skill
│   │   │   │   └── edit.blade.php              ← Edit Skill
│   │   │   ├── projects/
│   │   │   │   ├── index.blade.php             ← List Projects
│   │   │   │   ├── create.blade.php            ← Add Project
│   │   │   │   └── edit.blade.php              ← Edit Project
│   │   │   └── profile/
│   │   │       └── edit.blade.php              ← Edit Profile
│   │   │
│   │   ├── portfolio-home.blade.php            ← Home Page
│   │   ├── portfolio-skills.blade.php          ← Skills Page
│   │   ├── portfolio-projects.blade.php        ← Projects Page
│   │   ├── kontak.blade.php                    ← Contact Page
│   │   │
│   │   ├── components/
│   │   │   ├── navbar.blade.php                ← Navbar Component
│   │   │   ├── header.blade.php                ← Header Component
│   │   │   ├── layout.blade.php                ← Layout Component
│   │   │   ├── card.blade.php                  ← Card Component
│   │   │   └── ...
│   │   └── ...
│   │
│   ├── css/
│   │   └── app.css                             ← TailwindCSS
│   └── js/
│       ├── app.js
│       └── bootstrap.js
│
├── routes/
│   └── web.php                                 ← Semua Routes
│
├── config/
│   ├── app.php
│   ├── database.php
│   └── ...
│
├── storage/
│   ├── app/
│   │   └── public/
│   │       ├── projects/                       ← Project Images
│   │       └── profiles/                       ← Profile Images
│   └── logs/
│       └── laravel.log
│
├── .env                                        ← Environment Config
├── composer.json                               ← PHP Dependencies
├── package.json                                ← NPM Dependencies
├── vite.config.js                              ← Vite Config
└── ...
```

## 🔄 Flow Aplikasi

### Public User Flow
```
1. Visit http://localhost:8000/login
2. Login dengan credentials
3. Redirect ke Home Page (portfolio-home.blade.php)
4. Dapat melihat:
   - Home (Profile + Bio dari database)
   - Skills (List dari tabel skills)
   - Projects (List dari tabel projects)
   - Contact Form
```

### Admin User Flow
```
1. Login → Home Page
2. Klik "Admin" button → Admin Dashboard
3. Dashboard menampilkan:
   - Total Skills, Projects, Contacts
   - Recent Projects
   - Recent Skills
4. Dari sidebar dapat:
   - Manage Skills (CRUD)
   - Manage Projects (CRUD)
   - Edit Profile
```

## 📊 Database Schema

### Tabel: `skills`
```sql
CREATE TABLE skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(255) NOT NULL,
    level INT (1-100),
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```
**Contoh Data:**
| id | name | category | level | description |
|----|------|----------|-------|-------------|
| 1 | Laravel | Backend | 95 | Expert |
| 2 | Vue.js | Frontend | 90 | Advanced |

### Tabel: `projects`
```sql
CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT,
    image LONGTEXT,
    url VARCHAR(255),
    github_url VARCHAR(255),
    category VARCHAR(255),
    completed_at TIMESTAMP,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Tabel: `profiles`
```sql
CREATE TABLE profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT (FK),
    bio TEXT,
    title VARCHAR(255),
    location VARCHAR(255),
    phone VARCHAR(20),
    website VARCHAR(255),
    about LONGTEXT,
    profile_image LONGTEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

## 🎯 Route Mapping

### Public Routes (Require Login)
| Method | URL | Controller | Function | View |
|--------|-----|-----------|----------|------|
| GET | / | - | - | portfolio-home |
| GET | /skills | - | - | portfolio-skills |
| GET | /projects | - | - | portfolio-projects |
| GET | /kontak | - | - | kontak |

### Admin Routes (Require Login)
| Method | URL | Controller | Function |
|--------|-----|-----------|----------|
| GET | /admin/dashboard | AdminController | dashboard |
| GET | /admin/skills | SkillController | index |
| GET | /admin/skills/create | SkillController | create |
| POST | /admin/skills | SkillController | store |
| GET | /admin/skills/{id}/edit | SkillController | edit |
| PUT | /admin/skills/{id} | SkillController | update |
| DELETE | /admin/skills/{id} | SkillController | destroy |
| GET | /admin/projects | ProjectController | index |
| GET | /admin/projects/create | ProjectController | create |
| POST | /admin/projects | ProjectController | store |
| GET | /admin/projects/{id}/edit | ProjectController | edit |
| PUT | /admin/projects/{id} | ProjectController | update |
| DELETE | /admin/projects/{id} | ProjectController | destroy |
| GET | /admin/profile/edit | AdminProfileController | edit |
| PUT | /admin/profile/update | AdminProfileController | update |

## 🔐 Authentication Flow
```
1. User ke /login
2. AuthController->showLoginForm() → login view
3. Form submit POST /login
4. AuthController->login() → validate credentials
5. Login berhasil → redirect ke home
6. Login gagal → redirect back dengan error
```

## 💾 File Upload Flow
```
1. User upload gambar di form
2. ProjectController->store() validate file
3. $request->file('image')->store('projects', 'public')
4. Simpan path ke database
5. Display dengan: asset('storage/' . $project->image)
```

## 🎨 Component Usage

### Navbar Component
```blade
<x-navbar />
```
Menampilkan navigasi dengan links ke semua halaman + admin + logout

### Header Component
```blade
<x-header title="Judul" subtitle="Subtitle" />
```
Menampilkan header dengan gradient background

### Layout Component
```blade
<x-layout title="Page Title">
    <!-- Content -->
</x-layout>
```
Wrapper untuk halaman dengan navbar dan footer

## 🛠️ Kustomisasi

### Mengubah Warna Navbar
Edit `resources/views/components/navbar.blade.php`:
```blade
<!-- Dari: bg-gradient-to-r from-blue-600 to-purple-600 -->
<!-- Ke: bg-gradient-to-r from-green-600 to-blue-600 -->
```

### Mengubah Logo/Branding
Edit `navbar.blade.php`:
```blade
<a href="/" class="text-2xl font-bold">
    Portfolio  <!-- Ganti ini -->
</a>
```

### Menambah Field ke Skills
1. Buat migration: `php artisan make:migration add_field_to_skills`
2. Update model `Skill.php` - tambah ke `$fillable`
3. Update controller `SkillController` - add validation
4. Update view form skill

## 📝 Validasi Form

### Skills
- name: required, string, max 255
- category: required, string, max 255
- level: required, integer, 1-100
- description: nullable, string

### Projects
- title: required, string, max 255
- description: required, string
- category: required, string, max 255
- url: nullable, url
- github_url: nullable, url
- image: nullable, image, mimes:jpeg,png,jpg,gif, max 2MB
- completed_at: nullable, date

### Profile
- title: nullable, string, max 255
- bio: nullable, string
- about: nullable, string
- location: nullable, string, max 255
- phone: nullable, string, max 20
- website: nullable, url
- profile_image: nullable, image, max 2MB

---

## 📚 Pembelajaran Lebih Lanjut

- Laravel Docs: https://laravel.com/docs
- TailwindCSS: https://tailwindcss.com/docs
- Blade Components: https://laravel.com/docs/blade#components
- Eloquent ORM: https://laravel.com/docs/eloquent
