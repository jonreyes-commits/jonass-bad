<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - VacciTrack</title>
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

        .search-bar {
            display: flex;
            align-items: center;
            background: #f1f5f9;
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            width: 400px;
            max-width: 100%;
        }

        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            margin-left: 0.5rem;
        }

        .search-bar i {
            color: #64748b;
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
        }

        .notification-btn:hover {
            background: var(--light-blue);
            color: var(--primary-blue);
        }

        .notification-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #ef4444;
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: #1e293b;
        }

        .user-role {
            font-size: 0.85rem;
            color: #64748b;
        }

        /* Dashboard Content */
        .dashboard-content {
            padding: 2rem;
        }

        .welcome-section {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 20px;
            padding: 2.5rem;
            color: white;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .welcome-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .welcome-text {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        /* Stats Cards */
        .stats-grid {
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
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .stat-icon.orange {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .stat-icon.red {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.9rem;
        }

        .stat-trend {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.85rem;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
        }

        .stat-trend.up {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .stat-trend.down {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        /* Section Cards */
        .section-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e293b;
        }

        .btn-view-all {
            background: var(--light-blue);
            color: var(--primary-blue);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-view-all:hover {
            background: var(--primary-blue);
            color: white;
        }

        /* Vaccination List */
        .vaccination-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 0.75rem;
            transition: all 0.3s ease;
            border: 2px solid #f1f5f9;
        }

        .vaccination-item:hover {
            background: #f8fafc;
            border-color: var(--light-blue);
        }

        .vaccine-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 1rem;
        }

        .vaccine-icon.completed {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .vaccine-icon.upcoming {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .vaccine-details {
            flex: 1;
        }

        .vaccine-name {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .vaccine-date {
            font-size: 0.9rem;
            color: #64748b;
        }

        .vaccine-status {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .vaccine-status.completed {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .vaccine-status.upcoming {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .action-btn {
            background: white;
            border: 2px solid var(--light-blue);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--primary-blue);
        }

        .action-btn:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
        }

        .action-btn i {
            font-size: 2rem;
            margin-bottom: 0.75rem;
            display: block;
        }

        .action-btn-text {
            font-weight: 600;
        }

        /* Progress Bar */
        .progress-bar-custom {
            height: 8px;
            background: #f1f5f9;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 10px;
            transition: width 1s ease;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .search-bar {
                width: 100%;
            }

            .top-bar {
                flex-direction: column;
                gap: 1rem;
            }

            .stats-grid {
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
                <a href="{{ url('patientdashboard/') }}" class="menu-link active">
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
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search vaccinations, appointments...">
            </div>
            <div class="top-bar-right">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </button>
                <div class="user-profile">
                    <div class="user-info">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">{{ Auth::user()->role }}</div>
                    </div>
                    <div class="user-avatar">JD</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <h1 class="welcome-title">Welcome back, John! 👋</h1>
                <p class="welcome-text">Stay on top of your health. You have 2 upcoming vaccinations this month.</p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon blue">
                            <i class="fas fa-syringe"></i>
                        </div>
                        <span class="stat-trend up">
                            <i class="fas fa-arrow-up"></i> 12%
                        </span>
                    </div>
                    <div class="stat-value">24</div>
                    <div class="stat-label">Total Vaccinations</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <span class="stat-trend up">
                            <i class="fas fa-arrow-up"></i> 100%
                        </span>
                    </div>
                    <div class="stat-value">22</div>
                    <div class="stat-label">Completed</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon orange">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="stat-value">2</div>
                    <div class="stat-label">Upcoming</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon red">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Overdue</div>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="row">
                <div class="col-lg-8">
                    <!-- Recent Vaccinations -->
                    <div class="section-card">
                        <div class="section-header">
                            <h2 class="section-title">Recent Vaccinations</h2>
                            <button class="btn-view-all">View All</button>
                        </div>

                        <div class="vaccination-item">
                            <div class="vaccine-icon completed">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="vaccine-details">
                                <div class="vaccine-name">COVID-19 Booster</div>
                                <div class="vaccine-date">Received on January 15, 2025</div>
                            </div>
                            <span class="vaccine-status completed">Completed</span>
                        </div>

                        <div class="vaccination-item">
                            <div class="vaccine-icon completed">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="vaccine-details">
                                <div class="vaccine-name">Influenza (Flu Shot)</div>
                                <div class="vaccine-date">Received on October 20, 2024</div>
                            </div>
                            <span class="vaccine-status completed">Completed</span>
                        </div>

                        <div class="vaccination-item">
                            <div class="vaccine-icon upcoming">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="vaccine-details">
                                <div class="vaccine-name">Tetanus (Tdap)</div>
                                <div class="vaccine-date">Scheduled for March 10, 2025</div>
                            </div>
                            <span class="vaccine-status upcoming">Upcoming</span>
                        </div>

                        <div class="vaccination-item">
                            <div class="vaccine-icon upcoming">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="vaccine-details">
                                <div class="vaccine-name">Hepatitis B</div>
                                <div class="vaccine-date">Scheduled for March 25, 2025</div>
                            </div>
                            <span class="vaccine-status upcoming">Upcoming</span>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="section-card">
                        <div class="section-header">
                            <h2 class="section-title">Quick Actions</h2>
                        </div>
                        <div class="quick-actions">
                            <div class="action-btn" data-bs-toggle="modal" data-bs-target="#registerPatientModal">
                                <i class="fas fa-user-plus"></i>
                                <div class="action-btn-text">Register Patient</div>
                            </div>
                            <div class="action-btn">
                                <i class="fas fa-plus-circle"></i>
                                <div class="action-btn-text">Add Vaccination</div>
                            </div>
                            <div class="action-btn">
                                <i class="fas fa-calendar-plus"></i>
                                <div class="action-btn-text">Book Appointment</div>
                            </div>
                            <div class="action-btn">
                                <i class="fas fa-download"></i>
                                <div class="action-btn-text">Download Records</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Immunization Progress -->
                    <div class="section-card">
                        <div class="section-header">
                            <h2 class="section-title">Immunization Progress</h2>
                        </div>
                        <div style="text-align: center; margin-bottom: 1.5rem;">
                            <div style="font-size: 3rem; font-weight: 700; color: var(--primary-blue);">92%</div>
                            <div style="color: #64748b; margin-top: 0.5rem;">You're almost fully protected!</div>
                            <div class="progress-bar-custom">
                                <div class="progress-fill" style="width: 92%"></div>
                            </div>
                        </div>
                        <div style="padding: 1rem; background: #f8fafc; border-radius: 10px; margin-bottom: 1rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span style="color: #64748b; font-size: 0.9rem;">Routine Vaccines</span>
                                <span style="font-weight: 600;">100%</span>
                            </div>
                            <div class="progress-bar-custom">
                                <div class="progress-fill" style="width: 100%"></div>
                            </div>
                        </div>
                        <div style="padding: 1rem; background: #f8fafc; border-radius: 10px; margin-bottom: 1rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span style="color: #64748b; font-size: 0.9rem;">Boosters</span>
                                <span style="font-weight: 600;">75%</span>
                            </div>
                            <div class="progress-bar-custom">
                                <div class="progress-fill" style="width: 75%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Appointments -->
                    <div class="section-card">
                        <div class="section-header">
                            <h2 class="section-title">Next Appointment</h2>
                        </div>
                        <div style="padding: 1.5rem; background: linear-gradient(135deg, var(--light-blue), #ffffff); border-radius: 12px; border: 2px solid var(--light-blue);">
                            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                                <div style="width: 60px; height: 60px; background: var(--primary-blue); border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: white;">
                                    <div style="font-size: 1.5rem; font-weight: 700; line-height: 1;">10</div>
                                    <div style="font-size: 0.75rem;">MAR</div>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: #1e293b; margin-bottom: 0.25rem;">Tetanus Shot</div>
                                    <div style="font-size: 0.9rem; color: #64748b;">2:30 PM</div>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; color: #64748b; font-size: 0.9rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-hospital"></i>
                                <span>City Health Center</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; color: #64748b; font-size: 0.9rem;">
                                <i class="fas fa-user-md"></i>
                                <span>Dr. Sarah Johnson</span>
                            </div>
                        </div>
                    </div>

                    <!-- Health Reminders -->
                    <div class="section-card">
                        <div class="section-header">
                            <h2 class="section-title">Health Reminders</h2>
                        </div>
                        <div style="padding: 1rem; background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 8px; margin-bottom: 0.75rem;">
                            <div style="font-weight: 600; color: #92400e; margin-bottom: 0.25rem;">Hepatitis B Due Soon</div>
                            <div style="font-size: 0.85rem; color: #78350f;">Schedule your appointment for March 25</div>
                        </div>
                        <div style="padding: 1rem; background: #dbeafe; border-left: 4px solid var(--primary-blue); border-radius: 8px;">
                            <div style="font-weight: 600; color: #1e40af; margin-bottom: 0.25rem;">Annual Checkup</div>
                            <div style="font-size: 0.85rem; color: #1e3a8a;">Don't forget your yearly health screening</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Register New Patient Modal -->
    <div class="modal fade" id="registerPatientModal" tabindex="-1" aria-labelledby="registerPatientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #2563eb, #1e40af);">
                    <h5 class="modal-title text-white" id="registerPatientModalLabel">
                        <i class="fas fa-user-plus me-2"></i>Register New Patient
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="registerPatientForm">
                        <!-- Personal Information Section -->
                        <h6 class="mb-3" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid #dbeafe; padding-bottom: 0.5rem;">
                            <i class="fas fa-user me-2"></i>Personal Information
                        </h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="regFirstName" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="regFirstName" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="regMiddleName" class="form-label">Middle Name</label>
                                <input type="text" class="form-control" id="regMiddleName">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="regLastName" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="regLastName" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="regDateOfBirth" class="form-label">Date of Birth *</label>
                                <input type="date" class="form-control" id="regDateOfBirth" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="regGender" class="form-label">Gender *</label>
                                <select class="form-control" id="regGender" required>
                                    <option value="">Select gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                    <option value="prefer-not">Prefer not to say</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="regBloodType" class="form-label">Blood Type</label>
                                <select class="form-control" id="regBloodType">
                                    <option value="">Select blood type</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="regNationality" class="form-label">Nationality</label>
                                <input type="text" class="form-control" id="regNationality">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="regIdNumber" class="form-label">ID/Passport Number</label>
                                <input type="text" class="form-control" id="regIdNumber">
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <h6 class="mb-3 mt-4" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid #dbeafe; padding-bottom: 0.5rem;">
                            <i class="fas fa-phone me-2"></i>Contact Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="regEmail" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="regEmail" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="regPhone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="regPhone" placeholder="+1 (555) 000-0000" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="regAlternatePhone" class="form-label">Alternate Phone</label>
                                <input type="tel" class="form-control" id="regAlternatePhone" placeholder="+1 (555) 000-0000">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="regEmergencyContact" class="form-label">Emergency Contact *</label>
                                <input type="tel" class="form-control" id="regEmergencyContact" placeholder="+1 (555) 000-0000" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="regAddress" class="form-label">Street Address *</label>
                            <input type="text" class="form-control" id="regAddress" required>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="regCity" class="form-label">City *</label>
                                <input type="text" class="form-control" id="regCity" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="regState" class="form-label">State/Province *</label>
                                <input type="text" class="form-control" id="regState" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="regZipCode" class="form-label">ZIP/Postal Code *</label>
                                <input type="text" class="form-control" id="regZipCode" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="regCountry" class="form-label">Country *</label>
                            <input type="text" class="form-control" id="regCountry" required>
                        </div>

                        <!-- Medical Information Section -->
                        <h6 class="mb-3 mt-4" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid #dbeafe; padding-bottom: 0.5rem;">
                            <i class="fas fa-notes-medical me-2"></i>Medical Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="regAllergies" class="form-label">Allergies</label>
                                <textarea class="form-control" id="regAllergies" rows="3" placeholder="List any known allergies"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="regMedicalConditions" class="form-label">Chronic Medical Conditions</label>
                                <textarea class="form-control" id="regMedicalConditions" rows="3" placeholder="List any chronic conditions"></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="regCurrentMedications" class="form-label">Current Medications</label>
                                <textarea class="form-control" id="regCurrentMedications" rows="3" placeholder="List current medications"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="regMedicalNotes" class="form-label">Additional Medical Notes</label>
                                <textarea class="form-control" id="regMedicalNotes" rows="3" placeholder="Any other relevant medical information"></textarea>
                            </div>
                        </div>

                        <!-- Vaccination Eligibility Section -->
                        <h6 class="mb-3 mt-4" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid #dbeafe; padding-bottom: 0.5rem;">
                            <i class="fas fa-syringe me-2"></i>Vaccination Eligibility Status
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="regEligibilityStatus" class="form-label">Eligibility Status *</label>
                                <select class="form-control" id="regEligibilityStatus" required>
                                    <option value="">Select status</option>
                                    <option value="eligible">Eligible for All Vaccines</option>
                                    <option value="restricted">Restricted (Medical Conditions)</option>
                                    <option value="conditional">Conditional (Consult Required)</option>
                                    <option value="not-eligible">Not Eligible</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="regPregnancyStatus" class="form-label">Pregnancy Status (if applicable)</label>
                                <select class="form-control" id="regPregnancyStatus">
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
                                <label for="regImmunocompromised" class="form-label">Immunocompromised Status</label>
                                <select class="form-control" id="regImmunocompromised">
                                    <option value="no">No</option>
                                    <option value="yes">Yes</option>
                                    <option value="unknown">Unknown</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="regPriorityGroup" class="form-label">Priority Group</label>
                                <select class="form-control" id="regPriorityGroup">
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
                            <label for="regEligibilityNotes" class="form-label">Eligibility Notes</label>
                            <textarea class="form-control" id="regEligibilityNotes" rows="2" placeholder="Any specific notes about vaccination eligibility"></textarea>
                        </div>

                        <!-- Insurance Information Section -->
                        <h6 class="mb-3 mt-4" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid #dbeafe; padding-bottom: 0.5rem;">
                            <i class="fas fa-id-card me-2"></i>Insurance Information (Optional)
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="regInsuranceProvider" class="form-label">Insurance Provider</label>
                                <input type="text" class="form-control" id="regInsuranceProvider">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="regPolicyNumber" class="form-label">Policy Number</label>
                                <input type="text" class="form-control" id="regPolicyNumber">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="regGroupNumber" class="form-label">Group Number</label>
                                <input type="text" class="form-control" id="regGroupNumber">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="regInsurancePhone" class="form-label">Insurance Contact Number</label>
                                <input type="tel" class="form-control" id="regInsurancePhone">
                            </div>
                        </div>

                        <!-- Consent Section -->
                        <h6 class="mb-3 mt-4" style="color: var(--primary-blue); font-weight: 700; border-bottom: 2px solid #dbeafe; padding-bottom: 0.5rem;">
                            <i class="fas fa-check-circle me-2"></i>Consent & Preferences
                        </h6>
                        <div class="mb-3">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="regConsentTreatment" required>
                                <label class="form-check-label" for="regConsentTreatment">
                                    I consent to receive vaccinations and medical treatments *
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="regConsentDataSharing" required>
                                <label class="form-check-label" for="regConsentDataSharing">
                                    I consent to sharing vaccination records with healthcare providers *
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="regEmailReminders">
                                <label class="form-check-label" for="regEmailReminders">
                                    Send me email reminders for upcoming vaccinations
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="regSmsReminders">
                                <label class="form-check-label" for="regSmsReminders">
                                    Send me SMS/text reminders
                                </label>
                            </div>
                        </div>

                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> All information is securely stored and protected under HIPAA regulations.
                        </div>

                        <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #2563eb, #1e40af); border: none; padding: 0.75rem 2rem; font-weight: 600;">
                            <i class="fas fa-user-plus me-2"></i>Register Patient
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Register Patient Form submission
        document.getElementById('registerPatientForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate required fields
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value && field.type !== 'checkbox') {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else if (field.type === 'checkbox' && !field.checked) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                alert('Please fill in all required fields and accept the required consents.');
                return;
            }
            
            // Get form data
            const firstName = document.getElementById('regFirstName').value;
            const lastName = document.getElementById('regLastName').value;
            const email = document.getElementById('regEmail').value;
            const eligibilityStatus = document.getElementById('regEligibilityStatus').value;
            
            // Here you would typically send data to backend via AJAX/fetch
            // Example:
            // fetch('/patientdashboard/register-patient', {
            //     method: 'POST',
            //     headers: {
            //         'Content-Type': 'application/json',
            //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            //     },
            //     body: JSON.stringify(formData)
            // })
            
            console.log('Registering new patient...');
            
            // Show success message
            alert(`Patient registered successfully!\n\nName: ${firstName} ${lastName}\nEmail: ${email}\nEligibility: ${eligibilityStatus}\n\nPatient ID has been generated and sent to the registered email.`);
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('registerPatientModal'));
            modal.hide();
            
            // Reset form
            this.reset();
            
            // Optionally reload page or update dashboard
            // location.reload();
        });
    </script>
</body>
</html>