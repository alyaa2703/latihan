# Personal Portfolio Website - UAS Project

A dynamic personal portfolio website built with **Laravel 11** and **TailwindCSS** featuring a complete admin panel with CRUD functionality for managing portfolio content.

## 📋 Features

### Public Portfolio Features
- **Dynamic Home Page** - Displays profile information from database
- **Skills Showcase** - Categorized skills with proficiency levels
- **Projects Gallery** - Display projects with images, descriptions, and links
- **Contact Form** - Allow visitors to send messages
- **Responsive Design** - Mobile-friendly layout with TailwindCSS

### Admin Panel Features
- **Dashboard** - Overview of all portfolio content with statistics
- **Skills Management** - Create, Read, Update, Delete skills with categories and proficiency levels
- **Projects Management** - Manage projects with image uploads, links, and descriptions
- **Profile Management** - Edit personal information, bio, and profile picture
- **User Authentication** - Secure login system

## 🛠️ Technology Stack

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + TailwindCSS
- **Database**: MySQL/SQLite
- **Authentication**: Laravel Auth
- **File Storage**: Local storage with symbolic links
- **Components**: Blade Components (Navbar, Header, Layout)

## 📦 Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Laragon/XAMPP/Web Server
- MySQL or SQLite

### Installation Steps

1. **Clone/Open Project**
   ```bash
   cd c:\laragon\www\latihan
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure Database** (in `.env`)
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=latihan
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run Migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed Demo Data**
   ```bash
   php artisan db:seed --class=PortfolioSeeder
   ```

7. **Build Assets**
   ```bash
   npm run build
   # or for development with hot reload
   npm run dev
   ```

8. **Create Storage Link** (for file uploads)
   ```bash
   php artisan storage:link
   ```

9. **Start Application**
   ```bash
   php artisan serve
   ```

   Access at: `http://localhost:8000`

## 🔐 Default Login Credentials

```
Email: john@example.com
Password: password123
```

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   ├── AdminController.php           # Admin dashboard
│   ├── SkillController.php           # Skills CRUD
│   ├── ProjectController.php         # Projects CRUD
│   ├── AdminProfileController.php    # Profile management
│   └── ...
├── Models/
│   ├── Skill.php                     # Skill model
│   ├── Project.php                   # Project model
│   ├── Profile.php                   # Profile model
│   └── ...

database/
├── migrations/
│   ├── 2026_01_16_000001_create_skills_table.php
│   ├── 2026_01_16_000002_create_projects_table.php
│   └── 2026_01_16_000003_create_profiles_table.php
├── seeders/
│   └── PortfolioSeeder.php           # Demo data seeder

resources/
├── views/
│   ├── admin/                        # Admin panel views
│   │   ├── dashboard.blade.php
│   │   ├── layout.blade.php
│   │   ├── skills/
│   │   ├── projects/
│   │   └── profile/
│   ├── portfolio-*.blade.php         # Public portfolio pages
│   └── components/
│       ├── navbar.blade.php
│       ├── header.blade.php
│       ├── layout.blade.php
│       └── card.blade.php

routes/
└── web.php                           # All route definitions
```

## 🎯 Usage Guide

### Accessing the Application

1. **Login** (Required for all features)
   - Go to `http://localhost:8000/login`
   - Use default credentials above

2. **View Portfolio**
   - Home: `http://localhost:8000/`
   - About: `http://localhost:8000/about`
   - Skills: `http://localhost:8000/skills`
   - Projects: `http://localhost:8000/projects`
   - Contact: `http://localhost:8000/kontak`

3. **Access Admin Panel**
   - Dashboard: `http://localhost:8000/admin/dashboard`
   - Skills: `http://localhost:8000/admin/skills`
   - Projects: `http://localhost:8000/admin/projects`
   - Profile: `http://localhost:8000/admin/profile/edit`

### Skills Management (Admin)

1. **Add New Skill**
   - Go to Admin > Skills
   - Click "Add New Skill"
   - Fill in: Name, Category, Level (1-100), Description
   - Save

2. **Edit Skill**
   - Click Edit button on skill card
   - Modify details
   - Save

3. **Delete Skill**
   - Click Delete button on skill card
   - Confirm deletion

### Projects Management (Admin)

1. **Add New Project**
   - Go to Admin > Projects
   - Click "Add New Project"
   - Fill in:
     - Title
     - Description
     - Category
     - Image (optional, max 2MB)
     - Project URL (optional)
     - GitHub URL (optional)
     - Completion Date (optional)
   - Save

2. **Edit Project**
   - Click Edit button
   - Update details
   - Save

3. **Delete Project**
   - Click Delete button
   - Confirm deletion

### Profile Management (Admin)

1. **Edit Profile**
   - Go to Admin > Profile
   - Update:
     - Title (e.g., "Web Developer")
     - Bio (short description)
     - About (detailed description)
     - Location
     - Phone
     - Website
     - Profile Image
   - Save

## 🎨 Customization

### Modify Colors
Update TailwindCSS classes in:
- `resources/views/components/navbar.blade.php`
- `resources/views/components/header.blade.php`
- Admin views in `resources/views/admin/`

### Change Fonts
Edit `resources/css/app.css` and import custom fonts

### Update Navigation
Modify `resources/views/components/navbar.blade.php`

## 📸 File Upload

Images are stored in `storage/app/public/`:
- Skills images: (if needed)
- Projects images: `storage/app/public/projects/`
- Profile images: `storage/app/public/profiles/`

Access: `http://localhost:8000/storage/projects/image-name.jpg`

## 🔄 Database Schema

### Skills Table
```
id, name, category, level, description, created_at, updated_at
```

### Projects Table
```
id, title, description, image, url, github_url, category, completed_at, created_at, updated_at
```

### Profiles Table
```
id, user_id, bio, title, location, phone, website, about, profile_image, created_at, updated_at
```

## 🚀 Deployment

1. **Production Setup**
   ```bash
   php artisan config:cache
   php artisan route:cache
   ```

2. **Environment Variables**
   ```
   APP_ENV=production
   APP_DEBUG=false
   ```

3. **Database**
   - Export MySQL database or use SQLite
   - Update `.env` database configuration

## ✅ Checklist (UAS Requirements)

- ✅ Laravel 11 project setup
- ✅ TailwindCSS integration with custom styling
- ✅ Database connection (MySQL/SQLite)
- ✅ Blade Components (Navbar, Header, Layout)
- ✅ CRUD Operations (Skills, Projects, Profiles)
- ✅ Admin Panel with user interface
- ✅ Dynamic data from database (not hardcoded)
- ✅ Image upload functionality
- ✅ Responsive design
- ✅ Authentication system

## 📝 Notes

- All data is dynamically fetched from database
- Admin panel is protected by authentication
- File uploads have size and type validation
- Responsive design works on all device sizes
- Demo data included for testing

## 🆘 Troubleshooting

### Migrations Failed
```bash
php artisan migrate:refresh --seed
```

### Storage Link Issue
```bash
php artisan storage:link
```

### Cache Issues
```bash
php artisan cache:clear
php artisan config:clear
```

### Permission Issues
```bash
chmod -R 775 storage bootstrap/cache
```

## 📞 Support

For issues or questions, check:
1. Laravel Documentation: https://laravel.com/docs
2. TailwindCSS: https://tailwindcss.com
3. Project logs: `storage/logs/laravel.log`

---

**Created for UAS Project** - Personal Portfolio Website with Admin Panel
