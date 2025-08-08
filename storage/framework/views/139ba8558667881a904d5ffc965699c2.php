<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caller IDs - SMS Platform</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
        }
        .header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        .nav-links a {
            color: #666;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .nav-links a:hover, .nav-links a.active {
            background: #667eea;
            color: white;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background: #c82333;
        }
        .user-menu {
            position: relative;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .user-info:hover {
            background: #f0f0f0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .page-title {
            font-size: 2rem;
            color: #333;
        }
        .btn-primary {
            background: #667eea;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }
        .btn-primary:hover {
            background: #5a6fd8;
        }
        .caller-ids-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        .caller-id-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .caller-id-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }
        .phone-number {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .description {
            color: #666;
            font-size: 1rem;
            line-height: 1.4;
        }
        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        .card-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }
        .btn-sm {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-edit {
            background: #ffc107;
            color: #333;
        }
        .btn-edit:hover {
            background: #e0a800;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .btn-toggle {
            background: #6c757d;
            color: white;
        }
        .btn-toggle:hover {
            background: #5a6268;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        .empty-state h3 {
            margin-bottom: 1rem;
            color: #333;
        }
        .empty-state p {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        .stats-bar {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-around;
            text-align: center;
        }
        .stat-item {
            flex: 1;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            .page-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            .caller-ids-grid {
                grid-template-columns: 1fr;
            }
            .stats-bar {
                flex-direction: column;
                gap: 1rem;
            }
            .container {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <a href="<?php echo e(route('home')); ?>" class="logo">📱 SMS Platform</a>
            <nav class="nav-links">
                <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                <a href="<?php echo e(route('messages.index')); ?>">Messages</a>
                <a href="<?php echo e(route('caller-ids.index')); ?>" class="active">Caller IDs</a>
                <a href="<?php echo e(route('statistics')); ?>">Statistics</a>
                <a href="<?php echo e(route('profile.show')); ?>">Profile</a>
                <div class="user-menu">
                    <div class="user-info">
                        <span>👤 <?php echo e(Auth::user()->name); ?></span>
                    </div>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">📞 Caller IDs</h1>
            <a href="<?php echo e(route('caller-ids.create')); ?>" class="btn-primary">+ Add New Caller ID</a>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-error">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-number"><?php echo e($callerIds->count()); ?></div>
                <div class="stat-label">Total Caller IDs</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo e($callerIds->where('is_active', true)->count()); ?></div>
                <div class="stat-label">Active</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo e($callerIds->where('is_active', false)->count()); ?></div>
                <div class="stat-label">Inactive</div>
            </div>
        </div>

        <?php if($callerIds->count() > 0): ?>
            <div class="caller-ids-grid">
                <?php $__currentLoopData = $callerIds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $callerId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="caller-id-card">
                        <div class="card-header">
                            <div>
                                <div class="phone-number">📱 <?php echo e($callerId->phone_number); ?></div>
                                <div class="description"><?php echo e($callerId->description); ?></div>
                            </div>
                            <span class="status-badge <?php echo e($callerId->is_active ? 'status-active' : 'status-inactive'); ?>">
                                <?php echo e($callerId->is_active ? 'Active' : 'Inactive'); ?>

                            </span>
                        </div>
                        
                        <div class="card-info">
                            <p><strong>Created:</strong> <?php echo e($callerId->created_at->format('M d, Y')); ?></p>
                            <p><strong>Last Updated:</strong> <?php echo e($callerId->updated_at->diffForHumans()); ?></p>
                        </div>

                        <div class="card-actions">
                            <a href="<?php echo e(route('caller-ids.edit', $callerId)); ?>" class="btn-sm btn-edit">
                                ✏️ Edit
                            </a>
                            
                            <form method="POST" action="<?php echo e(route('caller-ids.create', $callerId)); ?>" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn-sm btn-toggle">
                                    <?php echo e($callerId->is_active ? '⏸️ Deactivate' : '▶️ Activate'); ?>

                                </button>
                            </form>
                            
                            <form method="POST" action="<?php echo e(route('caller-ids.destroy', $callerId)); ?>" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Are you sure you want to delete this caller ID? This action cannot be undone.')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-sm btn-delete">
                                    🗑️ Delete
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📞</div>
                <h3>No Caller IDs Yet</h3>
                <p>
                    You haven't added any caller IDs yet. Caller IDs are phone numbers that you can use to send SMS messages. 
                    Add your first caller ID to start sending messages.
                </p>
                <a href="<?php echo e(route('caller-ids.create')); ?>" class="btn-primary">Add Your First Caller ID</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add loading animation to cards
            const cards = document.querySelectorAll('.caller-id-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Add confirmation for toggle actions
            const toggleForms = document.querySelectorAll('form[action*="toggle"]');
            toggleForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const button = form.querySelector('button');
                    const action = button.textContent.includes('Deactivate') ? 'deactivate' : 'activate';
                    if (!confirm(`Are you sure you want to ${action} this caller ID?`)) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html><?php /**PATH C:\Users\johnw\OneDrive\Documentos\interface\sms\sms-platform\sms-platform\resources\views/caller-ids/index.blade.php ENDPATH**/ ?>