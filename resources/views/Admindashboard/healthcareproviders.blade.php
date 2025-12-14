<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VacciTrack - Healthcare Providers</title>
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

        .stat-card.purple::before {
            background: linear-gradient(90deg, #8b5cf6, #a78bfa);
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

        .stat-icon.purple {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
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

        /* Search & Filter Section */
        .search-filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .search-filter-header {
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

        .btn-add-provider {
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

        .btn-add-provider:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        .search-filter-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 1rem;
        }

        .search-box {
            position: relative;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .filter-select {
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Providers Grid */
        .providers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .provider-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .provider-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
        }

        .provider-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .provider-header {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .provider-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .provider-info {
            flex: 1;
        }

        .provider-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 0.25rem;
        }

        .provider-specialty {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 0.5rem;
        }

        .provider-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .stars {
            color: #fbbf24;
        }

        .rating-text {
            font-size: 0.85rem;
            color: #64748b;
        }

        .provider-status {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .provider-status.active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .provider-status.inactive {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .provider-status.on-leave {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .provider-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
            padding: 1rem 0;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
        }

        .detail-icon {
            color: var(--primary-blue);
            width: 20px;
        }

        .detail-label {
            color: #64748b;
            font-weight: 500;
        }

        .detail-value {
            color: var(--dark-blue);
            font-weight: 600;
        }

        .provider-actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.5rem;
        }

        .action-btn {
            padding: 0.6rem;
            border-radius: 8px;
            border: none;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .action-btn.primary {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .action-btn.secondary {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .action-btn.danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .action-btn:hover {
            transform: scale(1.05);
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

            .search-filter-row {
                grid-template-columns: 1fr;
            }

            .providers-grid {
                grid-template-columns: 1fr;
            }

            .provider-details {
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
                <a href="{{ url('admindashboard/appointments') }}">
                    <i class="fas fa-calendar-check"></i>
                    <span>Appointments</span>
                </a>
            </li>
            <li>
                <a href="{{ url('admindashboard/healthcare-providers') }}" class="active">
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
                    <span class="notification-badge">5</span>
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
                            <i class="fas fa-user-md"></i>
                        </div>
                    </div>
                    <div class="stat-value">156</div>
                    <div class="stat-label">Total Providers</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 8 new this month
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="stat-header">
                        <div class="stat-icon green">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <div class="stat-value">142</div>
                    <div class="stat-label">Active Providers</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 91% availability
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-header">
                        <div class="stat-icon orange">
                            <i class="fas fa-user-clock"></i>
                        </div>
                    </div>
                    <div class="stat-value">12</div>
                    <div class="stat-label">On Leave</div>
                    <div class="stat-change positive">
                        <i class="fas fa-calendar"></i> Returning soon
                    </div>
                </div>

                <div class="stat-card purple">
                    <div class="stat-header">
                        <div class="stat-icon purple">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <div class="stat-value">4.8</div>
                    <div class="stat-label">Average Rating</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 0.3 from last month
                    </div>
                </div>
            </div>

            <!-- Search & Filter Section -->
            <div class="search-filter-section">
                <div class="search-filter-header">
                    <h3 class="section-title">Find Healthcare Providers</h3>
                    <button class="btn-add-provider" data-bs-toggle="modal" data-bs-target="#addProviderModal">
                        <i class="fas fa-plus"></i> Add New Provider
                    </button>
                </div>
                <div class="search-filter-row">
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Search by name, specialty, or ID...">
                    </div>
                    <select class="filter-select">
                        <option value="">All Specialties</option>
                        <option value="general">General Practice</option>
                        <option value="pediatric">Pediatrics</option>
                        <option value="immunology">Immunology</option>
                        <option value="internal">Internal Medicine</option>
                    </select>
                    <select class="filter-select">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="on-leave">On Leave</option>
                    </select>
                    <select class="filter-select">
                        <option value="">Sort By</option>
                        <option value="name">Name (A-Z)</option>
                        <option value="rating">Rating (High-Low)</option>
                        <option value="patients">Patients (Most)</option>
                    </select>
                </div>
            </div>

            <!-- Providers Grid -->
            <div class="providers-grid">
                <!-- Provider Card 1 -->
                <div class="provider-card">
                    <span class="provider-status active">Active</span>
                    <div class="provider-header">
                        <div class="provider-avatar" style="background: linear-gradient(135deg, #3b82f6, #60a5fa);">SJ</div>
                        <div class="provider-info">
                            <h3 class="provider-name">Dr. Sarah Johnson</h3>
                            <p class="provider-specialty">General Practitioner</p>
                            <div class="provider-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </span>
                                <span class="rating-text">5.0 (248 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <div class="provider-details">
                        <div class="detail-item">
                            <i class="fas fa-id-card detail-icon"></i>
                            <div>
                                <div class="detail-label">License</div>
                                <div class="detail-value">MD-2018-45678</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users detail-icon"></i>
                            <div>
                                <div class="detail-label">Patients</div>
                                <div class="detail-value">847</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-syringe detail-icon"></i>
                            <div>
                                <div class="detail-label">Vaccinations</div>
                                <div class="detail-value">3,245</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar-check detail-icon"></i>
                            <div>
                                <div class="detail-label">Appointments</div>
                                <div class="detail-value">24 today</div>
                            </div>
                        </div>
                    </div>
                    <div class="provider-actions">
                        <button class="action-btn primary"><i class="fas fa-eye"></i> View</button>
                        <button class="action-btn secondary"><i class="fas fa-edit"></i> Edit</button>
                        <button class="action-btn danger"><i class="fas fa-ban"></i> Disable</button>
                    </div>
                </div>

                <!-- Provider Card 2 -->
                <div class="provider-card">
                    <span class="provider-status active">Active</span>
                    <div class="provider-header">
                        <div class="provider-avatar" style="background: linear-gradient(135deg, #10b981, #34d399);">MB</div>
                        <div class="provider-info">
                            <h3 class="provider-name">Dr. Michael Brown</h3>
                            <p class="provider-specialty">Pediatrician</p>
                            <div class="provider-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </span>
                                <span class="rating-text">4.9 (312 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <div class="provider-details">
                        <div class="detail-item">
                            <i class="fas fa-id-card detail-icon"></i>
                            <div>
                                <div class="detail-label">License</div>
                                <div class="detail-value">MD-2019-78901</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users detail-icon"></i>
                            <div>
                                <div class="detail-label">Patients</div>
                                <div class="detail-value">692</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-syringe detail-icon"></i>
                            <div>
                                <div class="detail-label">Vaccinations</div>
                                <div class="detail-value">2,876</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar-check detail-icon"></i>
                            <div>
                                <div class="detail-label">Appointments</div>
                                <div class="detail-value">18 today</div>
                            </div>
                        </div>
                    </div>
                    <div class="provider-actions">
                        <button class="action-btn primary"><i class="fas fa-eye"></i> View</button>
                        <button class="action-btn secondary"><i class="fas fa-edit"></i> Edit</button>
                        <button class="action-btn danger"><i class="fas fa-ban"></i> Disable</button>
                    </div>
                </div>

                <!-- Provider Card 3 -->
                <div class="provider-card">
                    <span class="provider-status active">Active</span>
                    <div class="provider-header">
                        <div class="provider-avatar" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">ED</div>
                        <div class="provider-info">
                            <h3 class="provider-name">Dr. Emily Davis</h3>
                            <p class="provider-specialty">Immunologist</p>
                            <div class="provider-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </span>
                                <span class="rating-text">5.0 (196 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <div class="provider-details">
                        <div class="detail-item">
                            <i class="fas fa-id-card detail-icon"></i>
                            <div>
                                <div class="detail-label">License</div>
                                <div class="detail-value">MD-2017-23456</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users detail-icon"></i>
                            <div>
                                <div class="detail-label">Patients</div>
                                <div class="detail-value">534</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-syringe detail-icon"></i>
                            <div>
                                <div class="detail-label">Vaccinations</div>
                                <div class="detail-value">2,145</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar-check detail-icon"></i>
                            <div>
                                <div class="detail-label">Appointments</div>
                                <div class="detail-value">15 today</div>
                            </div>
                        </div>
                    </div>
                    <div class="provider-actions">
                        <button class="action-btn primary"><i class="fas fa-eye"></i> View</button>
                        <button class="action-btn secondary"><i class="fas fa-edit"></i> Edit</button>
                        <button class="action-btn danger"><i class="fas fa-ban"></i> Disable</button>
                    </div>
                </div>

                <!-- Provider Card 4 -->
                <div class="provider-card">
                    <span class="provider-status on-leave">On Leave</span>
                    <div class="provider-header">
                        <div class="provider-avatar" style="background: linear-gradient(135deg, #8b5cf6, #a78bfa);">RM</div>
                        <div class="provider-info">
                            <h3 class="provider-name">Dr. Robert Miller</h3>
                            <p class="provider-specialty">Internal Medicine</p>
                            <div class="provider-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </span>
                                <span class="rating-text">4.8 (275 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <div class="provider-details">
                        <div class="detail-item">
                            <i class="fas fa-id-card detail-icon"></i>
                            <div>
                                <div class="detail-label">License</div>
                                <div class="detail-value">MD-2020-89012</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users detail-icon"></i>
                            <div>
                                <div class="detail-label">Patients</div>
                                <div class="detail-value">728</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-syringe detail-icon"></i>
                            <div>
                                <div class="detail-label">Vaccinations</div>
                                <div class="detail-value">2,954</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar-times detail-icon"></i>
                            <div>
                                <div class="detail-label">Return Date</div>
                                <div class="detail-value">Dec 15</div>
                            </div>
                        </div>
                    </div>
                    <div class="provider-actions">
                        <button class="action-btn primary"><i class="fas fa-eye"></i> View</button>
                        <button class="action-btn secondary"><i class="fas fa-edit"></i> Edit</button>
                        <button class="action-btn danger"><i class="fas fa-ban"></i> Disable</button>
                    </div>
                </div>

                <!-- Provider Card 5 -->
                <div class="provider-card">
                    <span class="provider-status active">Active</span>
                    <div class="provider-header">
                        <div class="provider-avatar" style="background: linear-gradient(135deg, #ef4444, #f87171);">JT</div>
                        <div class="provider-info">
                            <h3 class="provider-name">Dr. Jennifer Taylor</h3>
                            <p class="provider-specialty">General Practitioner</p>
                            <div class="provider-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </span>
                                <span class="rating-text">4.9 (189 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <div class="provider-details">
                        <div class="detail-item">
                            <i class="fas fa-id-card detail-icon"></i>
                            <div>
                                <div class="detail-label">License</div>
                                <div class="detail-value">MD-2021-34567</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users detail-icon"></i>
                            <div>
                                <div class="detail-label">Patients</div>
                                <div class="detail-value">456</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-syringe detail-icon"></i>
                            <div>
                                <div class="detail-label">Vaccinations</div>
                                <div class="detail-value">1,823</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar-check detail-icon"></i>
                            <div>
                                <div class="detail-label">Appointments</div>
                                <div class="detail-value">12 today</div>
                            </div>
                        </div>
                    </div>
                    <div class="provider-actions">
                        <button class="action-btn primary"><i class="fas fa-eye"></i> View</button>
                        <button class="action-btn secondary"><i class="fas fa-edit"></i> Edit</button>
                        <button class="action-btn danger"><i class="fas fa-ban"></i> Disable</button>
                    </div>
                </div>

                <!-- Provider Card 6 -->
                <div class="provider-card">
                    <span class="provider-status active">Active</span>
                    <div class="provider-header">
                        <div class="provider-avatar" style="background: linear-gradient(135deg, #14b8a6, #2dd4bf);">DW</div>
                        <div class="provider-info">
                            <h3 class="provider-name">Dr. David Wilson</h3>
                            <p class="provider-specialty">Pediatrician</p>
                            <div class="provider-rating">
                                <span class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </span>
                                <span class="rating-text">4.7 (145 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <div class="provider-details">
                        <div class="detail-item">
                            <i class="fas fa-id-card detail-icon"></i>
                            <div>
                                <div class="detail-label">License</div>
                                <div class="detail-value">MD-2022-56789</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users detail-icon"></i>
                            <div>
                                <div class="detail-label">Patients</div>
                                <div class="detail-value">389</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-syringe detail-icon"></i>
                            <div>
                                <div class="detail-label">Vaccinations</div>
                                <div class="detail-value">1,567</div>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar-check detail-icon"></i>
                            <div>
                                <div class="detail-label">Appointments</div>
                                <div class="detail-value">9 today</div>
                            </div>
                        </div>
                    </div>
                    <div class="provider-actions">
                        <button class="action-btn primary"><i class="fas fa-eye"></i> View</button>
                        <button class="action-btn secondary"><i class="fas fa-edit"></i> Edit</button>
                        <button class="action-btn danger"><i class="fas fa-ban"></i> Disable</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Provider Modal -->
    <div class="modal fade" id="addProviderModal" tabindex="-1" aria-labelledby="addProviderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white;">
                    <h5 class="modal-title" id="addProviderModalLabel">
                        <i class="fas fa-user-md me-2"></i>Add New Healthcare Provider
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addProviderForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Specialty *</label>
                                <select class="form-control" required>
                                    <option value="">Select specialty</option>
                                    <option>General Practice</option>
                                    <option>Pediatrics</option>
                                    <option>Immunology</option>
                                    <option>Internal Medicine</option>
                                    <option>Family Medicine</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">License Number *</label>
                                <input type="text" class="form-control" required placeholder="MD-YYYY-XXXXX">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Qualifications</label>
                            <textarea class="form-control" rows="2" placeholder="MD, PhD, Board Certified, etc."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Years of Experience</label>
                                <input type="number" class="form-control" min="0" max="50">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status *</label>
                                <select class="form-control" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="on-leave">On Leave</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bio</label>
                            <textarea class="form-control" rows="3" placeholder="Brief professional biography..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); border: none; padding: 0.75rem 2rem; font-weight: 600;">
                            <i class="fas fa-save me-2"></i>Add Provider
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add Provider Form
        document.getElementById('addProviderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Healthcare provider added successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('addProviderModal'));
            modal.hide();
            this.reset();
        });

        // Action Buttons
        document.querySelectorAll('.action-btn.primary').forEach(btn => {
            btn.addEventListener('click', () => alert('View provider details'));
        });

        document.querySelectorAll('.action-btn.secondary').forEach(btn => {
            btn.addEventListener('click', () => alert('Edit provider information'));
        });

        document.querySelectorAll('.action-btn.danger').forEach(btn => {
            btn.addEventListener('click', () => {
                if (confirm('Are you sure you want to disable this provider?')) {
                    alert('Provider disabled');
                }
            });
        });

        // Search functionality
        document.querySelector('.search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            document.querySelectorAll('.provider-card').forEach(card => {
                const name = card.querySelector('.provider-name').textContent.toLowerCase();
                const specialty = card.querySelector('.provider-specialty').textContent.toLowerCase();
                if (name.includes(searchTerm) || specialty.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
