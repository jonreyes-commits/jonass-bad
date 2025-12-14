<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reminders - VacciTrack</title>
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

        .btn-add-reminder {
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

        .btn-add-reminder:hover {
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
            transition: all 0.3s ease;
        }

        .stat-card-small:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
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

        .stat-icon-small.orange {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .stat-icon-small.green {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .stat-icon-small.red {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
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

        /* Filter Section */
        .filter-section {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 15px;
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

        /* Tab Navigation */
        .tab-navigation {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e2e8f0;
            overflow-x: auto;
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
            white-space: nowrap;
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

        /* Reminder Cards */
        .reminders-grid {
            display: grid;
            gap: 1.5rem;
        }

        .reminder-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            display: flex;
            gap: 1.5rem;
            align-items: start;
        }

        .reminder-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .reminder-card.urgent {
            border-left-color: #ef4444;
            background: #fef2f2;
        }

        .reminder-card.upcoming {
            border-left-color: #f59e0b;
            background: #fffbeb;
        }

        .reminder-card.completed {
            border-left-color: #22c55e;
            opacity: 0.7;
        }

        .reminder-icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.5rem;
        }

        .reminder-card.urgent .reminder-icon-wrapper {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .reminder-card.upcoming .reminder-icon-wrapper {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .reminder-card.completed .reminder-icon-wrapper {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .reminder-card.normal .reminder-icon-wrapper {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .reminder-content {
            flex: 1;
        }

        .reminder-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .reminder-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .reminder-subtitle {
            font-size: 0.9rem;
            color: #64748b;
        }

        .priority-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .priority-badge.urgent {
            background: #fee2e2;
            color: #ef4444;
        }

        .priority-badge.high {
            background: #fef3c7;
            color: #f59e0b;
        }

        .priority-badge.medium {
            background: #dbeafe;
            color: var(--primary-blue);
        }

        .priority-badge.low {
            background: #e2e8f0;
            color: #64748b;
        }

        .reminder-details {
            margin: 1rem 0;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
            color: #64748b;
            font-size: 0.9rem;
        }

        .detail-item i {
            width: 18px;
            color: var(--primary-blue);
        }

        .detail-item strong {
            color: #1e293b;
        }

        .reminder-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .action-btn-reminder {
            padding: 0.5rem 1rem;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .action-btn-reminder:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            background: var(--light-blue);
        }

        .action-btn-reminder.complete {
            background: #22c55e;
            color: white;
            border-color: #22c55e;
        }

        .action-btn-reminder.complete:hover {
            background: #16a34a;
        }

        .action-btn-reminder.delete {
            color: #ef4444;
            border-color: #fecaca;
        }

        .action-btn-reminder.delete:hover {
            background: #fee2e2;
            border-color: #ef4444;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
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

            .top-bar {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .filter-group {
                flex-direction: column;
            }

            .reminder-card {
                flex-direction: column;
            }

            .reminder-actions {
                flex-wrap: wrap;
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
                <a href="{{ url('patientdashboard/reminders') }}" class="menu-link active">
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
                    <i class="fas fa-bell"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ Auth::user()->name }}</h1>
                    <p class="page-subtitle">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <div class="top-bar-right">
                <button class="btn-add-reminder" data-bs-toggle="modal" data-bs-target="#addReminderModal">
                    <i class="fas fa-plus"></i>
                    Add Reminder
                </button>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-card-small">
                    <div class="stat-icon-small blue">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">12</div>
                        <div class="stat-label-small">Active Reminders</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small red">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">3</div>
                        <div class="stat-label-small">Urgent</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">5</div>
                        <div class="stat-label-small">This Week</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">28</div>
                        <div class="stat-label-small">Completed</div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-group">
                    <div class="filter-item">
                        <span class="filter-label">Priority:</span>
                        <select class="filter-select">
                            <option>All Priorities</option>
                            <option>Urgent</option>
                            <option>High</option>
                            <option>Medium</option>
                            <option>Low</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <span class="filter-label">Category:</span>
                        <select class="filter-select">
                            <option>All Categories</option>
                            <option>Vaccination</option>
                            <option>Appointment</option>
                            <option>Follow-up</option>
                            <option>Medication</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <span class="filter-label">Time:</span>
                        <select class="filter-select">
                            <option>All Time</option>
                            <option>Today</option>
                            <option>This Week</option>
                            <option>This Month</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <span class="filter-label">Sort By:</span>
                        <select class="filter-select">
                            <option>Date (Nearest)</option>
                            <option>Date (Farthest)</option>
                            <option>Priority (High-Low)</option>
                            <option>Priority (Low-High)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="tab-navigation">
                <button class="tab-btn active">
                    All Reminders
                    <span class="tab-count">12</span>
                </button>
                <button class="tab-btn">
                    Urgent
                    <span class="tab-count">3</span>
                </button>
                <button class="tab-btn">
                    Upcoming
                    <span class="tab-count">7</span>
                </button>
                <button class="tab-btn">
                    Completed
                    <span class="tab-count">28</span>
                </button>
            </div>

            <!-- Reminders Grid -->
            <div class="reminders-grid">
                <!-- Urgent Reminder 1 -->
                <div class="reminder-card urgent">
                    <div class="reminder-icon-wrapper">
                        <i class="fas fa-syringe"></i>
                    </div>
                    <div class="reminder-content">
                        <div class="reminder-header">
                            <div>
                                <h3 class="reminder-title">COVID-19 Booster Due</h3>
                                <p class="reminder-subtitle">Vaccination Reminder</p>
                            </div>
                            <span class="priority-badge urgent">Urgent</span>
                        </div>
                        <div class="reminder-details">
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Due Date:</strong> December 8, 2025 (3 days left)</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-clock"></i>
                                <span><strong>Time:</strong> 10:00 AM</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-hospital"></i>
                                <span><strong>Location:</strong> City Health Center</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-user"></i>
                                <span><strong>For:</strong> John Doe (Self)</span>
                            </div>
                        </div>
                        <div class="reminder-actions">
                            <button class="action-btn-reminder complete">
                                <i class="fas fa-check"></i> Mark Complete
                            </button>
                            <button class="action-btn-reminder">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="action-btn-reminder">
                                <i class="fas fa-clock"></i> Snooze
                            </button>
                            <button class="action-btn-reminder delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Urgent Reminder 2 -->
                <div class="reminder-card urgent">
                    <div class="reminder-icon-wrapper">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="reminder-content">
                        <div class="reminder-header">
                            <div>
                                <h3 class="reminder-title">Annual Check-up Appointment</h3>
                                <p class="reminder-subtitle">Appointment Reminder</p>
                            </div>
                            <span class="priority-badge urgent">Urgent</span>
                        </div>
                        <div class="reminder-details">
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Appointment:</strong> December 7, 2025 (2 days)</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-clock"></i>
                                <span><strong>Time:</strong> 2:30 PM</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-user-md"></i>
                                <span><strong>Doctor:</strong> Dr. Sarah Johnson</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-notes-medical"></i>
                                <span><strong>Notes:</strong> Bring previous vaccination records</span>
                            </div>
                        </div>
                        <div class="reminder-actions">
                            <button class="action-btn-reminder complete">
                                <i class="fas fa-check"></i> Mark Complete
                            </button>
                            <button class="action-btn-reminder">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="action-btn-reminder">
                                <i class="fas fa-clock"></i> Snooze
                            </button>
                            <button class="action-btn-reminder delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Urgent Reminder 3 -->
                <div class="reminder-card urgent">
                    <div class="reminder-icon-wrapper">
                        <i class="fas fa-baby"></i>
                    </div>
                    <div class="reminder-content">
                        <div class="reminder-header">
                            <div>
                                <h3 class="reminder-title">Emma's MMR Vaccine</h3>
                                <p class="reminder-subtitle">Child Vaccination</p>
                            </div>
                            <span class="priority-badge urgent">Urgent</span>
                        </div>
                        <div class="reminder-details">
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Due Date:</strong> December 9, 2025 (4 days)</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-clock"></i>
                                <span><strong>Time:</strong> 11:00 AM</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-user"></i>
                                <span><strong>For:</strong> Emma Doe (Daughter, Age 12)</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-hospital"></i>
                                <span><strong>Location:</strong> Pediatric Clinic</span>
                            </div>
                        </div>
                        <div class="reminder-actions">
                            <button class="action-btn-reminder complete">
                                <i class="fas fa-check"></i> Mark Complete
                            </button>
                            <button class="action-btn-reminder">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="action-btn-reminder">
                                <i class="fas fa-clock"></i> Snooze
                            </button>
                            <button class="action-btn-reminder delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Reminder 1 -->
                <div class="reminder-card upcoming">
                    <div class="reminder-icon-wrapper">
                        <i class="fas fa-syringe"></i>
                    </div>
                    <div class="reminder-content">
                        <div class="reminder-header">
                            <div>
                                <h3 class="reminder-title">Flu Shot Season</h3>
                                <p class="reminder-subtitle">Seasonal Vaccination</p>
                            </div>
                            <span class="priority-badge high">High</span>
                        </div>
                        <div class="reminder-details">
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Due Date:</strong> December 15, 2025 (10 days)</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-info-circle"></i>
                                <span><strong>Type:</strong> Annual Influenza Vaccine</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-user"></i>
                                <span><strong>For:</strong> All Family Members</span>
                            </div>
                        </div>
                        <div class="reminder-actions">
                            <button class="action-btn-reminder complete">
                                <i class="fas fa-check"></i> Mark Complete
                            </button>
                            <button class="action-btn-reminder">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="action-btn-reminder">
                                <i class="fas fa-clock"></i> Snooze
                            </button>
                            <button class="action-btn-reminder delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Normal Reminder -->
                <div class="reminder-card normal">
                    <div class="reminder-icon-wrapper">
                        <i class="fas fa-file-medical"></i>
                    </div>
                    <div class="reminder-content">
                        <div class="reminder-header">
                            <div>
                                <h3 class="reminder-title">Update Medical Records</h3>
                                <p class="reminder-subtitle">Administrative Task</p>
                            </div>
                            <span class="priority-badge medium">Medium</span>
                        </div>
                        <div class="reminder-details">
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Due Date:</strong> December 20, 2025 (15 days)</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-info-circle"></i>
                                <span><strong>Task:</strong> Upload recent test results and vaccination certificates</span>
                            </div>
                        </div>
                        <div class="reminder-actions">
                            <button class="action-btn-reminder complete">
                                <i class="fas fa-check"></i> Mark Complete
                            </button>
                            <button class="action-btn-reminder">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="action-btn-reminder">
                                <i class="fas fa-clock"></i> Snooze
                            </button>
                            <button class="action-btn-reminder delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Completed Reminder Example -->
                <div class="reminder-card completed">
                    <div class="reminder-icon-wrapper">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="reminder-content">
                        <div class="reminder-header">
                            <div>
                                <h3 class="reminder-title">Tetanus Booster</h3>
                                <p class="reminder-subtitle">Vaccination Completed</p>
                            </div>
                            <span class="priority-badge low">Completed</span>
                        </div>
                        <div class="reminder-details">
                            <div class="detail-item">
                                <i class="fas fa-calendar-check"></i>
                                <span><strong>Completed:</strong> December 1, 2025</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-hospital"></i>
                                <span><strong>Location:</strong> City Health Center</span>
                            </div>
                        </div>
                        <div class="reminder-actions">
                            <button class="action-btn-reminder">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            <button class="action-btn-reminder delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Reminder Modal -->
    <div class="modal fade" id="addReminderModal" tabindex="-1" aria-labelledby="addReminderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addReminderModalLabel">
                        <i class="fas fa-bell me-2"></i>Create New Reminder
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addReminderForm">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="reminderTitle" class="form-label">Reminder Title *</label>
                                <input type="text" class="form-control" id="reminderTitle" placeholder="e.g., COVID-19 Booster" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="priority" class="form-label">Priority *</label>
                                <select class="form-select" id="priority" required>
                                    <option value="">Select</option>
                                    <option value="urgent">Urgent</option>
                                    <option value="high">High</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="low">Low</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">Category *</label>
                                <select class="form-select" id="category" required>
                                    <option value="">Select category</option>
                                    <option>Vaccination</option>
                                    <option>Appointment</option>
                                    <option>Follow-up</option>
                                    <option>Medication</option>
                                    <option>Test Results</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="familyMember" class="form-label">For Family Member</label>
                                <select class="form-select" id="familyMember">
                                    <option value="self" selected>Self</option>
                                    <option>Jane Doe (Spouse)</option>
                                    <option>Emma Doe (Daughter)</option>
                                    <option>Liam Doe (Son)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="reminderDate" class="form-label">Due Date *</label>
                                <input type="date" class="form-control" id="reminderDate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="reminderTime" class="form-label">Time</label>
                                <input type="time" class="form-control" id="reminderTime">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" class="form-control" id="location" placeholder="e.g., City Health Center">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description/Notes</label>
                            <textarea class="form-control" id="description" rows="3" placeholder="Add any additional details..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="notifyBefore" class="form-label">Notify Before</label>
                                <select class="form-select" id="notifyBefore">
                                    <option value="15min">15 minutes</option>
                                    <option value="1hour">1 hour</option>
                                    <option value="1day" selected>1 day</option>
                                    <option value="3days">3 days</option>
                                    <option value="1week">1 week</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="repeatReminder" class="form-label">Repeat</label>
                                <select class="form-select" id="repeatReminder">
                                    <option value="never" selected>Never</option>
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-modal-primary">
                            <i class="fas fa-save me-2"></i>Create Reminder
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tab Switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                console.log('Switched to tab:', this.textContent.trim());
            });
        });

        // Mark Complete
        document.querySelectorAll('.action-btn-reminder.complete').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.reminder-card');
                const title = card.querySelector('.reminder-title').textContent;
                if (confirm('Mark "' + title + '" as completed?')) {
                    card.classList.remove('urgent', 'upcoming', 'normal');
                    card.classList.add('completed');
                    card.querySelector('.priority-badge').textContent = 'Completed';
                    card.querySelector('.priority-badge').className = 'priority-badge low';
                    this.remove();
                    alert('Reminder marked as completed!');
                }
            });
        });

        // Edit Reminder
        document.querySelectorAll('.action-btn-reminder').forEach(btn => {
            if (btn.textContent.includes('Edit')) {
                btn.addEventListener('click', function() {
                    const card = this.closest('.reminder-card');
                    const title = card.querySelector('.reminder-title').textContent;
                    alert('Opening edit form for: ' + title);
                });
            }
        });

        // Snooze Reminder
        document.querySelectorAll('.action-btn-reminder').forEach(btn => {
            if (btn.textContent.includes('Snooze')) {
                btn.addEventListener('click', function() {
                    const card = this.closest('.reminder-card');
                    const title = card.querySelector('.reminder-title').textContent;
                    const snoozeOptions = ['15 minutes', '1 hour', '1 day', '3 days', '1 week'];
                    const snoozeTime = prompt('Snooze "' + title + '" for:\n\n' + snoozeOptions.map((opt, i) => (i+1) + '. ' + opt).join('\n'));
                    if (snoozeTime) {
                        alert('Reminder snoozed!');
                    }
                });
            }
        });

        // Delete Reminder
        document.querySelectorAll('.action-btn-reminder.delete').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.reminder-card');
                const title = card.querySelector('.reminder-title').textContent;
                if (confirm('Are you sure you want to delete "' + title + '"? This action cannot be undone.')) {
                    card.style.animation = 'fadeOut 0.3s ease';
                    setTimeout(() => {
                        card.remove();
                        alert('Reminder deleted successfully!');
                    }, 300);
                }
            });
        });

        // View Details
        document.querySelectorAll('.action-btn-reminder').forEach(btn => {
            if (btn.textContent.includes('View Details')) {
                btn.addEventListener('click', function() {
                    const card = this.closest('.reminder-card');
                    const title = card.querySelector('.reminder-title').textContent;
                    alert('Viewing details for: ' + title);
                });
            }
        });

        // Filter functionality
        document.querySelectorAll('.filter-select').forEach(select => {
            select.addEventListener('change', function() {
                console.log('Filter changed:', this.value);
            });
        });

        // Form submission
        document.getElementById('addReminderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const title = document.getElementById('reminderTitle').value;
            const priority = document.getElementById('priority').value;
            alert('Reminder created: ' + title + ' (Priority: ' + priority + ')');
            bootstrap.Modal.getInstance(document.getElementById('addReminderModal')).hide();
            this.reset();
        });

        // Add fade out animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeOut {
                from { opacity: 1; transform: translateX(0); }
                to { opacity: 0; transform: translateX(-20px); }
            }
        `;
        document.head.appendChild(style);

        console.log('Reminders page loaded successfully');
    </script>
</body>
</html>
