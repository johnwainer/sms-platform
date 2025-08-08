<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Platform - Professional SMS Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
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
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .nav-links a:hover, .nav-links a.active {
            background: rgba(255, 255, 255, 0.2);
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
            background: rgba(255, 255, 255, 0.2);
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
        .btn-primary {
            background: #4CAF50;
            color: white;
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-primary:hover {
            background: #45a049;
        }
        .hero {
            padding: 8rem 2rem 4rem;
            text-align: center;
            color: white;
        }
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.9;
        }
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
        }
        .btn-large {
            background: #4CAF50;
            color: white;
        }
        .btn-large:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        .btn-outline:hover {
            background: white;
            color: #667eea;
        }
        .features {
            padding: 4rem 2rem;
            background: white;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .features h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #333;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        .feature-card {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
        }
        .feature-card p {
            color: #666;
            line-height: 1.6;
        }
        .stats {
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }
        .stat-item h3 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }
        .stat-item p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
        }
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            .hero p {
                font-size: 1.1rem;
            }
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            .nav-links {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <a href="<?php echo e(route('home')); ?>" class="logo">📱 SMS Platform</a>
            <nav class="nav-links">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Dashboard</a>
                    <a href="<?php echo e(route('messages.index')); ?>" class="<?php echo e(request()->routeIs('messages.*') ? 'active' : ''); ?>">Messages</a>
                    <a href="<?php echo e(route('caller-ids.index')); ?>" class="<?php echo e(request()->routeIs('caller-ids.*') ? 'active' : ''); ?>">Caller IDs</a>
                    <a href="<?php echo e(route('statistics')); ?>" class="<?php echo e(request()->routeIs('statistics') ? 'active' : ''); ?>">Statistics</a>
                    <a href="<?php echo e(route('profile.show')); ?>" class="<?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">Profile</a>
                    <div class="user-menu">
                        <div class="user-info">
                            <span>👤 <?php echo e(Auth::user()->name); ?></span>
                        </div>
                    </div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1>Professional SMS Management</h1>
            <p>Send, receive, and manage SMS messages with ease. Our platform provides powerful tools for businesses and individuals to handle their SMS communications efficiently.</p>
            <div class="cta-buttons">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-large">Go to Dashboard</a>
                    <a href="<?php echo e(route('messages.create')); ?>" class="btn btn-outline">Send Message</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-large">Get Started</a>
                    <a href="#features" class="btn btn-outline">Learn More</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="features" id="features">
        <div class="container">
            <h2>Powerful Features</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📨</div>
                    <h3>Message Management</h3>
                    <p>Send and receive SMS messages with our intuitive interface. Track message status and delivery reports in real-time.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📞</div>
                    <h3>Caller ID Management</h3>
                    <p>Manage multiple caller IDs for your business. Set default numbers and organize your communication channels.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Detailed Analytics</h3>
                    <p>Get insights into your messaging patterns with comprehensive statistics and reporting tools.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>10K+</h3>
                    <p>Messages Sent</p>
                </div>
                <div class="stat-item">
                    <h3>500+</h3>
                    <p>Active Users</p>
                </div>
                <div class="stat-item">
                    <h3>99.9%</h3>
                    <p>Uptime</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Support</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2023 SMS Platform. All rights reserved.</p>
        </div>
    </footer>
</body>
</html><?php /**PATH C:\Users\johnw\OneDrive\Documentos\interface\sms\sms-platform\sms-platform\resources\views/welcome.blade.php ENDPATH**/ ?>