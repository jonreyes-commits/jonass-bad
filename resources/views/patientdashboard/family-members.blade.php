<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Members - VacciTrack</title>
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

        .btn-add-member {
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

        .btn-add-member:hover {
            background: var(--dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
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

        .stat-icon-small.purple {
            background: rgba(168, 85, 247, 0.1);
            color: #a855f7;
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

        /* Family Members Grid */
        .members-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .member-card {
            background: white;
            border-radius: 20px;
            padding: 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            overflow: hidden;
            border: 2px solid transparent;
        }

        .member-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--light-blue);
        }

        .member-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            padding: 2rem 1.5rem 1rem;
            text-align: center;
            position: relative;
        }

        .member-header.primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        }

        .member-header.child {
            background: linear-gradient(135deg, #22c55e, #10b981);
        }

        .member-header.spouse {
            background: linear-gradient(135deg, #a855f7, #9333ea);
        }

        .member-header.parent {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .member-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 0 auto 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .member-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.25rem;
        }

        .member-relation {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.9);
            background: rgba(255, 255, 255, 0.2);
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            display: inline-block;
        }

        .member-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .member-body {
            padding: 1.5rem;
        }

        .member-info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .member-info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #64748b;
            font-size: 0.85rem;
        }

        .info-value {
            color: #1e293b;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .vaccination-progress {
            margin: 1rem 0;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .progress-label {
            font-size: 0.85rem;
            color: #64748b;
        }

        .progress-percentage {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .progress-bar-custom {
            height: 8px;
            background: #f1f5f9;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 10px;
            transition: width 1s ease;
        }

        .member-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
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

        /* Alert Cards */
        .alert-section {
            margin-bottom: 2rem;
        }

        .alert-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 1rem;
            border-left: 4px solid #f59e0b;
        }

        .alert-card.warning {
            border-left-color: #f59e0b;
            background: #fffbeb;
        }

        .alert-card.danger {
            border-left-color: #ef4444;
            background: #fef2f2;
        }

        .alert-card.info {
            border-left-color: var(--primary-blue);
            background: var(--light-blue);
        }

        .alert-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.75rem;
        }

        .alert-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .alert-icon.warning {
            background: #fef3c7;
            color: #f59e0b;
        }

        .alert-icon.danger {
            background: #fee2e2;
            color: #ef4444;
        }

        .alert-icon.info {
            background: #dbeafe;
            color: var(--primary-blue);
        }

        .alert-title {
            font-weight: 700;
            color: #1e293b;
            font-size: 1.1rem;
        }

        .alert-body {
            color: #64748b;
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

            .members-grid {
                grid-template-columns: 1fr;
            }

            .top-bar {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .stats-row {
                grid-template-columns: 1fr;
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
                <a href="{{ url('patientdashboard/family-members') }}" class="menu-link active">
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
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ Auth::user()->name }}</h1>
                    <p class="page-subtitle">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <div class="top-bar-right">
                <button class="btn-add-member" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                    <i class="fas fa-user-plus"></i>
                    Add Family Member
                </button>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-card-small">
                    <div class="stat-icon-small blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">5</div>
                        <div class="stat-label-small">Total Members</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">94%</div>
                        <div class="stat-label-small">Avg. Completion</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small orange">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">7</div>
                        <div class="stat-label-small">Upcoming Vaccines</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small purple">
                        <i class="fas fa-child"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">2</div>
                        <div class="stat-label-small">Children</div>
                    </div>
                </div>
            </div>

            <!-- Alert Section -->
            <div class="alert-section">
                <div class="alert-card warning">
                    <div class="alert-header">
                        <div class="alert-icon warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <div class="alert-title">Emma Doe - HPV Vaccine Due</div>
                        </div>
                    </div>
                    <div class="alert-body">
                        Your daughter Emma has an upcoming HPV vaccine scheduled for March 15, 2025. Don't forget to book an appointment.
                    </div>
                </div>

                <div class="alert-card info">
                    <div class="alert-header">
                        <div class="alert-icon info">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div>
                            <div class="alert-title">Flu Season Reminder</div>
                        </div>
                    </div>
                    <div class="alert-body">
                        It's flu season! Make sure all family members are up to date with their annual flu shots.
                    </div>
                </div>
            </div>

            <!-- Family Members Grid -->
            <div class="members-grid">
                <!-- Member Card 1 - Primary Account -->
                <div class="member-card">
                    <div class="member-header primary">
                        <span class="member-badge">
                            <i class="fas fa-crown"></i> Primary
                        </span>
                        <div class="member-avatar">JD</div>
                        <h3 class="member-name">John Doe</h3>
                        <span class="member-relation">You</span>
                    </div>
                    <div class="member-body">
                        <div class="member-info-row">
                            <span class="info-label">Age</span>
                            <span class="info-value">35 years</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Date of Birth</span>
                            <span class="info-value">Jan 15, 1990</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Blood Type</span>
                            <span class="info-value">O+</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Total Vaccines</span>
                            <span class="info-value">24</span>
                        </div>
                        
                        <div class="vaccination-progress">
                            <div class="progress-header">
                                <span class="progress-label">Immunization Progress</span>
                                <span class="progress-percentage">92%</span>
                            </div>
                            <div class="progress-bar-custom">
                                <div class="progress-fill" style="width: 92%"></div>
                            </div>
                        </div>

                        <div class="member-actions">
                            <button class="action-btn primary">
                                <i class="fas fa-clipboard-list"></i> View Records
                            </button>
                            <button class="action-btn">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Member Card 2 - Spouse -->
                <div class="member-card">
                    <div class="member-header spouse">
                        <div class="member-avatar">JD</div>
                        <h3 class="member-name">Jane Doe</h3>
                        <span class="member-relation">Spouse</span>
                    </div>
                    <div class="member-body">
                        <div class="member-info-row">
                            <span class="info-label">Age</span>
                            <span class="info-value">33 years</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Date of Birth</span>
                            <span class="info-value">May 20, 1992</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Blood Type</span>
                            <span class="info-value">A+</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Total Vaccines</span>
                            <span class="info-value">26</span>
                        </div>
                        
                        <div class="vaccination-progress">
                            <div class="progress-header">
                                <span class="progress-label">Immunization Progress</span>
                                <span class="progress-percentage">96%</span>
                            </div>
                            <div class="progress-bar-custom">
                                <div class="progress-fill" style="width: 96%"></div>
                            </div>
                        </div>

                        <div class="member-actions">
                            <button class="action-btn primary">
                                <i class="fas fa-clipboard-list"></i> View Records
                            </button>
                            <button class="action-btn">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Member Card 3 - Child 1 -->
                <div class="member-card">
                    <div class="member-header child">
                        <div class="member-avatar">ED</div>
                        <h3 class="member-name">Emma Doe</h3>
                        <span class="member-relation">Daughter</span>
                    </div>
                    <div class="member-body">
                        <div class="member-info-row">
                            <span class="info-label">Age</span>
                            <span class="info-value">12 years</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Date of Birth</span>
                            <span class="info-value">Aug 10, 2013</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Blood Type</span>
                            <span class="info-value">O+</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Total Vaccines</span>
                            <span class="info-value">18</span>
                        </div>
                        
                        <div class="vaccination-progress">
                            <div class="progress-header">
                                <span class="progress-label">Immunization Progress</span>
                                <span class="progress-percentage">90%</span>
                            </div>
                            <div class="progress-bar-custom">
                                <div class="progress-fill" style="width: 90%"></div>
                            </div>
                        </div>

                        <div class="member-actions">
                            <button class="action-btn primary">
                                <i class="fas fa-clipboard-list"></i> View Records
                            </button>
                            <button class="action-btn">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Member Card 4 - Child 2 -->
                <div class="member-card">
                    <div class="member-header child">
                        <div class="member-avatar">LD</div>
                        <h3 class="member-name">Liam Doe</h3>
                        <span class="member-relation">Son</span>
                    </div>
                    <div class="member-body">
                        <div class="member-info-row">
                            <span class="info-label">Age</span>
                            <span class="info-value">8 years</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Date of Birth</span>
                            <span class="info-value">Mar 22, 2017</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Blood Type</span>
                            <span class="info-value">A+</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Total Vaccines</span>
                            <span class="info-value">14</span>
                        </div>
                        
                        <div class="vaccination-progress">
                            <div class="progress-header">
                                <span class="progress-label">Immunization Progress</span>
                                <span class="progress-percentage">78%</span>
                            </div>
                            <div class="progress-bar-custom">
                                <div class="progress-fill" style="width: 78%"></div>
                            </div>
                        </div>

                        <div class="member-actions">
                            <button class="action-btn primary view-records">
                                <i class="fas fa-clipboard-list"></i> View Records
                            </button>
                            <button class="action-btn edit-member">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Member Card 5 - Parent -->
                <div class="member-card">
                    <div class="member-header parent">
                        <div class="member-avatar">MS</div>
                        <h3 class="member-name">Mary Smith</h3>
                        <span class="member-relation">Mother</span>
                    </div>
                    <div class="member-body">
                        <div class="member-info-row">
                            <span class="info-label">Age</span>
                            <span class="info-value">68 years</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Date of Birth</span>
                            <span class="info-value">Nov 5, 1957</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Blood Type</span>
                            <span class="info-value">B+</span>
                        </div>
                        <div class="member-info-row">
                            <span class="info-label">Total Vaccines</span>
                            <span class="info-value">22</span>
                        </div>
                        
                        <div class="vaccination-progress">
                            <div class="progress-header">
                                <span class="progress-label">Immunization Progress</span>
                                <span class="progress-percentage">92%</span>
                            </div>
                            <div class="progress-bar-custom">
                                <div class="progress-fill" style="width: 92%"></div>
                            </div>
                        </div>

                        <div class="member-actions">
                            <button class="action-btn primary view-records">
                                <i class="fas fa-clipboard-list"></i> View Records
                            </button>
                            <button class="action-btn edit-member">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Member Modal -->
    <div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addMemberModalLabel">
                        <i class="fas fa-user-plus me-2"></i>Add Family Member
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addMemberForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="memberName" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="memberName" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="relationship" class="form-label">Relationship *</label>
                                <select class="form-select" id="relationship" required>
                                    <option value="">Select relationship</option>
                                    <option>Spouse</option>
                                    <option>Child</option>
                                    <option>Son</option>
                                    <option>Daughter</option>
                                    <option>Parent</option>
                                    <option>Mother</option>
                                    <option>Father</option>
                                    <option>Sibling</option>
                                    <option>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="memberDOB" class="form-label">Date of Birth *</label>
                                <input type="date" class="form-control" id="memberDOB" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="gender" class="form-label">Gender *</label>
                                <select class="form-select" id="gender" required>
                                    <option value="">Select gender</option>
                                    <option>Male</option>
                                    <option>Female</option>
                                    <option>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="bloodType" class="form-label">Blood Type</label>
                                <select class="form-select" id="bloodType">
                                    <option value="">Select blood type</option>
                                    <option>A+</option>
                                    <option>A-</option>
                                    <option>B+</option>
                                    <option>B-</option>
                                    <option>AB+</option>
                                    <option>AB-</option>
                                    <option>O+</option>
                                    <option>O-</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="memberPhone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="memberPhone" placeholder="(555) 555-1234">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="memberEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="memberEmail" placeholder="member@email.com">
                        </div>

                        <div class="mb-3">
                            <label for="allergies" class="form-label">Known Allergies</label>
                            <textarea class="form-control" id="allergies" rows="2" placeholder="List any known allergies..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="medicalNotes" class="form-label">Medical Notes</label>
                            <textarea class="form-control" id="medicalNotes" rows="3" placeholder="Any relevant medical information..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-modal-primary">
                            <i class="fas fa-save me-2"></i>Add Family Member
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // View Records buttons
        document.querySelectorAll('.view-records').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.member-card');
                const memberName = card.querySelector('.member-name').textContent;
                alert('Viewing vaccination records for: ' + memberName);
            });
        });

        // Edit Member buttons
        document.querySelectorAll('.edit-member').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.member-card');
                const memberName = card.querySelector('.member-name').textContent;
                alert('Editing profile for: ' + memberName);
            });
        });

        // Form submission
        document.getElementById('addMemberForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const memberName = document.getElementById('memberName').value;
            const relationship = document.getElementById('relationship').value;
            alert('Family member added: ' + memberName + ' (' + relationship + ')');
            bootstrap.Modal.getInstance(document.getElementById('addMemberModal')).hide();
            this.reset();
        });

        // Add Family Member button
        document.querySelector('.btn-add-member').addEventListener('click', function() {
            console.log('Opening Add Family Member Modal');
        });

        // Alert cards close functionality (optional)
        document.querySelectorAll('.alert-card').forEach(alert => {
            alert.addEventListener('click', function() {
                console.log('Alert clicked:', this.querySelector('.alert-title').textContent);
            });
        });
    </script>
</body>
</html>