# 🏗️ Project Architecture Diagram

## System Architecture
```
┌─────────────────────────────────────────────────────────────┐
│                    PUBLIC WEBSITE                            │
│  Home │ Skills │ Projects │ About │ Contact                 │
│                                                               │
│  All pages display data from Database                        │
│  Dynamic content - NOT hardcoded                             │
└─────────────────┬───────────────────────────────────────────┘
                  │
                  │ User Login Required
                  │
┌─────────────────▼───────────────────────────────────────────┐
│                   ADMIN PANEL                                │
│  Dashboard │ Skills │ Projects │ Profile                    │
│                                                               │
│  Full CRUD for managing portfolio content                    │
└─────────────────┬───────────────────────────────────────────┘
                  │
                  │ Database Operations (CRUD)
                  │
┌─────────────────▼───────────────────────────────────────────┐
│                   DATABASE                                   │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   SKILLS     │  │  PROJECTS    │  │  PROFILES    │      │
│  │              │  │              │  │              │      │
│  │ • id         │  │ • id         │  │ • id         │      │
│  │ • name       │  │ • title      │  │ • user_id    │      │
│  │ • category   │  │ • description│  │ • bio        │      │
│  │ • level      │  │ • image      │  │ • title      │      │
│  │ • description│  │ • url        │  │ • location   │      │
│  │              │  │ • github_url │  │ • phone      │      │
│  │              │  │ • category   │  │ • website    │      │
│  │              │  │ • completed_ │  │ • about      │      │
│  │              │  │   at         │  │ • profile_..│      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└─────────────────────────────────────────────────────────────┘
```

## Request Flow - Adding a New Skill

```
USER IN ADMIN PANEL
        │
        ▼
┌─────────────────────────────────┐
│ Go to /admin/skills             │
│ Click "Add New Skill" button     │
└──────────────┬──────────────────┘
               │
               ▼
┌──────────────────────────────────────┐
│ SkillController::create()            │
│ Return: admin/skills/create.blade.php│
└──────────────┬───────────────────────┘
               │
               ▼
┌──────────────────────────────────────┐
│ User fills form:                     │
│ - Name                               │
│ - Category                           │
│ - Level (1-100)                      │
│ - Description                        │
│ Click "Add Skill" button             │
└──────────────┬───────────────────────┘
               │
               ▼
┌──────────────────────────────────────┐
│ Form POST to /admin/skills           │
│ SkillController::store()             │
│ - Validate input                     │
│ - Create Skill in database           │
│ - Redirect with success message      │
└──────────────┬───────────────────────┘
               │
               ▼
┌──────────────────────────────────────┐
│ Admin back at /admin/skills/create   │
│ Shows success message                │
│ Skill now in database                │
└──────────────┬───────────────────────┘
               │
        ▼──────────────┐
        │              │
        │              ▼
   ADMIN            ┌──────────────────────┐
   PAGE             │ PUBLIC PAGE          │
   Shows            │ /skills              │
   New Skill        │                      │
   in Admin         │ Show all skills      │
   List             │ from database        │
                    │ (including new one)  │
                    └──────────────────────┘
```

## Data Flow - Display Skills Page

```
USER VISITS /skills
        │
        ▼
┌───────────────────────────────────────┐
│ Laravel Router matches /skills         │
│ Executes route handler                │
└────────────────┬──────────────────────┘
                 │
                 ▼
┌───────────────────────────────────────┐
│ Route Handler:                        │
│ $skills = Skill::orderBy('category')  │
│           ->get();                    │
│                                       │
│ Returns view with $skills variable    │
└────────────────┬──────────────────────┘
                 │
                 ▼
┌───────────────────────────────────────┐
│ portfolio-skills.blade.php view       │
│                                       │
│ Loops through $skills:                │
│ @forelse($skills as $skill)           │
│   Display skill card                  │
│   Name: {{ $skill->name }}            │
│   Level bar: {{ $skill->level }}      │
│ @endforelse                           │
└────────────────┬──────────────────────┘
                 │
                 ▼
┌───────────────────────────────────────┐
│ HTML sent to browser                  │
│ Styled with TailwindCSS               │
│ User sees professional skills page    │
└───────────────────────────────────────┘
```

## File Organization by Functionality

```
SKILL MANAGEMENT
├── Migration
│   └── create_skills_table.php
├── Model
│   └── Skill.php
├── Controller
│   └── SkillController.php (index, create, store, edit, update, destroy)
└── Views
    ├── admin/skills/index.blade.php (list)
    ├── admin/skills/create.blade.php (form)
    ├── admin/skills/edit.blade.php (edit form)
    └── portfolio-skills.blade.php (public display)

PROJECT MANAGEMENT
├── Migration
│   └── create_projects_table.php
├── Model
│   └── Project.php
├── Controller
│   └── ProjectController.php (CRUD operations)
└── Views
    ├── admin/projects/index.blade.php (list)
    ├── admin/projects/create.blade.php (form)
    ├── admin/projects/edit.blade.php (edit form)
    └── portfolio-projects.blade.php (public display)

PROFILE MANAGEMENT
├── Migration
│   └── create_profiles_table.php
├── Model
│   └── Profile.php
├── Controller
│   └── AdminProfileController.php (edit, update)
└── Views
    ├── admin/profile/edit.blade.php (form)
    └── portfolio-home.blade.php (public display)

ADMIN PANEL
├── Controller
│   └── AdminController.php (dashboard)
├── View
│   ├── admin/layout.blade.php (main layout)
│   └── admin/dashboard.blade.php (dashboard page)
└── Route
    └── /admin/dashboard
```

## User Authentication Flow

```
┌──────────────────┐
│  Unauthenticated │
│     User         │
└────────┬─────────┘
         │
         ▼
┌──────────────────────────────────────────┐
│ Redirect to /login                       │
│ AuthController::showLoginForm()          │
│ Display login form                       │
└────────┬─────────────────────────────────┘
         │
         ▼
┌──────────────────────────────────────────┐
│ User submits:                            │
│ - email: john@example.com                │
│ - password: password123                  │
└────────┬─────────────────────────────────┘
         │
         ▼
┌──────────────────────────────────────────┐
│ POST /login                              │
│ AuthController::login()                  │
│ - Validate credentials                   │
│ - Check database                         │
│ - Create session                         │
└────────┬─────────────────────────────────┘
         │
    ✓ Valid
         │
         ▼
┌──────────────────────────────────────────┐
│ Authenticated User                       │
│ Can access:                              │
│ - Public pages (/skills, /projects)      │
│ - Admin panel (/admin/*)                 │
│ - Can perform CRUD operations            │
└────────┬─────────────────────────────────┘
         │
         ▼
┌──────────────────────────────────────────┐
│ User visits protected route              │
│ Middleware 'auth' checks session         │
│ If valid → Allow access                  │
│ If invalid → Redirect to /login          │
└──────────────────────────────────────────┘
```

## Component Hierarchy

```
layout.blade.php
│
├── navbar.blade.php
│   ├── Logo/Brand
│   ├── Navigation Links
│   ├── Admin Button
│   └── Logout Button
│
├── Main Content Area
│   ├── header.blade.php (per page)
│   │   ├── Title
│   │   └── Subtitle
│   │
│   └── Page-specific Content
│       └── Components (card.blade.php)
│
└── Footer
    └── Copyright info
```

## Database Relationships

```
┌─────────────┐         ┌──────────────┐
│   USERS     │         │  PROFILES    │
├─────────────┤         ├──────────────┤
│ id (PK)  ◄──┼─────────┤ user_id (FK) │
│ name     │  │ 1    ∞  │ id (PK)      │
│ email    │  │         │ bio          │
│ password │  │         │ title        │
└─────────┘  └─────────┘ location     │
                         └──────────────┘

┌──────────────┐
│   SKILLS     │     (Independent table)
├──────────────┤
│ id (PK)      │
│ name         │
│ category     │
│ level        │
│ description  │
└──────────────┘

┌──────────────┐
│  PROJECTS    │     (Independent table)
├──────────────┤
│ id (PK)      │
│ title        │
│ description  │
│ image        │
│ url          │
│ github_url   │
│ category     │
│ completed_at │
└──────────────┘
```

## CRUD Operation Matrix

```
OPERATION | ADMIN PAGE      | METHOD | CONTROLLER FUNCTION
──────────┼─────────────────┼────────┼────────────────────────
CREATE    | /admin/*/create | POST   | store()
          | Form display    | GET    | create()
──────────┼─────────────────┼────────┼────────────────────────
READ      | /admin/*        | GET    | index()
          | Detail page     | GET    | show()
──────────┼─────────────────┼────────┼────────────────────────
UPDATE    | /admin/*/{id}/.. | PUT   | update()
          | Edit form       | GET    | edit()
──────────┼─────────────────┼────────┼────────────────────────
DELETE    | /admin/*        | DELETE | destroy()
          | Confirmation   | N/A    | (javascript confirm)
```

---

This architecture ensures:
✅ Separation of concerns
✅ DRY (Don't Repeat Yourself) principle
✅ Easy maintenance and scaling
✅ Secure authentication
✅ Dynamic content delivery
✅ Professional code organization
