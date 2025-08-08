<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Message - SMS Platform</title>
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
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }
        .page-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .page-title {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .page-subtitle {
            color: #666;
            font-size: 1.1rem;
        }
        .form-container {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 2rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            color: #333;
            font-weight: 600;
            font-size: 1.1rem;
        }
        .form-group select,
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
            font-family: inherit;
        }
        .form-group select:focus,
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .char-counter {
            text-align: right;
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        .char-counter.warning {
            color: #ffc107;
        }
        .char-counter.danger {
            color: #dc3545;
        }
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }
        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        .btn-outline {
            background: transparent;
            color: #667eea;
            border: 2px solid #667eea;
        }
        .btn-outline:hover {
            background: #667eea;
            color: white;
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
        .form-help {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border-left: 4px solid #667eea;
        }
        .form-help h4 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        .form-help ul {
            margin-left: 1rem;
            color: #666;
        }
        .form-help li {
            margin-bottom: 0.3rem;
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
            .container {
                padding: 1rem;
            }
            .form-container {
                padding: 2rem 1.5rem;
            }
            .form-actions {
                flex-direction: column;
            }
            .page-title {
                font-size: 2rem;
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
            <h1 class="page-title">✉️ Send New Message</h1>
            <p class="page-subtitle">Compose and send SMS messages to any mobile number</p>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 1rem;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="form-help">
            <h4>📋 Message Guidelines</h4>
            <ul>
                <li>Messages are limited to 1000 characters</li>
                <li>Use international format for phone numbers (e.g., +1234567890)</li>
                <li>You can save messages as drafts and send them later</li>
                <li>All sent messages will appear in your Sent folder</li>
            </ul>
        </div>

        <div class="form-container">
            <form method="POST" action="<?php echo e(route('messages.store')); ?>">
                <?php echo csrf_field(); ?>
                
                <div class="form-group">
                    <label for="caller_id">📞 From (Caller ID)</label>
                    <select id="caller_id" name="caller_id" required>
                        <option value="">Select a caller ID...</option>
                        <?php $__currentLoopData = $callerIds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $callerId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($callerId->id); ?>" <?php echo e(old('caller_id') == $callerId->id ? 'selected' : ''); ?>>
                                <?php echo e($callerId->phone_number); ?> - <?php echo e($callerId->description); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php if($callerIds->count() === 0): ?>
                        <p style="color: #dc3545; margin-top: 0.5rem;">
                            ⚠️ You need to add a caller ID first. <a href="<?php echo e(route('caller-ids.create')); ?>">Add one now</a>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="to_number">📱 To (Phone Number)</label>
                    <input type="tel" 
                           id="to_number" 
                           name="to_number" 
                           value="<?php echo e(old('to_number')); ?>" 
                           required
                           placeholder="+1234567890"
                           pattern="^\+?[1-9]\d{1,14}$">
                    <small style="color: #666; font-size: 0.9rem;">Enter phone number in international format</small>
                </div>

                <div class="form-group">
                    <label for="message_body">💬 Message</label>
                    <textarea id="message_body" 
                              name="message_body" 
                              required
                              maxlength="1000"
                              placeholder="Type your message here..."><?php echo e(old('message_body')); ?></textarea>
                    <div class="char-counter">
                        <span id="char-count">0</span>/1000 characters
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action" value="send" class="btn btn-primary">
                        📤 Send Message
                    </button>
                    <button type="submit" name="action" value="draft" class="btn btn-secondary">
                        📝 Save as Draft
                    </button>
                    <a href="<?php echo e(route('messages.index')); ?>" class="btn btn-outline">
                        ← Back to Messages
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const messageBody = document.getElementById('message_body');
            const charCount = document.getElementById('char-count');
            const charCounter = document.querySelector('.char-counter');

            function updateCharCount() {
                const count = messageBody.value.length;
                charCount.textContent = count;
                
                // Update styling based on character count
                charCounter.classList.remove('warning', 'danger');
                if (count > 800) {
                    charCounter.classList.add('danger');
                } else if (count > 600) {
                    charCounter.classList.add('warning');
                }
            }

            messageBody.addEventListener('input', updateCharCount);
            updateCharCount(); // Initial count

            // Phone number formatting
            const phoneInput = document.getElementById('to_number');
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value && !value.startsWith('+')) {
                    value = '+' + value;
                }
                e.target.value = value;
            });

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const callerIdSelect = document.getElementById('caller_id');
                const toNumber = document.getElementById('to_number');
                const messageBody = document.getElementById('message_body');

                if (!callerIdSelect.value) {
                    alert('Please select a caller ID');
                    e.preventDefault();
                    return;
                }

                if (!toNumber.value || toNumber.value.length < 10) {
                    alert('Please enter a valid phone number');
                    e.preventDefault();
                    return;
                }

                if (!messageBody.value.trim()) {
                    alert('Please enter a message');
                    e.preventDefault();
                    return;
                }
            });

            // Add animation to form elements
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    group.style.transition = 'all 0.5s ease';
                    group.style.opacity = '1';
                    group.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html><?php /**PATH C:\Users\johnw\OneDrive\Documentos\interface\sms\sms-platform\sms-platform\resources\views/messages/create.blade.php ENDPATH**/ ?>