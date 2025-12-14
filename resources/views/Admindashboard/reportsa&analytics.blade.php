<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VacciTrack - Reports & Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            --purple: #8b5cf6;
            --cyan: #06b6d4;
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
            background: linear-gradient(90deg, var(--purple), #a78bfa);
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
            color: var(--purple);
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

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            align-items: end;
        }

        .filter-group label {
            display: block;
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .filter-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .filter-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-generate {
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
            white-space: nowrap;
        }

        .btn-generate:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .chart-card.full-width {
            grid-column: 1 / -1;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .chart-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin: 0;
        }

        .chart-actions {
            display: flex;
            gap: 0.5rem;
        }

        .chart-btn {
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
            color: #64748b;
        }

        .chart-btn:hover {
            background: #f8fafc;
            color: var(--primary-blue);
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        /* Report Tables */
        .report-table-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 1.5rem;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table thead {
            background: #f8fafc;
        }

        .report-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            color: var(--dark-blue);
            font-size: 0.9rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .report-table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }

        .report-table tbody tr:hover {
            background: #f8fafc;
        }

        .trend-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .trend-indicator.up {
            color: var(--success-green);
        }

        .trend-indicator.down {
            color: var(--danger-red);
        }

        /* Export Section */
        .export-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .export-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .export-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            color: var(--dark-blue);
        }

        .export-btn:hover {
            border-color: var(--primary-blue);
            background: rgba(37, 99, 235, 0.05);
            transform: translateY(-2px);
        }

        .export-btn i {
            font-size: 1.5rem;
            color: var(--primary-blue);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .charts-grid {
                grid-template-columns: 1fr;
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

            .filter-row {
                grid-template-columns: 1fr;
            }

            .export-options {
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
                <a href="{{ url('admindashboard/reports-analytics') }}" class="active">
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
                            <i class="fas fa-syringe"></i>
                        </div>
                    </div>
                    <div class="stat-value">50,247</div>
                    <div class="stat-label">Total Vaccinations</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 15.3% from last month
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="stat-header">
                        <div class="stat-icon green">
                            <i class="fas fa-percentage"></i>
                        </div>
                    </div>
                    <div class="stat-value">87.5%</div>
                    <div class="stat-label">Coverage Rate</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 2.8% improvement
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-header">
                        <div class="stat-icon orange">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                    </div>
                    <div class="stat-value">1,247</div>
                    <div class="stat-label">This Month</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 8.2% increase
                    </div>
                </div>

                <div class="stat-card purple">
                    <div class="stat-header">
                        <div class="stat-icon purple">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="stat-value">94.2%</div>
                    <div class="stat-label">Completion Rate</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 1.5% higher
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>Report Type</label>
                        <select class="filter-input">
                            <option>Vaccination Coverage</option>
                            <option>Patient Demographics</option>
                            <option>Provider Performance</option>
                            <option>Vaccine Inventory</option>
                            <option>Appointment Trends</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Time Period</label>
                        <select class="filter-input">
                            <option>Last 7 Days</option>
                            <option>Last 30 Days</option>
                            <option>Last 3 Months</option>
                            <option>Last 6 Months</option>
                            <option>Last Year</option>
                            <option>Custom Range</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Date From</label>
                        <input type="date" class="filter-input" value="2025-11-01">
                    </div>
                    <div class="filter-group">
                        <label>Date To</label>
                        <input type="date" class="filter-input" value="2025-12-05">
                    </div>
                    <div class="filter-group">
                        <label>&nbsp;</label>
                        <button class="btn-generate">
                            <i class="fas fa-sync-alt"></i> Generate Report
                        </button>
                    </div>
                </div>
            </div>

            <!-- Charts Grid -->
            <div class="charts-grid">
                <!-- Vaccination Trend Chart -->
                <div class="chart-card full-width">
                    <div class="chart-header">
                        <h3 class="chart-title">Vaccination Trends</h3>
                        <div class="chart-actions">
                            <button class="chart-btn"><i class="fas fa-download"></i> Export</button>
                            <button class="chart-btn"><i class="fas fa-expand"></i> Fullscreen</button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="vaccinationTrendChart"></canvas>
                    </div>
                </div>

                <!-- Vaccine Distribution Chart -->
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Vaccine Distribution</h3>
                        <div class="chart-actions">
                            <button class="chart-btn"><i class="fas fa-download"></i></button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="vaccineDistributionChart"></canvas>
                    </div>
                </div>

                <!-- Age Group Distribution Chart -->
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Age Group Distribution</h3>
                        <div class="chart-actions">
                            <button class="chart-btn"><i class="fas fa-download"></i></button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="ageGroupChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Performance Table -->
            <div class="report-table-section">
                <h3 class="section-title">Provider Performance Summary</h3>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Provider Name</th>
                            <th>Patients Served</th>
                            <th>Vaccinations</th>
                            <th>Completion Rate</th>
                            <th>Trend</th>
                            <th>Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Dr. Sarah Johnson</strong></td>
                            <td>847</td>
                            <td>3,245</td>
                            <td>96.5%</td>
                            <td><span class="trend-indicator up"><i class="fas fa-arrow-up"></i> 12.5%</span></td>
                            <td>⭐ 5.0</td>
                        </tr>
                        <tr>
                            <td><strong>Dr. Michael Brown</strong></td>
                            <td>692</td>
                            <td>2,876</td>
                            <td>94.8%</td>
                            <td><span class="trend-indicator up"><i class="fas fa-arrow-up"></i> 8.3%</span></td>
                            <td>⭐ 4.9</td>
                        </tr>
                        <tr>
                            <td><strong>Dr. Emily Davis</strong></td>
                            <td>534</td>
                            <td>2,145</td>
                            <td>95.2%</td>
                            <td><span class="trend-indicator up"><i class="fas fa-arrow-up"></i> 10.1%</span></td>
                            <td>⭐ 5.0</td>
                        </tr>
                        <tr>
                            <td><strong>Dr. Robert Miller</strong></td>
                            <td>728</td>
                            <td>2,954</td>
                            <td>93.7%</td>
                            <td><span class="trend-indicator up"><i class="fas fa-arrow-up"></i> 6.4%</span></td>
                            <td>⭐ 4.8</td>
                        </tr>
                        <tr>
                            <td><strong>Dr. Jennifer Taylor</strong></td>
                            <td>456</td>
                            <td>1,823</td>
                            <td>91.5%</td>
                            <td><span class="trend-indicator down"><i class="fas fa-arrow-down"></i> 2.1%</span></td>
                            <td>⭐ 4.9</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Vaccine Statistics Table -->
            <div class="report-table-section">
                <h3 class="section-title">Vaccine Statistics</h3>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Vaccine Type</th>
                            <th>Doses Administered</th>
                            <th>Current Stock</th>
                            <th>Usage Rate</th>
                            <th>Trend</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Pfizer COVID-19</strong></td>
                            <td>15,847</td>
                            <td>2,450</td>
                            <td>86.6%</td>
                            <td><span class="trend-indicator up"><i class="fas fa-arrow-up"></i> 18.2%</span></td>
                        </tr>
                        <tr>
                            <td><strong>Moderna COVID-19</strong></td>
                            <td>12,345</td>
                            <td>1,890</td>
                            <td>84.3%</td>
                            <td><span class="trend-indicator up"><i class="fas fa-arrow-up"></i> 15.7%</span></td>
                        </tr>
                        <tr>
                            <td><strong>Influenza (Flu)</strong></td>
                            <td>8,934</td>
                            <td>3,120</td>
                            <td>74.2%</td>
                            <td><span class="trend-indicator up"><i class="fas fa-arrow-up"></i> 22.4%</span></td>
                        </tr>
                        <tr>
                            <td><strong>Hepatitis B</strong></td>
                            <td>6,245</td>
                            <td>1,567</td>
                            <td>79.8%</td>
                            <td><span class="trend-indicator up"><i class="fas fa-arrow-up"></i> 9.3%</span></td>
                        </tr>
                        <tr>
                            <td><strong>MMR (Measles, Mumps, Rubella)</strong></td>
                            <td>4,876</td>
                            <td>2,234</td>
                            <td>68.5%</td>
                            <td><span class="trend-indicator up"><i class="fas fa-arrow-up"></i> 5.6%</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Export Section -->
            <div class="export-section">
                <h3 class="section-title">Export Reports</h3>
                <div class="export-options">
                    <button class="export-btn">
                        <i class="fas fa-file-pdf"></i>
                        <span>Export as PDF</span>
                    </button>
                    <button class="export-btn">
                        <i class="fas fa-file-excel"></i>
                        <span>Export as Excel</span>
                    </button>
                    <button class="export-btn">
                        <i class="fas fa-file-csv"></i>
                        <span>Export as CSV</span>
                    </button>
                    <button class="export-btn">
                        <i class="fas fa-print"></i>
                        <span>Print Report</span>
                    </button>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Vaccination Trend Chart
        const vaccinationTrendCtx = document.getElementById('vaccinationTrendChart').getContext('2d');
        const vaccinationTrendChart = new Chart(vaccinationTrendCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Vaccinations',
                    data: [3200, 3800, 4200, 4600, 4100, 4500, 4800, 5100, 4900, 5300, 5600, 5247],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Vaccine Distribution Chart
        const vaccineDistributionCtx = document.getElementById('vaccineDistributionChart').getContext('2d');
        const vaccineDistributionChart = new Chart(vaccineDistributionCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pfizer COVID-19', 'Moderna COVID-19', 'Influenza', 'Hepatitis B', 'MMR'],
                datasets: [{
                    data: [15847, 12345, 8934, 6245, 4876],
                    backgroundColor: [
                        '#2563eb',
                        '#10b981',
                        '#f59e0b',
                        '#8b5cf6',
                        '#ef4444'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Age Group Chart
        const ageGroupCtx = document.getElementById('ageGroupChart').getContext('2d');
        const ageGroupChart = new Chart(ageGroupCtx, {
            type: 'bar',
            data: {
                labels: ['0-12', '13-17', '18-30', '31-50', '51-65', '65+'],
                datasets: [{
                    label: 'Patients',
                    data: [4200, 2800, 8500, 12400, 9800, 6700],
                    backgroundColor: '#10b981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Generate Report Button
        document.querySelector('.btn-generate').addEventListener('click', function() {
            alert('Generating custom report...');
        });

        // Export Buttons
        document.querySelectorAll('.export-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const format = this.textContent.trim();
                alert(`Exporting report as ${format}...`);
            });
        });

        // Chart Action Buttons
        document.querySelectorAll('.chart-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const action = this.textContent.trim();
                alert(`${action} chart...`);
            });
        });
    </script>
</body>
</html>
