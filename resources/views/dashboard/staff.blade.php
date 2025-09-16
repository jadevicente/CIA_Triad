<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - QuickMart Inventory</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .sidebar.collapsed {
            width: 80px;
        }
        
        .main-content {
            margin-left: 280px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }
        
        .main-content.expanded {
            margin-left: 80px;
        }
        
        .sidebar-brand {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .sidebar-brand h4 {
            color: white;
            font-weight: 700;
            margin: 0;
        }
        
        .sidebar-brand .subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
        }
        
        .sidebar-nav {
            padding: 1rem 0;
        }
        
        .nav-item {
            margin-bottom: 0.2rem;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.9);
            padding: 1rem 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover,
        .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-right: 3px solid white;
        }
        
        .nav-link i {
            width: 20px;
            margin-right: 1rem;
        }
        
        .top-navbar {
            background: white;
            border-bottom: 1px solid #dee2e6;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            margin-left: auto;
        }
        
        .user-avatar {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
        
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
        }
        
        .quick-actions {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        
        .action-btn {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-right: 1rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            color: white;
        }
        
        .action-btn i {
            margin-right: 0.5rem;
        }
        
        .recent-transactions {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .transaction-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .transaction-item:hover {
            background: #f8f9fa;
        }
        
        .transaction-item:last-child {
            border-bottom: none;
        }
        
        .transaction-id {
            font-weight: 600;
            color: #333;
        }
        
        .transaction-details {
            color: #666;
            font-size: 0.9rem;
        }
        
        .transaction-amount {
            font-weight: 700;
            color: #28a745;
            font-size: 1.1rem;
        }
        
        .toggle-sidebar {
            background: none;
            border: none;
            color: #666;
            font-size: 1.2rem;
            margin-right: 1rem;
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 1.5rem;
        }

        .shift-info {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .pos-shortcut {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .pos-shortcut:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.3);
        }

        .pos-shortcut h4 {
            margin: 0;
            font-weight: 700;
        }

        .pos-shortcut p {
            margin: 0.5rem 0;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4><i class="fas fa-store"></i> QuickMart</h4>
            <div class="subtitle">Staff Panel</div>
        </div>
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="/staff/dashboard" class="nav-link active">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/sales/create" class="nav-link">
                        <i class="fas fa-cash-register"></i>
                        <span>Point of Sale</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/inventory" class="nav-link">
                        <i class="fas fa-boxes"></i>
                        <span>View Inventory</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/sales/history" class="nav-link">
                        <i class="fas fa-receipt"></i>
                        <span>Transaction History</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/staff/reports" class="nav-link">
                        <i class="fas fa-chart-line"></i>
                        <span>My Reports</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- Logout Button -->
        <div style="position: absolute; bottom: 2rem; left: 1.5rem; right: 1.5rem;">
            <form method="POST" action="/logout">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <button type="submit" class="nav-link w-100 text-start border-0" style="background: none;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <button class="toggle-sidebar" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <h1 class="page-title">Staff Dashboard</h1>
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <div class="fw-bold">Store Staff</div>
                    <small class="text-muted">Cashier</small>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="container-fluid p-4">
            <!-- Welcome Message -->
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-clock me-2"></i>
                Welcome back, Store Staff! Your shift started at 08:30 AM. Have a productive day!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

            <!-- Shift Information -->
            <div class="shift-info">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-2"><i class="fas fa-clock me-2"></i>Current Shift Information</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Shift Start:</strong><br>
                                08:30 AM
                            </div>
                            <div class="col-md-4">
                                <strong>Hours Worked:</strong><br>
                                3h 45min
                            </div>
                            <div class="col-md-4">
                                <strong>Status:</strong><br>
                                <span class="badge bg-light text-dark">On Duty</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="display-6 fw-bold">12:15 PM</div>
                        <div>Monday, September 15, 2025</div>
                    </div>
                </div>
            </div>

            <!-- POS Quick Access -->
            <a href="/sales/create" class="text-decoration-none">
                <div class="pos-shortcut">
                    <i class="fas fa-cash-register fa-3x mb-3"></i>
                    <h4>Start New Sale</h4>
                    <p>Click here to process customer transactions</p>
                    <div class="badge bg-light text-dark">Quick Access</div>
                </div>
            </a>

            <!-- Dashboard Statistics -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(40, 167, 69, 0.1); color: #28a745;">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="stat-value">12</div>
                    <p class="stat-label">Today's Transactions</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(0, 123, 255, 0.1); color: #007bff;">
                        <i class="fas fa-peso-sign"></i>
                    </div>
                    <div class="stat-value">₱2,450</div>
                    <p class="stat-label">Today's Sales</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(255, 193, 7, 0.1); color: #ffc107;">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-value">48</div>
                    <p class="stat-label">Items Sold</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(220, 53, 69, 0.1); color: #dc3545;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-value">3</div>
                    <p class="stat-label">Low Stock Alerts</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h5 class="mb-3"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                <a href="/sales/create" class="action-btn">
                    <i class="fas fa-plus"></i>
                    New Transaction
                </a>
                <a href="/inventory" class="action-btn">
                    <i class="fas fa-search"></i>
                    Check Stock
                </a>
                <a href="/sales/history" class="action-btn">
                    <i class="fas fa-history"></i>
                    View History
                </a>
                <a href="/staff/reports" class="action-btn">
                    <i class="fas fa-chart-bar"></i>
                    My Performance
                </a>
            </div>

            <!-- Recent Transactions -->
            <div class="recent-transactions">
                <h5 class="mb-3"><i class="fas fa-receipt me-2"></i>Recent Transactions</h5>
                <div class="transaction-item">
                    <div>
                        <div class="transaction-id">#TXN001</div>
                        <div class="transaction-details">3 items • 12:00 PM</div>
                    </div>
                    <div class="transaction-amount">₱125.50</div>
                </div>
                <div class="transaction-item">
                    <div>
                        <div class="transaction-id">#TXN002</div>
                        <div class="transaction-details">2 items • 11:30 AM</div>
                    </div>
                    <div class="transaction-amount">₱89.25</div>
                </div>
                <div class="transaction-item">
                    <div>
                        <div class="transaction-id">#TXN003</div>
                        <div class="transaction-details">5 items • 11:15 AM</div>
                    </div>
                    <div class="transaction-amount">₱234.75</div>
                </div>
                <div class="transaction-item">
                    <div>
                        <div class="transaction-id">#TXN004</div>
                        <div class="transaction-details">1 item • 11:00 AM</div>
                    </div>
                    <div class="transaction-amount">₱45.00</div>
                </div>
                <div class="transaction-item">
                    <div>
                        <div class="transaction-id">#TXN005</div>
                        <div class="transaction-details">4 items • 10:45 AM</div>
                    </div>
                    <div class="transaction-amount">₱187.90</div>
                </div>
                <div class="text-center mt-3">
                    <a href="/sales/history" class="btn btn-outline-success">
                        <i class="fas fa-list me-2"></i>View All Transactions
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }

        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', { 
                hour12: true, 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            const dateString = now.toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            
            const timeDisplay = document.querySelector('.display-6');
            const dateDisplay = timeDisplay.nextElementSibling;
            
            if (timeDisplay) timeDisplay.textContent = timeString;
            if (dateDisplay) dateDisplay.textContent = dateString;
        }

        // Update time every minute
        updateTime();
        setInterval(updateTime, 60000);

        // Add active class to current page nav link
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    navLinks.forEach(l => l.classList.remove('active'));
                    link.classList.add('active');
                }
            });
        });

        // Keyboard shortcuts for staff
        document.addEventListener('keydown', function(e) {
            // F1 - New Sale
            if (e.key === 'F1') {
                e.preventDefault();
                window.location.href = '/sales/create';
            }
            // F2 - Check Inventory
            if (e.key === 'F2') {
                e.preventDefault();
                window.location.href = '/inventory';
            }
            // F3 - Transaction History
            if (e.key === 'F3') {
                e.preventDefault();
                window.location.href = '/sales/history';
            }
        });

        // Show keyboard shortcut tooltip
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>