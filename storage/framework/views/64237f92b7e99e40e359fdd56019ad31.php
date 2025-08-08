<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'SMS Platform'); ?></title>
    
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
                <div class="text-sm"><?php echo e(auth()->user()->name); ?></div>
                <div class="text-xs text-blue-200"><?php echo e(auth()->user()->email); ?></div>
                <?php if(auth()->user()->isAdmin()): ?>
                    <span class="inline-block bg-yellow-500 text-yellow-900 text-xs px-2 py-1 rounded mt-1">Admin</span>
                <?php endif; ?>
            </div>
            
            <!-- Navigation -->
            <nav class="space-y-2">
                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700 <?php echo e(request()->routeIs('dashboard') ? 'bg-blue-700' : ''); ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="<?php echo e(route('messages.create')); ?>" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700 <?php echo e(request()->routeIs('messages.create') ? 'bg-blue-700' : ''); ?>">
                    <i class="fas fa-edit"></i>
                    <span>Compose</span>
                </a>
                
                <!-- Folders -->
                <div class="pt-4">
                    <div class="text-xs uppercase text-blue-300 mb-2">Folders</div>

                    <a href="<?php echo e(route('messages.folder', 'inbox')); ?>" class="flex items-center justify-between p-3 rounded hover:bg-blue-700 <?php echo e(request()->route('folder') === 'inbox' ? 'bg-blue-700' : ''); ?>">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-inbox"></i>
                            <span>Inbox</span>
                        </div>
                        <span class="bg-blue-600 text-xs px-2 py-1 rounded"><?php echo e(auth()->user()->messagesByFolder('inbox')->count()); ?></span>
                    </a>

                    <a href="<?php echo e(route('messages.folder', 'sent')); ?>" class="flex items-center justify-between p-3 rounded hover:bg-blue-700 <?php echo e(request()->route('folder') === 'sent' ? 'bg-blue-700' : ''); ?>">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-paper-plane"></i>
                            <span>Sent</span>
                        </div>
                        <span class="bg-blue-600 text-xs px-2 py-1 rounded"><?php echo e(auth()->user()->messagesByFolder('sent')->count()); ?></span>
                    </a>

                    <a href="<?php echo e(route('messages.folder', 'drafts')); ?>" class="flex items-center justify-between p-3 rounded hover:bg-blue-700 <?php echo e(request()->route('folder') === 'drafts' ? 'bg-blue-700' : ''); ?>">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-file-alt"></i>
                            <span>Drafts</span>
                        </div>
                        <span class="bg-blue-600 text-xs px-2 py-1 rounded"><?php echo e(auth()->user()->messagesByFolder('drafts')->count()); ?></span>
                    </a>

                    <a href="<?php echo e(route('messages.folder', 'trash')); ?>" class="flex items-center justify-between p-3 rounded hover:bg-blue-700 <?php echo e(request()->route('folder') === 'trash' ? 'bg-blue-700' : ''); ?>">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-trash"></i>
                            <span>Trash</span>
                        </div>
                        <span class="bg-blue-600 text-xs px-2 py-1 rounded"><?php echo e(auth()->user()->messagesByFolder('trash')->count()); ?></span>
                    </a>
                </div>
                
<!-- <?php if(auth()->user()->isAdmin()): ?>
                <!-- Admin Section -->
                <div class="pt-4 border-t border-blue-700">
                    <div class="text-xs uppercase text-blue-300 mb-2">Administration</div>

                    <!-- <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-blue-700' : ''); ?>">
                        <i class="fas fa-cog"></i>
                        <span>Admin Dashboard</span>
                    </a>

                    <a href="<?php echo e(route('admin.users')); ?>" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700 <?php echo e(request()->routeIs('admin.users*') ? 'bg-blue-700' : ''); ?>">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                    </a>

                    <a href="<?php echo e(route('admin.caller-ids')); ?>" class="flex items-center space-x-3 p-3 rounded hover:bg-blue-700 <?php echo e(request()->routeIs('admin.caller-ids*') ? 'bg-blue-700' : ''); ?>">
                        <i class="fas fa-phone"></i>
                        <span>Caller IDs</span>
                    </a> -->
                </div>
                <?php endif; ?> -->
            </nav>
            
            <!-- Logout -->
            <div class="absolute bottom-4 left-4 right-4">
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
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
                        <h2 class="text-xl font-semibold text-gray-800"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h2>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600"><?php echo e(auth()->user()->name); ?></span>
                    </div>
                </div>
            </header>
            
            <!-- Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                <!-- Flash messages -->
                <?php if(session('success')): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>
                
                <?php if(session('error')): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>
                
                <?php if($errors->any()): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc list-inside">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php echo $__env->yieldContent('content'); ?>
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
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\johnw\OneDrive\Documentos\interface\sms\sms-platform\sms-platform\resources\views/layouts/app.blade.php ENDPATH**/ ?>