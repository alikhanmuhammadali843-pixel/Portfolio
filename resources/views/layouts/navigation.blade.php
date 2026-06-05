<nav x-data="{ open: false }" class="h-full w-full flex flex-col justify-between">
    
    <!-- Top Section: Logo/Brand and Main Navigation Links -->
    <div class="flex flex-col">
        
        <!-- Brand/Header Area -->
        <div class="h-16 flex items-center px-6">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-lg font-semibold">
                Admin Panel
            </a>
        </div>

        <!-- Main Navigation Links with Icons - Proper spacing between links -->
        <div class="mt-6 flex flex-col space-y-2 px-3">
            
            <!-- Dashboard Link with Home Icon -->
            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="nav-link text-gray-300 hover:text-white px-3 py-3 rounded-md text-sm font-medium flex items-center gap-3 transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span>{{ __('Dashboard') }}</span>
            </x-nav-link>
            
            <!-- Projects Link with Folder Icon -->
            <x-nav-link :href="route('admin.projects.index')" :active="request()->routeIs('admin.projects.index')" class="nav-link text-gray-300 hover:text-white px-3 py-3 rounded-md text-sm font-medium flex items-center gap-3 transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                </svg>
                <span>{{ __(' My Projects') }}</span>
            </x-nav-link>
            
            <!-- Messages Link with Envelope Icon -->
            <x-nav-link :href="route('admin.messages.index')" :active="request()->routeIs('admin.messages.index')" class="nav-link text-gray-300 hover:text-white px-3 py-3 rounded-md text-sm font-medium flex items-center gap-3 transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <span>{{ __(' Client Messages') }}</span>
            </x-nav-link>
            
            <!-- Testimonials Link with Star/Quote Icon -->
            <x-nav-link :href="route('admin.testimonials.index')" :active="request()->routeIs('admin.testimonials.index')" class="nav-link text-gray-300 hover:text-white px-3 py-3 rounded-md text-sm font-medium flex items-center gap-3 transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
                <span>{{ __(' Client Testimonials') }}</span>
            </x-nav-link>
            
        </div>
    </div>

    <!-- Bottom Section: User Profile & Logout - Always Visible (No Click Needed) -->
    <div class="p-4 border-t mt-6" style="border-top-color: rgba(56, 78, 110, 0.35);">
        
        <!-- User Profile Section - Always Visible -->
        <div class="space-y-2">
            
            <!-- User Info - Always Visible -->
            <div class="flex items-center gap-3 px-3 py-3 text-sm font-medium text-gray-200">
                <!-- User Avatar/Icon SVG -->
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="flex-1 text-left font-medium">{{ Auth::user()->name }}</span>
            </div>
            
            <!-- Profile Edit Link - Always Visible -->
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-800 rounded-md transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>{{ __('Profile Settings') }}</span>
            </a>
            
            <!-- Logout Button - Always Visible -->
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-800 rounded-md transition duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>{{ __('Log Out') }}</span>
                </button>
            </form>
            
        </div>
        
    </div>
    
</nav>

<!-- Additional spacing styles for better link separation - No extra border/underline on any link -->
<style>
    [x-cloak] { display: none !important; }
    
    /* Ensure proper spacing between nav links */
    .nav-link {
        margin-bottom: 2px;
        text-decoration: none !important;
        border-bottom: none !important;
    }
    
    /* Remove any possible underline from all links in sidebar */
    .sidebar a, 
    .sidebar .nav-link,
    nav a,
    nav .nav-link {
        text-decoration: none !important;
        border-bottom: none !important;
        outline: none !important;
    }
    
    /* Active link styling - only background change, no border/underline */
    .nav-link[aria-current="page"] {
        background: rgba(59, 130, 246, 0.15);
        color: white !important;
    }
    
    /* Remove any default link underlines */
    a {
        text-decoration: none;
    }
</style>