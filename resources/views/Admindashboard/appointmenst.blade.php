<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VacciTrack - Appointments Management</title>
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

        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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

        .stat-card.green::before {
            background: linear-gradient(90deg, var(--success-green), #34d399);
        }

        .stat-card.orange::before {
            background: linear-gradient(90deg, var(--warning-orange), #fbbf24);
        }

        .stat-card.red::before {
            background: linear-gradient(90deg, var(--danger-red), #f87171);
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

        .stat-icon.green {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .stat-icon.orange {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .stat-icon.red {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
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

        .stat-change {
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .stat-change.positive {
            color: var(--success-green);
        }

        .stat-change.negative {
            color: var(--danger-red);
        }

        /* Filters Section */
        .filters-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .filters-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .filters-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin: 0;
        }

        .btn-new-appointment {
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

        .btn-new-appointment:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        .filters-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
        }

        .filter-input {
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .filter-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Appointments Table */
        .appointments-table-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .table-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin: 0;
        }

        .view-options {
            display: flex;
            gap: 0.5rem;
        }

        .view-btn {
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #64748b;
        }

        .view-btn.active {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }

        .view-btn:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }

        .table-responsive {
            overflow-x: auto;
        }

        .appointments-table {
            width: 100%;
            border-collapse: collapse;
        }

        .appointments-table thead {
            background: #f8fafc;
        }

        .appointments-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--dark-blue);
            font-size: 0.9rem;
            border-bottom: 2px solid #e2e8f0;
            white-space: nowrap;
        }

        .appointments-table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
            font-size: 0.9rem;
        }

        .appointments-table tbody tr {
            transition: all 0.3s ease;
        }

        .appointments-table tbody tr:hover {
            background: #f8fafc;
        }

        .patient-cell {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .patient-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .patient-info {
            display: flex;
            flex-direction: column;
        }

        .patient-name {
            font-weight: 600;
            color: var(--dark-blue);
        }

        .patient-id {
            font-size: 0.8rem;
            color: #94a3b8;
        }

        .status-badge {
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }

        .status-badge.scheduled {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .status-badge.completed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .status-badge.pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .status-badge.cancelled {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .status-badge.no-show {
            background: rgba(100, 116, 139, 0.1);
            color: #64748b;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-icon.view {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .btn-icon.edit {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .btn-icon.delete {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .btn-icon:hover {
            transform: scale(1.1);
        }

        /* Pagination */
        .pagination-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #f1f5f9;
        }

        .pagination-info {
            font-size: 0.9rem;
            color: #64748b;
        }

        .pagination-controls {
            display: flex;
            gap: 0.5rem;
        }

        .page-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-weight: 600;
        }

        .page-btn.active {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }

        .page-btn:hover:not(.active) {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }

        .page-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Calendar View */
        .calendar-view {
            display: none;
            grid-template-columns: repeat(7, 1fr);
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .calendar-view.active {
            display: grid;
        }

        .calendar-day {
            background: #f8fafc;
            border-radius: 10px;
            padding: 1rem;
            min-height: 150px;
        }

        .calendar-day-header {
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 0.75rem;
            font-size: 0.9rem;
        }

        .calendar-appointment {
            background: white;
            border-left: 3px solid var(--primary-blue);
            padding: 0.5rem;
            border-radius: 6px;
            margin-bottom: 0.5rem;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .calendar-appointment:hover {
            transform: translateX(3px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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

            .stats-row {
                grid-template-columns: 1fr;
            }

            .filters-row {
                grid-template-columns: 1fr;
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
                <a href="{{ url('admindashboard/appointments') }}" class="active">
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
                    <h1 class="page-title">{{ Auth::user()->name }}</h1>
                    <p class="page-subtitle">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <div class="top-bar-right">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">8</span>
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
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                    <div class="stat-value">124</div>
                    <div class="stat-label">Total Appointments Today</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 12% from yesterday
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="stat-header">
                        <div class="stat-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value">89</div>
                    <div class="stat-label">Completed</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 71.8% completion rate
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-header">
                        <div class="stat-icon orange">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="stat-value">28</div>
                    <div class="stat-label">Pending Confirmation</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-down"></i> 15% from last week
                    </div>
                </div>

                <div class="stat-card red">
                    <div class="stat-header">
                        <div class="stat-icon red">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value">7</div>
                    <div class="stat-label">Cancelled Today</div>
                    <div class="stat-change negative">
                        <i class="fas fa-arrow-up"></i> 3 more than yesterday
                    </div>
                </div>
            </div>

            <!-- Filters Section -->
            <div class="filters-section">
                <div class="filters-header">
                    <h3 class="filters-title">Filter Appointments</h3>
                    <button class="btn-new-appointment" data-bs-toggle="modal" data-bs-target="#newAppointmentModal">
                        <i class="fas fa-plus"></i> New Appointment
                    </button>
                </div>
                <div class="filters-row">
                    <div class="filter-group">
                        <label class="filter-label">Search Patient</label>
                        <input type="text" class="filter-input" placeholder="Name, ID, or Phone">
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Date Range</label>
                        <input type="date" class="filter-input">
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Status</label>
                        <select class="filter-input">
                            <option value="">All Status</option>
                            <option value="scheduled">Scheduled</option>
                            <option value="completed">Completed</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="no-show">No Show</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Healthcare Provider</label>
                        <select class="filter-input">
                            <option value="">All Providers</option>
                            <option value="1">Dr. Sarah Johnson</option>
                            <option value="2">Dr. Michael Brown</option>
                            <option value="3">Dr. Emily Davis</option>
                            <option value="4">Dr. Robert Miller</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Vaccine Type</label>
                        <select class="filter-input">
                            <option value="">All Vaccines</option>
                            <option value="covid">COVID-19</option>
                            <option value="flu">Influenza</option>
                            <option value="hepatitis">Hepatitis B</option>
                            <option value="tetanus">Tetanus (Tdap)</option>
                            <option value="mmr">MMR</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Appointments Table -->
            <div class="appointments-table-section">
                <div class="table-header">
                    <h3 class="table-title">All Appointments</h3>
                    <div class="view-options">
                        <button class="view-btn active" data-view="table">
                            <i class="fas fa-list"></i> List
                        </button>
                        <button class="view-btn" data-view="calendar">
                            <i class="fas fa-calendar"></i> Calendar
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="appointments-table">
                        <thead>
                            <tr>
                                <th>Appointment ID</th>
                                <th>Patient</th>
                                <th>Vaccine</th>
                                <th>Date & Time</th>
                                <th>Healthcare Provider</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#APT-2025-001</td>
                                <td>
                                    <div class="patient-cell">
                                        <div class="patient-avatar" style="background: linear-gradient(135deg, #3b82f6, #60a5fa);">JD</div>
                                        <div class="patient-info">
                                            <span class="patient-name">John Doe</span>
                                            <span class="patient-id">ID: PAT-12345</span>
                                        </div>
                                    </div>
                                </td>
                                <td>COVID-19 Booster</td>
                                <td>Dec 5, 2025 - 09:00 AM</td>
                                <td>Dr. Sarah Johnson</td>
                                <td><span class="status-badge completed">Completed</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon view" title="View Details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-icon edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-icon delete" title="Delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#APT-2025-002</td>
                                <td>
                                    <div class="patient-cell">
                                        <div class="patient-avatar" style="background: linear-gradient(135deg, #10b981, #34d399);">EW</div>
                                        <div class="patient-info">
                                            <span class="patient-name">Emma Wilson</span>
                                            <span class="patient-id">ID: PAT-12346</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Influenza</td>
                                <td>Dec 5, 2025 - 10:30 AM</td>
                                <td>Dr. Michael Brown</td>
                                <td><span class="status-badge scheduled">Scheduled</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon view" title="View Details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-icon edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-icon delete" title="Delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#APT-2025-003</td>
                                <td>
                                    <div class="patient-cell">
                                        <div class="patient-avatar" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">MC</div>
                                        <div class="patient-info">
                                            <span class="patient-name">Michael Chen</span>
                                            <span class="patient-id">ID: PAT-12347</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Hepatitis B</td>
                                <td>Dec 5, 2025 - 11:00 AM</td>
                                <td>Dr. Emily Davis</td>
                                <td><span class="status-badge pending">Pending</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon view" title="View Details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-icon edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-icon delete" title="Delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#APT-2025-004</td>
                                <td>
                                    <div class="patient-cell">
                                        <div class="patient-avatar" style="background: linear-gradient(135deg, #8b5cf6, #a78bfa);">SJ</div>
                                        <div class="patient-info">
                                            <span class="patient-name">Sarah Jones</span>
                                            <span class="patient-id">ID: PAT-12348</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Tetanus (Tdap)</td>
                                <td>Dec 5, 2025 - 02:00 PM</td>
                                <td>Dr. Robert Miller</td>
                                <td><span class="status-badge scheduled">Scheduled</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon view" title="View Details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-icon edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-icon delete" title="Delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#APT-2025-005</td>
                                <td>
                                    <div class="patient-cell">
                                        <div class="patient-avatar" style="background: linear-gradient(135deg, #ef4444, #f87171);">LA</div>
                                        <div class="patient-info">
                                            <span class="patient-name">Lisa Anderson</span>
                                            <span class="patient-id">ID: PAT-12349</span>
                                        </div>
                                    </div>
                                </td>
                                <td>MMR Vaccine</td>
                                <td>Dec 5, 2025 - 03:30 PM</td>
                                <td>Dr. Sarah Johnson</td>
                                <td><span class="status-badge cancelled">Cancelled</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon view" title="View Details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-icon edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-icon delete" title="Delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#APT-2025-006</td>
                                <td>
                                    <div class="patient-cell">
                                        <div class="patient-avatar" style="background: linear-gradient(135deg, #14b8a6, #2dd4bf);">DB</div>
                                        <div class="patient-info">
                                            <span class="patient-name">David Brown</span>
                                            <span class="patient-id">ID: PAT-12350</span>
                                        </div>
                                    </div>
                                </td>
                                <td>COVID-19 Primary</td>
                                <td>Dec 5, 2025 - 04:00 PM</td>
                                <td>Dr. Michael Brown</td>
                                <td><span class="status-badge scheduled">Scheduled</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon view" title="View Details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-icon edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-icon delete" title="Delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#APT-2025-007</td>
                                <td>
                                    <div class="patient-cell">
                                        <div class="patient-avatar" style="background: linear-gradient(135deg, #ec4899, #f472b6);">AM</div>
                                        <div class="patient-info">
                                            <span class="patient-name">Anna Martinez</span>
                                            <span class="patient-id">ID: PAT-12351</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Pneumococcal</td>
                                <td>Dec 5, 2025 - 05:00 PM</td>
                                <td>Dr. Emily Davis</td>
                                <td><span class="status-badge pending">Pending</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon view" title="View Details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-icon edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-icon delete" title="Delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#APT-2025-008</td>
                                <td>
                                    <div class="patient-cell">
                                        <div class="patient-avatar" style="background: linear-gradient(135deg, #06b6d4, #22d3ee);">RW</div>
                                        <div class="patient-info">
                                            <span class="patient-name">Robert Williams</span>
                                            <span class="patient-id">ID: PAT-12352</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Hepatitis A</td>
                                <td>Dec 6, 2025 - 09:30 AM</td>
                                <td>Dr. Robert Miller</td>
                                <td><span class="status-badge scheduled">Scheduled</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon view" title="View Details"><i class="fas fa-eye"></i></button>
                                        <button class="btn-icon edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-icon delete" title="Delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination-section">
                    <div class="pagination-info">
                        Showing 1 to 8 of 124 appointments
                    </div>
                    <div class="pagination-controls">
                        <button class="page-btn" disabled><i class="fas fa-chevron-left"></i></button>
                        <button class="page-btn active">1</button>
                        <button class="page-btn">2</button>
                        <button class="page-btn">3</button>
                        <button class="page-btn">4</button>
                        <button class="page-btn">5</button>
                        <button class="page-btn"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- New Appointment Modal -->
    <div class="modal fade" id="newAppointmentModal" tabindex="-1" aria-labelledby="newAppointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white;">
                    <h5 class="modal-title" id="newAppointmentModalLabel">
                        <i class="fas fa-calendar-plus me-2"></i>Schedule New Appointment
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="newAppointmentForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Patient Name *</label>
                                <input type="text" class="form-control" required placeholder="Search or enter patient name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Patient ID</label>
                                <input type="text" class="form-control" placeholder="PAT-XXXXX">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vaccine Type *</label>
                                <select class="form-control" required>
                                    <option value="">Select vaccine</option>
                                    <option>COVID-19 Booster</option>
                                    <option>COVID-19 Primary</option>
                                    <option>Influenza</option>
                                    <option>Hepatitis A</option>
                                    <option>Hepatitis B</option>
                                    <option>Tetanus (Tdap)</option>
                                    <option>MMR</option>
                                    <option>Pneumococcal</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Healthcare Provider *</label>
                                <select class="form-control" required>
                                    <option value="">Select provider</option>
                                    <option>Dr. Sarah Johnson</option>
                                    <option>Dr. Michael Brown</option>
                                    <option>Dr. Emily Davis</option>
                                    <option>Dr. Robert Miller</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Appointment Date *</label>
                                <input type="date" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Appointment Time *</label>
                                <input type="time" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control" placeholder="e.g., Main Clinic Room 2">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" rows="3" placeholder="Additional notes or special instructions..."></textarea>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="sendReminder">
                                <label class="form-check-label" for="sendReminder">
                                    Send appointment reminder to patient
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); border: none; padding: 0.75rem 2rem; font-weight: 600;">
                            <i class="fas fa-save me-2"></i>Schedule Appointment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // View Toggle
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const view = this.getAttribute('data-view');
                if (view === 'calendar') {
                    document.querySelector('.table-responsive').style.display = 'none';
                    document.querySelector('.pagination-section').style.display = 'none';
                    // Calendar view would be implemented here
                } else {
                    document.querySelector('.table-responsive').style.display = 'block';
                    document.querySelector('.pagination-section').style.display = 'flex';
                }
            });
        });

        // New Appointment Form
        document.getElementById('newAppointmentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Appointment scheduled successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('newAppointmentModal'));
            modal.hide();
            this.reset();
        });

        // Action Buttons
        document.querySelectorAll('.btn-icon.view').forEach(btn => {
            btn.addEventListener('click', () => alert('View appointment details'));
        });

        document.querySelectorAll('.btn-icon.edit').forEach(btn => {
            btn.addEventListener('click', () => alert('Edit appointment'));
        });

        document.querySelectorAll('.btn-icon.delete').forEach(btn => {
            btn.addEventListener('click', () => {
                if (confirm('Are you sure you want to delete this appointment?')) {
                    alert('Appointment deleted');
                }
            });
        });
    </script>
</body>
</html>
