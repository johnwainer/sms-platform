<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - SMS Platform</title>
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
        .folder-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #eee;
        }
        .folder-tab {
            padding: 1rem 1.5rem;
            background: none;
            border: none;
            color: #666;
            text-decoration: none;
            font-size: 1rem;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        .folder-tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
            font-weight: 600;
        }
        .folder-tab:hover {
            color: #667eea;
        }
        .messages-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .messages-header {
            padding: 1.5rem;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .messages-count {
            color: #666;
            font-size: 0.9rem;
        }
        .search-box {
            padding: 0.5rem 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 250px;
        }
        .message-list {
            list-style: none;
        }
        .message-item {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: background 0.3s;
            cursor: pointer;
        }
        .message-item:hover {
            background: #f8f9fa;
        }
        .message-item:last-child {
            border-bottom: none;
        }
        .message-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
        }
        .message-icon.sent {
            background: #28a745;
        }
        .message-icon.received {
            background: #007bff;
        }
        .message-icon.draft {
            background: #ffc107;
            color: #333;
        }
        .message-icon.trash {
            background: #dc3545;
        }
        .message-content {
            flex: 1;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .message-contact {
            font-weight: 600;
            color: #333;
        }
        .message-time {
            color: #666;
            font-size: 0.9rem;
        }
        .message-preview {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.4;
        }
        .message-status {
            padding: 0.2rem 0.5rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .status-sent {
            background: #d4edda;
            color: #155724;
        }
        .status-delivered {
            background: #cce5ff;
            color: #004085;
        }
        .status-draft {
            background: #fff3cd;
            color: #856404;
        }
        .status-failed {
            background: #f8d7da;
            color: #721c24;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #666;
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
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        .pagination {
            padding: 1.5rem;
            display: flex;
            justify-content: center;
            background: #f8f9fa;
        }
        .pagination a, .pagination span {
            padding: 0.5rem 1rem;
            margin: 0 0.2rem;
            border: 1px solid #ddd;
            color: #667eea;
            text-decoration: none;
            border-radius: 5px;
        }
        .pagination .current {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .pagination a:hover {
            background: #f0f0f0;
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
            .folder-tabs {
                flex-wrap: wrap;
                justify-content: center;
            }
            .messages-header {
                flex-direction: column;
                gap: 1rem;
            }
            .search-box {
                width: 100%;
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
                <a href="<?php echo e(route('messages.index')); ?>" class="active">Messages</a>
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
        <div class="page-header">
            <h1 class="page-title">Messages</h1>
            <a href="<?php echo e(route('messages.create')); ?>" class="btn-primary">+ New Message</a>
        </div>

        <div class="folder-tabs">
            <a href="<?php echo e(route('messages.index')); ?>" class="folder-tab <?php echo e($folder === 'inbox' ? 'active' : ''); ?>">
                📥 Inbox
            </a>
            <a href="<?php echo e(route('messages.folder', 'sent')); ?>" class="folder-tab <?php echo e($folder === 'sent' ? 'active' : ''); ?>">
                📤 Sent
            </a>
            <a href="<?php echo e(route('messages.folder', 'drafts')); ?>" class="folder-tab <?php echo e($folder === 'drafts' ? 'active' : ''); ?>">
                📝 Drafts
            </a>
            <a href="<?php echo e(route('messages.folder', 'trash')); ?>" class="folder-tab <?php echo e($folder === 'trash' ? 'active' : ''); ?>">
                🗑️ Trash
            </a>
        </div>

        <div class="messages-container">
            <div class="messages-header">
                <div class="messages-count">
                    <?php echo e($messages->total()); ?> messages in <?php echo e(ucfirst($folder)); ?>

                </div>
                <input type="text" class="search-box" placeholder="Search messages...">
            </div>

            <?php if($messages->count() > 0): ?>
                <ul class="message-list">
                    <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="message-item" onclick="window.location.href='<?php echo e(route('messages.show', $message)); ?>'">
                            <div class="message-icon <?php echo e($message->folder); ?>">
                                <?php if($message->folder === 'sent'): ?>
                                    📤
                                <?php elseif($message->folder === 'inbox'): ?>
                                    📥
                                <?php elseif($message->folder === 'drafts'): ?>
                                    📝
                                <?php else: ?>
                                    🗑️
                                <?php endif; ?>
                            </div>
                            <div class="message-content">
                                <div class="message-header">
                                    <span class="message-contact">
                                        <?php if($message->folder === 'sent'): ?>
                                            To: <?php echo e($message->to_number); ?>

                                        <?php else: ?>
                                            From: <?php echo e($message->from_number); ?>

                                        <?php endif; ?>
                                    </span>
                                    <span class="message-time"><?php echo e($message->created_at->diffForHumans()); ?></span>
                                </div>
                                <div class="message-preview">
                                    <?php echo e(Str::limit($message->content, 100)); ?>

                                </div>
                                <?php if($message->status): ?>
                                    <span class="message-status status-<?php echo e($message->status); ?>">
                                        <?php echo e(ucfirst($message->status)); ?>

                                    </span>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                <?php if($messages->hasPages()): ?>
                    <div class="pagination">
                        <?php echo e($messages->links()); ?>

                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <?php if($folder === 'inbox'): ?>
                            📥
                        <?php elseif($folder === 'sent'): ?>
                            📤
                        <?php elseif($folder === 'drafts'): ?>
                            📝
                        <?php else: ?>
                            🗑️
                        <?php endif; ?>
                    </div>
                    <h3>No messages in <?php echo e(ucfirst($folder)); ?></h3>
                    <p>
                        <?php if($folder === 'inbox'): ?>
                            You haven't received any messages yet. When someone sends you a message, it will appear here.
                        <?php elseif($folder === 'sent'): ?>
                            You haven't sent any messages yet. Start by composing your first message.
                        <?php elseif($folder === 'drafts'): ?>
                            You don't have any draft messages. Save a message as draft to see it here.
                        <?php else: ?>
                            Your trash is empty. Deleted messages will appear here.
                        <?php endif; ?>
                    </p>
                    <?php if($folder !== 'trash'): ?>
                        <a href="<?php echo e(route('messages.create')); ?>" class="btn-primary">Send Your First Message</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Search functionality
        document.querySelector('.search-box').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const messageItems = document.querySelectorAll('.message-item');
            
            messageItems.forEach(item => {
                const content = item.textContent.toLowerCase();
                if (content.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Add loading animation
        document.addEventListener('DOMContentLoaded', function() {
            const messageItems = document.querySelectorAll('.message-item');
            messageItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    item.style.transition = 'all 0.3s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 50);
            });
        });
    </script>
</body>
</html><?php /**PATH C:\Users\johnw\OneDrive\Documentos\interface\sms\sms-platform\sms-platform\resources\views/messages/index.blade.php ENDPATH**/ ?>