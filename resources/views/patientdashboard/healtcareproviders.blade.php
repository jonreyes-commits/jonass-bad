<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthcare Providers - VacciTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --secondary-blue: #3b82f6;
            --light-blue: #dbeafe;
            --dark-blue: #1e40af;
            --accent-blue: #60a5fa;
            --sidebar-width: 280px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            padding: 2rem 0;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 0 1.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .sidebar-brand i {
            font-size: 2rem;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
        }

        .menu-item {
            margin-bottom: 0.5rem;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .menu-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left: 4px solid white;
        }

        .menu-link i {
            font-size: 1.2rem;
            width: 24px;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            padding: 1.5rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .page-title-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .page-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1e293b;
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
            gap: 1rem;
        }

        .btn-add-provider {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-add-provider:hover {
            background: var(--dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        /* Filter Section */
        .filter-section {
            background: white;
            padding: 1.5rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .filter-group {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-filter {
            flex: 1;
            min-width: 250px;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: white;
        }

        .search-icon-wrapper {
            position: relative;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        .filter-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filter-label {
            font-weight: 600;
            color: #64748b;
            font-size: 0.9rem;
        }

        .filter-select {
            padding: 0.5rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            background: white;
            color: #1e293b;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary-blue);
        }

        /* Content Area */
        .content-area {
            padding: 2rem;
        }

        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card-small {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stat-icon-small {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-icon-small.blue {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .stat-icon-small.green {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .stat-icon-small.orange {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .stat-content {
            flex: 1;
        }

        .stat-value-small {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1e293b;
        }

        .stat-label-small {
            font-size: 0.85rem;
            color: #64748b;
        }

        /* Provider Cards */
        .providers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 1.5rem;
        }

        .provider-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .provider-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--light-blue);
        }

        .provider-header {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .provider-avatar {
            width: 80px;
            height: 80px;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .provider-info {
            flex: 1;
        }

        .provider-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .provider-specialty {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .provider-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .rating-stars {
            color: #f59e0b;
        }

        .rating-value {
            font-weight: 600;
            color: #1e293b;
        }

        .rating-count {
            color: #64748b;
            font-size: 0.85rem;
        }

        .provider-details {
            margin: 1rem 0;
        }

        .detail-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 0;
            color: #64748b;
            font-size: 0.9rem;
        }

        .detail-row i {
            width: 20px;
            color: var(--primary-blue);
        }

        .provider-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .badge-tag {
            padding: 0.35rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-tag.primary {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .badge-tag.success {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .badge-tag.warning {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .provider-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .action-btn {
            flex: 1;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .action-btn:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            background: var(--light-blue);
        }

        .action-btn.primary {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }

        .action-btn.primary:hover {
            background: var(--dark-blue);
        }

        /* Featured Provider Card */
        .featured-section {
            margin-bottom: 2rem;
        }

        .featured-card {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 20px;
            padding: 2rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .featured-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .featured-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .featured-avatar {
            width: 100px;
            height: 100px;
            border-radius: 20px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--primary-blue);
            font-weight: 700;
        }

        .featured-info h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .featured-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 2rem;
            border: none;
        }

        .modal-title {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 2rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.1);
        }

        .btn-modal-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-modal-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .providers-grid {
                grid-template-columns: 1fr;
            }

            .top-bar {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .filter-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-syringe"></i>
            <span>VacciTrack</span>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="{{ url('patientdashboard/') }}" class="menu-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url('patientdashboard/my-vaccinations') }}" class="menu-link">
                    <i class="fas fa-clipboard-list"></i>
                    <span>My Vaccinations</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url('patientdashboard/appointments') }}" class="menu-link">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Appointments</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url('patientdashboard/family-members') }}" class="menu-link">
                    <i class="fas fa-users"></i>
                    <span>Family Members</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url('patientdashboard/healthcare-providers') }}" class="menu-link active">
                    <i class="fas fa-hospital"></i>
                    <span>Healthcare Providers</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url('patientdashboard/medical-records') }}" class="menu-link">
                    <i class="fas fa-file-medical"></i>
                    <span>Medical Records</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url('patientdashboard/reminders') }}" class="menu-link">
                    <i class="fas fa-bell"></i>
                    <span>Reminders</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url('patientdashboard/help-reports') }}" class="menu-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Reports</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url('patientdashboard/settings') }}" class="menu-link">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ url('patientdashboard/help-reports') }}" class="menu-link">
                    <i class="fas fa-question-circle"></i>
                    <span>Help & Support</span>
                </a>
            </li>
            <li class="menu-item" style="margin-top: 2rem;">
                <a href="{{ url('patientdashboard/logout') }}" class="menu-link">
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
                <div class="page-icon">
                    <i class="fas fa-hospital"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ Auth::user()->name }}</h1>
                    <p class="page-subtitle">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <div class="top-bar-right">
                <button class="btn-add-provider" data-bs-toggle="modal" data-bs-target="#addProviderModal">
                    <i class="fas fa-plus"></i>
                    Add Provider
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-group">
                <div class="search-filter">
                    <div class="search-icon-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Search providers by name or specialty...">
                    </div>
                </div>
                <div class="filter-item">
                    <span class="filter-label">Specialty:</span>
                    <select class="filter-select">
                        <option>All Specialties</option>
                        <option>Family Medicine</option>
                        <option>Pediatrics</option>
                        <option>Internal Medicine</option>
                        <option>Immunology</option>
                        <option>Travel Medicine</option>
                    </select>
                </div>
                <div class="filter-item">
                    <span class="filter-label">Location:</span>
                    <select class="filter-select">
                        <option>All Locations</option>
                        <option>City Health Center</option>
                        <option>General Hospital</option>
                        <option>Community Clinic</option>
                        <option>Medical Center West</option>
                    </select>
                </div>
                <div class="filter-item">
                    <span class="filter-label">Sort By:</span>
                    <select class="filter-select">
                        <option>Highest Rated</option>
                        <option>Most Recent</option>
                        <option>Name (A-Z)</option>
                        <option>Specialty</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-card-small">
                    <div class="stat-icon-small blue">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">8</div>
                        <div class="stat-label-small">Total Providers</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small green">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">4.8</div>
                        <div class="stat-label-small">Avg. Rating</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small orange">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">32</div>
                        <div class="stat-label-small">Total Visits</div>
                    </div>
                </div>
            </div>

            <!-- Featured Provider -->
            <div class="featured-section">
                <div class="featured-card">
                    <div class="featured-header">
                        <div class="featured-avatar">SJ</div>
                        <div class="featured-info">
                            <h3>Dr. Sarah Johnson, MD</h3>
                            <p style="margin-bottom: 0.5rem; opacity: 0.9;">Family Medicine Specialist</p>
                            <span class="featured-badge">
                                <i class="fas fa-award"></i>
                                Primary Care Provider
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Providers Grid -->
            <div class="providers-grid">
                <!-- Provider Card 1 -->
                <div class="provider-card">
                    <div class="provider-header">
                        <div class="provider-avatar">SJ</div>
                        <div class="provider-info">
                            <h3 class="provider-name">Dr. Sarah Johnson</h3>
                            <p class="provider-specialty">Family Medicine</p>
                            <div class="provider-rating">
                                <div class="rating-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="rating-value">5.0</span>
                                <span class="rating-count">(28 reviews)</span>
                            </div>
                        </div>
                    </div>

                    <div class="provider-details">
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span>City Health Center</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>123 Main Street, Downtown</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-phone"></i>
                            <span>(555) 123-4567</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-syringe"></i>
                            <span>12 vaccinations administered</span>
                        </div>
                    </div>

                    <div class="provider-badges">
                        <span class="badge-tag primary">Primary Care</span>
                        <span class="badge-tag success">Accepts Insurance</span>
                        <span class="badge-tag warning">Walk-ins Welcome</span>
                    </div>

                    <div class="provider-actions">
                        <button class="action-btn primary">
                            <i class="fas fa-calendar-plus"></i> Book Appointment
                        </button>
                        <button class="action-btn">
                            <i class="fas fa-eye"></i> View Profile
                        </button>
                    </div>
                </div>

                <!-- Provider Card 2 -->
                <div class="provider-card">
                    <div class="provider-header">
                        <div class="provider-avatar">MC</div>
                        <div class="provider-info">
                            <h3 class="provider-name">Dr. Michael Chen</h3>
                            <p class="provider-specialty">Pediatrics</p>
                            <div class="provider-rating">
                                <div class="rating-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                                <span class="rating-value">4.8</span>
                                <span class="rating-count">(35 reviews)</span>
                            </div>
                        </div>
                    </div>

                    <div class="provider-details">
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span>Children's Medical Center</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>456 Oak Avenue, Westside</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-phone"></i>
                            <span>(555) 234-5678</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-syringe"></i>
                            <span>8 vaccinations administered</span>
                        </div>
                    </div>

                    <div class="provider-badges">
                        <span class="badge-tag primary">Pediatric Specialist</span>
                        <span class="badge-tag success">Evening Hours</span>
                    </div>

                    <div class="provider-actions">
                        <button class="action-btn primary">
                            <i class="fas fa-calendar-plus"></i> Book Appointment
                        </button>
                        <button class="action-btn">
                            <i class="fas fa-eye"></i> View Profile
                        </button>
                    </div>
                </div>

                <!-- Provider Card 3 -->
                <div class="provider-card">
                    <div class="provider-header">
                        <div class="provider-avatar">EW</div>
                        <div class="provider-info">
                            <h3 class="provider-name">Dr. Emily White</h3>
                            <p class="provider-specialty">Internal Medicine</p>
                            <div class="provider-rating">
                                <div class="rating-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                                <span class="rating-value">4.5</span>
                                <span class="rating-count">(89 reviews)</span>
                            </div>
                        </div>
                    </div>
                    <div class="provider-details">
                        <div class="detail-row">
                            <i class="fas fa-phone"></i>
                            <span>(555) 555-3456</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-envelope"></i>
                            <span>emily.white@healthcenter.com</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>General Hospital, Building A</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-clock"></i>
                            <span>Mon-Fri: 8:00 AM - 5:00 PM</span>
                        </div>
                    </div>
                    <div class="provider-badges">
                        <span class="badge-tag primary">Internal Medicine</span>
                        <span class="badge-tag success">Accepts Insurance</span>
                        <span class="badge-tag warning">2+ Years</span>
                    </div>
                    <div class="provider-actions">
                        <button class="action-btn primary book-appointment">
                            <i class="fas fa-calendar-plus"></i> Book Appointment
                        </button>
                        <button class="action-btn view-provider">
                            <i class="fas fa-eye"></i> View Profile
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Provider Modal -->
    <div class="modal fade" id="addProviderModal" tabindex="-1" aria-labelledby="addProviderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProviderModalLabel">
                        <i class="fas fa-hospital me-2"></i>Add Healthcare Provider
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addProviderForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="providerName" class="form-label">Provider Name *</label>
                                <input type="text" class="form-control" id="providerName" placeholder="Dr. John Smith" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="specialty" class="form-label">Specialty *</label>
                                <select class="form-select" id="specialty" required>
                                    <option value="">Select specialty</option>
                                    <option>Family Medicine</option>
                                    <option>Pediatrics</option>
                                    <option>Internal Medicine</option>
                                    <option>Immunology</option>
                                    <option>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="providerPhone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="providerPhone" placeholder="(555) 555-1234" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="providerEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="providerEmail" placeholder="doctor@hospital.com">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="providerLocation" class="form-label">Location/Facility *</label>
                            <input type="text" class="form-control" id="providerLocation" placeholder="City Health Center" required>
                        </div>

                        <div class="mb-3">
                            <label for="providerAddress" class="form-label">Address</label>
                            <input type="text" class="form-control" id="providerAddress" placeholder="123 Main Street">
                        </div>

                        <div class="mb-3">
                            <label for="providerHours" class="form-label">Office Hours</label>
                            <input type="text" class="form-control" id="providerHours" placeholder="Mon-Fri: 9:00 AM - 5:00 PM">
                        </div>

                        <div class="mb-3">
                            <label for="providerNotes" class="form-label">Additional Notes</label>
                            <textarea class="form-control" id="providerNotes" rows="3" placeholder="Any special notes about this provider..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-modal-primary">
                            <i class="fas fa-save me-2"></i>Save Provider
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Book Appointment buttons
        document.querySelectorAll('.book-appointment').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.provider-card');
                const providerName = card.querySelector('.provider-name').textContent;
                alert('Booking appointment with: ' + providerName);
            });
        });

        // View Profile buttons
        document.querySelectorAll('.view-provider').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.provider-card');
                const providerName = card.querySelector('.provider-name').textContent;
                alert('Viewing profile for: ' + providerName);
            });
        });

        // Search functionality
        document.querySelector('.search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            console.log('Searching for:', searchTerm);
            document.querySelectorAll('.provider-card').forEach(card => {
                const providerName = card.querySelector('.provider-name').textContent.toLowerCase();
                const specialty = card.querySelector('.provider-specialty').textContent.toLowerCase();
                if (providerName.includes(searchTerm) || specialty.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Filter functionality
        document.querySelectorAll('.filter-select').forEach(select => {
            select.addEventListener('change', function() {
                console.log('Filter changed:', this.value);
            });
        });

        // Form submission
        document.getElementById('addProviderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const providerName = document.getElementById('providerName').value;
            alert('Provider saved: ' + providerName);
            bootstrap.Modal.getInstance(document.getElementById('addProviderModal')).hide();
            this.reset();
        });

        // Add Provider button
        document.querySelector('.btn-add-provider').addEventListener('click', function() {
            console.log('Opening Add Provider Modal');
        });
    </script>
</body>
</html>