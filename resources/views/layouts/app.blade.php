<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMS Platform')</title>
    
    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom styles -->
    <style>
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
        
        @media (max-width: 768px) {
            .sidebar-hidden {
                transform: translateX(-100%);
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div id="sidebar" class="bg-blue-800 text-white w-64 min-h-screen p-4 sidebar-transition md:translate-x-0 sidebar-hidden md:sidebar-visible">
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-xl font-bold">SMS Platform</h1>
                <button id="sidebar-close" class="md:hidden">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- User info -->
            <div class="mb-6 p-3 bg-blue-700 rounded">
                <div class="text-sm">{{ auth()->user()->name }}</div>
                <div class="text-xs text-blue-200">{{ auth()->user()->email }}</div>
                @if(auth()->user()->isAdmin())
                    <span class="inline-block bg-yellow-500 text-yellow-900 text-xs px-2 py-1 rounded mt-1">Admin</span>
                @endif
            </div>
            
            <!-- Navigation -->
            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700 {{ request()->routeIs('dashboard') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('messages.create') }}" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700 {{ request()->routeIs('messages.create') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-edit"></i>
                    <span>Compose</span>
                </a>
                
                <!-- Folders -->
                <div class="pt-4">
                    <div class="text-xs uppercase text-blue-300 mb-2">Folders</div>

                    <a href="{{ route('messages.folder', 'inbox') }}" class="flex items-center justify-between p-3 rounded hover:bg-blue-700 {{ request()->route('folder') === 'inbox' ? 'bg-blue-700' : '' }}">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-inbox"></i>
                            <span>Inbox</span>
                        </div>
                        <span class="bg-blue-600 text-xs px-2 py-1 rounded">{{ auth()->user()->messagesByFolder('inbox')->count() }}</span>
                    </a>

                    <a href="{{ route('messages.folder', 'sent') }}" class="flex items-center justify-between p-3 rounded hover:bg-blue-700 {{ request()->route('folder') === 'sent' ? 'bg-blue-700' : '' }}">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-paper-plane"></i>
                            <span>Sent</span>
                        </div>
                        <span class="bg-blue-600 text-xs px-2 py-1 rounded">{{ auth()->user()->messagesByFolder('sent')->count() }}</span>
                    </a>

                    <a href="{{ route('messages.folder', 'drafts') }}" class="flex items-center justify-between p-3 rounded hover:bg-blue-700 {{ request()->route('folder') === 'drafts' ? 'bg-blue-700' : '' }}">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-file-alt"></i>
                            <span>Drafts</span>
                        </div>
                        <span class="bg-blue-600 text-xs px-2 py-1 rounded">{{ auth()->user()->messagesByFolder('drafts')->count() }}</span>
                    </a>

                    <a href="{{ route('messages.folder', 'trash') }}" class="flex items-center justify-between p-3 rounded hover:bg-blue-700 {{ request()->route('folder') === 'trash' ? 'bg-blue-700' : '' }}">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-trash"></i>
                            <span>Trash</span>
                        </div>
                        <span class="bg-blue-600 text-xs px-2 py-1 rounded">{{ auth()->user()->messagesByFolder('trash')->count() }}</span>
                    </a>
                </div>
                
<!-- @if(auth()->user()->isAdmin())
                <!-- Admin Section -->
                <div class="pt-4 border-t border-blue-700">
                    <div class="text-xs uppercase text-blue-300 mb-2">Administration</div>

                    <!-- <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700' : '' }}">
                        <i class="fas fa-cog"></i>
                        <span>Admin Dashboard</span>
                    </a>

                    <a href="{{ route('admin.users') }}" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700 {{ request()->routeIs('admin.users*') ? 'bg-blue-700' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                    </a>

                    <a href="{{ route('admin.caller-ids') }}" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700 {{ request()->routeIs('admin.caller-ids*') ? 'bg-blue-700' : '' }}">
                        <i class="fas fa-phone"></i>
                        <span>Caller IDs</span>
                    </a> -->
                </div>
                @endif -->
            </nav>
            
            <!-- Logout -->
            <div class="absolute bottom-4 left-4 right-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 p-3 rounded hover:bg-blue-700 text-left">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top bar -->
            <header class="bg-white shadow-sm border-b p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button id="sidebar-toggle" class="md:hidden">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h2 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </header>
            
            <!-- Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                <!-- Flash messages -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Sidebar overlay for mobile -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>
    
    <script>
        // Sidebar toggle functionality
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarClose = document.getElementById('sidebar-close');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        
        function toggleSidebar() {
            sidebar.classList.toggle('sidebar-hidden');
            sidebarOverlay.classList.toggle('hidden');
        }
        
        sidebarToggle.addEventListener('click', toggleSidebar);
        sidebarClose.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', toggleSidebar);
        
        // CSRF token for AJAX requests
        window.Laravel = {
            csrfToken: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        };
    </script>
    
    @stack('scripts')
</body>
</html>