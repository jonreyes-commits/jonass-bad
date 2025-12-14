<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VacciTrack - Vaccination Records</title>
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

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .filter-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-blue);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filter-controls {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-weight: 600;
            color: var(--dark-blue);
            font-size: 0.9rem;
        }

        .form-control {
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

        /* Records Table */
        .records-table-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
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
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-add {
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

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        .records-table {
            width: 100%;
            border-collapse: collapse;
        }

        .records-table thead {
            background: #f8fafc;
            border-radius: 10px;
        }

        .records-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--dark-blue);
            font-size: 0.9rem;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
        }

        .records-table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: #64748b;
        }

        .records-table tbody tr {
            transition: all 0.3s ease;
        }

        .records-table tbody tr:hover {
            background: #f8fafc;
        }

        .patient-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .patient-avatar {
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

        .patient-details {
            display: flex;
            flex-direction: column;
        }

        .patient-name {
            font-weight: 600;
            color: var(--dark-blue);
            font-size: 0.95rem;
        }

        .patient-id {
            font-size: 0.8rem;
            color: #94a3b8;
        }

        .vaccine-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .vaccine-badge.pfizer {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .vaccine-badge.moderna {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .vaccine-badge.influenza {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .vaccine-badge.hepatitis {
            background: rgba(168, 85, 247, 0.1);
            color: #9333ea;
        }

        .vaccine-badge.mmr {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .dose-badge {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-badge.completed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .status-badge.pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .status-badge.scheduled {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .status-badge.missed {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .status-badge.rescheduled {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-view {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .btn-view:hover {
            background: var(--primary-blue);
            color: white;
        }

        .btn-edit {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .btn-edit:hover {
            background: var(--warning-orange);
            color: white;
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .btn-history {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
        }

        .btn-history:hover {
            background: #8b5cf6;
            color: white;
        }

        .btn-reschedule {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .btn-reschedule:hover {
            background: var(--warning-orange);
            color: white;
        }

        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
        }

        .pagination-info {
            color: #64748b;
            font-size: 0.9rem;
        }

        .pagination {
            display: flex;
            gap: 0.5rem;
        }

        .page-btn {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: white;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-btn:hover,
        .page-btn.active {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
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

            .filter-controls {
                grid-template-columns: 1fr;
            }

            .records-table {
                font-size: 0.85rem;
            }

            .records-table th,
            .records-table td {
                padding: 0.75rem 0.5rem;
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
                <a href="{{ url('admindashboard/vaccination-records') }}" class="active">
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
                    <h1 class="page-title">Vaccination Records</h1>
                    <p class="page-subtitle">Manage and track patient vaccination history</p>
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
                        <span class="stat-title">Total Records</span>
                        <div class="stat-icon blue">
                            <i class="fas fa-file-medical"></i>
                        </div>
                    </div>
                    <div class="stat-value">15,847</div>
                    <div class="stat-trend up">
                        <i class="fas fa-arrow-up"></i>
                        <span>+12.5% from last month</span>
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="stat-header">
                        <span class="stat-title">Completed</span>
                        <div class="stat-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value">14,923</div>
                    <div class="stat-trend up">
                        <i class="fas fa-arrow-up"></i>
                        <span>94.2% completion rate</span>
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-header">
                        <span class="stat-title">Pending</span>
                        <div class="stat-icon orange">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="stat-value">724</div>
                    <div class="stat-trend down">
                        <i class="fas fa-arrow-down"></i>
                        <span>-8.3% from last month</span>
                    </div>
                </div>

                <div class="stat-card red">
                    <div class="stat-header">
                        <span class="stat-title">This Month</span>
                        <div class="stat-icon red">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="stat-value">1,247</div>
                    <div class="stat-trend up">
                        <i class="fas fa-arrow-up"></i>
                        <span>+18.2% increase</span>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-header">
                    <h3 class="filter-title">
                        <i class="fas fa-filter"></i>
                        Filter Records
                    </h3>
                </div>
                <div class="filter-controls">
                    <div class="form-group">
                        <label>Search Patient</label>
                        <input type="text" class="form-control" placeholder="Search by name or ID...">
                    </div>
                    <div class="form-group">
                        <label>Vaccine Type</label>
                        <select class="form-control">
                            <option>All Vaccines</option>
                            <option>Pfizer-BioNTech</option>
                            <option>Moderna</option>
                            <option>Influenza</option>
                            <option>Hepatitis B</option>
                            <option>MMR</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control">
                            <option>All Status</option>
                            <option>Completed</option>
                            <option>Pending</option>
                            <option>Scheduled</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date Range</label>
                        <input type="date" class="form-control" value="2025-01-01">
                    </div>
                    <div class="form-group">
                        <label>To</label>
                        <input type="date" class="form-control" value="2025-12-05">
                    </div>
                    <div class="form-group">
                        <label>Provider</label>
                        <select class="form-control">
                            <option>All Providers</option>
                            <option>Dr. Sarah Johnson</option>
                            <option>Dr. Michael Chen</option>
                            <option>Dr. Emily Rodriguez</option>
                            <option>Dr. James Wilson</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Records Table -->
            <div class="records-table-container">
                <div class="table-header">
                    <h3 class="table-title">
                        <i class="fas fa-list"></i>
                        Vaccination Records
                    </h3>
                    <button class="btn-add" onclick="openAddModal()">
                        <i class="fas fa-plus"></i>
                        Add New Record
                    </button>
                </div>

                <table class="records-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Vaccine</th>
                            <th>Dose</th>
                            <th>Date Administered</th>
                            <th>Provider</th>
                            <th>Next Dose</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="patient-info">
                                    <div class="patient-avatar">SM</div>
                                    <div class="patient-details">
                                        <span class="patient-name">Sarah Mitchell</span>
                                        <span class="patient-id">ID: PT-2847</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="vaccine-badge pfizer">
                                    <i class="fas fa-syringe"></i>
                                    Pfizer-BioNTech
                                </span>
                            </td>
                            <td><span class="dose-badge">Dose 2/2</span></td>
                            <td>Nov 28, 2025</td>
                            <td>Dr. Sarah Johnson</td>
                            <td><span style="color: #94a3b8;">—</span></td>
                            <td>
                                <span class="status-badge completed">
                                    <i class="fas fa-check-circle"></i>
                                    Completed
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-edit" title="Edit Record">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-delete" title="Delete Record">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="patient-info">
                                    <div class="patient-avatar">JD</div>
                                    <div class="patient-details">
                                        <span class="patient-name">John Davis</span>
                                        <span class="patient-id">ID: PT-2846</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="vaccine-badge moderna">
                                    <i class="fas fa-syringe"></i>
                                    Moderna
                                </span>
                            </td>
                            <td><span class="dose-badge">Dose 1/2</span></td>
                            <td>Nov 25, 2025</td>
                            <td>Dr. Michael Chen</td>
                            <td>Dec 23, 2025</td>
                            <td>
                                <span class="status-badge scheduled">
                                    <i class="fas fa-calendar"></i>
                                    Scheduled
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-edit" title="Edit with Audit Log">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-history" title="View Edit History">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    <button class="btn-action btn-reschedule" title="Mark as Missed/Rescheduled">
                                        <i class="fas fa-calendar-times"></i>
                                    </button>
                                    <button class="btn-action btn-delete" title="Delete Disabled - Use Edit Log" disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="patient-info">
                                    <div class="patient-avatar">EB</div>
                                    <div class="patient-details">
                                        <span class="patient-name">Emma Brown</span>
                                        <span class="patient-id">ID: PT-2845</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="vaccine-badge influenza">
                                    <i class="fas fa-syringe"></i>
                                    Influenza
                                </span>
                            </td>
                            <td><span class="dose-badge">Single Dose</span></td>
                            <td>Nov 22, 2025</td>
                            <td>Dr. Emily Rodriguez</td>
                            <td>Nov 22, 2026</td>
                            <td>
                                <span class="status-badge completed">
                                    <i class="fas fa-check-circle"></i>
                                    Completed
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-edit" title="Edit with Audit Log">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-history" title="View Edit History">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    <button class="btn-action btn-reschedule" title="Mark as Missed/Rescheduled">
                                        <i class="fas fa-calendar-times"></i>
                                    </button>
                                    <button class="btn-action btn-delete" title="Delete Disabled - Use Edit Log" disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="patient-info">
                                    <div class="patient-avatar">MW</div>
                                    <div class="patient-details">
                                        <span class="patient-name">Michael Wilson</span>
                                        <span class="patient-id">ID: PT-2844</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="vaccine-badge hepatitis">
                                    <i class="fas fa-syringe"></i>
                                    Hepatitis B
                                </span>
                            </td>
                            <td><span class="dose-badge">Dose 2/3</span></td>
                            <td>Nov 20, 2025</td>
                            <td>Dr. James Wilson</td>
                            <td>Dec 20, 2025</td>
                            <td>
                                <span class="status-badge pending">
                                    <i class="fas fa-clock"></i>
                                    Pending
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-edit" title="Edit with Audit Log">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-history" title="View Edit History">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    <button class="btn-action btn-reschedule" title="Mark as Missed/Rescheduled">
                                        <i class="fas fa-calendar-times"></i>
                                    </button>
                                    <button class="btn-action btn-delete" title="Delete Disabled - Use Edit Log" disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="patient-info">
                                    <div class="patient-avatar">OG</div>
                                    <div class="patient-details">
                                        <span class="patient-name">Olivia Garcia</span>
                                        <span class="patient-id">ID: PT-2843</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="vaccine-badge mmr">
                                    <i class="fas fa-syringe"></i>
                                    MMR
                                </span>
                            </td>
                            <td><span class="dose-badge">Dose 1/2</span></td>
                            <td>Nov 18, 2025</td>
                            <td>Dr. Sarah Johnson</td>
                            <td>Feb 18, 2026</td>
                            <td>
                                <span class="status-badge completed">
                                    <i class="fas fa-check-circle"></i>
                                    Completed
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-edit" title="Edit with Audit Log">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-history" title="View Edit History">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    <button class="btn-action btn-reschedule" title="Mark as Missed/Rescheduled">
                                        <i class="fas fa-calendar-times"></i>
                                    </button>
                                    <button class="btn-action btn-delete" title="Delete Disabled - Use Edit Log" disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="patient-info">
                                    <div class="patient-avatar">DA</div>
                                    <div class="patient-details">
                                        <span class="patient-name">Daniel Anderson</span>
                                        <span class="patient-id">ID: PT-2842</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="vaccine-badge pfizer">
                                    <i class="fas fa-syringe"></i>
                                    Pfizer-BioNTech
                                </span>
                            </td>
                            <td><span class="dose-badge">Dose 2/2</span></td>
                            <td>Nov 15, 2025</td>
                            <td>Dr. Michael Chen</td>
                            <td><span style="color: #94a3b8;">—</span></td>
                            <td>
                                <span class="status-badge completed">
                                    <i class="fas fa-check-circle"></i>
                                    Completed
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-edit" title="Edit with Audit Log">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-history" title="View Edit History">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    <button class="btn-action btn-reschedule" title="Mark as Missed/Rescheduled">
                                        <i class="fas fa-calendar-times"></i>
                                    </button>
                                    <button class="btn-action btn-delete" title="Delete Disabled - Use Edit Log" disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="patient-info">
                                    <div class="patient-avatar">ST</div>
                                    <div class="patient-details">
                                        <span class="patient-name">Sophia Taylor</span>
                                        <span class="patient-id">ID: PT-2841</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="vaccine-badge moderna">
                                    <i class="fas fa-syringe"></i>
                                    Moderna
                                </span>
                            </td>
                            <td><span class="dose-badge">Dose 1/2</span></td>
                            <td>Nov 12, 2025</td>
                            <td>Dr. Emily Rodriguez</td>
                            <td>Dec 10, 2025</td>
                            <td>
                                <span class="status-badge scheduled">
                                    <i class="fas fa-calendar"></i>
                                    Scheduled
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-edit" title="Edit with Audit Log">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-history" title="View Edit History">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    <button class="btn-action btn-reschedule" title="Mark as Missed/Rescheduled">
                                        <i class="fas fa-calendar-times"></i>
                                    </button>
                                    <button class="btn-action btn-delete" title="Delete Disabled - Use Edit Log" disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="patient-info">
                                    <div class="patient-avatar">LM</div>
                                    <div class="patient-details">
                                        <span class="patient-name">Liam Martinez</span>
                                        <span class="patient-id">ID: PT-2840</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="vaccine-badge influenza">
                                    <i class="fas fa-syringe"></i>
                                    Influenza
                                </span>
                            </td>
                            <td><span class="dose-badge">Single Dose</span></td>
                            <td>Nov 10, 2025</td>
                            <td>Dr. James Wilson</td>
                            <td>Nov 10, 2026</td>
                            <td>
                                <span class="status-badge completed">
                                    <i class="fas fa-check-circle"></i>
                                    Completed
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-edit" title="Edit with Audit Log">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-history" title="View Edit History">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    <button class="btn-action btn-reschedule" title="Mark as Missed/Rescheduled">
                                        <i class="fas fa-calendar-times"></i>
                                    </button>
                                    <button class="btn-action btn-delete" title="Delete Disabled - Use Edit Log" disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="pagination-container">
                    <div class="pagination-info">
                        Showing 1-8 of 15,847 records
                    </div>
                    <div class="pagination">
                        <button class="page-btn"><i class="fas fa-chevron-left"></i></button>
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

    <!-- Add Record Modal -->
    <div class="modal" id="addRecordModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-plus-circle"></i>
                    Add New Vaccination Record
                </h3>
                <button class="modal-close" onclick="closeAddModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="addVaccinationForm">
                    <!-- Step 1: Patient Identity Verification -->
                    <div class="verification-step" id="verificationStep">
                        <div class="alert alert-info">
                            <i class="fas fa-shield-alt"></i>
                            <strong>Step 1: Patient Identity Verification Required</strong>
                            <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">Verify patient identity before proceeding with vaccination record.</p>
                        </div>
                        <div class="row" style="margin-top: 1.5rem;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="verifyPatientId"><i class="fas fa-id-card"></i> Patient ID *</label>
                                    <input type="text" class="form-control" id="verifyPatientId" placeholder="Enter patient ID" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="verifyDOB"><i class="fas fa-calendar"></i> Date of Birth *</label>
                                    <input type="date" class="form-control" id="verifyDOB" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="verifyFullName"><i class="fas fa-user"></i> Full Name *</label>
                                    <input type="text" class="form-control" id="verifyFullName" placeholder="Enter full legal name" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-check" style="margin: 1rem 0;">
                            <input class="form-check-input" type="checkbox" id="identityConfirmed" required>
                            <label class="form-check-label" for="identityConfirmed" style="font-weight: 600; color: var(--dark-blue);">
                                I confirm that I have verified the patient's identity using government-issued ID
                            </label>
                        </div>
                        <button type="button" class="btn btn-primary" onclick="proceedToVaccination()" style="width: 100%; margin-top: 1rem;">
                            <i class="fas fa-check-circle"></i> Verify Identity & Continue
                        </button>
                    </div>

                    <!-- Step 2: Vaccination Details -->
                    <div class="vaccination-step" id="vaccinationStep" style="display: none;">
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <strong>Identity Verified</strong>
                            <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">Patient: <span id="verifiedPatientName"></span> (ID: <span id="verifiedPatientId"></span>)</p>
                        </div>
                        <input type="hidden" id="patientId">
                        <input type="hidden" id="patientName">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vaccineType"><i class="fas fa-syringe"></i> Vaccine Type *</label>
                                    <select class="form-control" id="vaccineType" required>
                                        <option value="">Select vaccine type</option>
                                        <option value="pfizer">Pfizer-BioNTech (COVID-19)</option>
                                        <option value="moderna">Moderna (COVID-19)</option>
                                        <option value="influenza">Influenza</option>
                                        <option value="hepatitis">Hepatitis B</option>
                                        <option value="mmr">MMR</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="doseNumber"><i class="fas fa-hashtag"></i> Dose Number *</label>
                                    <select class="form-control" id="doseNumber" required>
                                        <option value="">Select dose</option>
                                        <option value="1">Dose 1</option>
                                        <option value="2">Dose 2</option>
                                        <option value="3">Dose 3</option>
                                        <option value="booster">Booster</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="administeredDate"><i class="fas fa-calendar-check"></i> Date Administered *</label>
                                    <input type="datetime-local" class="form-control" id="administeredDate" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nextDueDate"><i class="fas fa-calendar-plus"></i> Next Dose Due</label>
                                    <input type="date" class="form-control" id="nextDueDate">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batchNumber"><i class="fas fa-barcode"></i> Batch/Lot Number *</label>
                                    <input type="text" class="form-control" id="batchNumber" placeholder="Enter batch number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="administeredBy"><i class="fas fa-user-md"></i> Administered By *</label>
                                    <input type="text" class="form-control" id="administeredBy" placeholder="Healthcare provider name" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-notes-medical"></i> Notes</label>
                                    <textarea class="form-control" id="notes" rows="3" placeholder="Any additional notes..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-check" style="margin: 1rem 0;">
                            <input class="form-check-input" type="checkbox" id="consentConfirmed" required>
                            <label class="form-check-label" for="consentConfirmed" style="font-weight: 600; color: var(--dark-blue);">
                                Patient has provided informed consent for this vaccination
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeAddModal()">Cancel</button>
                <button class="btn btn-primary" id="saveRecordBtn" style="display: none;">
                    <i class="fas fa-save"></i> Save Vaccination Record
                </button>
            </div>
        </div>
    </div>

    <!-- Edit Record Modal with Audit Log -->
    <div class="modal" id="editRecordModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-edit"></i>
                    Edit Vaccination Record
                </h3>
                <button class="modal-close" onclick="closeEditModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Audit Trail Required</strong>
                    <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">All changes are logged and cannot be deleted. Please provide a reason for this correction.</p>
                </div>
                <form id="editVaccinationForm">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="editReason"><i class="fas fa-comment-medical"></i> Reason for Edit *</label>
                                <textarea class="form-control" id="editReason" rows="2" placeholder="Explain why this correction is needed (e.g., data entry error, wrong date entered)" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editVaccineType">Vaccine Type</label>
                                <select class="form-control" id="editVaccineType">
                                    <option value="pfizer">Pfizer-BioNTech (COVID-19)</option>
                                    <option value="moderna">Moderna (COVID-19)</option>
                                    <option value="influenza">Influenza</option>
                                    <option value="hepatitis">Hepatitis B</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editDoseNumber">Dose Number</label>
                                <input type="text" class="form-control" id="editDoseNumber" value="Dose 2">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editAdministeredDate">Date Administered</label>
                                <input type="datetime-local" class="form-control" id="editAdministeredDate">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editBatchNumber">Batch/Lot Number</label>
                                <input type="text" class="form-control" id="editBatchNumber">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="editNotes">Notes</label>
                                <textarea class="form-control" id="editNotes" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
                <button class="btn btn-primary" onclick="saveEditWithLog()">
                    <i class="fas fa-save"></i> Save Changes & Log
                </button>
            </div>
        </div>
    </div>

    <!-- Edit History Modal -->
    <div class="modal" id="historyModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-history"></i>
                    Edit History & Audit Log
                </h3>
                <button class="modal-close" onclick="closeHistoryModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker" style="background: var(--success-green);"></div>
                        <div class="timeline-content">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <strong style="color: var(--dark-blue);">Record Created</strong>
                                <span style="color: #94a3b8; font-size: 0.85rem;">Dec 5, 2025 - 10:30 AM</span>
                            </div>
                            <p style="margin: 0; color: #64748b; font-size: 0.9rem;">
                                Initial vaccination record created by <strong>Dr. Sarah Johnson</strong>
                            </p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-marker" style="background: var(--warning-orange);"></div>
                        <div class="timeline-content">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <strong style="color: var(--dark-blue);">Date Corrected</strong>
                                <span style="color: #94a3b8; font-size: 0.85rem;">Dec 5, 2025 - 2:15 PM</span>
                            </div>
                            <p style="margin: 0; color: #64748b; font-size: 0.9rem;">
                                <strong>Reason:</strong> Data entry error - wrong date entered<br>
                                <strong>Changed by:</strong> Admin User (admin@vaccitrack.com)<br>
                                <strong>Changes:</strong> Date changed from "Dec 4, 2025" to "Dec 5, 2025"
                            </p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-marker" style="background: var(--primary-blue);"></div>
                        <div class="timeline-content">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <strong style="color: var(--dark-blue);">Batch Number Updated</strong>
                                <span style="color: #94a3b8; font-size: 0.85rem;">Dec 5, 2025 - 3:45 PM</span>
                            </div>
                            <p style="margin: 0; color: #64748b; font-size: 0.9rem;">
                                <strong>Reason:</strong> Incorrect batch number recorded<br>
                                <strong>Changed by:</strong> Nurse Kelly Martinez<br>
                                <strong>Changes:</strong> Batch changed from "BN123456" to "BN789012"
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeHistoryModal()">Close</button>
                <button class="btn btn-primary" onclick="exportAuditLog()">
                    <i class="fas fa-download"></i> Export Audit Log
                </button>
            </div>
        </div>
    </div>

    <!-- Missed/Reschedule Modal -->
    <div class="modal" id="rescheduleModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-calendar-times"></i>
                    Mark as Missed or Reschedule
                </h3>
                <button class="modal-close" onclick="closeRescheduleModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="rescheduleForm">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="statusChange"><i class="fas fa-flag"></i> Status Change *</label>
                                <select class="form-control" id="statusChange" required onchange="toggleRescheduleDate()">
                                    <option value="">Select status</option>
                                    <option value="missed">Mark as Missed</option>
                                    <option value="rescheduled">Reschedule Appointment</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="rescheduleRow" style="display: none;">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="newScheduledDate"><i class="fas fa-calendar-alt"></i> New Scheduled Date *</label>
                                <input type="datetime-local" class="form-control" id="newScheduledDate">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="reasonExplanation"><i class="fas fa-comment-medical"></i> Explanation *</label>
                                <textarea class="form-control" id="reasonExplanation" rows="4" placeholder="Provide detailed explanation (e.g., patient no-show, patient requested reschedule, medical contraindication)" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notificationMethod"><i class="fas fa-bell"></i> Patient Notification</label>
                                <select class="form-control" id="notificationMethod">
                                    <option value="email">Send Email Notification</option>
                                    <option value="sms">Send SMS Notification</option>
                                    <option value="both">Send Email & SMS</option>
                                    <option value="none">No Notification</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeRescheduleModal()">Cancel</button>
                <button class="btn btn-primary" onclick="saveStatusChange()">
                    <i class="fas fa-check"></i> Confirm Status Change
                </button>
            </div>
        </div>
    </div>

    <style>
        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }

        .alert-info {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
            border-left: 4px solid var(--primary-blue);
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
            border-left: 4px solid var(--success-green);
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
            border-left: 4px solid var(--warning-orange);
        }

        .alert i {
            margin-right: 0.5rem;
        }

        .form-check {
            padding: 1rem;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .form-check-input {
            width: 1.25rem;
            height: 1.25rem;
            margin-top: 0.15rem;
        }

        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 0.5rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e2e8f0;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
        }

        .timeline-marker {
            position: absolute;
            left: -1.4rem;
            top: 0.25rem;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 0 2px #e2e8f0;
        }

        .timeline-content {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #64748b;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .row {
            display: flex;
            margin: 0 -0.5rem;
        }

        .col-md-6 {
            flex: 0 0 50%;
            padding: 0 0.5rem;
        }

        .col-md-12 {
            flex: 0 0 100%;
            padding: 0 0.5rem;
        }

        @media (max-width: 768px) {
            .col-md-6 {
                flex: 0 0 100%;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Modal Functions
        function openAddModal() {
            document.getElementById('addRecordModal').classList.add('show');
            // Reset to verification step
            document.getElementById('verificationStep').style.display = 'block';
            document.getElementById('vaccinationStep').style.display = 'none';
            document.getElementById('saveRecordBtn').style.display = 'none';
            document.getElementById('addVaccinationForm').reset();
        }

        function closeAddModal() {
            document.getElementById('addRecordModal').classList.remove('show');
        }

        function proceedToVaccination() {
            const patientId = document.getElementById('verifyPatientId').value;
            const fullName = document.getElementById('verifyFullName').value;
            const dob = document.getElementById('verifyDOB').value;
            const identityConfirmed = document.getElementById('identityConfirmed').checked;

            if (!patientId || !fullName || !dob || !identityConfirmed) {
                alert('Please complete all verification fields and confirm identity verification.');
                return;
            }

            // Store verified information
            document.getElementById('patientId').value = patientId;
            document.getElementById('patientName').value = fullName;
            document.getElementById('verifiedPatientName').textContent = fullName;
            document.getElementById('verifiedPatientId').textContent = patientId;

            // Show vaccination step
            document.getElementById('verificationStep').style.display = 'none';
            document.getElementById('vaccinationStep').style.display = 'block';
            document.getElementById('saveRecordBtn').style.display = 'inline-flex';
        }

        function closeEditModal() {
            document.getElementById('editRecordModal').classList.remove('show');
        }

        function closeHistoryModal() {
            document.getElementById('historyModal').classList.remove('show');
        }

        function closeRescheduleModal() {
            document.getElementById('rescheduleModal').classList.remove('show');
        }

        function toggleRescheduleDate() {
            const status = document.getElementById('statusChange').value;
            const rescheduleRow = document.getElementById('rescheduleRow');
            const dateInput = document.getElementById('newScheduledDate');
            
            if (status === 'rescheduled') {
                rescheduleRow.style.display = 'flex';
                dateInput.required = true;
            } else {
                rescheduleRow.style.display = 'none';
                dateInput.required = false;
            }
        }

        // Close modals on background click
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
        });

        // Action Buttons
        document.querySelectorAll('.btn-view').forEach(btn => {
            btn.addEventListener('click', () => {
                alert('Viewing vaccination record details...');
            });
        });

        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('editRecordModal').classList.add('show');
            });
        });

        document.querySelectorAll('.btn-history').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('historyModal').classList.add('show');
            });
        });

        document.querySelectorAll('.btn-reschedule').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('rescheduleModal').classList.add('show');
            });
        });

        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', () => {
                alert('⚠️ Delete Disabled\n\nPast vaccination records cannot be deleted for compliance and safety reasons.\n\nTo correct errors:\n• Use "Edit with Audit Log" button to make corrections\n• Use "Mark as Missed/Rescheduled" for scheduling changes\n• All changes are tracked in the audit log');
            });
        });

        // Save Vaccination Record
        document.getElementById('saveRecordBtn').addEventListener('click', function(e) {
            e.preventDefault();
            
            const consentConfirmed = document.getElementById('consentConfirmed').checked;
            const form = document.getElementById('addVaccinationForm');
            
            if (!form.checkValidity() || !consentConfirmed) {
                alert('Please complete all required fields and confirm patient consent.');
                return;
            }

            alert('✅ Vaccination Record Saved Successfully!\n\n• Patient identity verified\n• Vaccination administered and recorded\n• Record cannot be deleted (use edit log for corrections)');
            closeAddModal();
        });

        // Save Edit with Audit Log
        function saveEditWithLog() {
            const reason = document.getElementById('editReason').value;
            
            if (!reason || reason.trim().length < 10) {
                alert('Please provide a detailed reason for this edit (minimum 10 characters).');
                return;
            }

            alert('✅ Changes Saved Successfully!\n\n• Edit logged in audit trail\n• Reason: ' + reason + '\n• Previous values preserved\n• Changed by: Current Admin User\n• Timestamp: ' + new Date().toLocaleString());
            closeEditModal();
        }

        // Save Status Change
        function saveStatusChange() {
            const status = document.getElementById('statusChange').value;
            const explanation = document.getElementById('reasonExplanation').value;
            const notification = document.getElementById('notificationMethod').value;
            
            if (!status || !explanation || explanation.trim().length < 10) {
                alert('Please select a status and provide a detailed explanation (minimum 10 characters).');
                return;
            }

            if (status === 'rescheduled') {
                const newDate = document.getElementById('newScheduledDate').value;
                if (!newDate) {
                    alert('Please select a new scheduled date.');
                    return;
                }
            }

            const statusText = status === 'missed' ? 'Marked as Missed' : 'Rescheduled';
            alert('✅ Status Updated Successfully!\n\n• Status: ' + statusText + '\n• Explanation: ' + explanation + '\n• Notification: ' + notification + '\n• Change logged in audit trail');
            closeRescheduleModal();
        }

        // Export Audit Log
        function exportAuditLog() {
            alert('📥 Exporting Audit Log...\n\nGenerating PDF report with complete edit history and audit trail.');
        }

        // Filter functionality
        document.querySelectorAll('.filter-controls .form-control').forEach(input => {
            input.addEventListener('change', function() {
                console.log('Filter applied:', this.value);
            });
        });

        // Pagination
        document.querySelectorAll('.page-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.page-btn').forEach(b => b.classList.remove('active'));
                if (!this.querySelector('i')) {
                    this.classList.add('active');
                }
                console.log('Page changed to:', this.textContent);
            });
        });

        // Set current datetime for administered date
        window.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            document.getElementById('administeredDate').value = now.toISOString().slice(0, 16);
        });
    </script>
</body>
</html>
