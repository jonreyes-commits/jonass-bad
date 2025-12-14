<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VacciTrack - Vaccine Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --secondary-blue: #3b82f6;
            --light-blue: #dbeafe;
            --dark-blue: #1e40af;
            --accent-blue: #60a5fa;
            --success-green: #10b981;
            --warning-orange: #f59e0b;
            --danger-red: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(180deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            padding: 2rem 0;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            color: white;
        }

        .sidebar-brand i {
            font-size: 2rem;
        }

        .sidebar-brand-text h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .sidebar-brand-text p {
            font-size: 0.75rem;
            margin: 0;
            opacity: 0.8;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            font-weight: 500;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .sidebar-menu a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: white;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .sidebar-menu a.active::before {
            opacity: 1;
        }

        .sidebar-menu a i {
            font-size: 1.25rem;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .page-title-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin: 0;
        }

        .page-subtitle {
            font-size: 0.9rem;
            color: #64748b;
            margin: 0;
        }

        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .notification-btn {
            position: relative;
            background: #f1f5f9;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--dark-blue);
        }

        .notification-btn:hover {
            background: var(--light-blue);
            transform: scale(1.1);
        }

        .notification-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background: var(--danger-red);
            color: white;
            font-size: 0.7rem;
            padding: 0.15rem 0.4rem;
            border-radius: 10px;
            font-weight: 600;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .user-profile:hover {
            background: #f1f5f9;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            color: var(--dark-blue);
            font-size: 0.95rem;
        }

        .user-role {
            font-size: 0.8rem;
            color: #64748b;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1rem;
        }

        /* Dashboard Content */
        .dashboard-content {
            padding: 2rem;
        }

        /* Stat Cards */
        .stat-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border-left: 4px solid;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-card.blue {
            border-color: var(--primary-blue);
        }

        .stat-card.green {
            border-color: var(--success-green);
        }

        .stat-card.orange {
            border-color: var(--warning-orange);
        }

        .stat-card.red {
            border-color: var(--danger-red);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .stat-title {
            font-size: 0.9rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #10b981, #34d399);
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
        }

        .stat-icon.red {
            background: linear-gradient(135deg, #ef4444, #f87171);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 0.5rem;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
        }

        .stat-trend.up {
            color: var(--success-green);
        }

        .stat-trend.down {
            color: var(--danger-red);
        }

        /* Inventory Grid */
        .inventory-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .inventory-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border-top: 4px solid;
        }

        .inventory-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .inventory-card.pfizer {
            border-color: var(--primary-blue);
        }

        .inventory-card.moderna {
            border-color: var(--success-green);
        }

        .inventory-card.influenza {
            border-color: var(--warning-orange);
        }

        .inventory-card.hepatitis {
            border-color: #9333ea;
        }

        .inventory-card.mmr {
            border-color: var(--danger-red);
        }

        .inventory-card.varicella {
            border-color: #06b6d4;
        }

        .inventory-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .vaccine-info h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 0.25rem;
        }

        .vaccine-info p {
            font-size: 0.85rem;
            color: #64748b;
            margin: 0;
        }

        .vaccine-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .vaccine-icon.pfizer {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        }

        .vaccine-icon.moderna {
            background: linear-gradient(135deg, #10b981, #34d399);
        }

        .vaccine-icon.influenza {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
        }

        .vaccine-icon.hepatitis {
            background: linear-gradient(135deg, #9333ea, #a855f7);
        }

        .vaccine-icon.mmr {
            background: linear-gradient(135deg, #ef4444, #f87171);
        }

        .vaccine-icon.varicella {
            background: linear-gradient(135deg, #06b6d4, #22d3ee);
        }

        .inventory-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #94a3b8;
            text-transform: uppercase;
            font-weight: 600;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-blue);
        }

        .stock-bar {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }

        .stock-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s ease;
        }

        .stock-fill.high {
            background: linear-gradient(90deg, var(--success-green), #34d399);
        }

        .stock-fill.medium {
            background: linear-gradient(90deg, var(--warning-orange), #fbbf24);
        }

        .stock-fill.low {
            background: linear-gradient(90deg, var(--danger-red), #f87171);
        }

        .stock-status {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-badge.high {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .status-badge.medium {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .status-badge.low {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .inventory-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-action {
            flex: 1;
            padding: 0.75rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .btn-restock {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .btn-restock:hover {
            background: var(--primary-blue);
            color: white;
        }

        .btn-details {
            background: rgba(100, 116, 139, 0.1);
            color: #64748b;
        }

        .btn-details:hover {
            background: #64748b;
            color: white;
        }

        /* Action Buttons */
        .top-actions {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        .btn-secondary {
            background: white;
            color: var(--dark-blue);
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-secondary:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 2rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-blue);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .modal-close {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: #f1f5f9;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            background: var(--danger-red);
            color: white;
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-280px);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .stat-cards {
                grid-template-columns: 1fr;
            }

            .inventory-grid {
                grid-template-columns: 1fr;
            }

            .top-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-shield-virus"></i>
            <div class="sidebar-brand-text">
                <h2>VacciTrack</h2>
                <p>Admin Panel</p>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ url('admindashboard/') }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ url('admindashboard/patient-management') }}">
                    <i class="fas fa-users"></i>
                    <span>Patient Management</span>
                </a>
            </li>
            <li>
                <a href="{{ url('admindashboard/vaccination-records') }}">
                    <i class="fas fa-syringe"></i>
                    <span>Vaccination Records</span>
                </a>
            </li>
            <li>
                <a href="{{ url('admindashboard/appointments') }}">
                    <i class="fas fa-calendar-check"></i>
                    <span>Appointments</span>
                </a>
            </li>
            <li>
                <a href="{{ url('admindashboard/healthcare-providers') }}">
                    <i class="fas fa-user-md"></i>
                    <span>Healthcare Providers</span>
                </a>
            </li>
            <li>
                <a href="{{ url('admindashboard/vaccine-inventory') }}" class="active">
                    <i class="fas fa-vials"></i>
                    <span>Vaccine Inventory</span>
                </a>
            </li>
            <li>
                <a href="{{ url('admindashboard/reports-analytics') }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Reports & Analytics</span>
                </a>
            </li>
            <li>
                <a href="{{ url('admindashboard/notifications') }}">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                </a>
            </li>
            <li>
                <a href="{{ url('admindashboard/settings') }}">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
            <li>
                <a href="{{ url('admindashboard/help-support') }}">
                    <i class="fas fa-life-ring"></i>
                    <span>Help & Support</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.logout') }}">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title-section">
                <div>
                    <h1 class="page-title">Vaccine Inventory</h1>
                    <p class="page-subtitle">Monitor and manage vaccine stock levels</p>
                </div>
            </div>
            <div class="top-bar-right">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">5</span>
                </button>
                <div class="user-profile">
                    <div class="user-info">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">{{ Auth::user()->role }}</div>
                    </div>
                    <div class="user-avatar">AU</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Stat Cards -->
            <div class="stat-cards">
                <div class="stat-card blue">
                    <div class="stat-header">
                        <span class="stat-title">Total Vaccines</span>
                        <div class="stat-icon blue">
                            <i class="fas fa-vials"></i>
                        </div>
                    </div>
                    <div class="stat-value">34,567</div>
                    <div class="stat-trend up">
                        <i class="fas fa-arrow-up"></i>
                        <span>6 vaccine types</span>
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="stat-header">
                        <span class="stat-title">In Stock</span>
                        <div class="stat-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value">28,945</div>
                    <div class="stat-trend up">
                        <i class="fas fa-arrow-up"></i>
                        <span>83.7% available</span>
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-header">
                        <span class="stat-title">Low Stock</span>
                        <div class="stat-icon orange">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="stat-value">2</div>
                    <div class="stat-trend down">
                        <i class="fas fa-arrow-down"></i>
                        <span>Requires attention</span>
                    </div>
                </div>

                <div class="stat-card red">
                    <div class="stat-header">
                        <span class="stat-title">Expiring Soon</span>
                        <div class="stat-icon red">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="stat-value">847</div>
                    <div class="stat-trend down">
                        <i class="fas fa-arrow-down"></i>
                        <span>Within 30 days</span>
                    </div>
                </div>
            </div>

            <!-- Top Actions -->
            <div class="top-actions">
                <button class="btn-primary" onclick="openAddModal()">
                    <i class="fas fa-plus"></i>
                    Add New Vaccine
                </button>
                <button class="btn-secondary" onclick="openRestockModal()">
                    <i class="fas fa-box"></i>
                    Bulk Restock
                </button>
                <button class="btn-secondary">
                    <i class="fas fa-file-export"></i>
                    Export Report
                </button>
            </div>

            <!-- Inventory Grid -->
            <div class="inventory-grid">
                <!-- Pfizer -->
                <div class="inventory-card pfizer">
                    <div class="inventory-header">
                        <div class="vaccine-info">
                            <h3>Pfizer-BioNTech</h3>
                            <p>COVID-19 Vaccine</p>
                        </div>
                        <div class="vaccine-icon pfizer">
                            <i class="fas fa-syringe"></i>
                        </div>
                    </div>

                    <div class="inventory-stats">
                        <div class="stat-item">
                            <span class="stat-label">In Stock</span>
                            <span class="stat-number">8,450</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Reserved</span>
                            <span class="stat-number">1,245</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Used Today</span>
                            <span class="stat-number">127</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Expiring</span>
                            <span class="stat-number">245</span>
                        </div>
                    </div>

                    <div class="stock-status">
                        <span class="status-badge high">
                            <i class="fas fa-circle"></i>
                            In Stock
                        </span>
                        <span style="font-size: 0.85rem; color: #64748b;">84.5%</span>
                    </div>

                    <div class="stock-bar">
                        <div class="stock-fill high" style="width: 84.5%;"></div>
                    </div>

                    <div class="inventory-actions">
                        <button class="btn-action btn-restock" onclick="openRestockModal()">
                            <i class="fas fa-plus"></i>
                            Restock
                        </button>
                        <button class="btn-action btn-details">
                            <i class="fas fa-info-circle"></i>
                            Details
                        </button>
                    </div>
                </div>

                <!-- Moderna -->
                <div class="inventory-card moderna">
                    <div class="inventory-header">
                        <div class="vaccine-info">
                            <h3>Moderna</h3>
                            <p>COVID-19 Vaccine</p>
                        </div>
                        <div class="vaccine-icon moderna">
                            <i class="fas fa-syringe"></i>
                        </div>
                    </div>

                    <div class="inventory-stats">
                        <div class="stat-item">
                            <span class="stat-label">In Stock</span>
                            <span class="stat-number">6,780</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Reserved</span>
                            <span class="stat-number">987</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Used Today</span>
                            <span class="stat-number">98</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Expiring</span>
                            <span class="stat-number">189</span>
                        </div>
                    </div>

                    <div class="stock-status">
                        <span class="status-badge high">
                            <i class="fas fa-circle"></i>
                            In Stock
                        </span>
                        <span style="font-size: 0.85rem; color: #64748b;">67.8%</span>
                    </div>

                    <div class="stock-bar">
                        <div class="stock-fill high" style="width: 67.8%;"></div>
                    </div>

                    <div class="inventory-actions">
                        <button class="btn-action btn-restock" onclick="openRestockModal()">
                            <i class="fas fa-plus"></i>
                            Restock
                        </button>
                        <button class="btn-action btn-details">
                            <i class="fas fa-info-circle"></i>
                            Details
                        </button>
                    </div>
                </div>

                <!-- Influenza -->
                <div class="inventory-card influenza">
                    <div class="inventory-header">
                        <div class="vaccine-info">
                            <h3>Influenza</h3>
                            <p>Seasonal Flu Vaccine</p>
                        </div>
                        <div class="vaccine-icon influenza">
                            <i class="fas fa-syringe"></i>
                        </div>
                    </div>

                    <div class="inventory-stats">
                        <div class="stat-item">
                            <span class="stat-label">In Stock</span>
                            <span class="stat-number">4,520</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Reserved</span>
                            <span class="stat-number">645</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Used Today</span>
                            <span class="stat-number">76</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Expiring</span>
                            <span class="stat-number">156</span>
                        </div>
                    </div>

                    <div class="stock-status">
                        <span class="status-badge medium">
                            <i class="fas fa-circle"></i>
                            Medium Stock
                        </span>
                        <span style="font-size: 0.85rem; color: #64748b;">45.2%</span>
                    </div>

                    <div class="stock-bar">
                        <div class="stock-fill medium" style="width: 45.2%;"></div>
                    </div>

                    <div class="inventory-actions">
                        <button class="btn-action btn-restock" onclick="openRestockModal()">
                            <i class="fas fa-plus"></i>
                            Restock
                        </button>
                        <button class="btn-action btn-details">
                            <i class="fas fa-info-circle"></i>
                            Details
                        </button>
                    </div>
                </div>

                <!-- Hepatitis B -->
                <div class="inventory-card hepatitis">
                    <div class="inventory-header">
                        <div class="vaccine-info">
                            <h3>Hepatitis B</h3>
                            <p>Hepatitis Vaccine</p>
                        </div>
                        <div class="vaccine-icon hepatitis">
                            <i class="fas fa-syringe"></i>
                        </div>
                    </div>

                    <div class="inventory-stats">
                        <div class="stat-item">
                            <span class="stat-label">In Stock</span>
                            <span class="stat-number">3,245</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Reserved</span>
                            <span class="stat-number">423</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Used Today</span>
                            <span class="stat-number">54</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Expiring</span>
                            <span class="stat-number">98</span>
                        </div>
                    </div>

                    <div class="stock-status">
                        <span class="status-badge medium">
                            <i class="fas fa-circle"></i>
                            Medium Stock
                        </span>
                        <span style="font-size: 0.85rem; color: #64748b;">32.5%</span>
                    </div>

                    <div class="stock-bar">
                        <div class="stock-fill medium" style="width: 32.5%;"></div>
                    </div>

                    <div class="inventory-actions">
                        <button class="btn-action btn-restock" onclick="openRestockModal()">
                            <i class="fas fa-plus"></i>
                            Restock
                        </button>
                        <button class="btn-action btn-details">
                            <i class="fas fa-info-circle"></i>
                            Details
                        </button>
                    </div>
                </div>

                <!-- MMR -->
                <div class="inventory-card mmr">
                    <div class="inventory-header">
                        <div class="vaccine-info">
                            <h3>MMR</h3>
                            <p>Measles, Mumps, Rubella</p>
                        </div>
                        <div class="vaccine-icon mmr">
                            <i class="fas fa-syringe"></i>
                        </div>
                    </div>

                    <div class="inventory-stats">
                        <div class="stat-item">
                            <span class="stat-label">In Stock</span>
                            <span class="stat-number">1,450</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Reserved</span>
                            <span class="stat-number">234</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Used Today</span>
                            <span class="stat-number">32</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Expiring</span>
                            <span class="stat-number">87</span>
                        </div>
                    </div>

                    <div class="stock-status">
                        <span class="status-badge low">
                            <i class="fas fa-circle"></i>
                            Low Stock
                        </span>
                        <span style="font-size: 0.85rem; color: #64748b;">14.5%</span>
                    </div>

                    <div class="stock-bar">
                        <div class="stock-fill low" style="width: 14.5%;"></div>
                    </div>

                    <div class="inventory-actions">
                        <button class="btn-action btn-restock" onclick="openRestockModal()">
                            <i class="fas fa-plus"></i>
                            Restock
                        </button>
                        <button class="btn-action btn-details">
                            <i class="fas fa-info-circle"></i>
                            Details
                        </button>
                    </div>
                </div>

                <!-- Varicella -->
                <div class="inventory-card varicella">
                    <div class="inventory-header">
                        <div class="vaccine-info">
                            <h3>Varicella</h3>
                            <p>Chickenpox Vaccine</p>
                        </div>
                        <div class="vaccine-icon varicella">
                            <i class="fas fa-syringe"></i>
                        </div>
                    </div>

                    <div class="inventory-stats">
                        <div class="stat-item">
                            <span class="stat-label">In Stock</span>
                            <span class="stat-number">890</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Reserved</span>
                            <span class="stat-number">156</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Used Today</span>
                            <span class="stat-number">18</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Expiring</span>
                            <span class="stat-number">72</span>
                        </div>
                    </div>

                    <div class="stock-status">
                        <span class="status-badge low">
                            <i class="fas fa-circle"></i>
                            Low Stock
                        </span>
                        <span style="font-size: 0.85rem; color: #64748b;">8.9%</span>
                    </div>

                    <div class="stock-bar">
                        <div class="stock-fill low" style="width: 8.9%;"></div>
                    </div>

                    <div class="inventory-actions">
                        <button class="btn-action btn-restock" onclick="openRestockModal()">
                            <i class="fas fa-plus"></i>
                            Restock
                        </button>
                        <button class="btn-action btn-details">
                            <i class="fas fa-info-circle"></i>
                            Details
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Restock Modal -->
    <div class="modal" id="restockModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-box"></i>
                    Restock Vaccine
                </h3>
                <button class="modal-close" onclick="closeRestockModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group">
                        <label>Vaccine Type</label>
                        <select class="form-control" required>
                            <option value="">Select vaccine...</option>
                            <option>Pfizer-BioNTech</option>
                            <option>Moderna</option>
                            <option>Influenza</option>
                            <option>Hepatitis B</option>
                            <option>MMR</option>
                            <option>Varicella</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Quantity</label>
                                <input type="number" class="form-control" placeholder="Enter quantity" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Lot Number</label>
                                <input type="text" class="form-control" placeholder="Enter lot number" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Manufacture Date</label>
                                <input type="date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Expiration Date</label>
                                <input type="date" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Supplier</label>
                        <input type="text" class="form-control" placeholder="Enter supplier name" required>
                    </div>

                    <div class="form-group">
                        <label>Storage Location</label>
                        <select class="form-control" required>
                            <option value="">Select location...</option>
                            <option>Refrigerator A1</option>
                            <option>Refrigerator A2</option>
                            <option>Freezer B1</option>
                            <option>Freezer B2</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Notes</label>
                        <textarea class="form-control" rows="3" placeholder="Any additional notes..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeRestockModal()">Cancel</button>
                <button class="btn-primary">
                    <i class="fas fa-check"></i>
                    Confirm Restock
                </button>
            </div>
        </div>
    </div>

    <!-- Add Vaccine Modal -->
    <div class="modal" id="addModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-plus-circle"></i>
                    Add New Vaccine Type
                </h3>
                <button class="modal-close" onclick="closeAddModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group">
                        <label>Vaccine Name</label>
                        <input type="text" class="form-control" placeholder="Enter vaccine name" required>
                    </div>

                    <div class="form-group">
                        <label>Vaccine Type</label>
                        <input type="text" class="form-control" placeholder="e.g., COVID-19, Flu, etc." required>
                    </div>

                    <div class="form-group">
                        <label>Initial Quantity</label>
                        <input type="number" class="form-control" placeholder="Enter initial quantity" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Storage Temperature</label>
                                <select class="form-control" required>
                                    <option value="">Select temperature...</option>
                                    <option>-80°C to -60°C</option>
                                    <option>-25°C to -15°C</option>
                                    <option>2°C to 8°C</option>
                                    <option>Room Temperature</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Shelf Life (months)</label>
                                <input type="number" class="form-control" placeholder="Enter shelf life" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Manufacturer</label>
                        <input type="text" class="form-control" placeholder="Enter manufacturer name" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" rows="3" placeholder="Enter vaccine description..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeAddModal()">Cancel</button>
                <button class="btn-primary">
                    <i class="fas fa-save"></i>
                    Add Vaccine
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Modal Functions
        function openRestockModal() {
            document.getElementById('restockModal').classList.add('show');
        }

        function closeRestockModal() {
            document.getElementById('restockModal').classList.remove('show');
        }

        function openAddModal() {
            document.getElementById('addModal').classList.add('show');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.remove('show');
        }

        // Close modal on background click
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
        });

        // Confirm Actions
        document.querySelectorAll('.modal-footer .btn-primary').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                alert('Action completed successfully!');
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.classList.remove('show');
                });
            });
        });

        // Details Button
        document.querySelectorAll('.btn-details').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('Viewing vaccine details...');
            });
        });
    </script>
</body>
</html>
