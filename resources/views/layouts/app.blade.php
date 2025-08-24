<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8fafc;
            overflow-x: hidden;
        }
        .sidebar {
            width: 16rem;
            transition: all 0.3s ease-in-out;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 40;
        }
        .sidebar.collapsed {
            width: 6.5rem;
        }
        .nav-item {
            transition: all 0.2s;
            white-space: nowrap;
            overflow: hidden;
            position: relative;
        }
        .nav-item:hover {
            background-color: #eef2ff;
            border-left: 4px solid #4F46E5;
        }
        .nav-item.active {
            background-color: #eef2ff;
            border-left: 4px solid #4F46E5;
        }
        .main-content {
            transition: margin-left 0.3s ease-in-out;
            min-height: 100vh;
        }
        @media (min-width: 768px) {
            .main-content {
                margin-left: 16rem;
            }
            .sidebar.collapsed ~ .main-content {
                margin-left: 6.5rem;
            }
        }
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 30;
        }
        .overlay.active {
            display: block;
        }
        .sidebar.collapsed .nav-text {
            display: none;
        }
        .sidebar.collapsed .logo-text {
            display: none;
        }
        .toggle-btn {
            transition: all 0.3s ease;
        }
        .sidebar.collapsed .toggle-btn {
            transform: rotate(180deg);
        }
        @media (max-width: 767px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
            }
        }
        /* Tooltip styles */
        .tooltip {
            position: relative;
        }
        .tooltip .tooltip-text {
            visibility: hidden;
            width: auto;
            background-color: #4F46E5;
            color: white;
            text-align: center;
            border-radius: 4px;
            padding: 6px 10px;
            position: absolute;
            z-index: 50;
            left: 110%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            white-space: nowrap;
            font-size: 0.875rem;
        }
        .tooltip .tooltip-text::after {
            content: "";
            position: absolute;
            right: 100%;
            top: 50%;
            margin-top: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: transparent #4F46E5 transparent transparent;
        }
        .tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
        .sidebar.collapsed .nav-item {
            display: flex;
            justify-content: center;
        }
        .sidebar.collapsed .nav-item i {
            margin-right: 0;
            font-size: 1.4rem;
        }
    </style>
</head>
<body class="flex">
    <!-- Mobile overlay -->
    <div id="overlay" class="overlay" onclick="toggleSidebar()"></div>
    
    <!-- Include Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <div id="main-content" class="main-content flex-1 flex flex-col overflow-hidden w-full">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between p-4">
                <button id="mobile-toggle" class="text-gray-600 focus:outline-none md:hidden">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div class="flex items-center">
                    <span class="text-gray-700 mr-4">Welcome, {{ Auth::user()->name }}</span>
                    <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                        <i class="fas fa-user text-indigo-600"></i>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            @yield('content')
        </main>
    </div>

    <script>
        // Enhanced sidebar functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const mobileToggle = document.getElementById('mobile-toggle');
            const overlay = document.getElementById('overlay');
            
            // Check if sidebar state is stored in localStorage
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                sidebar.classList.add('collapsed');
            }
            
            // Toggle sidebar function
            function toggleSidebar() {
                if (window.innerWidth < 768) {
                    // Mobile behavior
                    sidebar.classList.toggle('mobile-open');
                    overlay.classList.toggle('active');
                    document.body.classList.toggle('overflow-hidden');
                } else {
                    // Desktop behavior - collapse/expand
                    sidebar.classList.toggle('collapsed');
                    // Save state to localStorage
                    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
                }
            }
            
            // Toggle sidebar on button click
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    toggleSidebar();
                });
            }
            
            // Mobile toggle
            if (mobileToggle) {
                mobileToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    toggleSidebar();
                });
            }
            
            // Close sidebar when clicking on overlay
            overlay.addEventListener('click', function() {
                toggleSidebar();
            });
            
            // Handle resize
            function handleResize() {
                if (window.innerWidth >= 768) {
                    // Desktop - ensure sidebar is visible
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('active');
                    document.body.classList.remove('overflow-hidden');
                } else {
                    // Mobile - ensure sidebar is hidden by default
                    if (!sidebar.classList.contains('mobile-open')) {
                        sidebar.classList.remove('collapsed');
                    }
                }
            }
            
            // Initial setup
            handleResize();
            
            // Listen for resize events
            window.addEventListener('resize', handleResize);
        });
    </script>
</body>
</html>