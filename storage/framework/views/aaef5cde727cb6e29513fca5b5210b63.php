<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SMS Platform</title>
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
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            text-align: center;
        }
        .welcome-section h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .welcome-section p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        .stat-label {
            color: #666;
            font-size: 1.1rem;
        }
        .quick-actions {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .quick-actions h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        .action-btn {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }
        .action-btn:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
            transform: translateY(-2px);
        }
        .action-icon {
            font-size: 1.5rem;
        }
        .recent-activity {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .recent-activity h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }
        .activity-list {
            list-style: none;
        }
        .activity-item {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .activity-icon {
            width: 40px;
            height: 40px;
            background: #667eea;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .activity-content {
            flex: 1;
        }
        .activity-title {
            font-weight: 600;
            margin-bottom: 0.2rem;
        }
        .activity-time {
            color: #666;
            font-size: 0.9rem;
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
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            .welcome-section h1 {
                font-size: 2rem;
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
                <a href="<?php echo e(route('dashboard')); ?>" class="active">Dashboard</a>
                <a href="<?php echo e(route('messages.index')); ?>">Messages</a>
                <a href="<?php echo e(route('caller-ids.index')); ?>">Caller IDs</a>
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
        <div class="welcome-section">
            <h1>Welcome back, <?php echo e(Auth::user()->name); ?>! 👋</h1>
            <p>Here's an overview of your SMS platform activity</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📨</div>
                <div class="stat-number"><?php echo e($totalMessages ?? 0); ?></div>
                <div class="stat-label">Total Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📤</div>
                <div class="stat-number"><?php echo e($sentMessages ?? 0); ?></div>
                <div class="stat-label">Sent Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📥</div>
                <div class="stat-number"><?php echo e($receivedMessages ?? 0); ?></div>
                <div class="stat-label">Received Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📞</div>
                <div class="stat-number"><?php echo e($callerIds ?? 0); ?></div>
                <div class="stat-label">Active Caller IDs</div>
            </div>
        </div>

        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="actions-grid">
                <a href="<?php echo e(route('messages.create')); ?>" class="action-btn">
                    <span class="action-icon">✉️</span>
                    <span>Send New Message</span>
                </a>
                <a href="<?php echo e(route('messages.index')); ?>" class="action-btn">
                    <span class="action-icon">📬</span>
                    <span>View Messages</span>
                </a>
                <a href="<?php echo e(route('caller-ids.create')); ?>" class="action-btn">
                    <span class="action-icon">📞</span>
                    <span>Add Caller ID</span>
                </a>
                <a href="<?php echo e(route('statistics')); ?>" class="action-btn">
                    <span class="action-icon">📊</span>
                    <span>View Statistics</span>
                </a>
            </div>
        </div>

        <div class="recent-activity">
            <h2>Recent Activity</h2>
            <ul class="activity-list">
                <?php if(isset($recentMessages) && $recentMessages->count() > 0): ?>
                    <?php $__currentLoopData = $recentMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="activity-item">
                            <div class="activity-icon">
                                <?php if($message->folder === 'sent'): ?>
                                    📤
                                <?php elseif($message->folder === 'inbox'): ?>
                                    📥
                                <?php else: ?>
                                    📝
                                <?php endif; ?>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">
                                    <?php if($message->folder === 'sent'): ?>
                                        Message sent to <?php echo e($message->to_number); ?>

                                    <?php elseif($message->folder === 'inbox'): ?>
                                        Message received from <?php echo e($message->from_number); ?>

                                    <?php else: ?>
                                        Draft message created
                                    <?php endif; ?>
                                </div>
                                <div class="activity-time"><?php echo e($message->created_at->diffForHumans()); ?></div>
                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <li class="activity-item">
                        <div class="activity-icon">📝</div>
                        <div class="activity-content">
                            <div class="activity-title">Welcome to SMS Platform!</div>
                            <div class="activity-time">Start by sending your first message</div>
                        </div>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <script>
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Animate stat cards on load
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.5s ease';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });
        });
    </script>
</body>
</html><?php /**PATH C:\Users\johnw\OneDrive\Documentos\interface\sms\sms-platform\sms-platform\resources\views/dashboard.blade.php ENDPATH**/ ?>