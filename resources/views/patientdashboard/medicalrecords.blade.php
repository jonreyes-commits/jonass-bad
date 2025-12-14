<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records - VacciTrack</title>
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

        .btn-upload-record {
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

        .btn-upload-record:hover {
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
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

        .stat-icon-small.green {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .stat-icon-small.purple {
            background: rgba(168, 85, 247, 0.1);
            color: #a855f7;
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
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
        }

        .tab-btn.active .tab-count {
            background: var(--light-blue);
            color: var(--primary-blue);
        }

        /* Records Grid */
        .records-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .record-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .record-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--light-blue);
        }

        .record-header {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .record-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .record-icon.pdf {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .record-icon.image {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .record-icon.doc {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .record-icon.lab {
            background: rgba(168, 85, 247, 0.1);
            color: #a855f7;
        }

        .record-info {
            flex: 1;
        }

        .record-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .record-type {
            font-size: 0.85rem;
            color: #64748b;
            background: #f1f5f9;
            padding: 0.25rem 0.5rem;
            border-radius: 8px;
            display: inline-block;
        }

        .record-details {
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
            width: 18px;
            color: var(--primary-blue);
        }

        .detail-label {
            font-weight: 600;
            color: #1e293b;
        }

        .record-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .tag {
            padding: 0.35rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            background: #e2e8f0;
            color: #64748b;
        }

        .tag.primary {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .tag.success {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .record-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .action-btn-record {
            flex: 1;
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
            justify-content: center;
            gap: 0.5rem;
        }

        .action-btn-record:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            background: var(--light-blue);
        }

        .action-btn-record.primary {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }

        .action-btn-record.primary:hover {
            background: var(--dark-blue);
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

        .file-upload-area {
            border: 3px dashed #e2e8f0;
            border-radius: 15px;
            padding: 3rem 2rem;
            text-align: center;
            background: #f8fafc;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload-area:hover {
            border-color: var(--primary-blue);
            background: var(--light-blue);
        }

        .file-upload-area.dragover {
            border-color: var(--primary-blue);
            background: var(--light-blue);
        }

        .upload-icon {
            font-size: 3rem;
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .upload-text {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .upload-hint {
            color: #64748b;
            font-size: 0.9rem;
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

        /* Storage Info */
        .storage-info {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .storage-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .storage-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
        }

        .storage-usage {
            font-size: 0.9rem;
            color: #64748b;
        }

        .progress-bar-custom {
            height: 10px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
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

            .records-grid {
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
                overflow-x: scroll;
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
                <a href="{{ url('patientdashboard/medical-records') }}" class="menu-link active">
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
                    <i class="fas fa-file-medical"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ Auth::user()->name }}</h1>
                    <p class="page-subtitle">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <div class="top-bar-right">
                <button class="btn-upload-record" data-bs-toggle="modal" data-bs-target="#uploadRecordModal">
                    <i class="fas fa-cloud-upload-alt"></i>
                    Upload Record
                </button>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-card-small">
                    <div class="stat-icon-small blue">
                        <i class="fas fa-folder"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">42</div>
                        <div class="stat-label-small">Total Records</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small green">
                        <i class="fas fa-syringe"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">18</div>
                        <div class="stat-label-small">Vaccination Certificates</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small purple">
                        <i class="fas fa-flask"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">12</div>
                        <div class="stat-label-small">Lab Results</div>
                    </div>
                </div>

                <div class="stat-card-small">
                    <div class="stat-icon-small orange">
                        <i class="fas fa-notes-medical"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value-small">8</div>
                        <div class="stat-label-small">Prescriptions</div>
                    </div>
                </div>
            </div>

            <!-- Storage Info -->
            <div class="storage-info">
                <div class="storage-header">
                    <span class="storage-title">
                        <i class="fas fa-hdd"></i> Storage Space
                    </span>
                    <span class="storage-usage">2.8 GB / 5 GB used</span>
                </div>
                <div class="progress-bar-custom">
                    <div class="progress-fill" style="width: 56%"></div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-group">
                    <div class="search-filter">
                        <div class="search-icon-wrapper">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" class="search-input" placeholder="Search medical records...">
                        </div>
                    </div>
                    <div class="filter-item">
                        <span class="filter-label">Type:</span>
                        <select class="filter-select">
                            <option>All Types</option>
                            <option>Vaccination Certificate</option>
                            <option>Lab Results</option>
                            <option>Prescription</option>
                            <option>X-Ray / Imaging</option>
                            <option>Medical Report</option>
                            <option>Insurance</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <span class="filter-label">Date:</span>
                        <select class="filter-select">
                            <option>All Time</option>
                            <option>Last 30 Days</option>
                            <option>Last 6 Months</option>
                            <option>This Year</option>
                            <option>Last Year</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <span class="filter-label">Sort:</span>
                        <select class="filter-select">
                            <option>Date (Newest)</option>
                            <option>Date (Oldest)</option>
                            <option>Name (A-Z)</option>
                            <option>Size (Largest)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="tab-navigation">
                <button class="tab-btn active">
                    <i class="fas fa-th"></i> All Records
                    <span class="tab-count">42</span>
                </button>
                <button class="tab-btn">
                    <i class="fas fa-syringe"></i> Vaccinations
                    <span class="tab-count">18</span>
                </button>
                <button class="tab-btn">
                    <i class="fas fa-flask"></i> Lab Results
                    <span class="tab-count">12</span>
                </button>
                <button class="tab-btn">
                    <i class="fas fa-prescription"></i> Prescriptions
                    <span class="tab-count">8</span>
                </button>
                <button class="tab-btn">
                    <i class="fas fa-x-ray"></i> Imaging
                    <span class="tab-count">4</span>
                </button>
            </div>

            <!-- Records Grid -->
            <div class="records-grid">
                <!-- Record Card 1 - Vaccination Certificate -->
                <div class="record-card">
                    <div class="record-header">
                        <div class="record-icon pdf">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div class="record-info">
                            <h3 class="record-title">COVID-19 Vaccination Certificate</h3>
                            <span class="record-type">Vaccination Certificate</span>
                        </div>
                    </div>
                    <div class="record-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Date:</span> March 10, 2024</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span><span class="detail-label">Issued by:</span> City Health Center</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-file"></i>
                            <span><span class="detail-label">Size:</span> 245 KB</span>
                        </div>
                    </div>
                    <div class="record-tags">
                        <span class="tag primary">COVID-19</span>
                        <span class="tag success">Verified</span>
                    </div>
                    <div class="record-actions">
                        <button class="action-btn-record primary view-record">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="action-btn-record download-record">
                            <i class="fas fa-download"></i> Download
                        </button>
                        <button class="action-btn-record share-record">
                            <i class="fas fa-share-alt"></i> Share
                        </button>
                    </div>
                </div>

                <!-- Record Card 2 - Lab Results -->
                <div class="record-card">
                    <div class="record-header">
                        <div class="record-icon lab">
                            <i class="fas fa-flask"></i>
                        </div>
                        <div class="record-info">
                            <h3 class="record-title">Blood Test Results</h3>
                            <span class="record-type">Lab Results</span>
                        </div>
                    </div>
                    <div class="record-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Date:</span> November 15, 2024</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span><span class="detail-label">Lab:</span> MedLab Diagnostics</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-file"></i>
                            <span><span class="detail-label">Size:</span> 1.2 MB</span>
                        </div>
                    </div>
                    <div class="record-tags">
                        <span class="tag">Complete Blood Count</span>
                        <span class="tag success">Normal</span>
                    </div>
                    <div class="record-actions">
                        <button class="action-btn-record primary view-record">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="action-btn-record download-record">
                            <i class="fas fa-download"></i> Download
                        </button>
                        <button class="action-btn-record share-record">
                            <i class="fas fa-share-alt"></i> Share
                        </button>
                    </div>
                </div>

                <!-- Record Card 3 - Prescription -->
                <div class="record-card">
                    <div class="record-header">
                        <div class="record-icon image">
                            <i class="fas fa-file-image"></i>
                        </div>
                        <div class="record-info">
                            <h3 class="record-title">Antibiotic Prescription</h3>
                            <span class="record-type">Prescription</span>
                        </div>
                    </div>
                    <div class="record-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Date:</span> October 5, 2024</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-user-md"></i>
                            <span><span class="detail-label">Doctor:</span> Dr. Sarah Johnson</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-file"></i>
                            <span><span class="detail-label">Size:</span> 450 KB</span>
                        </div>
                    </div>
                    <div class="record-tags">
                        <span class="tag">Amoxicillin</span>
                        <span class="tag">7 Days</span>
                    </div>
                    <div class="record-actions">
                        <button class="action-btn-record primary view-record">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="action-btn-record download-record">
                            <i class="fas fa-download"></i> Download
                        </button>
                        <button class="action-btn-record share-record">
                            <i class="fas fa-share-alt"></i> Share
                        </button>
                    </div>
                </div>

                <!-- Record Card 4 - X-Ray -->
                <div class="record-card">
                    <div class="record-header">
                        <div class="record-icon doc">
                            <i class="fas fa-x-ray"></i>
                        </div>
                        <div class="record-info">
                            <h3 class="record-title">Chest X-Ray</h3>
                            <span class="record-type">Medical Imaging</span>
                        </div>
                    </div>
                    <div class="record-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Date:</span> September 20, 2024</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span><span class="detail-label">Facility:</span> Radiology Center</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-file"></i>
                            <span><span class="detail-label">Size:</span> 3.5 MB</span>
                        </div>
                    </div>
                    <div class="record-tags">
                        <span class="tag">X-Ray</span>
                        <span class="tag success">Clear</span>
                    </div>
                    <div class="record-actions">
                        <button class="action-btn-record primary view-record">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="action-btn-record download-record">
                            <i class="fas fa-download"></i> Download
                        </button>
                        <button class="action-btn-record share-record">
                            <i class="fas fa-share-alt"></i> Share
                        </button>
                    </div>
                </div>

                <!-- Record Card 5 - Flu Shot -->
                <div class="record-card">
                    <div class="record-header">
                        <div class="record-icon pdf">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div class="record-info">
                            <h3 class="record-title">Influenza Vaccination</h3>
                            <span class="record-type">Vaccination Certificate</span>
                        </div>
                    </div>
                    <div class="record-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Date:</span> October 20, 2024</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-hospital"></i>
                            <span><span class="detail-label">Issued by:</span> Community Clinic</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-file"></i>
                            <span><span class="detail-label">Size:</span> 180 KB</span>
                        </div>
                    </div>
                    <div class="record-tags">
                        <span class="tag primary">Flu Shot</span>
                        <span class="tag success">Verified</span>
                    </div>
                    <div class="record-actions">
                        <button class="action-btn-record primary view-record">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="action-btn-record download-record">
                            <i class="fas fa-download"></i> Download
                        </button>
                        <button class="action-btn-record share-record">
                            <i class="fas fa-share-alt"></i> Share
                        </button>
                    </div>
                </div>

                <!-- Record Card 6 - Medical Report -->
                <div class="record-card">
                    <div class="record-header">
                        <div class="record-icon doc">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="record-info">
                            <h3 class="record-title">Annual Health Check-up</h3>
                            <span class="record-type">Medical Report</span>
                        </div>
                    </div>
                    <div class="record-details">
                        <div class="detail-row">
                            <i class="fas fa-calendar"></i>
                            <span><span class="detail-label">Date:</span> August 15, 2024</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-user-md"></i>
                            <span><span class="detail-label">Doctor:</span> Dr. Michael Chen</span>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-file"></i>
                            <span><span class="detail-label">Size:</span> 890 KB</span>
                        </div>
                    </div>
                    <div class="record-tags">
                        <span class="tag">Annual Check-up</span>
                        <span class="tag success">Healthy</span>
                    </div>
                    <div class="record-actions">
                        <button class="action-btn-record primary view-record">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="action-btn-record download-record">
                            <i class="fas fa-download"></i> Download
                        </button>
                        <button class="action-btn-record share-record">
                            <i class="fas fa-share-alt"></i> Share
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Upload Record Modal -->
    <div class="modal fade" id="uploadRecordModal" tabindex="-1" aria-labelledby="uploadRecordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadRecordModalLabel">
                        <i class="fas fa-cloud-upload-alt me-2"></i>Upload Medical Record
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadRecordForm">
                        <!-- File Upload Area -->
                        <div class="file-upload-area" id="fileUploadArea">
                            <i class="fas fa-cloud-upload-alt upload-icon"></i>
                            <div class="upload-text">Drag & Drop your file here</div>
                            <div class="upload-hint">or click to browse</div>
                            <input type="file" id="fileInput" style="display: none;" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        </div>

                        <div class="mb-3 mt-3">
                            <label for="recordTitle" class="form-label">Document Title *</label>
                            <input type="text" class="form-control" id="recordTitle" placeholder="e.g., COVID-19 Vaccination Certificate" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="recordType" class="form-label">Document Type *</label>
                                <select class="form-select" id="recordType" required>
                                    <option value="">Select type</option>
                                    <option>Vaccination Certificate</option>
                                    <option>Lab Results</option>
                                    <option>Prescription</option>
                                    <option>X-Ray / Imaging</option>
                                    <option>Medical Report</option>
                                    <option>Insurance Document</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="recordDate" class="form-label">Document Date *</label>
                                <input type="date" class="form-control" id="recordDate" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="issuedBy" class="form-label">Issued By</label>
                                <input type="text" class="form-control" id="issuedBy" placeholder="e.g., City Health Center">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="familyMemberRecord" class="form-label">For Family Member</label>
                                <select class="form-select" id="familyMemberRecord">
                                    <option value="self" selected>Self</option>
                                    <option>Jane Doe (Spouse)</option>
                                    <option>Emma Doe (Daughter)</option>
                                    <option>Liam Doe (Son)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="recordTags" class="form-label">Tags (comma separated)</label>
                            <input type="text" class="form-control" id="recordTags" placeholder="e.g., COVID-19, Booster, Verified">
                        </div>

                        <div class="mb-3">
                            <label for="recordNotes" class="form-label">Notes</label>
                            <textarea class="form-control" id="recordNotes" rows="3" placeholder="Add any additional notes about this document..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-modal-primary">
                            <i class="fas fa-upload me-2"></i>Upload Record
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

        // File Upload Area
        const fileUploadArea = document.getElementById('fileUploadArea');
        const fileInput = document.getElementById('fileInput');

        fileUploadArea.addEventListener('click', () => fileInput.click());

        fileUploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileUploadArea.classList.add('dragover');
        });

        fileUploadArea.addEventListener('dragleave', () => {
            fileUploadArea.classList.remove('dragover');
        });

        fileUploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            fileUploadArea.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFileUpload(files[0]);
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFileUpload(e.target.files[0]);
            }
        });

        function handleFileUpload(file) {
            const uploadText = document.querySelector('.upload-text');
            const uploadIcon = document.querySelector('.upload-icon');
            uploadText.textContent = 'File selected: ' + file.name;
            uploadIcon.className = 'fas fa-check-circle upload-icon';
            uploadIcon.style.color = '#22c55e';
            console.log('File selected:', file.name, 'Size:', (file.size / 1024).toFixed(2) + ' KB');
        }

        // View Record
        document.querySelectorAll('.view-record').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.record-card');
                const title = card.querySelector('.record-title').textContent;
                alert('Opening: ' + title);
                console.log('Viewing record:', title);
            });
        });

        // Download Record
        document.querySelectorAll('.download-record').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.record-card');
                const title = card.querySelector('.record-title').textContent;
                alert('Downloading: ' + title);
                console.log('Downloading record:', title);
            });
        });

        // Share Record
        document.querySelectorAll('.share-record').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.record-card');
                const title = card.querySelector('.record-title').textContent;
                const shareOptions = ['Email', 'Healthcare Provider', 'Family Member', 'Copy Link'];
                const choice = prompt('Share "' + title + '" via:\n\n' + shareOptions.map((opt, i) => (i+1) + '. ' + opt).join('\n'));
                if (choice) {
                    alert('Sharing via: ' + shareOptions[parseInt(choice) - 1]);
                }
            });
        });

        // Search functionality
        document.querySelector('.search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            console.log('Searching for:', searchTerm);
            document.querySelectorAll('.record-card').forEach(card => {
                const title = card.querySelector('.record-title').textContent.toLowerCase();
                const type = card.querySelector('.record-type').textContent.toLowerCase();
                if (title.includes(searchTerm) || type.includes(searchTerm)) {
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
        document.getElementById('uploadRecordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const title = document.getElementById('recordTitle').value;
            const type = document.getElementById('recordType').value;
            
            if (!fileInput.files.length) {
                alert('Please select a file to upload');
                return;
            }

            alert('Record uploaded successfully!\n\nTitle: ' + title + '\nType: ' + type);
            bootstrap.Modal.getInstance(document.getElementById('uploadRecordModal')).hide();
            this.reset();
            
            // Reset upload area
            document.querySelector('.upload-text').textContent = 'Drag & Drop your file here';
            document.querySelector('.upload-icon').className = 'fas fa-cloud-upload-alt upload-icon';
            document.querySelector('.upload-icon').style.color = '';
            
            console.log('Record uploaded:', title, type);
        });

        console.log('Medical Records page loaded successfully');
    </script>
</body>
</html>
