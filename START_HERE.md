# 🎯 GETTING STARTED - 5 MENIT SETUP

## Step 1️⃣: Navigate to Project
```bash
cd c:\laragon\www\latihan
```

## Step 2️⃣: Install & Configure
```bash
# Install PHP & NPM packages
composer install
npm install

# Setup environment
php artisan key:generate

# Create database tables
php artisan migrate

# Add demo data
php artisan db:seed --class=PortfolioSeeder

# Link storage folder
php artisan storage:link

# Build CSS/JS assets
npm run build
```

## Step 3️⃣: Run Server
```bash
php artisan serve
```

## Step 4️⃣: Open Browser
```
URL: http://localhost:8000/login

Email:    john@example.com
Password: password123
```

---

## 📍 Quick Navigation

| Page | URL | Purpose |
|------|-----|---------|
| Home | http://localhost:8000/ | Portfolio homepage |
| Skills | http://localhost:8000/skills | View skills from DB |
| Projects | http://localhost:8000/projects | View projects from DB |
| Admin | http://localhost:8000/admin/dashboard | Admin panel |
| Manage Skills | http://localhost:8000/admin/skills | CRUD skills |
| Manage Projects | http://localhost:8000/admin/projects | CRUD projects |
| Edit Profile | http://localhost:8000/admin/profile/edit | Update profile |

---

## 🧪 Test CRUD - Follow These Steps

### Add a New Skill
1. Go to: http://localhost:8000/admin/skills
2. Click: "Add New Skill" button
3. Fill form:
   - Name: `TypeScript`
   - Category: `Frontend`
   - Level: `85`
   - Description: `Strong understanding of TypeScript`
4. Click: "Add Skill"
5. ✅ Check: http://localhost:8000/skills - see it added!

### Add a New Project
1. Go to: http://localhost:8000/admin/projects
2. Click: "Add New Project" button
3. Fill form:
   - Title: `My Blog Platform`
   - Description: `A modern blogging platform with comment system`
   - Category: `Web Development`
   - URL: `https://example.com`
   - GitHub: `https://github.com/username/blog`
4. Click: "Add Project"
5. ✅ Check: http://localhost:8000/projects - see it added!

### Edit a Skill
1. Go to: http://localhost:8000/admin/skills
2. Click: "Edit" button on any skill
3. Change the level value (e.g., 75 → 95)
4. Click: "Update Skill"
5. ✅ Check: http://localhost:8000/skills - see the bar updated!

### Delete a Skill
1. Go to: http://localhost:8000/admin/skills
2. Click: "Delete" button
3. Confirm deletion
4. ✅ Item removed from both admin and public pages

---

## 🎨 Key Features to Showcase

✅ **Dynamic Data**
- Skills from database table
- Projects from database table
- Profile data from database

✅ **CRUD Operations**
- Create: Add new skills/projects
- Read: View in admin & public
- Update: Edit details
- Delete: Remove items

✅ **Professional UI**
- TailwindCSS styling
- Gradient navbar (blue-purple)
- Responsive design
- Hover effects

✅ **Image Upload**
- Upload project images
- Upload profile picture
- Stored in storage folder

✅ **Admin Panel**
- Dashboard with stats
- Sidebar navigation
- Form validation
- Success/error messages

✅ **Authentication**
- Login required
- Admin protection
- Logout functionality

---

## 🆘 Troubleshooting

### Server won't start
```bash
# Make sure port 8000 is free, or use:
php artisan serve --port=8001
```

### Database error
```bash
# Check database credentials in .env file
# Re-run migration:
php artisan migrate:fresh --seed
```

### Assets not showing
```bash
# Rebuild CSS/JS:
npm run build
# Or for development:
npm run dev
```

### Storage errors (images not visible)
```bash
php artisan storage:link
```

### Forgot password
```bash
# Reset to demo user:
php artisan tinker
# Then run:
User::first()->update(['password' => Hash::make('password123')])
```

---

## 📱 Mobile Test

1. Open: http://localhost:8000 (on phone/tablet)
2. Test navbar menu (hamburger icon)
3. Check responsive layout
4. Test form inputs
5. Verify images display correctly

---

## 💾 Database

Default database used: SQLite (no MySQL setup needed!)

Data included:
- 1 User account
- 1 Profile with bio
- 9 Skills with categories
- 4 Sample Projects

---

## 📚 Need More Help?

Read the documentation files:
- **QUICK_START.md** - Setup guide in Indonesian
- **PORTFOLIO_README.md** - Full feature documentation
- **PROJECT_STRUCTURE.md** - Detailed code structure
- **UAS_CHECKLIST.md** - Complete requirements checklist

---

## ✅ You're Ready!

Everything is configured and ready to demonstrate. Just follow the 4 steps above and you'll be up and running in 5 minutes! 🚀

---

**Questions?** Check the docs or run the troubleshooting commands above.
