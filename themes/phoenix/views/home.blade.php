<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | {{ config('app.name', 'X-Host') }}</title>
    
    <!-- CDN Links -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSRF Token Meta Tag -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --primary-dark: #4338ca;
            --secondary: #10b981;
            --secondary-dark: #059669;
            --error: #ef4444;
            --warning: #f59e0b;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-light: #f8fafc;
            --text-muted: #cbd5e1;
            --background-gradient: linear-gradient(135deg, 
                rgba(15, 23, 42, 0.95) 0%, 
                rgba(30, 41, 59, 0.92) 50%, 
                rgba(15, 23, 42, 0.95) 100%);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            width: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: 
                radial-gradient(circle at 20% 30%, rgba(79, 70, 229, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(16, 185, 129, 0.08) 0%, transparent 50%),
                url('https://f.top4top.io/p_364615hr30.jpg') no-repeat center center fixed;
            background-size: cover;
            color: var(--text-light);
            position: relative;
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--background-gradient);
            z-index: 1;
        }

        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 2;
            opacity: 0.7;
        }

        /* Header Styles - Consistent with reference designs */
        .header-container {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            z-index: 45;
            background: rgba(15, 23, 42, 0.98);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            backdrop-filter: blur(10px);
        }

        .header-link {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            color: #cbd5e1;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 0.875rem;
        }

        .header-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .credits-display {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* Glass Card Design - Consistent with reference */
        .glass-card {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(40px) saturate(200%);
            -webkit-backdrop-filter: blur(40px) saturate(200%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 30px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                0 25px 60px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.03);
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.2), 
                transparent);
        }

        .glass-card:hover {
            border-color: rgba(255, 255, 255, 0.12);
            transform: translateY(-5px);
            box-shadow: 
                0 35px 80px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.05);
        }

        /* Loading Bar Animation */
        .loading-bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent, 
                var(--primary), 
                var(--secondary), 
                transparent);
            background-size: 200% 100%;
            animation: loadingShimmer 2s linear infinite;
        }

        @keyframes loadingShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Stat Card Design */
        .stat-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.12);
        }

        .gradient-border {
            position: relative;
            z-index: 1;
        }

        .gradient-border::before {
            content: '';
            position: absolute;
            inset: -1px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 20px;
            z-index: -1;
            opacity: 0.2;
        }

        /* Button Design - Consistent with reference */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 14px;
            font-weight: 600;
            letter-spacing: 0.3px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            user-select: none;
            color: white;
            font-size: 15px;
            padding: 12px 24px;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.3);
        }

        .btn-primary:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Animations */
        .fade-in {
            animation: slideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Status Indicator */
        .status-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }

        .status-online {
            background: #10b981;
            box-shadow: 0 0 10px #10b981;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { 
                opacity: 1; 
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            70% { 
                box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
            }
            100% { 
                opacity: 1; 
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        /* Sidebar Design */
        .desktop-sidebar {
            position: fixed;
            left: 0;
            top: 60px;
            height: calc(100vh - 60px);
            width: 250px;
            z-index: 40;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
            overflow-y: auto;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .mobile-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            z-index: 49;
            background: rgba(15, 23, 42, 0.98);
            backdrop-filter: blur(25px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 20px 0 40px rgba(0, 0, 0, 0.4);
            overflow-y: auto;
            transform: translateX(-100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .mobile-sidebar.open {
            transform: translateX(0);
        }

        /* Main Content Area */
        .main-content {
            position: relative;
            margin-left: 250px;
            margin-top: 60px;
            min-height: calc(100vh - 60px);
            padding: 1.5rem;
            z-index: 3;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Mobile Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 48;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }

        /* Mobile Close Button */
        .mobile-close-btn {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 51;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .mobile-close-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        /* Hamburger Menu Button */
        .header-hamburger {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .header-hamburger:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        /* Sidebar Navigation */
        .sidebar-nav {
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: #cbd5e1;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
        }

        .sidebar-link i {
            width: 20px;
            text-align: center;
        }

        /* Submenu Design */
        .submenu-container {
            margin-left: 24px;
            border-left: 1px solid rgba(255, 255, 255, 0.1);
            padding-left: 8px;
        }

        .submenu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-radius: 8px;
            color: #94a3b8;
            transition: all 0.2s ease;
            text-decoration: none;
            font-size: 0.875rem;
        }

        .submenu-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #e2e8f0;
        }

        /* Profile Menu */
        .profile-menu-glass {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(20px) saturate(200%);
            -webkit-backdrop-filter: blur(20px) saturate(200%);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
            border-radius: 16px;
        }

        .profile-menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: #cbd5e1;
            transition: all 0.2s ease;
            text-decoration: none;
            border-radius: 10px;
            margin: 2px 4px;
        }

        .profile-menu-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            transform: translateX(2px);
        }

        .profile-menu-divider {
            height: 1px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(255, 255, 255, 0.1) 20%, 
                rgba(255, 255, 255, 0.1) 80%, 
                transparent 100%
            );
            margin: 8px 12px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 14px;
        }

        /* Logo Design */
        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-image {
            width: 32px;
            height: 32px;
            object-fit: contain;
            border-radius: 8px;
        }

        .logo-image-sidebar {
            width: 36px;
            height: 36px;
            object-fit: contain;
            border-radius: 10px;
        }

        /* Scrollbar Customization */
        .scrollbar-custom {
            scrollbar-width: thin;
            scrollbar-color: #4f46e5 rgba(255, 255, 255, 0.05);
        }

        .scrollbar-custom::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .scrollbar-custom::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
        }

        .scrollbar-custom::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 8px;
        }

        .scrollbar-custom::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #4338ca, #6d28d9);
        }

        /* Reduced Motion Support */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            
            .fade-in,
            .glass-card,
            .stat-card,
            .btn-primary,
            .sidebar-link,
            .profile-menu-item {
                animation: none !important;
                transition: none !important;
            }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .desktop-sidebar {
                transform: translateX(-100%);
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }

        @media (min-width: 1025px) {
            .mobile-sidebar,
            .mobile-close-btn {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .header-container {
                height: 3.5rem;
                padding: 0 1rem;
            }
            
            .main-content {
                margin-top: 3.5rem;
                padding: 0.75rem;
            }
            
            .mobile-sidebar {
                width: 85%;
                max-width: 300px;
            }
            
            .glass-card {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 0.5rem;
            }
            
            .stat-card {
                padding: 15px;
            }
            
            .credits-display {
                font-size: 0.75rem;
                padding: 4px 8px;
            }
        }

        /* Table Styles */
        .table-header {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
        }

        .activity-row:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        /* Badge Styles */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* x-cloak Fix */
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<body x-data="{ 
    isSideMenuOpen: false,
    notification: null,
    notificationType: 'info',
    userMenuOpen: false
}" 
x-cloak
@keydown.escape.window="isSideMenuOpen = false"
class="dark:bg-gray-900">
    
    <!-- Particles Background -->
    <div id="particles-js"></div>
    
    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" 
         :class="{ 'active': isSideMenuOpen }" 
         @click="isSideMenuOpen = false"
         x-show="isSideMenuOpen"
         x-transition:enter="transition-opacity duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
    </div>

    <!-- Mobile Close Button -->
    <button 
        x-show="isSideMenuOpen" 
        @click="isSideMenuOpen = false" 
        class="mobile-close-btn"
        aria-label="Close menu"
        x-transition:enter="transition-opacity duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <i class="fas fa-times text-xl"></i>
    </button>

    <!-- Header -->
    <div class="header-container">
        <div class="flex items-center justify-between w-full">
            <!-- Left Section: Menu Button, Logo, and Useful Links -->
            <div class="flex items-center gap-4">
                <!-- Mobile Menu Button -->
                <button 
                    @click="isSideMenuOpen = true" 
                    class="header-hamburger lg:hidden"
                    aria-label="Open menu"
                >
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3">
                    <div class="logo-container">
                        <img src="https://i.top4top.io/p_3643uxdu90.png" alt="X-Host Logo" class="logo-image">
                        <span class="text-xl font-bold text-white">
                            X-Host
                        </span>
                    </div>
                </a>

                <!-- Useful Links for Medium and Large Screens -->
                @if(isset($useful_links) && $useful_links->isNotEmpty())
                <div class="hidden md:flex items-center gap-4 ml-4">
                    @foreach($useful_links as $link)
                    <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="header-link">
                        <i class="{{ $link->icon }}"></i>
                        <span>{{ $link->title }}</span>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Right Section: Credits and User Menu -->
            <div class="flex items-center gap-4">
                <!-- Credits Display -->
                <div class="credits-display">
                    <i class="fas fa-wallet text-green-400"></i>
                    <span class="font-semibold text-white">
                        {{ Currency::formatForDisplay(Auth::user()->credits) }}
                    </span>
                </div>

                <!-- User Profile Menu -->
                <div class="relative" @click.away="userMenuOpen = false">
                    <button 
                        @click="userMenuOpen = !userMenuOpen" 
                        class="header-hamburger"
                        aria-label="User menu"
                    >
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </button>

                    <!-- Enhanced User Menu -->
                    <div 
                        x-cloak
                        x-show="userMenuOpen" 
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute right-0 mt-2 w-64 profile-menu-glass py-3 z-50"
                        style="min-width: 240px;"
                    >
                        <!-- User Info -->
                        <div class="px-4 py-3 border-b border-gray-700/50">
                            <div class="flex items-center gap-3">
                                <div class="user-avatar">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-white text-sm truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- User Links -->
                        <div class="py-2">
                            <a href="{{ route('profile.index') }}" class="profile-menu-item" @click="userMenuOpen = false">
                                <i class="fas fa-user text-blue-400"></i>
                                <span>Profile</span>
                            </a>
                            <a href="{{ route('preferences.index') }}" class="profile-menu-item" @click="userMenuOpen = false">
                                <i class="fas fa-sliders-h text-purple-400"></i>
                                <span>Preferences</span>
                            </a>
                            <a href="{{ route('notifications.index') }}" class="profile-menu-item" @click="userMenuOpen = false">
                                <i class="fas fa-bell text-yellow-400"></i>
                                <span>Notifications</span>
                            </a>
                            
                            <!-- Redeem Code Button - Functionality Preserved -->
                            <button onclick="handleRedeemModal()" class="profile-menu-item w-full text-left" @click="userMenuOpen = false">
                                <i class="fas fa-gift text-green-400"></i>
                                <span>Redeem Code</span>
                            </button>
                        </div>
                        
                        <!-- Admin Log Back In -->
                        @if(Auth::user()->hasRole('Admin') && session('previousUser'))
                        <div class="profile-menu-divider"></div>
                        <a href="{{ route('users.logbackin') }}" class="profile-menu-item" @click="userMenuOpen = false">
                            <i class="fas fa-sign-in-alt text-orange-400"></i>
                            <span>Log back in</span>
                        </a>
                        @endif
                        
                        <!-- Logout -->
                        <div class="profile-menu-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" class="px-2">
                            @csrf
                            <button type="submit" class="profile-menu-item w-full text-left">
                                <i class="fas fa-sign-out-alt text-red-400"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop Sidebar -->
    <div class="desktop-sidebar scrollbar-custom">
        <div class="sidebar-nav">
            <a href="{{ route('home') }}" class="sidebar-link active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('servers.index') }}" class="sidebar-link">
                <i class="fas fa-server"></i>
                <span>Servers</span>
            </a>
            <a href="{{ route('store.index') }}" class="sidebar-link">
                <i class="fas fa-shopping-cart"></i>
                <span>Store</span>
            </a>
            <a href="{{ route('ticket.index') }}" class="sidebar-link">
                <i class="fas fa-ticket-alt"></i>
                <span>Support Ticket</span>
            </a>
            
            <!-- Administration Section for Admins -->
            @if(Auth::user()->hasRole('Admin'))
            <div class="mt-6 pt-4 border-t border-gray-800">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 mb-2">Administration</h3>
                <a href="{{ route('admin.overview.index') }}" class="sidebar-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Overview</span>
                </a>
                <a href="{{ route('admin.ticket.index') }}" class="sidebar-link">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Ticket List</span>
                </a>
                <a href="{{ route('admin.ticket.blacklist') }}" class="sidebar-link">
                    <i class="fas fa-ban"></i>
                    <span>Ticket Blacklist</span>
                </a>
                
                <!-- Management Dropdown -->
                <div class="mt-2" x-data="{ adminManagementOpen: false }">
                    <button @click="adminManagementOpen = !adminManagementOpen" class="sidebar-link w-full text-left">
                        <i class="fas fa-cogs"></i>
                        <span class="flex-1">Management</span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': adminManagementOpen }"></i>
                    </button>
                    <div x-show="adminManagementOpen" x-collapse class="submenu-container mt-1">
                        <a href="{{ route('admin.users.index') }}" class="submenu-link">Users</a>
                        <a href="{{ route('admin.servers.index') }}" class="submenu-link">Servers</a>
                        <a href="{{ route('admin.products.index') }}" class="submenu-link">Products</a>
                        <a href="{{ route('admin.store.index') }}" class="submenu-link">Store</a>
                        <a href="{{ route('admin.vouchers.index') }}" class="submenu-link">Vouchers</a>
                        <a href="{{ route('admin.partners.index') }}" class="submenu-link">Partners</a>
                        <a href="{{ route('admin.coupons.index') }}" class="submenu-link">Coupons</a>
                        <a href="{{ route('admin.usefullinks.index') }}" class="submenu-link">Useful Links</a>
                    </div>
                </div>
                
                <!-- Logs Dropdown -->
                <div class="mt-2" x-data="{ adminLogsOpen: false }">
                    <button @click="adminLogsOpen = !adminLogsOpen" class="sidebar-link w-full text-left">
                        <i class="fas fa-history"></i>
                        <span class="flex-1">Logs</span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': adminLogsOpen }"></i>
                    </button>
                    <div x-show="adminLogsOpen" x-collapse class="submenu-container mt-1">
                        <a href="{{ route('admin.payments.index') }}" class="submenu-link">Payments</a>
                        <a href="{{ route('admin.activitylogs.index') }}" class="submenu-link">Activity Logs</a>
                    </div>
                </div>
                
                <a href="{{ route('admin.roles.index') }}" class="sidebar-link">
                    <i class="fas fa-user-shield"></i>
                    <span>Role Management</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-link">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <a href="{{ route('admin.api.index') }}" class="sidebar-link">
                    <i class="fas fa-code"></i>
                    <span>Application API</span>
                </a>
            </div>
            @endif
            
            <!-- Useful Links External -->
            @if(isset($useful_links) && $useful_links->isNotEmpty())
            <div class="mt-6 pt-4 border-t border-gray-800">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 mb-2">Useful Links</h3>
                @foreach($useful_links as $link)
                <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="sidebar-link">
                    <i class="{{ $link->icon }}"></i>
                    <span>{{ $link->title }}</span>
                    <i class="fas fa-external-link-alt ml-auto text-xs text-gray-500"></i>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    
    <!-- Mobile Sidebar -->
    <div class="mobile-sidebar scrollbar-custom" 
         :class="{ 'open': isSideMenuOpen }"
         x-show="isSideMenuOpen"
         x-transition:enter="transition-transform duration-300"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition-transform duration-300"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full">
        <div class="sidebar-header p-6 border-b border-gray-800">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg flex items-center justify-center bg-gradient-to-br from-blue-500 to-purple-600">
                    <img src="https://i.top4top.io/p_3643uxdu90.png" alt="X-Host Logo" class="logo-image-sidebar">
                </div>
                <span class="text-xl font-bold text-white">X-Host</span>
            </div>
        </div>
        <div class="sidebar-nav">
            <a href="{{ route('home') }}" class="sidebar-link active" @click="isSideMenuOpen = false">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('servers.index') }}" class="sidebar-link" @click="isSideMenuOpen = false">
                <i class="fas fa-server"></i>
                <span>Servers</span>
            </a>
            <a href="{{ route('store.index') }}" class="sidebar-link" @click="isSideMenuOpen = false">
                <i class="fas fa-shopping-cart"></i>
                <span>Store</span>
            </a>
            <a href="{{ route('ticket.index') }}" class="sidebar-link" @click="isSideMenuOpen = false">
                <i class="fas fa-ticket-alt"></i>
                <span>Support Ticket</span>
            </a>
            
            <!-- Administration Section for Admins -->
            @if(Auth::user()->hasRole('Admin'))
            <div class="mt-6 pt-4 border-t border-gray-800">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 mb-2">Administration</h3>
                <a href="{{ route('admin.overview.index') }}" class="sidebar-link" @click="isSideMenuOpen = false">
                    <i class="fas fa-chart-line"></i>
                    <span>Overview</span>
                </a>
                <a href="{{ route('admin.ticket.index') }}" class="sidebar-link" @click="isSideMenuOpen = false">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Ticket List</span>
                </a>
                <a href="{{ route('admin.ticket.blacklist') }}" class="sidebar-link" @click="isSideMenuOpen = false">
                    <i class="fas fa-ban"></i>
                    <span>Ticket Blacklist</span>
                </a>
                
                <!-- Management Dropdown -->
                <div class="mt-2" x-data="{ adminManagementOpen: false }">
                    <button @click="adminManagementOpen = !adminManagementOpen" class="sidebar-link w-full text-left">
                        <i class="fas fa-cogs"></i>
                        <span class="flex-1">Management</span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': adminManagementOpen }"></i>
                    </button>
                    <div x-show="adminManagementOpen" x-collapse class="submenu-container mt-1">
                        <a href="{{ route('admin.users.index') }}" class="submenu-link" @click="isSideMenuOpen = false">Users</a>
                        <a href="{{ route('admin.servers.index') }}" class="submenu-link" @click="isSideMenuOpen = false">Servers</a>
                        <a href="{{ route('admin.products.index') }}" class="submenu-link" @click="isSideMenuOpen = false">Products</a>
                        <a href="{{ route('admin.store.index') }}" class="submenu-link" @click="isSideMenuOpen = false">Store</a>
                        <a href="{{ route('admin.vouchers.index') }}" class="submenu-link" @click="isSideMenuOpen = false">Vouchers</a>
                        <a href="{{ route('admin.partners.index') }}" class="submenu-link" @click="isSideMenuOpen = false">Partners</a>
                        <a href="{{ route('admin.coupons.index') }}" class="submenu-link" @click="isSideMenuOpen = false">Coupons</a>
                        <a href="{{ route('admin.usefullinks.index') }}" class="submenu-link" @click="isSideMenuOpen = false">Useful Links</a>
                    </div>
                </div>
                
                <!-- Logs Dropdown -->
                <div class="mt-2" x-data="{ adminLogsOpen: false }">
                    <button @click="adminLogsOpen = !adminLogsOpen" class="sidebar-link w-full text-left">
                        <i class="fas fa-history"></i>
                        <span class="flex-1">Logs</span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': adminLogsOpen }"></i>
                    </button>
                    <div x-show="adminLogsOpen" x-collapse class="submenu-container mt-1">
                        <a href="{{ route('admin.payments.index') }}" class="submenu-link" @click="isSideMenuOpen = false">Payments</a>
                        <a href="{{ route('admin.activitylogs.index') }}" class="submenu-link" @click="isSideMenuOpen = false">Activity Logs</a>
                    </div>
                </div>
                
                <a href="{{ route('admin.roles.index') }}" class="sidebar-link" @click="isSideMenuOpen = false">
                    <i class="fas fa-user-shield"></i>
                    <span>Role Management</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-link" @click="isSideMenuOpen = false">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <a href="{{ route('admin.api.index') }}" class="sidebar-link" @click="isSideMenuOpen = false">
                    <i class="fas fa-code"></i>
                    <span>Application API</span>
                </a>
            </div>
            @endif
            
            <!-- Useful Links External -->
            @if(isset($useful_links) && $useful_links->isNotEmpty())
            <div class="mt-6 pt-4 border-t border-gray-800">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 mb-2">Useful Links</h3>
                @foreach($useful_links as $link)
                <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="sidebar-link" @click="isSideMenuOpen = false">
                    <i class="{{ $link->icon }}"></i>
                    <span>{{ $link->title }}</span>
                    <i class="fas fa-external-link-alt ml-auto text-xs text-gray-500"></i>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="max-w-7xl mx-auto">
            <!-- Welcome Section -->
            <div class="mb-8 fade-in">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div class="text-center lg:text-left">
                        <div class="inline-flex items-center gap-4 glass-card px-4 py-3 sm:px-6 sm:py-4">
                            <div class="bg-gradient-to-br from-blue-500 to-purple-600 p-2 sm:p-3 rounded-xl shadow-md">
                                <i class="fas fa-shield-alt text-white text-lg sm:text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                                    Dashboard
                                </h1>
                                <p class="text-gray-300 mt-1 text-xs sm:text-sm lg:text-base">
                                    Welcome back, <span class="font-semibold text-white">{{ Auth::user()->name }}</span>! 
                                    Your control center is ready.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Status Panel -->
                    <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-end">
                        <div class="glass-card px-3 py-2 sm:px-4 sm:py-3">
                            <div class="flex items-center gap-2">
                                <div class="status-indicator status-online"></div>
                                <span class="text-xs sm:text-sm font-medium text-gray-300">Status:</span>
                                <span class="text-green-400 font-semibold text-xs sm:text-sm">All Systems Operational</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Alerts -->
            @if (!file_exists(base_path() . '/install.lock') && Auth::User()->hasRole('Admin'))
            <div class="mb-6 fade-in">
                <div class="glass-card border border-red-500/30">
                    <div class="flex items-start gap-3 p-4">
                        <div class="text-red-400 text-xl flex-shrink-0">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-red-400 text-sm sm:text-base">The installer is not locked!</h3>
                            <p class="text-gray-300 text-xs sm:text-sm mt-1">
                                Please create a file called "install.lock" in your dashboard Root directory. Otherwise no settings will be loaded!
                            </p>
                            <a href="/install?step=7" class="text-blue-400 hover:text-blue-300 text-xs sm:text-sm font-medium mt-2 inline-block">
                                or click here
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if ($general_settings->alert_enabled && !empty($general_settings->alert_message))
            <div class="mb-6 fade-in">
                <div class="glass-card border border-{{ $general_settings->alert_type }}-500/30">
                    <div class="flex items-start gap-3 p-4">
                        <div class="text-{{ $general_settings->alert_type }}-400 text-xl flex-shrink-0">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="flex-1">
                            <div class="noreset font-medium text-gray-300 text-sm sm:text-base">
                                {!! $general_settings->alert_message !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Stats Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8 fade-in">
                <!-- Servers Card -->
                <div class="stat-card gradient-border">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 sm:gap-4">
                            <div class="rounded-xl bg-gradient-to-br from-orange-500/20 to-orange-600/10 p-2 sm:p-3 text-orange-400">
                                <i class="fas fa-server text-lg sm:text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-400">
                                    Servers
                                </p>
                                <p class="text-lg sm:text-xl font-bold text-white">
                                    {{ Auth::user()->servers()->count() }}
                                </p>
                            </div>
                        </div>
                        <div class="w-6 h-1 sm:w-8 sm:h-1 rounded-full bg-gradient-to-r from-orange-500 to-red-500"></div>
                    </div>
                    <div class="mt-3 flex items-center text-xs text-gray-400">
                        <i class="fas fa-server mr-2"></i>
                        Manage your servers
                    </div>
                </div>

                <!-- Credits Card -->
                <div class="stat-card gradient-border">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 sm:gap-4">
                            <div class="rounded-xl bg-gradient-to-br from-green-500/20 to-green-600/10 p-2 sm:p-3 text-green-400">
                                <i class="fas fa-wallet text-lg sm:text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-400">
                                    {{ $general_settings->credits_display_name }}
                                </p>
                                <p class="text-lg sm:text-xl font-bold text-white">
                                    {{ Currency::formatForDisplay(Auth::user()->credits) }}
                                </p>
                            </div>
                        </div>
                        <div class="w-6 h-1 sm:w-8 sm:h-1 rounded-full bg-gradient-to-r from-green-500 to-emerald-500"></div>
                    </div>
                    <div class="mt-3 flex items-center text-xs text-gray-400">
                        <i class="fas fa-wallet mr-2"></i>
                        Available balance
                    </div>
                </div>

                @if ($credits > 10 && $usage > 0)
                <!-- Time Left Card -->
                <div class="stat-card gradient-border">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 sm:gap-4">
                            <div class="rounded-xl bg-gradient-to-br from-purple-500/20 to-purple-600/10 p-2 sm:p-3 text-purple-400">
                                <i class="fas fa-clock text-lg sm:text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-400">
                                    {{ $timeLeft['message'] }}
                                </p>
                                <p class="text-lg sm:text-xl font-bold text-white">
                                    {{ $timeLeft['value'] }}<sup class="text-xs">{{ $timeLeft['unit'] }}</sup>
                                </p>
                            </div>
                        </div>
                        <div class="w-6 h-1 sm:w-8 sm:h-1 rounded-full bg-gradient-to-r from-purple-500 to-pink-500"></div>
                    </div>
                    <div class="mt-3 flex items-center text-xs text-gray-400">
                        <i class="fas fa-clock mr-2"></i>
                        Estimated time remaining
                    </div>
                </div>
                @endif

                <!-- Performance Card -->
                <div class="stat-card gradient-border">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 sm:gap-4">
                            <div class="rounded-xl bg-gradient-to-br from-blue-500/20 to-blue-600/10 p-2 sm:p-3 text-blue-400">
                                <i class="fas fa-chart-line text-lg sm:text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-400">
                                    Performance
                                </p>
                                <p class="text-lg sm:text-xl font-bold text-white">
                                    99.9%
                                </p>
                            </div>
                        </div>
                        <div class="w-6 h-1 sm:w-8 sm:h-1 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500"></div>
                    </div>
                    <div class="mt-3 flex items-center text-xs text-gray-400">
                        <i class="fas fa-chart-line mr-2"></i>
                        System uptime
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-4 gap-6 mb-8">
                <!-- Left Sidebar -->
                <div class="xl:col-span-1 space-y-6">
                    <!-- Quick Stats -->
                    <div class="glass-card">
                        <h3 class="text-sm sm:text-base font-bold text-white mb-4 flex items-center gap-2">
                            <i class="fas fa-chart-bar text-cyan-400"></i>
                            Quick Stats
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-2 sm:p-3 rounded-lg bg-gray-900/50">
                                <span class="text-xs sm:text-sm text-gray-400">Server Uptime</span>
                                <span class="text-xs sm:text-sm font-semibold text-green-400">99.9%</span>
                            </div>
                            <div class="flex items-center justify-between p-2 sm:p-3 rounded-lg bg-gray-900/50">
                                <span class="text-xs sm:text-sm text-gray-400">Active Services</span>
                                <span class="text-xs sm:text-sm font-semibold text-blue-400">{{ Auth::user()->servers()->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between p-2 sm:p-3 rounded-lg bg-gray-900/50">
                                <span class="text-xs sm:text-sm text-gray-400">Support Tickets</span>
                                <span class="text-xs sm:text-sm font-semibold text-orange-400">0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Useful Links Section -->
                    @if ($website_settings->useful_links_enabled)
                    <div class="glass-card">
                        <h3 class="text-sm sm:text-base font-bold text-white mb-4 flex items-center gap-2">
                            <i class="fas fa-link text-purple-400"></i>
                            Useful Links
                        </h3>
                        <div class="space-y-2">
                            @forelse ($useful_links_dashboard as $useful_link)
                                <a href="{{ $useful_link->link }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 p-2 sm:p-3 rounded-lg bg-gray-900/50 hover:bg-gray-800/50 transition-all duration-200 border border-gray-800 focus:outline-none focus:ring-2 focus:ring-purple-500/50">
                                    <div class="rounded-md bg-purple-500/20 p-2 text-purple-400 flex-shrink-0">
                                        <x-icon icon="{{ $useful_link->icon }}" height="16" width="16"></x-icon>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-200 text-xs sm:text-sm hover:text-purple-400 transition-colors truncate">
                                            {{ $useful_link->title }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1 line-clamp-2">
                                            {!! $useful_link->description !!}
                                        </p>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center text-gray-400 py-4">
                                    <i class="fas fa-link text-2xl opacity-50 mb-2 block"></i>
                                    <span class="text-xs">No useful links available</span>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Main Content Area -->
                <div class="xl:col-span-2 space-y-6">
                    <!-- MOTD Section -->
                    @if ($website_settings->motd_enabled)
                    <div class="glass-card">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="bg-gradient-to-br from-blue-500 to-purple-600 p-2 rounded-lg flex-shrink-0">
                                <i class="fas fa-bullhorn text-white"></i>
                            </div>
                            <h3 class="text-base sm:text-lg font-bold text-white truncate">{{ config('app.name', 'ControlPanel') }} - MOTD</h3>
                        </div>
                        <div class="unreset text-gray-300 text-xs sm:text-sm mt-2">
                            {!! $website_settings->motd_message !!}
                        </div>
                    </div>
                    @endif

                    <!-- Activity Logs -->
                    <div class="glass-card overflow-hidden">
                        <div class="p-4 sm:p-5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-5 gap-3">
                                <h3 class="text-base sm:text-lg font-bold text-white flex items-center gap-2">
                                    <i class="fas fa-history text-green-400"></i>
                                    Activity Logs
                                </h3>
                                <div class="flex items-center gap-1 text-xs text-gray-400">
                                    <i class="fas fa-clock"></i>
                                    Last 8 activities
                                </div>
                            </div>
                            
                            <div class="w-full overflow-x-auto rounded-lg scrollbar-custom">
                                <table class="w-full text-xs sm:text-sm">
                                    <thead>
                                        <tr class="table-header text-left font-semibold uppercase text-gray-400">
                                            <th class="px-3 py-2 sm:px-4 sm:py-3 rounded-tl-lg">Log</th>
                                            <th class="px-3 py-2 sm:px-4 sm:py-3">Action</th>
                                            <th class="px-3 py-2 sm:px-4 sm:py-3 rounded-tr-lg">Time</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-800/50">
                                        @forelse (Auth::user()->actions()->take(8)->orderBy('created_at', 'desc')->get() as $log)
                                            @php
                                                $properties = json_decode($log->properties, true);
                                            @endphp
                                            <tr class="activity-row text-gray-300">
                                                <td class="px-3 py-2 sm:px-4 sm:py-3" x-data="{ description_open: false }">
                                                    <div class="font-semibold">
                                                        <div class="flex items-center gap-2 sm:gap-3">
                                                            <p class="flex-1 text-xs sm:text-sm truncate">
                                                                {{ explode('\\', $log->subject_type)[2] }}
                                                                {{ ucfirst($log->description) }}
                                                            </p>
                                                            @if (array_key_exists('attributes', $properties) && count($properties['attributes']) > 0)
                                                                <button class="rounded-md bg-gray-800 p-1 hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-600" 
                                                                        @click="description_open = !description_open"
                                                                        :aria-expanded="description_open">
                                                                    <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': description_open }"></i>
                                                                </button>
                                                            @endif
                                                        </div>

                                                        <div class="text-gray-400 text-xs mt-2" x-cloak x-show="description_open" x-collapse>
                                                            @if ($log->description === 'created' && isset($properties['attributes']))
                                                                <ul class="mt-1 space-y-1 border-l-2 border-green-500 pl-3">
                                                                    @foreach ($properties['attributes'] as $attribute => $value)
                                                                        @if (!is_null($value))
                                                                            <li class="flex items-center gap-2">
                                                                                <span class="font-semibold text-gray-500 text-xs">{{ ucfirst($attribute) }}:</span>
                                                                                <span class="text-xs truncate">{{ $attribute === 'created_at' || $attribute === 'updated_at' ? \Carbon\Carbon::parse($value)->toDayDateTimeString() : $value }}</span>
                                                                            </li>
                                                                        @endif
                                                                    @endforeach
                                                                </ul>
                                                            @endif

                                                            @if ($log->description === 'updated' && isset($properties['attributes'], $properties['old']))
                                                                <ul class="mt-1 space-y-1 border-l-2 border-yellow-500 pl-3">
                                                                    @foreach ($properties['attributes'] as $attribute => $newValue)
                                                                        @if (array_key_exists($attribute, $properties['old']) && !is_null($newValue))
                                                                            <li class="flex items-center gap-2">
                                                                                <span class="font-semibold text-gray-500 text-xs">{{ ucfirst($attribute) }}:</span>
                                                                                <span class="flex items-center gap-1 text-xs">
                                                                                    <span class="truncate">{{ $attribute === 'created_at' || $attribute === 'updated_at' ? \Carbon\Carbon::parse($properties['old'][$attribute])->toDayDateTimeString() : ($properties['old'][$attribute] ?: 'Null') }}</span>
                                                                                    <i class="fas fa-arrow-right text-xs text-gray-500 flex-shrink-0"></i>
                                                                                    <span class="truncate">{{ $attribute === 'created_at' || $attribute === 'updated_at' ? \Carbon\Carbon::parse($newValue)->toDayDateTimeString() : $newValue }}</span>
                                                                                </span>
                                                                            </li>
                                                                        @endif
                                                                    @endforeach
                                                                </ul>
                                                            @endif

                                                            @if ($log->description === 'deleted' && isset($properties['old']))
                                                                <ul class="mt-1 space-y-1 border-l-2 border-red-500 pl-3">
                                                                    @foreach ($properties['old'] as $attribute => $value)
                                                                        @if (!is_null($value))
                                                                            <li class="flex items-center gap-2">
                                                                                <span class="font-semibold text-gray-500 text-xs">{{ ucfirst($attribute) }}:</span>
                                                                                <span class="text-xs truncate">{{ $attribute === 'created_at' || $attribute === 'updated_at' ? \Carbon\Carbon::parse($value)->toDayDateTimeString() : $value }}</span>
                                                                            </li>
                                                                        @endif
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="px-3 py-2 sm:px-4 sm:py-3">
                                                    @if (str_starts_with($log->description, 'created'))
                                                        <span class="badge bg-green-500/20 text-green-400 border-green-500/30">
                                                            Created
                                                        </span>
                                                    @elseif(str_starts_with($log->description, 'redeemed'))
                                                        <span class="badge bg-blue-500/20 text-blue-400 border-blue-500/30">
                                                            Redeemed
                                                        </span>
                                                    @elseif(str_starts_with($log->description, 'deleted'))
                                                        <span class="badge bg-red-500/20 text-red-400 border-red-500/30">
                                                            Deleted
                                                        </span>
                                                    @elseif(str_starts_with($log->description, 'gained'))
                                                        <span class="badge bg-lime-500/20 text-lime-400 border-lime-500/30">
                                                            Gained
                                                        </span>
                                                    @elseif(str_starts_with($log->description, 'updated'))
                                                        <span class="badge bg-yellow-500/20 text-yellow-400 border-yellow-500/30">
                                                            Updated
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-3 py-2 sm:px-4 sm:py-3 whitespace-nowrap">
                                                    <div class="flex items-center gap-2 text-gray-400 text-xs">
                                                        <i class="fas fa-clock"></i>
                                                        <span class="truncate">{{ $log->created_at->diffForHumans() }}</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr class="text-gray-400">
                                                <td class="px-4 py-8 text-center" colspan="3">
                                                    <div class="flex flex-col items-center justify-center">
                                                        <i class="fas fa-history text-2xl opacity-50 mb-2"></i>
                                                        <span class="text-xs sm:text-sm">No activity logs available</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="xl:col-span-1 space-y-6">
                    <!-- Partner Program -->
                    @if ($referral_settings->enabled)
                    <div class="glass-card">
                        <h3 class="text-sm sm:text-base font-bold text-white mb-4 flex items-center gap-2">
                            <i class="fas fa-user-friends text-orange-400"></i>
                            Partner Program
                        </h3>
                        
                        @if (Auth::user()->can('user.referral'))
                            <div class="space-y-4">
                                <!-- Referral Code -->
                                <div class="rounded-lg bg-orange-500/10 p-3 sm:p-4 border border-orange-500/20">
                                    <label class="block text-xs font-medium text-gray-400 mb-2">Referral Code</label>
                                    <div class="flex items-center gap-2">
                                        <code class="flex-1 rounded-md bg-gray-900/50 px-2 py-1 sm:px-3 sm:py-2 font-mono text-xs sm:text-sm text-gray-300 border border-gray-800 truncate">
                                            {{ Auth::user()->referral_code }}
                                        </code>
                                        <button onclick="copyReferralCode()" class="rounded-md bg-orange-500 p-1.5 sm:p-2 text-white hover:bg-orange-600 transition-colors focus:outline-none focus:ring-2 focus:ring-orange-500/50" title="Copy referral URL">
                                            <i class="fas fa-copy text-xs sm:text-sm"></i>
                                        </button>
                                    </div>
                                    <p class="mt-2 text-xs text-gray-400 text-center">Click to copy referral URL</p>
                                </div>

                                <!-- Referral Stats -->
                                <div class="grid grid-cols-2 gap-2 sm:gap-3">
                                    <div class="rounded-lg bg-gray-900/50 p-2 sm:p-3 text-center border border-gray-800">
                                        <div class="text-base sm:text-lg font-bold text-white">{{ $numberOfReferrals }}</div>
                                        <div class="text-xs text-gray-400 mt-1">Referred Users</div>
                                    </div>
                                    <div class="rounded-lg bg-gray-900/50 p-2 sm:p-3 text-center border border-gray-800">
                                        <div class="text-base sm:text-lg font-bold text-white">
                                            {{ Currency::formatForDisplay($numberOfReferrals * $referral_settings->reward) }}
                                        </div>
                                        <div class="text-xs text-gray-400 mt-1">Total Rewards</div>
                                    </div>
                                </div>

                                <!-- Partner Benefits -->
                                @if ($partnerDiscount)
                                    <div class="space-y-2">
                                        <div class="flex justify-between items-center p-2 rounded-md bg-gray-900/50">
                                            <span class="text-xs sm:text-sm text-gray-400">Your discount</span>
                                            <span class="text-xs sm:text-sm font-semibold text-green-400">{{ $partnerDiscount->partner_discount }}%</span>
                                        </div>
                                        <div class="flex justify-between items-center p-2 rounded-md bg-gray-900/50">
                                            <span class="text-xs sm:text-sm text-gray-400">Discount for your new users</span>
                                            <span class="text-xs sm:text-sm font-semibold text-blue-400">{{ $partnerDiscount->registered_user_discount }}%</span>
                                        </div>
                                        <div class="flex justify-between items-center p-2 rounded-md bg-gray-900/50">
                                            <span class="text-xs sm:text-sm text-gray-400">Reward per registered user</span>
                                            <span class="text-xs sm:text-sm font-semibold text-purple-400">
                                                {{ Currency::formatForDisplay($referral_settings->reward) }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between items-center p-2 rounded-md bg-gray-900/50">
                                            <span class="text-xs sm:text-sm text-gray-400">New user payment commision</span>
                                            <span class="text-xs sm:text-sm font-semibold text-orange-400">
                                                {{ $partnerDiscount->referral_system_commission == -1 ? $referral_settings->percentage : $partnerDiscount->referral_system_commission }}%
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <div class="space-y-2">
                                        @if (in_array($referral_settings->mode, ['sign-up', 'both']))
                                            <div class="flex justify-between items-center p-2 rounded-md bg-gray-900/50">
                                                <span class="text-xs sm:text-sm text-gray-400">Reward per registered user</span>
                                                <span class="text-xs sm:text-sm font-semibold text-purple-400">
                                                    {{ Currency::formatForDisplay($referral_settings->reward) }}
                                                </span>
                                            </div>
                                        @endif
                                        @if (in_array($referral_settings->mode, ['commission', 'both']))
                                            <div class="flex justify-between items-center p-2 rounded-md bg-gray-900/50">
                                                <span class="text-xs sm:text-sm text-gray-400">New user payment commision</span>
                                                <span class="text-xs sm:text-sm font-semibold text-orange-400">
                                                    {{ $referral_settings->percentage }}%
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="rounded-lg bg-yellow-500/10 p-3 sm:p-4 text-center border border-yellow-500/20">
                                <i class="fas fa-lock text-yellow-400 text-xl sm:text-2xl mb-2 block"></i>
                                <span class="text-xs sm:text-sm font-medium text-yellow-400">
                                    Make a purchase to reveal your referral-URL
                                </span>
                            </div>
                        @endif
                    </div>
                    @endif

                    <!-- System Status -->
                    <div class="glass-card">
                        <h3 class="text-sm sm:text-base font-bold text-white mb-4 flex items-center gap-2">
                            <i class="fas fa-cogs text-indigo-400"></i>
                            System Status
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-2">
                                <span class="text-xs sm:text-sm text-gray-400">Web Server</span>
                                <div class="flex items-center gap-2">
                                    <div class="status-indicator status-online"></div>
                                    <span class="text-xs sm:text-sm font-semibold text-green-400">Online</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-2">
                                <span class="text-xs sm:text-sm text-gray-400">Database</span>
                                <div class="flex items-center gap-2">
                                    <div class="status-indicator status-online"></div>
                                    <span class="text-xs sm:text-sm font-semibold text-green-400">Online</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-2">
                                <span class="text-xs sm:text-sm text-gray-400">API Services</span>
                                <div class="flex items-center gap-2">
                                    <div class="status-indicator status-online"></div>
                                    <span class="text-xs sm:text-sm font-semibold text-green-400">Online</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize particles on page load
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof particlesJS !== 'undefined') {
                particlesJS('particles-js', {
                    particles: {
                        number: {
                            value: 30,
                            density: {
                                enable: true,
                                value_area: 800
                            }
                        },
                        color: {
                            value: "#94a3b8"
                        },
                        shape: {
                            type: "circle",
                            stroke: {
                                width: 0,
                                color: "#000000"
                            }
                        },
                        opacity: {
                            value: 0.2,
                            random: true,
                            anim: {
                                enable: true,
                                speed: 0.5,
                                opacity_min: 0.1,
                                sync: false
                            }
                        },
                        size: {
                            value: 2,
                            random: true,
                            anim: {
                                enable: true,
                                speed: 1,
                                size_min: 1,
                                sync: false
                            }
                        },
                        line_linked: {
                            enable: true,
                            distance: 150,
                            color: "#94a3b8",
                            opacity: 0.05,
                            width: 1
                        },
                        move: {
                            enable: true,
                            speed: 0.6,
                            direction: "none",
                            random: true,
                            straight: false,
                            out_mode: "out",
                            bounce: false
                        }
                    },
                    interactivity: {
                        detect_on: "canvas",
                        events: {
                            onhover: {
                                enable: false
                            },
                            onclick: {
                                enable: false
                            }
                        }
                    },
                    retina_detect: true
                });
            }

            // Handle responsive sidebar layout
            function handleSidebarLayout() {
                const screenWidth = window.innerWidth;
                const mainContent = document.querySelector('.main-content');
                const desktopSidebar = document.querySelector('.desktop-sidebar');
                
                if (screenWidth <= 1024) {
                    if (mainContent) {
                        mainContent.style.marginLeft = '0';
                    }
                    if (desktopSidebar) {
                        desktopSidebar.style.transform = 'translateX(-100%)';
                    }
                } else {
                    if (mainContent) {
                        mainContent.style.marginLeft = '250px';
                    }
                    if (desktopSidebar) {
                        desktopSidebar.style.transform = 'translateX(0)';
                    }
                }
            }

            // Initial layout setup
            handleSidebarLayout();
            
            // Update layout on window resize
            window.addEventListener('resize', handleSidebarLayout);

            // Close mobile sidebar when clicking outside
            document.addEventListener('click', function(event) {
                const alpineData = Alpine.$data(document.body);
                const mobileSidebar = document.querySelector('.mobile-sidebar');
                const hamburgerButton = document.querySelector('.header-hamburger.lg\\:hidden');
                const mobileCloseButton = document.querySelector('.mobile-close-btn');
                
                if (alpineData.isSideMenuOpen && 
                    mobileSidebar && 
                    !mobileSidebar.contains(event.target) && 
                    hamburgerButton && 
                    !hamburgerButton.contains(event.target) &&
                    mobileCloseButton &&
                    !mobileCloseButton.contains(event.target)) {
                    alpineData.isSideMenuOpen = false;
                }
            });

            // Prevent submenu close when clicking on dropdown arrows
            document.querySelectorAll('.desktop-sidebar .sidebar-link button, .mobile-sidebar .sidebar-link button').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            });

            // Ensure menus are closed on page load
            const alpineData = Alpine.$data(document.body);
            alpineData.isSideMenuOpen = false;
            alpineData.userMenuOpen = false;

            // Performance optimization for cards
            const cards = document.querySelectorAll('.glass-card, .stat-card');
            cards.forEach(card => {
                card.style.willChange = 'transform';
            });

            // Header background on scroll
            let scrollTimeout;
            window.addEventListener('scroll', function() {
                const header = document.querySelector('.header-container');
                if (header) {
                    if (window.scrollY > 50) {
                        header.style.background = 'rgba(15, 23, 42, 0.98)';
                    } else {
                        header.style.background = 'rgba(15, 23, 42, 0.95)';
                    }
                    
                    clearTimeout(scrollTimeout);
                    scrollTimeout = setTimeout(() => {
                        header.style.transition = 'background 0.3s ease';
                    }, 100);
                }
            });
        });

        // Redeem Modal Functionality - Preserved from original
        window.handleRedeemModal = function() {
            Swal.fire({
                title: "Redeem Voucher Code",
                showCancelButton: true,
                confirmButtonText: "Redeem",
                cancelButtonText: "Cancel",
                reverseButtons: true,
                input: "text",
                inputPlaceholder: "SUMMER",
                inputLabel: "Code",
                inputAttributes: {
                    autocomplete: "off",
                    name: "voucher_code"
                },
                showLoaderOnConfirm: true,
                preConfirm: async (code) => {
                    if (!code) {
                        Swal.showValidationMessage("Please enter a voucher code");
                        return false;
                    }
                    
                    try {
                        const response = await fetch("{{ route('voucher.redeem') }}", {
                            method: "POST",
                            headers: {
                                "accept": "application/json",
                                "content-type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                code: code
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok) {
                            throw new Error(data.message || 'Unknown error occurred');
                        }
                        
                        return data;
                    } catch (error) {
                        Swal.showValidationMessage(`Request failed: ${error.message}`);
                        return false;
                    }
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    Swal.fire({
                        title: result.value.success || 'Voucher redeemed successfully!',
                        icon: 'success',
                        position: 'bottom-end',
                        showConfirmButton: false,
                        toast: true,
                        timer: 3000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    });
                    
                    if (result.value.new_balance !== undefined) {
                        const creditsDisplay = document.querySelector('.credits-display span');
                        if (creditsDisplay) {
                            creditsDisplay.textContent = result.value.new_balance;
                        }
                    }
                }
            });
        };

        // Copy Referral Code Functionality - Preserved from original
        window.copyReferralCode = function() {
            const referralCode = "{{ Auth::user()->referral_code }}";
            const referralUrl = "{{ url('/register?ref=' . Auth::user()->referral_code) }}";
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(referralUrl).then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Copied!',
                        text: 'Referral URL copied to clipboard',
                        position: 'bottom-end',
                        showConfirmButton: false,
                        toast: true,
                        timer: 2000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    });
                });
            } else {
                const textArea = document.createElement('textarea');
                textArea.value = referralUrl;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'Referral URL copied to clipboard',
                    position: 'bottom-end',
                    showConfirmButton: false,
                    toast: true,
                    timer: 2000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });
            }
        };
    </script>
</body>
</html>