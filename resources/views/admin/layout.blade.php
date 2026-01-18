<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Portfolio Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
        }
        .admin-sidebar {
            background: linear-gradient(180deg, #1e3a8a 0%, #1e293b 100%);
            box-shadow: 2px 0 15px rgba(0,0,0,0.3);
        }
        .admin-sidebar a.active {
            background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
            border-left: 4px solid #60a5fa;
            color: #ffffff !important;
        }
        .admin-sidebar a {
            transition: all 0.3s ease;
            color: #e0e7ff !important;
        }
        .admin-sidebar a:hover:not(.active) {
            background: rgba(59, 130, 246, 0.1);
            border-left: 4px solid #3b82f6;
        }
        .admin-header {
            background: linear-gradient(90deg, #1e3a8a 0%, #1e293b 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            color: white;
        }
        .admin-header h2 {
            color: white !important;
        }
        .admin-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .sidebar-icon {
            display: inline-block;
            margin-right: 10px;
            width: 20px;
            text-align: center;
            font-size: 18px;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="admin-sidebar w-72 text-white flex flex-col fixed left-0 top-0 h-screen overflow-y-auto">
            <!-- Logo Area -->
            <div class="p-6 border-b border-blue-700">
                <h1 class="text-2xl font-bold text-white">Portfolio Admin</h1>
                <p class="text-blue-200 text-sm mt-1">Management System</p>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4">
                <div class="space-y-2">
                    <!-- Dashboard -->
                    <a href="/admin/dashboard" class="block px-4 py-3 rounded-lg text-blue-100 hover:text-white {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 sidebar-icon"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <!-- Skills Management -->
                    <div class="mt-6 mb-2">
                        <p class="px-4 text-white text-xs font-bold uppercase tracking-wider">Management</p>
                    </div>
                    
                    <a href="/admin/skills" class="block px-4 py-3 rounded-lg text-blue-100 hover:text-white {{ request()->is('admin/skills*') ? 'active' : '' }}">
                        <i class="bi bi-lightning-charge sidebar-icon"></i>
                        <span class="font-medium">Skills</span>
                    </a>

                    <a href="/admin/projects" class="block px-4 py-3 rounded-lg text-blue-100 hover:text-white {{ request()->is('admin/projects*') ? 'active' : '' }}">
                        <i class="bi bi-kanban sidebar-icon"></i>
                        <span class="font-medium">Projects</span>
                    </a>

                    <a href="/admin/profile/edit" class="block px-4 py-3 rounded-lg text-blue-100 hover:text-white {{ request()->is('admin/profile*') ? 'active' : '' }}">
                        <i class="bi bi-person-circle sidebar-icon"></i>
                        <span class="font-medium">Profile</span>
                    </a>

                    <a href="/admin/kontaks" class="block px-4 py-3 rounded-lg text-blue-100 hover:text-white {{ request()->is('admin/kontaks*') ? 'active' : '' }}">
                        <i class="bi bi-chat-dots sidebar-icon"></i>
                        <span class="font-medium">Messages</span>
                    </a>

                    <!-- Site Navigation -->
                    <div class="mt-6 mb-2">
                        <p class="px-4 text-white text-xs font-bold uppercase tracking-wider">Website</p>
                    </div>

                    <a href="/" class="block px-4 py-3 rounded-lg text-blue-100 hover:text-white">
                        <i class="bi bi-globe sidebar-icon"></i>
                        <span class="font-medium">View Site</span>
                    </a>
                </div>
            </nav>

            <!-- User Info & Logout -->
            <div class="p-4 border-t border-blue-700">
                <div class="bg-blue-900 bg-opacity-50 rounded-lg p-3 mb-3">
                    <p class="text-xs text-blue-200">Logged in as</p>
                    <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                </div>
                <form method="POST" action="/logout" class="w-full">
                    @csrf
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-72 flex flex-col h-screen overflow-hidden">
            <!-- Top Header -->
            <header class="admin-header px-8 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-white">
                            @if(request()->is('admin/dashboard'))
                                Dashboard
                            @elseif(request()->is('admin/skills*'))
                                Skills Management
                            @elseif(request()->is('admin/projects*'))
                                Projects Management
                            @elseif(request()->is('admin/profile*'))
                                Profile Settings
                            @else
                                Admin Panel
                            @endif
                        </h2>
                    </div>
                    <div class="text-white text-sm">
                        <p class="text-blue-200">{{ now()->format('l, d F Y') }}</p>
                    </div>
                </div>
            </header>

            <!-- Scrollable Content Area -->
            <div class="flex-1 overflow-y-auto">
                <div class="p-8">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>

    <script>
        // Highlight active nav item
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.admin-sidebar a');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath || 
                    (currentPath.includes('/admin/skills') && link.href.includes('/admin/skills')) ||
                    (currentPath.includes('/admin/projects') && link.href.includes('/admin/projects')) ||
                    (currentPath.includes('/admin/profile') && link.href.includes('/admin/profile'))) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
