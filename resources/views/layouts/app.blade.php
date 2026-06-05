<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
            background: #f3f4f6;
        }

        /* Dark Navy Blue Sidebar */
        .sidebar {
            width: 280px;
            background: #0a0f1c;
            color: #eef2ff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(56, 78, 110, 0.35);
            transition: transform 0.3s ease;
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            max-height: 100vh;
            color: #000000;
        }

        /* Professional Square Profile Image Container */
        .profile-container {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 24px 20px;
            border-bottom: 1px solid rgba(56, 78, 110, 0.35);
            margin-bottom: 8px;
        }

        /* Square Profile Image with slight radius */
        .sidebar-logo {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #3b82f6;
            display: block;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            flex-shrink: 0;
        }

        /* Profile Name Styling */
        .profile-name {
            font-family: 'Inter', 'Figtree', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            color: #eef2ff;
            letter-spacing: -0.01em;
            line-height: 1.3;
            margin: 0;
        }

        .profile-role {
            font-family: 'Inter', 'Figtree', sans-serif;
            font-size: 0.7rem;
            font-weight: 400;
            color: #9ca3cf;
            letter-spacing: 0.01em;
            margin-top: 2px;
        }

        .profile-text {
            flex: 1;
        }

        /* Sidebar Text Colors */
        .sidebar,
        .sidebar * {
            color: #eef2ff !important;
        }

        /* Sidebar navigation links styling */
        .sidebar .nav-link {
            color: #9ca3cf !important;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover {
            color: #ffffff !important;
            background: rgba(59, 130, 246, 0.1);
        }

        .sidebar .nav-link-active {
            color: #ffffff !important;
            background: rgba(59, 130, 246, 0.15);
        }

        /* Hamburger Menu Button - Hidden on Desktop */
        .hamburger-btn {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1001;
            background: rgba(10, 15, 28, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 10px;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .hamburger-btn span {
            display: block;
            width: 25px;
            height: 2px;
            background-color: #eef2ff;
            margin: 5px 0;
            transition: 0.3s;
            border-radius: 2px;
        }

        /* Mobile Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
        }

        @media (max-width: 768px) {
            .admin-layout {
                flex-direction: column;
            }

            /* Hide sidebar by default on mobile */
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100%;
                z-index: 999;
                transform: translateX(-100%);
                width: 280px;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            /* Show hamburger button on mobile */
            .hamburger-btn {
                display: block;
            }

            .sidebar-overlay.active {
                display: block;
            }

            .main-content {
                width: 100%;
                padding-top: 60px;
            }
            
            .profile-container {
                padding: 80px 20px 24px 20px;
            }
        }

        /* Desktop: always show sidebar */
        @media (min-width: 769px) {
            .sidebar {
                transform: translateX(0) !important;
            }
        }
    </style>
</head>

<body class="font-sans antialiased">

    <button class="hamburger-btn" id="hamburgerBtn">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-layout">

        <aside class="sidebar" id="sidebar">
            <div class="profile-container">
                <img 
                    src="{{ asset('images/myimage.png') }}" 
                    alt="Muhammad Ali Khan"
                    class="sidebar-logo"
                >
                <div class="profile-text">
                    <div class="profile-name">Muhammad Ali Khan</div>
                    <div class="profile-role">Administrator</div>
                </div>
            </div>

            @include('layouts.navigation')

        </aside>

        <div class="main-content">

            @isset($header)
                <header class="bg-white shadow-sm border-b border-gray-200">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-black">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="p-8 text-black">
                {{ $slot }}
            </main>

        </div>

    </div>

    <script>
        // Mobile Hamburger Menu Functionality
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        if (hamburgerBtn) {
            hamburgerBtn.addEventListener('click', openSidebar);
        }

        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }

        // Close sidebar when clicking a link inside sidebar (mobile only)
        const sidebarLinks = document.querySelectorAll('.sidebar a, .sidebar .nav-link, .sidebar button');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    setTimeout(closeSidebar, 150);
                }
            });
        });

        // Handle window resize - close sidebar if resizing to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
    </script>

</body>
</html>