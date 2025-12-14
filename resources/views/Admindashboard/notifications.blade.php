<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VacciTrack - Notifications</title>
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
            --info-cyan: #06b6d4;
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

        /* Stats Row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }

        .stat-card.blue::before {
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
        }

        .stat-card.red::before {
            background: linear-gradient(90deg, var(--danger-red), #f87171);
        }

        .stat-card.orange::before {
            background: linear-gradient(90deg, var(--warning-orange), #fbbf24);
        }

        .stat-card.cyan::before {
            background: linear-gradient(90deg, var(--info-cyan), #22d3ee);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-icon.blue {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .stat-icon.red {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .stat-icon.orange {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .stat-icon.cyan {
            background: rgba(6, 182, 212, 0.1);
            color: var(--info-cyan);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #64748b;
            font-weight: 500;
        }

        /* Notifications Section */
        .notifications-section {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 2rem;
        }

        .notifications-main {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin: 0;
        }

        .notification-actions {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .action-btn.primary {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .action-btn.secondary {
            background: rgba(100, 116, 139, 0.1);
            color: #64748b;
        }

        .action-btn:hover {
            transform: scale(1.05);
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 0.5rem;
        }

        .filter-tab {
            padding: 0.75rem 1.5rem;
            border: none;
            background: transparent;
            color: #64748b;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            border-radius: 8px 8px 0 0;
            transition: all 0.3s ease;
            position: relative;
        }

        .filter-tab:hover {
            background: #f8fafc;
            color: var(--primary-blue);
        }

        .filter-tab.active {
            color: var(--primary-blue);
            background: rgba(37, 99, 235, 0.05);
        }

        .filter-tab.active::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--primary-blue);
        }

        /* Notification Items */
        .notification-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .notification-item {
            display: flex;
            gap: 1rem;
            padding: 1.25rem;
            border-radius: 12px;
            background: #f8fafc;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .notification-item:hover {
            background: #f1f5f9;
            transform: translateX(5px);
        }

        .notification-item.unread {
            background: rgba(37, 99, 235, 0.05);
            border-left: 4px solid var(--primary-blue);
        }

        .notification-item.unread::before {
            content: '';
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--primary-blue);
        }

        .notification-icon-wrapper {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .notification-icon-wrapper.success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .notification-icon-wrapper.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .notification-icon-wrapper.danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .notification-icon-wrapper.info {
            background: rgba(6, 182, 212, 0.1);
            color: var(--info-cyan);
        }

        .notification-content {
            flex: 1;
        }

        .notification-title {
            font-weight: 700;
            color: var(--dark-blue);
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .notification-message {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 0.5rem;
            line-height: 1.5;
        }

        .notification-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.8rem;
            color: #94a3b8;
        }

        .notification-meta i {
            font-size: 0.75rem;
        }

        /* Sidebar Panel */
        .notifications-sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .sidebar-panel {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 1rem;
        }

        /* Settings Panel */
        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .setting-item:last-child {
            border-bottom: none;
        }

        .setting-info {
            flex: 1;
        }

        .setting-label {
            font-weight: 600;
            color: var(--dark-blue);
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .setting-desc {
            font-size: 0.8rem;
            color: #64748b;
        }

        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            width: 50px;
            height: 26px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: 0.4s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        .toggle-switch input:checked + .toggle-slider {
            background-color: var(--primary-blue);
        }

        .toggle-switch input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }

        /* Quick Actions */
        .quick-action {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 10px;
            background: #f8fafc;
            margin-bottom: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quick-action:hover {
            background: var(--light-blue);
        }

        .quick-action-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            background: white;
            color: var(--primary-blue);
        }

        .quick-action-text {
            flex: 1;
            font-weight: 600;
            color: var(--dark-blue);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .notifications-section {
                grid-template-columns: 1fr;
            }

            .notifications-sidebar {
                grid-template-columns: repeat(2, 1fr);
                flex-direction: row;
            }
        }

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

            .stats-row {
                grid-template-columns: 1fr;
            }

            .notifications-sidebar {
                grid-template-columns: 1fr;
                flex-direction: column;
            }

            .filter-tabs {
                overflow-x: auto;
                flex-wrap: nowrap;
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
                <a href="{{ url('admindashboard/vaccine-inventory') }}">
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
                <a href="{{ url('admindashboard/notifications') }}" class="active">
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
                    <h1 class="page-title">{{ Auth::user()->name }}</h1>
                    <p class="page-subtitle">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <div class="top-bar-right">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">24</span>
                </button>
                <div class="user-profile">
                    <div class="user-info">
                        <div class="user-name">Admin User</div>
                        <div class="user-role">System Administrator</div>
                    </div>
                    <div class="user-avatar">AU</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-card blue">
                    <div class="stat-header">
                        <div class="stat-icon blue">
                            <i class="fas fa-bell"></i>
                        </div>
                    </div>
                    <div class="stat-value">24</div>
                    <div class="stat-label">Total Notifications</div>
                </div>

                <div class="stat-card red">
                    <div class="stat-header">
                        <div class="stat-icon red">
                            <i class="fas fa-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value">12</div>
                    <div class="stat-label">Unread</div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-header">
                        <div class="stat-icon orange">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="stat-value">5</div>
                    <div class="stat-label">Urgent</div>
                </div>

                <div class="stat-card cyan">
                    <div class="stat-header">
                        <div class="stat-icon cyan">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="stat-value">3</div>
                    <div class="stat-label">Today</div>
                </div>
            </div>

            <!-- Notifications Section -->
            <div class="notifications-section">
                <!-- Main Notifications -->
                <div class="notifications-main">
                    <div class="section-header">
                        <h2 class="section-title">All Notifications</h2>
                        <div class="notification-actions">
                            <button class="action-btn primary">
                                <i class="fas fa-check-double"></i> Mark all read
                            </button>
                            <button class="action-btn secondary">
                                <i class="fas fa-trash"></i> Clear all
                            </button>
                        </div>
                    </div>

                    <!-- Filter Tabs -->
                    <div class="filter-tabs">
                        <button class="filter-tab active">All</button>
                        <button class="filter-tab">Unread</button>
                        <button class="filter-tab">Urgent</button>
                        <button class="filter-tab">System</button>
                        <button class="filter-tab">Appointments</button>
                    </div>

                    <!-- Notification List -->
                    <div class="notification-list">
                        <!-- Notification 1 -->
                        <div class="notification-item unread">
                            <div class="notification-icon-wrapper danger">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">Low Vaccine Stock Alert</div>
                                <div class="notification-message">
                                    Pfizer COVID-19 vaccine stock is critically low (15 doses remaining). Immediate restocking required.
                                </div>
                                <div class="notification-meta">
                                    <span><i class="fas fa-clock"></i> 5 minutes ago</span>
                                    <span><i class="fas fa-tag"></i> Urgent</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notification 2 -->
                        <div class="notification-item unread">
                            <div class="notification-icon-wrapper warning">
                                <i class="fas fa-calendar-times"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">Appointment Cancellation</div>
                                <div class="notification-message">
                                    Patient John Smith cancelled appointment scheduled for Dec 5, 2025 at 2:00 PM.
                                </div>
                                <div class="notification-meta">
                                    <span><i class="fas fa-clock"></i> 15 minutes ago</span>
                                    <span><i class="fas fa-tag"></i> Appointments</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notification 3 -->
                        <div class="notification-item unread">
                            <div class="notification-icon-wrapper success">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">New Patient Registered</div>
                                <div class="notification-message">
                                    Sarah Johnson has been successfully registered in the system. Patient ID: PAT-2025-1847
                                </div>
                                <div class="notification-meta">
                                    <span><i class="fas fa-clock"></i> 1 hour ago</span>
                                    <span><i class="fas fa-tag"></i> System</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notification 4 -->
                        <div class="notification-item unread">
                            <div class="notification-icon-wrapper info">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">Monthly Report Generated</div>
                                <div class="notification-message">
                                    November 2025 vaccination report is ready for review. 2,847 vaccinations administered.
                                </div>
                                <div class="notification-meta">
                                    <span><i class="fas fa-clock"></i> 2 hours ago</span>
                                    <span><i class="fas fa-tag"></i> Reports</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notification 5 -->
                        <div class="notification-item">
                            <div class="notification-icon-wrapper warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">Upcoming Appointments</div>
                                <div class="notification-message">
                                    You have 12 scheduled appointments for tomorrow, Dec 6, 2025.
                                </div>
                                <div class="notification-meta">
                                    <span><i class="fas fa-clock"></i> 3 hours ago</span>
                                    <span><i class="fas fa-tag"></i> Appointments</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notification 6 -->
                        <div class="notification-item">
                            <div class="notification-icon-wrapper danger">
                                <i class="fas fa-calendar-exclamation"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">Vaccine Expiration Alert</div>
                                <div class="notification-message">
                                    45 doses of Moderna vaccine will expire within the next 7 days. Please prioritize usage.
                                </div>
                                <div class="notification-meta">
                                    <span><i class="fas fa-clock"></i> 5 hours ago</span>
                                    <span><i class="fas fa-tag"></i> Urgent</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notification 7 -->
                        <div class="notification-item">
                            <div class="notification-icon-wrapper success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">System Backup Completed</div>
                                <div class="notification-message">
                                    Daily system backup completed successfully. All data securely backed up at 2:00 AM.
                                </div>
                                <div class="notification-meta">
                                    <span><i class="fas fa-clock"></i> 6 hours ago</span>
                                    <span><i class="fas fa-tag"></i> System</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notification 8 -->
                        <div class="notification-item">
                            <div class="notification-icon-wrapper info">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">Healthcare Provider Update</div>
                                <div class="notification-message">
                                    Dr. Michael Brown updated availability schedule for next week.
                                </div>
                                <div class="notification-meta">
                                    <span><i class="fas fa-clock"></i> Yesterday</span>
                                    <span><i class="fas fa-tag"></i> Providers</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notification 9 -->
                        <div class="notification-item">
                            <div class="notification-icon-wrapper success">
                                <i class="fas fa-syringe"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">Vaccination Milestone Reached</div>
                                <div class="notification-message">
                                    Congratulations! VacciTrack has successfully administered 50,000 vaccinations.
                                </div>
                                <div class="notification-meta">
                                    <span><i class="fas fa-clock"></i> 2 days ago</span>
                                    <span><i class="fas fa-tag"></i> Achievement</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notification 10 -->
                        <div class="notification-item">
                            <div class="notification-icon-wrapper warning">
                                <i class="fas fa-tools"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">Scheduled Maintenance</div>
                                <div class="notification-message">
                                    System maintenance scheduled for Dec 10, 2025 from 12:00 AM to 4:00 AM.
                                </div>
                                <div class="notification-meta">
                                    <span><i class="fas fa-clock"></i> 3 days ago</span>
                                    <span><i class="fas fa-tag"></i> System</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Panels -->
                <div class="notifications-sidebar">
                    <!-- Notification Settings -->
                    <div class="sidebar-panel">
                        <h3 class="panel-title">Notification Settings</h3>
                        
                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Email Notifications</div>
                                <div class="setting-desc">Receive alerts via email</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Push Notifications</div>
                                <div class="setting-desc">Browser push alerts</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Urgent Alerts</div>
                                <div class="setting-desc">Critical system alerts</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Sound Effects</div>
                                <div class="setting-desc">Audio notification sounds</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="sidebar-panel">
                        <h3 class="panel-title">Quick Actions</h3>
                        
                        <div class="quick-action">
                            <div class="quick-action-icon">
                                <i class="fas fa-filter"></i>
                            </div>
                            <span class="quick-action-text">Filter Notifications</span>
                        </div>

                        <div class="quick-action">
                            <div class="quick-action-icon">
                                <i class="fas fa-download"></i>
                            </div>
                            <span class="quick-action-text">Export Notifications</span>
                        </div>

                        <div class="quick-action">
                            <div class="quick-action-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <span class="quick-action-text">View History</span>
                        </div>

                        <div class="quick-action">
                            <div class="quick-action-icon">
                                <i class="fas fa-cog"></i>
                            </div>
                            <span class="quick-action-text">Advanced Settings</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Filter Tabs
        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.textContent.toLowerCase();
                console.log('Filtering by:', filter);
            });
        });

        // Mark all as read
        document.querySelector('.action-btn.primary').addEventListener('click', function() {
            document.querySelectorAll('.notification-item.unread').forEach(item => {
                item.classList.remove('unread');
            });
            
            // Update badge
            document.querySelector('.notification-badge').textContent = '0';
            document.querySelector('.stat-card.red .stat-value').textContent = '0';
            
            alert('All notifications marked as read');
        });

        // Clear all notifications
        document.querySelector('.action-btn.secondary').addEventListener('click', function() {
            if (confirm('Are you sure you want to clear all notifications?')) {
                document.querySelector('.notification-list').innerHTML = '<p style="text-align: center; color: #94a3b8; padding: 3rem;">No notifications</p>';
                alert('All notifications cleared');
            }
        });

        // Notification item click
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function() {
                this.classList.remove('unread');
                alert('Notification opened');
            });
        });

        // Quick actions
        document.querySelectorAll('.quick-action').forEach(action => {
            action.addEventListener('click', function() {
                const actionText = this.querySelector('.quick-action-text').textContent;
                alert(`Opening: ${actionText}`);
            });
        });

        // Toggle switches
        document.querySelectorAll('.toggle-switch input').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const label = this.closest('.setting-item').querySelector('.setting-label').textContent;
                const state = this.checked ? 'enabled' : 'disabled';
                console.log(`${label} ${state}`);
            });
        });
    </script>
</body>
</html>
