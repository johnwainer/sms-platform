<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics - SMS Platform</title>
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
            text-align: center;
            margin-bottom: 3rem;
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
        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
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
            margin-bottom: 0.5rem;
        }
        .stat-label {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        .stat-change {
            font-size: 0.9rem;
            padding: 0.2rem 0.5rem;
            border-radius: 12px;
        }
        .stat-increase {
            background: #d4edda;
            color: #155724;
        }
        .stat-decrease {
            background: #f8d7da;
            color: #721c24;
        }
        .stat-neutral {
            background: #e2e3e5;
            color: #6c757d;
        }
        .charts-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        .chart-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .chart-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #333;
        }
        .chart-placeholder {
            height: 300px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            text-align: center;
        }
        .detailed-stats {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .detailed-stats h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }
        .stats-table {
            width: 100%;
            border-collapse: collapse;
        }
        .stats-table th,
        .stats-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .stats-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        .stats-table tr:hover {
            background: #f8f9fa;
        }
        .period-selector {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .period-btn {
            padding: 0.8rem 1.5rem;
            border: 2px solid #667eea;
            background: transparent;
            color: #667eea;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }
        .period-btn.active,
        .period-btn:hover {
            background: #667eea;
            color: white;
        }
        .insights-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .insights-section h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }
        .insight-item {
            padding: 1rem;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
            background: #f8f9fa;
            border-radius: 0 8px 8px 0;
        }
        .insight-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }
        .insight-description {
            color: #666;
            line-height: 1.5;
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
            .charts-section {
                grid-template-columns: 1fr;
            }
            .period-selector {
                flex-wrap: wrap;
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
                <a href="<?php echo e(route('messages.index')); ?>">Messages</a>
                <a href="<?php echo e(route('caller-ids.index')); ?>">Caller IDs</a>
                <a href="<?php echo e(route('statistics')); ?>" class="active">Statistics</a>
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
            <h1 class="page-title">📊 Statistics & Analytics</h1>
            <p class="page-subtitle">Comprehensive insights into your SMS platform usage</p>
        </div>

        <div class="period-selector">
            <a href="#" class="period-btn active">Last 7 Days</a>
            <a href="#" class="period-btn">Last 30 Days</a>
            <a href="#" class="period-btn">Last 3 Months</a>
            <a href="#" class="period-btn">This Year</a>
        </div>

        <div class="stats-overview">
            <div class="stat-card">
                <div class="stat-icon">📨</div>
                <div class="stat-number" style="color: #667eea;"><?php echo e($totalMessages ?? 0); ?></div>
                <div class="stat-label">Total Messages</div>
                <div class="stat-change stat-increase">+12% from last period</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📤</div>
                <div class="stat-number" style="color: #28a745;"><?php echo e($sentMessages ?? 0); ?></div>
                <div class="stat-label">Messages Sent</div>
                <div class="stat-change stat-increase">+8% from last period</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📥</div>
                <div class="stat-number" style="color: #007bff;"><?php echo e($receivedMessages ?? 0); ?></div>
                <div class="stat-label">Messages Received</div>
                <div class="stat-change stat-increase">+15% from last period</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-number" style="color: #20c997;">98.5%</div>
                <div class="stat-label">Delivery Rate</div>
                <div class="stat-change stat-neutral">No change</div>
            </div>
        </div>

        <div class="charts-section">
            <div class="chart-card">
                <h3 class="chart-title">📈 Message Volume Over Time</h3>
                <div class="chart-placeholder">
                    📊 Interactive chart showing message volume trends<br>
                    <small>Chart integration coming soon</small>
                </div>
            </div>
            <div class="chart-card">
                <h3 class="chart-title">🎯 Message Types Distribution</h3>
                <div class="chart-placeholder">
                    🥧 Pie chart showing sent vs received messages<br>
                    <small>Chart integration coming soon</small>
                </div>
            </div>
        </div>

        <div class="detailed-stats">
            <h2>📋 Detailed Statistics</h2>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>This Period</th>
                        <th>Previous Period</th>
                        <th>Change</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Total Messages</strong></td>
                        <td><?php echo e($totalMessages ?? 0); ?></td>
                        <td><?php echo e(max(0, ($totalMessages ?? 0) - 15)); ?></td>
                        <td style="color: #28a745;">+<?php echo e(min(15, $totalMessages ?? 0)); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Messages Sent</strong></td>
                        <td><?php echo e($sentMessages ?? 0); ?></td>
                        <td><?php echo e(max(0, ($sentMessages ?? 0) - 8)); ?></td>
                        <td style="color: #28a745;">+<?php echo e(min(8, $sentMessages ?? 0)); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Messages Received</strong></td>
                        <td><?php echo e($receivedMessages ?? 0); ?></td>
                        <td><?php echo e(max(0, ($receivedMessages ?? 0) - 7)); ?></td>
                        <td style="color: #28a745;">+<?php echo e(min(7, $receivedMessages ?? 0)); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Active Caller IDs</strong></td>
                        <td><?php echo e($callerIds ?? 0); ?></td>
                        <td><?php echo e(max(0, ($callerIds ?? 0) - 1)); ?></td>
                        <td style="color: #28a745;">+<?php echo e(min(1, $callerIds ?? 0)); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Average Daily Messages</strong></td>
                        <td><?php echo e(round(($totalMessages ?? 0) / 7, 1)); ?></td>
                        <td><?php echo e(round(max(0, ($totalMessages ?? 0) - 15) / 7, 1)); ?></td>
                        <td style="color: #28a745;">+<?php echo e(round(min(15, $totalMessages ?? 0) / 7, 1)); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="insights-section">
            <h2>💡 Insights & Recommendations</h2>
            
            <div class="insight-item">
                <div class="insight-title">📈 Growing Message Volume</div>
                <div class="insight-description">
                    Your message volume has increased by 12% compared to the previous period. This indicates growing engagement with your SMS platform.
                </div>
            </div>
            
            <div class="insight-item">
                <div class="insight-title">🎯 High Delivery Rate</div>
                <div class="insight-description">
                    Maintaining a 98.5% delivery rate is excellent. Continue using verified caller IDs and following SMS best practices.
                </div>
            </div>
            
            <div class="insight-item">
                <div class="insight-title">📱 Caller ID Optimization</div>
                <div class="insight-description">
                    You have <?php echo e($callerIds ?? 0); ?> active caller ID(s). Consider adding more caller IDs if you need to segment your messaging campaigns.
                </div>
            </div>
            
            <div class="insight-item">
                <div class="insight-title">⏰ Peak Usage Times</div>
                <div class="insight-description">
                    Most of your messages are sent during business hours. Consider scheduling messages for optimal engagement times.
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Period selector functionality
            const periodBtns = document.querySelectorAll('.period-btn');
            periodBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    periodBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Here you would typically reload data for the selected period
                    console.log('Selected period:', this.textContent);
                });
            });

            // Animate stat cards on load
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Animate chart cards
            const chartCards = document.querySelectorAll('.chart-card');
            chartCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateX(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateX(0)';
                }, (index + statCards.length) * 100);
            });

            // Animate table rows
            const tableRows = document.querySelectorAll('.stats-table tbody tr');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                setTimeout(() => {
                    row.style.transition = 'all 0.3s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateX(0)';
                }, (index + statCards.length + chartCards.length) * 50);
            });
        });
    </script>
</body>
</html><?php /**PATH C:\Users\johnw\OneDrive\Documentos\interface\sms\sms-platform\sms-platform\resources\views/statistics.blade.php ENDPATH**/ ?>