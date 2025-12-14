<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Vaccinations - VacciTrack</title>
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

        .btn-add-vaccination {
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

        .btn-add-vaccination:hover {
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

        /* Content Area */
        .content-area {
            padding: 2rem;
        }

        /* Tab Navigation */
        .tab-navigation {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .tab-btn {
            padding: 1rem 2rem;
            background: transparent;
            border: none;
            color: #64748b;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .tab-btn.active {
            color: var(--primary-blue);
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary-blue);
        }

        .tab-btn:hover {
            color: var(--primary-blue);
        }

        .tab-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e2e8f0;
            color: #64748b;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            margin-left: 0.5rem;
        }

        .tab-btn.active .tab-count {
            background: var(--light-blue);
            color: var(--primary-blue);
        }

        /* Vaccination Cards */
        .vaccinations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .vaccination-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .vaccination-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--light-blue);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .vaccine-info {
            flex: 1;
        }

        .vaccine-name-card {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .vaccine-type {
            font-size: 0.85rem;
            color: #64748b;
            background: #f1f5f9;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            display: inline-block;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-badge.completed {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .status-badge.upcoming {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .status-badge.overdue {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .card-details {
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

        .detail-label {
            font-weight: 600;
            color: #1e293b;
        }

        .card-footer {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .action-btn-card {
            flex: 1;
            padding: 0.5rem 1rem;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .action-btn-card:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            background: var(--light-blue);
        }

        .action-btn-card i {
            margin-right: 0.25rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-icon {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1rem;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .empty-text {
            color: #64748b;
            margin-bottom: 1.5rem;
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

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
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

            .vaccinations-grid {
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

            .tab-navigation {
                overflow-x: auto;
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
                <a href="{{ url('patientdashboard/my-vaccinations') }}" class="menu-link active">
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
                <a href="{{ url('patientdashboard/healthcare-providers') }}" class="menu-link">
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
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ Auth::user()->name }}</h1>
                    <p class="page-subtitle">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <div class="top-bar-right">
                <button class="btn-add-vaccination" data-bs-toggle="modal" data-bs-target="#updatePatientModal" style="background: #10b981; margin-right: 0.5rem;">
                    <i class="fas fa-user-edit"></i>
                    Update Profile
                </button>
                <button class="btn-add-vaccination" data-bs-toggle="modal" data-bs-target="#addVaccinationModal">
                    <i class="fas fa-plus"></i>
                    Add New Vaccination
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-group">
                <div class="search-filter">
                    <div class="search-icon-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Search vaccinations...">
                    </div>
                </div>
                <div class="filter-item">
                    <span class="filter-label">Status:</span>
                    <select class="filter-select">
                        <option>All Status</option>
                        <option>Completed</option>
                        <option>Upcoming</option>
                        <option>Overdue</option>
                    </select>
                </div>
                <div class="filter-item">
                    <span class="filter-label">Year:</span>
                    <select class="filter-select">
                        <option>All Years</option>
                        <option>2025</option>
                        <option>2024</option>
                        <option>2023</option>
                    </select>
                </div>
                <div class="filter-item">
                    <span class="filter-label">Sort By:</span>
                    <select class="filter-select">
                        <option>Date (Newest)</option>
                        <option>Date (Oldest)</option>
                        <option>Name (A-Z)</option>
                        <option>Name (Z-A)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Tab Navigation -->
            <div class="tab-navigation">
                <button class="tab-btn active">
                    All Vaccinations
                    <span class="tab-count">24</span>
                </button>
                <button class="tab-btn">
                    Completed
                    <span class="tab-count">22</span>
                </button>
                <button class="tab-btn">
                    Upcoming
                    <span class="tab-count">2</span>
                </button>
                <button class="tab-btn">
                    Overdue
                    <span class="tab-count">0</span>
                </button>
            </div>

            <!-- Vaccinations Grid -->
            <div class="vaccinations-grid">
                <!-- Vaccination Card 1 -->
                <div class="vaccination-card">
                    <div class="card-header">
                        <div class="vaccine-info">
                            <h3 class="vaccine-name-card">COVID-19 Booster</h3>
                            <span class="vaccine-type">mRNA Vaccine</span>
                        </div>
                        <span class="status-badge completed">Completed</span>
                    </div>
                    <div class="card-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Date:</span> January 15, 2025</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span><span class="detail-label">Location:</span> City Health Center</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-user-md"></i>
                            <span><span class="detail-label">Provider:</span> Dr. Sarah Johnson</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hashtag"></i>
                            <span><span class="detail-label">Lot Number:</span> AB123456</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="action-btn-card">
                            <i class="fas fa-eye"></i> View Details
                        </button>
                        <button class="action-btn-card">
                            <i class="fas fa-download"></i> Certificate
                        </button>
                    </div>
                </div>

                <!-- Vaccination Card 2 -->
                <div class="vaccination-card">
                    <div class="card-header">
                        <div class="vaccine-info">
                            <h3 class="vaccine-name-card">Influenza (Flu Shot)</h3>
                            <span class="vaccine-type">Seasonal Vaccine</span>
                        </div>
                        <span class="status-badge completed">Completed</span>
                    </div>
                    <div class="card-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Date:</span> October 20, 2024</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span><span class="detail-label">Location:</span> Community Clinic</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-user-md"></i>
                            <span><span class="detail-label">Provider:</span> Dr. Michael Chen</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hashtag"></i>
                            <span><span class="detail-label">Lot Number:</span> FL987654</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="action-btn-card">
                            <i class="fas fa-eye"></i> View Details
                        </button>
                        <button class="action-btn-card">
                            <i class="fas fa-download"></i> Certificate
                        </button>
                    </div>
                </div>

                <!-- Vaccination Card 3 -->
                <div class="vaccination-card">
                    <div class="card-header">
                        <div class="vaccine-info">
                            <h3 class="vaccine-name-card">Tetanus (Tdap)</h3>
                            <span class="vaccine-type">Booster Vaccine</span>
                        </div>
                        <span class="status-badge upcoming">Upcoming</span>
                    </div>
                    <div class="card-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Scheduled:</span> March 10, 2025</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-clock"></i>
                            <span><span class="detail-label">Time:</span> 2:30 PM</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span><span class="detail-label">Location:</span> City Health Center</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-user-md"></i>
                            <span><span class="detail-label">Provider:</span> Dr. Sarah Johnson</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="action-btn-card">
                            <i class="fas fa-edit"></i> Reschedule
                        </button>
                        <button class="action-btn-card">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </div>

                <!-- Vaccination Card 4 -->
                <div class="vaccination-card">
                    <div class="card-header">
                        <div class="vaccine-info">
                            <h3 class="vaccine-name-card">Hepatitis B</h3>
                            <span class="vaccine-type">Series Vaccine</span>
                        </div>
                        <span class="status-badge upcoming">Upcoming</span>
                    </div>
                    <div class="card-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Scheduled:</span> March 25, 2025</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-clock"></i>
                            <span><span class="detail-label">Time:</span> 10:00 AM</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span><span class="detail-label">Location:</span> Medical Center West</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-info-circle"></i>
                            <span><span class="detail-label">Dose:</span> 2 of 3</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="action-btn-card">
                            <i class="fas fa-edit"></i> Reschedule
                        </button>
                        <button class="action-btn-card">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </div>

                <!-- Vaccination Card 5 -->
                <div class="vaccination-card">
                    <div class="card-header">
                        <div class="vaccine-info">
                            <h3 class="vaccine-name-card">Measles, Mumps, Rubella</h3>
                            <span class="vaccine-type">MMR Vaccine</span>
                        </div>
                        <span class="status-badge completed">Completed</span>
                    </div>
                    <div class="card-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Date:</span> June 15, 2023</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span><span class="detail-label">Location:</span> General Hospital</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-user-md"></i>
                            <span><span class="detail-label">Provider:</span> Dr. Emily White</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hashtag"></i>
                            <span><span class="detail-label">Lot Number:</span> MMR456789</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="action-btn-card">
                            <i class="fas fa-eye"></i> View Details
                        </button>
                        <button class="action-btn-card">
                            <i class="fas fa-download"></i> Certificate
                        </button>
                    </div>
                </div>

                <!-- Vaccination Card 6 -->
                <div class="vaccination-card">
                    <div class="card-header">
                        <div class="vaccine-info">
                            <h3 class="vaccine-name-card">Pneumococcal</h3>
                            <span class="vaccine-type">Bacterial Vaccine</span>
                        </div>
                        <span class="status-badge completed">Completed</span>
                    </div>
                    <div class="card-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Date:</span> September 5, 2023</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span><span class="detail-label">Location:</span> City Health Center</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-user-md"></i>
                            <span><span class="detail-label">Provider:</span> Dr. Sarah Johnson</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hashtag"></i>
                            <span><span class="detail-label">Lot Number:</span> PNC789012</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="action-btn-card view-details">
                            <i class="fas fa-eye"></i> View Details
                        </button>
                        <button class="action-btn-card download-cert">
                            <i class="fas fa-download"></i> Certificate
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Vaccination Modal -->
    <div class="modal fade" id="addVaccinationModal" tabindex="-1" aria-labelledby="addVaccinationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addVaccinationModalLabel">
                        <i class="fas fa-plus-circle me-2"></i>Add New Vaccination
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addVaccinationForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="vaccineName" class="form-label">Vaccine Name *</label>
                                <select class="form-control" id="vaccineName" required>
                                    <option value="">Select vaccine</option>
                                    <option>COVID-19</option>
                                    <option>Influenza (Flu)</option>
                                    <option>Tetanus (Tdap)</option>
                                    <option>Hepatitis A</option>
                                    <option>Hepatitis B</option>
                                    <option>MMR (Measles, Mumps, Rubella)</option>
                                    <option>Pneumococcal</option>
                                    <option>HPV</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="vaccineType" class="form-label">Vaccine Type</label>
                                <input type="text" class="form-control" id="vaccineType" placeholder="e.g., mRNA, Booster">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="vaccineDate" class="form-label">Vaccination Date *</label>
                                <input type="date" class="form-control" id="vaccineDate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="vaccineTime" class="form-label">Time</label>
                                <input type="time" class="form-control" id="vaccineTime">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="healthcareProvider" class="form-label">Healthcare Provider *</label>
                            <input type="text" class="form-control" id="healthcareProvider" placeholder="e.g., Dr. Sarah Johnson" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Location/Facility *</label>
                            <input type="text" class="form-control" id="location" placeholder="e.g., City Health Center" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="lotNumber" class="form-label">Lot Number</label>
                                <input type="text" class="form-control" id="lotNumber" placeholder="Enter lot number">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="doseNumber" class="form-label">Dose Number</label>
                                <input type="text" class="form-control" id="doseNumber" placeholder="e.g., 1 of 2">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nextDose" class="form-label">Next Dose Date (if applicable)</label>
                            <input type="date" class="form-control" id="nextDose">
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Additional Notes</label>
                            <textarea class="form-control" id="notes" rows="3" placeholder="Any side effects, reactions, or additional information..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="certificate" class="form-label">Upload Certificate (Optional)</label>
                            <input type="file" class="form-control" id="certificate" accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <button type="submit" class="btn btn-modal-primary">
                            <i class="fas fa-save me-2"></i>Save Vaccination Record
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Patient Information Modal -->
    <div class="modal fade" id="updatePatientModal" tabindex="-1" aria-labelledby="updatePatientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <h5 class="modal-title" id="updatePatientModalLabel">
                        <i class="fas fa-user-edit me-2"></i>Update Patient Information
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="updatePatientForm">
                        <!-- Personal Information Section -->
                        <h6 class="mb-3" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid var(--light-blue); padding-bottom: 0.5rem;">
                            <i class="fas fa-user me-2"></i>Personal Information
                        </h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="firstName" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="firstName" value="John" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="middleName" class="form-label">Middle Name</label>
                                <input type="text" class="form-control" id="middleName" value="Michael">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="lastName" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="lastName" value="Doe" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="dateOfBirth" class="form-label">Date of Birth *</label>
                                <input type="date" class="form-control" id="dateOfBirth" value="1990-05-15" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="gender" class="form-label">Gender *</label>
                                <select class="form-control" id="gender" required>
                                    <option value="">Select gender</option>
                                    <option value="male" selected>Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                    <option value="prefer-not">Prefer not to say</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="bloodType" class="form-label">Blood Type</label>
                                <select class="form-control" id="bloodType">
                                    <option value="">Select blood type</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+" selected>AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nationality" class="form-label">Nationality</label>
                                <input type="text" class="form-control" id="nationality" value="American">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="idNumber" class="form-label">ID/Passport Number</label>
                                <input type="text" class="form-control" id="idNumber" value="US123456789">
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <h6 class="mb-3 mt-4" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid var(--light-blue); padding-bottom: 0.5rem;">
                            <i class="fas fa-phone me-2"></i>Contact Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" value="john.doe@example.com" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" value="+1 (555) 123-4567" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="alternatePhone" class="form-label">Alternate Phone</label>
                                <input type="tel" class="form-control" id="alternatePhone" placeholder="+1 (555) 000-0000">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="emergencyContact" class="form-label">Emergency Contact</label>
                                <input type="tel" class="form-control" id="emergencyContact" value="+1 (555) 987-6543">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Street Address *</label>
                            <input type="text" class="form-control" id="address" value="123 Main Street, Apt 4B" required>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="city" value="New York" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="state" class="form-label">State/Province *</label>
                                <input type="text" class="form-control" id="state" value="NY" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="zipCode" class="form-label">ZIP/Postal Code *</label>
                                <input type="text" class="form-control" id="zipCode" value="10001" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="country" class="form-label">Country *</label>
                            <input type="text" class="form-control" id="country" value="United States" required>
                        </div>

                        <!-- Medical Information Section -->
                        <h6 class="mb-3 mt-4" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid var(--light-blue); padding-bottom: 0.5rem;">
                            <i class="fas fa-notes-medical me-2"></i>Medical Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="allergies" class="form-label">Allergies</label>
                                <textarea class="form-control" id="allergies" rows="3" placeholder="List any known allergies (medications, food, etc.)">Penicillin, Peanuts</textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="medicalConditions" class="form-label">Chronic Medical Conditions</label>
                                <textarea class="form-control" id="medicalConditions" rows="3" placeholder="List any chronic conditions or ongoing treatments">Asthma (controlled)</textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="currentMedications" class="form-label">Current Medications</label>
                                <textarea class="form-control" id="currentMedications" rows="3" placeholder="List current medications and dosages">Albuterol inhaler (as needed)</textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="medicalNotes" class="form-label">Additional Medical Notes</label>
                                <textarea class="form-control" id="medicalNotes" rows="3" placeholder="Any other relevant medical information">None</textarea>
                            </div>
                        </div>

                        <!-- Vaccination Eligibility Section -->
                        <h6 class="mb-3 mt-4" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid var(--light-blue); padding-bottom: 0.5rem;">
                            <i class="fas fa-syringe me-2"></i>Vaccination Eligibility Status
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="eligibilityStatus" class="form-label">Eligibility Status *</label>
                                <select class="form-control" id="eligibilityStatus" required>
                                    <option value="">Select status</option>
                                    <option value="eligible" selected>Eligible for All Vaccines</option>
                                    <option value="restricted">Restricted (Medical Conditions)</option>
                                    <option value="conditional">Conditional (Consult Required)</option>
                                    <option value="not-eligible">Not Eligible</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="pregnancyStatus" class="form-label">Pregnancy Status (if applicable)</label>
                                <select class="form-control" id="pregnancyStatus">
                                    <option value="">Not applicable</option>
                                    <option value="pregnant">Pregnant</option>
                                    <option value="breastfeeding">Breastfeeding</option>
                                    <option value="planning">Planning pregnancy</option>
                                    <option value="not-pregnant">Not pregnant</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="immunocompromised" class="form-label">Immunocompromised Status</label>
                                <select class="form-control" id="immunocompromised">
                                    <option value="no" selected>No</option>
                                    <option value="yes">Yes</option>
                                    <option value="unknown">Unknown</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="priorityGroup" class="form-label">Priority Group</label>
                                <select class="form-control" id="priorityGroup">
                                    <option value="">No priority group</option>
                                    <option value="healthcare">Healthcare Worker</option>
                                    <option value="elderly">Elderly (65+)</option>
                                    <option value="chronic-condition">Chronic Medical Condition</option>
                                    <option value="essential">Essential Worker</option>
                                    <option value="high-risk">High Risk</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="eligibilityNotes" class="form-label">Eligibility Notes</label>
                            <textarea class="form-control" id="eligibilityNotes" rows="2" placeholder="Any specific notes about vaccination eligibility or restrictions">No restrictions. Cleared for all standard adult vaccinations.</textarea>
                        </div>

                        <!-- Insurance Information Section -->
                        <h6 class="mb-3 mt-4" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid var(--light-blue); padding-bottom: 0.5rem;">
                            <i class="fas fa-id-card me-2"></i>Insurance Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="insuranceProvider" class="form-label">Insurance Provider</label>
                                <input type="text" class="form-control" id="insuranceProvider" value="Blue Cross Blue Shield">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="policyNumber" class="form-label">Policy Number</label>
                                <input type="text" class="form-control" id="policyNumber" value="BCBS123456789">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="groupNumber" class="form-label">Group Number</label>
                                <input type="text" class="form-control" id="groupNumber" value="GRP987654">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="insurancePhone" class="form-label">Insurance Contact Number</label>
                                <input type="tel" class="form-control" id="insurancePhone" value="1-800-123-4567">
                            </div>
                        </div>

                        <!-- Consent Section -->
                        <h6 class="mb-3 mt-4" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid var(--light-blue); padding-bottom: 0.5rem;">
                            <i class="fas fa-check-circle me-2"></i>Consent & Preferences
                        </h6>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="consentTreatment" checked>
                                <label class="form-check-label" for="consentTreatment">
                                    I consent to receive vaccinations and medical treatments
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="consentDataSharing" checked>
                                <label class="form-check-label" for="consentDataSharing">
                                    I consent to sharing vaccination records with healthcare providers
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="emailReminders" checked>
                                <label class="form-check-label" for="emailReminders">
                                    Send me email reminders for upcoming vaccinations
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="smsReminders" checked>
                                <label class="form-check-label" for="smsReminders">
                                    Send me SMS/text reminders
                                </label>
                            </div>
                        </div>

                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> All information is securely stored and protected under HIPAA regulations. Your data will only be shared with authorized healthcare providers.
                        </div>

                        <button type="submit" class="btn btn-modal-primary">
                            <i class="fas fa-save me-2"></i>Update Patient Information
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tab switching functionality
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                console.log('Tab switched to:', this.textContent.trim());
            });
        });

        // View Details buttons
        document.querySelectorAll('.view-details').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.vaccination-card');
                const vaccineName = card.querySelector('.vaccine-name-card').textContent;
                alert('Viewing details for: ' + vaccineName);
            });
        });

        // Download Certificate buttons
        document.querySelectorAll('.download-cert').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.vaccination-card');
                const vaccineName = card.querySelector('.vaccine-name-card').textContent;
                alert('Downloading certificate for: ' + vaccineName);
            });
        });

        // Reschedule and Cancel buttons for upcoming appointments
        document.querySelectorAll('.action-btn-card').forEach(btn => {
            btn.addEventListener('click', function() {
                if (this.textContent.includes('Reschedule')) {
                    const card = this.closest('.vaccination-card');
                    const vaccineName = card.querySelector('.vaccine-name-card').textContent;
                    alert('Rescheduling appointment for: ' + vaccineName);
                } else if (this.textContent.includes('Cancel')) {
                    const card = this.closest('.vaccination-card');
                    const vaccineName = card.querySelector('.vaccine-name-card').textContent;
                    if (confirm('Are you sure you want to cancel this appointment?')) {
                        alert('Appointment cancelled for: ' + vaccineName);
                    }
                }
            });
        });

        // Search functionality
        document.querySelector('.search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            console.log('Searching for:', searchTerm);
            document.querySelectorAll('.vaccination-card').forEach(card => {
                const vaccineName = card.querySelector('.vaccine-name-card').textContent.toLowerCase();
                if (vaccineName.includes(searchTerm)) {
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

        // Add Vaccination Form submission
        document.getElementById('addVaccinationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const vaccineName = document.getElementById('vaccineName').value;
            alert('Vaccination record saved: ' + vaccineName);
            bootstrap.Modal.getInstance(document.getElementById('addVaccinationModal')).hide();
            this.reset();
        });

        // Update Patient Form submission
        document.getElementById('updatePatientForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate required fields
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                alert('Please fill in all required fields.');
                return;
            }
            
            // Get form data
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const eligibilityStatus = document.getElementById('eligibilityStatus').value;
            
            // Here you would typically send data to backend via AJAX/fetch
            console.log('Updating patient information...');
            
            // Show success message
            alert(`Patient information updated successfully!\n\nName: ${firstName} ${lastName}\nEligibility: ${eligibilityStatus}`);
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('updatePatientModal'));
            modal.hide();
            
            // Optionally reload page or update UI
            // location.reload();
        });

        // Add New Vaccination button
        document.querySelector('.btn-add-vaccination').addEventListener('click', function() {
            console.log('Opening Add Vaccination Modal');
        });
    </script>
</body>
</html>