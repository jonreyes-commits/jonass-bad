<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & Reports - VacciTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #2563eb;
            --sidebar-width: 280px;
            --header-height: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
            overflow-y: auto;
        }

        .logo-container {
            padding: 25px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary-blue), #1d4ed8);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .logo-text {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .nav-menu {
            padding: 20px 0;
        }

        .nav-item {
            margin: 5px 15px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: #6b7280;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s;
            font-size: 15px;
        }

        .nav-link:hover {
            background: #f3f4f6;
            color: var(--primary-blue);
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary-blue), #1d4ed8);
            color: white;
        }

        .nav-link i {
            width: 20px;
            margin-right: 12px;
            font-size: 18px;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 30px;
        }

        /* Header */
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 25px 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: #6b7280;
            font-size: 14px;
        }

        /* Tab Navigation */
        .custom-tabs {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .custom-tabs .nav-tabs {
            border: none;
            gap: 10px;
        }

        .custom-tabs .nav-link {
            border: none;
            background: #f3f4f6;
            color: #6b7280;
            border-radius: 10px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .custom-tabs .nav-link:hover {
            background: #e5e7eb;
            color: var(--primary-blue);
        }

        .custom-tabs .nav-link.active {
            background: linear-gradient(135deg, var(--primary-blue), #1d4ed8);
            color: white;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .action-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            border-color: var(--primary-blue);
        }

        .action-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 30px;
            color: white;
        }

        .action-card:nth-child(1) .action-icon {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
        }

        .action-card:nth-child(2) .action-icon {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .action-card:nth-child(3) .action-icon {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .action-card:nth-child(4) .action-icon {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        }

        .action-title {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .action-desc {
            font-size: 13px;
            color: #6b7280;
        }

        /* FAQ Section */
        .faq-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }

        .faq-search {
            margin-bottom: 25px;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 45px 12px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-blue);
        }

        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        .faq-item {
            border-bottom: 1px solid #e5e7eb;
            padding: 20px 0;
        }

        .faq-item:last-child {
            border-bottom: none;
        }

        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            font-weight: 600;
            color: #1f2937;
            font-size: 15px;
            transition: color 0.3s;
        }

        .faq-question:hover {
            color: var(--primary-blue);
        }

        .faq-question i {
            color: var(--primary-blue);
            transition: transform 0.3s;
        }

        .faq-question.active i {
            transform: rotate(180deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        .faq-answer.show {
            max-height: 300px;
            padding-top: 15px;
        }

        /* Support Tickets */
        .ticket-list {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .ticket-item {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .ticket-item:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 3px 15px rgba(37, 99, 235, 0.1);
        }

        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
        }

        .ticket-id {
            font-size: 13px;
            color: #6b7280;
            font-weight: 600;
        }

        .ticket-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-open {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-resolved {
            background: #d1fae5;
            color: #065f46;
        }

        .ticket-subject {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .ticket-meta {
            display: flex;
            gap: 20px;
            font-size: 13px;
            color: #6b7280;
        }

        .ticket-meta i {
            margin-right: 5px;
        }

        /* Reports Section */
        .report-generator {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }

        .report-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .report-type {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .report-type:hover,
        .report-type.selected {
            border-color: var(--primary-blue);
            background: #eff6ff;
        }

        .report-type-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 28px;
            color: white;
            background: linear-gradient(135deg, var(--primary-blue), #1d4ed8);
        }

        .report-type-title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .report-type-desc {
            font-size: 13px;
            color: #6b7280;
        }

        .report-history {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .report-history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 12px;
            transition: all 0.3s;
        }

        .report-history-item:hover {
            background: #f9fafb;
        }

        .report-info {
            flex: 1;
        }

        .report-name {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .report-date {
            font-size: 13px;
            color: #6b7280;
        }

        .report-actions {
            display: flex;
            gap: 10px;
        }

        .btn-icon {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }

        .btn-view {
            background: #dbeafe;
            color: #1e40af;
        }

        .btn-view:hover {
            background: #3b82f6;
            color: white;
        }

        .btn-download {
            background: #d1fae5;
            color: #065f46;
        }

        .btn-download:hover {
            background: #10b981;
            color: white;
        }

        .btn-delete {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-delete:hover {
            background: #ef4444;
            color: white;
        }

        /* Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-blue), #1d4ed8);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 15px;
            border: none;
        }

        .modal-header {
            border-bottom: 1px solid #e5e7eb;
            padding: 20px 25px;
        }

        .modal-title {
            font-weight: 700;
            color: #1f2937;
        }

        .modal-body {
            padding: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Contact Support Card */
        .contact-support {
            background: linear-gradient(135deg, var(--primary-blue), #1d4ed8);
            border-radius: 15px;
            padding: 30px;
            color: white;
            text-align: center;
            margin-bottom: 25px;
        }

        .contact-support h4 {
            margin-bottom: 15px;
        }

        .contact-support p {
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .contact-methods {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .contact-method {
            background: rgba(255, 255, 255, 0.2);
            padding: 15px 25px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            transition: all 0.3s;
            cursor: pointer;
        }

        .contact-method:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }

        .contact-method i {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .contact-method p {
            margin: 0;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }

            .report-options {
                grid-template-columns: 1fr;
            }
        }

        /* Section Headers */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #9ca3af;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .empty-state p {
            font-size: 16px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-container">
            <div class="logo-icon">
                <i class="fas fa-syringe"></i>
            </div>
            <div class="logo-text">VacciTrack</div>
        </div>

        <nav class="nav-menu">
            <div class="nav-item">
                <a href="{{ url('patientdashboard/') }}" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ url('patientdashboard/my-vaccinations') }}" class="nav-link">
                    <i class="fas fa-syringe"></i>
                    <span>My Vaccinations</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ url('patientdashboard/appointments') }}" class="nav-link">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Appointments</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ url('patientdashboard/healthcare-providers') }}" class="nav-link">
                    <i class="fas fa-user-md"></i>
                    <span>Healthcare Providers</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ url('patientdashboard/family-members') }}" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Family Members</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ url('patientdashboard/reminders') }}" class="nav-link">
                    <i class="fas fa-bell"></i>
                    <span>Reminders</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ url('patientdashboard/medical-records') }}" class="nav-link">
                    <i class="fas fa-file-medical"></i>
                    <span>Medical Records</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ url('patientdashboard/help-reports') }}" class="nav-link active">
                    <i class="fas fa-question-circle"></i>
                    <span>Help & Reports</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ url('patientdashboard/settings') }}" class="nav-link">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ url('patientdashboard/logout') }}" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Help & Reports</h1>
            <p class="page-subtitle">Get assistance and generate vaccination reports</p>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <div class="action-card" onclick="showNewTicketModal()">
                <div class="action-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="action-title">New Support Ticket</div>
                <div class="action-desc">Submit a support request</div>
            </div>
            <div class="action-card" onclick="document.getElementById('faq-search').focus()">
                <div class="action-icon">
                    <i class="fas fa-search"></i>
                </div>
                <div class="action-title">Search FAQs</div>
                <div class="action-desc">Find answers quickly</div>
            </div>
            <div class="action-card" onclick="switchTab('reports')">
                <div class="action-icon">
                    <i class="fas fa-file-download"></i>
                </div>
                <div class="action-title">Generate Report</div>
                <div class="action-desc">Create vaccination reports</div>
            </div>
            <div class="action-card" onclick="scrollToContact()">
                <div class="action-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div class="action-title">Contact Support</div>
                <div class="action-desc">Reach our support team</div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="custom-tabs">
            <ul class="nav nav-tabs" id="helpTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="faq-tab" data-bs-toggle="tab" data-bs-target="#faq" type="button" role="tab">
                        <i class="fas fa-question-circle me-2"></i> FAQs
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="support-tab" data-bs-toggle="tab" data-bs-target="#support" type="button" role="tab">
                        <i class="fas fa-ticket-alt me-2"></i> Support Tickets
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports" type="button" role="tab">
                        <i class="fas fa-file-alt me-2"></i> Reports
                    </button>
                </li>
            </ul>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="helpTabsContent">
            <!-- FAQs Tab -->
            <div class="tab-pane fade show active" id="faq" role="tabpanel">
                <div class="faq-container">
                    <div class="faq-search">
                        <div class="search-box">
                            <input type="text" id="faq-search" placeholder="Search frequently asked questions..." onkeyup="filterFAQs()">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>

                    <div id="faq-list">
                        <div class="faq-item" data-category="general">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>How do I add a new vaccination record?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                To add a new vaccination record, go to "My Vaccinations" page and click the "Add New Vaccination" button. Fill in the required details including vaccine name, date administered, healthcare provider, and upload any relevant documentation. Your record will be saved and you can access it anytime.
                            </div>
                        </div>

                        <div class="faq-item" data-category="appointments">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>How do I schedule a vaccination appointment?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                Navigate to the "Appointments" section, click "Schedule New Appointment", select your preferred healthcare provider, choose the vaccination type, and pick an available date and time. You'll receive confirmation via email and can manage your appointments from your dashboard.
                            </div>
                        </div>

                        <div class="faq-item" data-category="reminders">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>How do vaccination reminders work?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                VacciTrack automatically creates reminders based on your vaccination schedule and recommended booster dates. You'll receive notifications via email and in-app alerts. You can also customize reminder settings in the "Reminders" section to set your preferred notification timing.
                            </div>
                        </div>

                        <div class="faq-item" data-category="family">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>Can I manage vaccinations for my family members?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                Yes! Go to the "Family Members" section to add profiles for your dependents. You can track vaccinations, schedule appointments, and receive reminders for each family member from a single account. This is especially useful for parents managing children's vaccination records.
                            </div>
                        </div>

                        <div class="faq-item" data-category="records">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>How do I download my vaccination records?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                You can download individual vaccination records from the "My Vaccinations" page or generate comprehensive reports from the "Help & Reports" section. Reports can be exported as PDF files and include all relevant vaccination history, dates, and healthcare provider information.
                            </div>
                        </div>

                        <div class="faq-item" data-category="security">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>Is my medical information secure?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                Absolutely. VacciTrack uses bank-level encryption to protect your data. All information is stored securely and complies with healthcare privacy regulations. We never share your personal health information with third parties without your explicit consent.
                            </div>
                        </div>

                        <div class="faq-item" data-category="providers">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>How do I add a new healthcare provider?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                Visit the "Healthcare Providers" section and click "Add New Provider". Enter the provider's details including name, specialty, contact information, and location. You can then associate vaccinations and appointments with specific providers for better record-keeping.
                            </div>
                        </div>

                        <div class="faq-item" data-category="reports">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>What types of reports can I generate?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                You can generate several types of reports: Complete Vaccination History (all records), Immunization Summary (overview with compliance status), Upcoming Vaccinations (scheduled appointments), and Travel Vaccination Reports (specific vaccines for travel requirements).
                            </div>
                        </div>

                        <div class="faq-item" data-category="account">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>How do I update my account information?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                Go to "Settings" and navigate to the "Profile" or "Account" tab. You can update your personal information, email address, phone number, and notification preferences. Changes are saved automatically and take effect immediately.
                            </div>
                        </div>

                        <div class="faq-item" data-category="technical">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>What should I do if I forgot my password?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                Click the "Forgot Password" link on the login page. Enter your registered email address, and we'll send you instructions to reset your password. For security reasons, password reset links expire after 24 hours. If you continue having issues, contact our support team.
                            </div>
                        </div>
                    </div>

                    <div id="no-results" class="empty-state" style="display: none;">
                        <i class="fas fa-search"></i>
                        <p>No FAQs found matching your search</p>
                        <button class="btn-primary-custom" onclick="document.getElementById('faq-search').value=''; filterFAQs();">Clear Search</button>
                    </div>
                </div>
            </div>

            <!-- Support Tickets Tab -->
            <div class="tab-pane fade" id="support" role="tabpanel">
                <div class="section-header">
                    <h3 class="section-title">My Support Tickets</h3>
                    <button class="btn-primary-custom" onclick="showNewTicketModal()">
                        <i class="fas fa-plus me-2"></i> New Ticket
                    </button>
                </div>

                <div class="ticket-list">
                    <div class="ticket-item" onclick="showTicketDetails('TKT-2024-001')">
                        <div class="ticket-header">
                            <div>
                                <div class="ticket-id">#TKT-2024-001</div>
                                <div class="ticket-subject">Unable to upload vaccination certificate</div>
                            </div>
                            <span class="ticket-status status-open">Open</span>
                        </div>
                        <div class="ticket-meta">
                            <span><i class="far fa-calendar"></i> Dec 4, 2025</span>
                            <span><i class="far fa-clock"></i> 2 hours ago</span>
                            <span><i class="fas fa-tag"></i> Technical</span>
                        </div>
                    </div>

                    <div class="ticket-item" onclick="showTicketDetails('TKT-2024-002')">
                        <div class="ticket-header">
                            <div>
                                <div class="ticket-id">#TKT-2024-002</div>
                                <div class="ticket-subject">Question about booster shot timing</div>
                            </div>
                            <span class="ticket-status status-pending">Pending</span>
                        </div>
                        <div class="ticket-meta">
                            <span><i class="far fa-calendar"></i> Dec 3, 2025</span>
                            <span><i class="far fa-clock"></i> 1 day ago</span>
                            <span><i class="fas fa-tag"></i> General</span>
                        </div>
                    </div>

                    <div class="ticket-item" onclick="showTicketDetails('TKT-2024-003')">
                        <div class="ticket-header">
                            <div>
                                <div class="ticket-id">#TKT-2024-003</div>
                                <div class="ticket-subject">Family member profile not displaying correctly</div>
                            </div>
                            <span class="ticket-status status-resolved">Resolved</span>
                        </div>
                        <div class="ticket-meta">
                            <span><i class="far fa-calendar"></i> Dec 1, 2025</span>
                            <span><i class="far fa-clock"></i> 4 days ago</span>
                            <span><i class="fas fa-tag"></i> Account</span>
                        </div>
                    </div>

                    <div class="ticket-item" onclick="showTicketDetails('TKT-2024-004')">
                        <div class="ticket-header">
                            <div>
                                <div class="ticket-id">#TKT-2024-004</div>
                                <div class="ticket-subject">Notification settings not saving</div>
                            </div>
                            <span class="ticket-status status-resolved">Resolved</span>
                        </div>
                        <div class="ticket-meta">
                            <span><i class="far fa-calendar"></i> Nov 28, 2025</span>
                            <span><i class="far fa-clock"></i> 1 week ago</span>
                            <span><i class="fas fa-tag"></i> Settings</span>
                        </div>
                    </div>

                    <div class="ticket-item" onclick="showTicketDetails('TKT-2024-005')">
                        <div class="ticket-header">
                            <div>
                                <div class="ticket-id">#TKT-2024-005</div>
                                <div class="ticket-subject">Need help exporting vaccination report</div>
                            </div>
                            <span class="ticket-status status-resolved">Resolved</span>
                        </div>
                        <div class="ticket-meta">
                            <span><i class="far fa-calendar"></i> Nov 25, 2025</span>
                            <span><i class="far fa-clock"></i> 1 week ago</span>
                            <span><i class="fas fa-tag"></i> Reports</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reports Tab -->
            <div class="tab-pane fade" id="reports" role="tabpanel">
                <div class="report-generator">
                    <h3 class="section-title mb-4">Generate New Report</h3>
                    
                    <div class="report-options">
                        <div class="report-type" onclick="selectReportType(this, 'complete')">
                            <div class="report-type-icon">
                                <i class="fas fa-file-medical"></i>
                            </div>
                            <div class="report-type-title">Complete History</div>
                            <div class="report-type-desc">All vaccination records</div>
                        </div>

                        <div class="report-type" onclick="selectReportType(this, 'summary')">
                            <div class="report-type-icon">
                                <i class="fas fa-list-alt"></i>
                            </div>
                            <div class="report-type-title">Immunization Summary</div>
                            <div class="report-type-desc">Overview with compliance</div>
                        </div>

                        <div class="report-type" onclick="selectReportType(this, 'upcoming')">
                            <div class="report-type-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="report-type-title">Upcoming Vaccinations</div>
                            <div class="report-type-desc">Scheduled appointments</div>
                        </div>

                        <div class="report-type" onclick="selectReportType(this, 'travel')">
                            <div class="report-type-icon">
                                <i class="fas fa-plane"></i>
                            </div>
                            <div class="report-type-title">Travel Report</div>
                            <div class="report-type-desc">Travel vaccination status</div>
                        </div>
                    </div>

                    <form id="reportForm" onsubmit="generateReport(event)">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Date Range</label>
                                <select class="form-select" id="dateRange">
                                    <option value="all">All Time</option>
                                    <option value="year">Last Year</option>
                                    <option value="6months">Last 6 Months</option>
                                    <option value="3months">Last 3 Months</option>
                                    <option value="custom">Custom Range</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Format</label>
                                <select class="form-select" id="reportFormat">
                                    <option value="pdf">PDF Document</option>
                                    <option value="excel">Excel Spreadsheet</option>
                                    <option value="csv">CSV File</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3" id="customDateRange" style="display: none;">
                            <div class="col-md-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" id="startDate">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">End Date</label>
                                <input type="date" class="form-control" id="endDate">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Include</label>
                            <div class="d-flex gap-3 flex-wrap">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="includeDocs" checked>
                                    <label class="form-check-label" for="includeDocs">Documentation</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="includeProvider" checked>
                                    <label class="form-check-label" for="includeProvider">Provider Info</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="includeNotes" checked>
                                    <label class="form-check-label" for="includeNotes">Notes</label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-custom">
                            <i class="fas fa-download me-2"></i> Generate Report
                        </button>
                    </form>
                </div>

                <div class="report-history">
                    <h3 class="section-title mb-3">Report History</h3>
                    
                    <div class="report-history-item">
                        <div class="report-info">
                            <div class="report-name">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                Complete_Vaccination_History_2025.pdf
                            </div>
                            <div class="report-date">Generated on Dec 3, 2025 at 2:45 PM</div>
                        </div>
                        <div class="report-actions">
                            <button class="btn-icon btn-view" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-icon btn-download" title="Download">
                                <i class="fas fa-download"></i>
                            </button>
                            <button class="btn-icon btn-delete" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <div class="report-history-item">
                        <div class="report-info">
                            <div class="report-name">
                                <i class="fas fa-file-excel text-success me-2"></i>
                                Immunization_Summary_Nov2025.xlsx
                            </div>
                            <div class="report-date">Generated on Nov 28, 2025 at 10:30 AM</div>
                        </div>
                        <div class="report-actions">
                            <button class="btn-icon btn-view" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-icon btn-download" title="Download">
                                <i class="fas fa-download"></i>
                            </button>
                            <button class="btn-icon btn-delete" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <div class="report-history-item">
                        <div class="report-info">
                            <div class="report-name">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                Travel_Vaccination_Report_Europe.pdf
                            </div>
                            <div class="report-date">Generated on Nov 15, 2025 at 4:15 PM</div>
                        </div>
                        <div class="report-actions">
                            <button class="btn-icon btn-view" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-icon btn-download" title="Download">
                                <i class="fas fa-download"></i>
                            </button>
                            <button class="btn-icon btn-delete" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <div class="report-history-item">
                        <div class="report-info">
                            <div class="report-name">
                                <i class="fas fa-file-csv text-primary me-2"></i>
                                Vaccination_Data_Export.csv
                            </div>
                            <div class="report-date">Generated on Nov 10, 2025 at 9:00 AM</div>
                        </div>
                        <div class="report-actions">
                            <button class="btn-icon btn-view" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-icon btn-download" title="Download">
                                <i class="fas fa-download"></i>
                            </button>
                            <button class="btn-icon btn-delete" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Support Card -->
        <div class="contact-support" id="contactSupport">
            <h4><i class="fas fa-headset me-2"></i> Need More Help?</h4>
            <p>Our support team is here to assist you 24/7</p>
            <div class="contact-methods">
                <div class="contact-method">
                    <i class="fas fa-envelope"></i>
                    <p>support@vaccitrack.com</p>
                </div>
                <div class="contact-method">
                    <i class="fas fa-phone"></i>
                    <p>1-800-VACCINE</p>
                </div>
                <div class="contact-method">
                    <i class="fas fa-comments"></i>
                    <p>Live Chat</p>
                </div>
            </div>
        </div>
    </div>

    <!-- New Ticket Modal -->
    <div class="modal fade" id="newTicketModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-ticket-alt me-2"></i> Create Support Ticket
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="newTicketForm" onsubmit="submitTicket(event)">
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control" placeholder="Brief description of the issue" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" required>
                                <option value="">Select category...</option>
                                <option value="technical">Technical Issue</option>
                                <option value="account">Account & Billing</option>
                                <option value="general">General Question</option>
                                <option value="feature">Feature Request</option>
                                <option value="settings">Settings & Preferences</option>
                                <option value="reports">Reports & Documents</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select" required>
                                <option value="low">Low - General inquiry</option>
                                <option value="medium" selected>Medium - Needs attention</option>
                                <option value="high">High - Urgent issue</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" rows="5" placeholder="Provide detailed information about your issue..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Attachments (Optional)</label>
                            <input type="file" class="form-control" multiple>
                            <small class="text-muted">You can attach screenshots or relevant files (Max 5MB each)</small>
                        </div>
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn-primary-custom">Submit Ticket</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <div style="font-size: 60px; color: #10b981;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h4 class="mt-3 mb-2">Success!</h4>
                    <p id="successMessage" class="text-muted"></p>
                    <button type="button" class="btn-primary-custom mt-3" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // FAQ Toggle
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const allQuestions = document.querySelectorAll('.faq-question');
            const allAnswers = document.querySelectorAll('.faq-answer');

            // Close all other FAQs
            allQuestions.forEach(q => {
                if (q !== element) {
                    q.classList.remove('active');
                }
            });
            allAnswers.forEach(a => {
                if (a !== answer) {
                    a.classList.remove('show');
                }
            });

            // Toggle current FAQ
            element.classList.toggle('active');
            answer.classList.toggle('show');
        }

        // Filter FAQs
        function filterFAQs() {
            const searchTerm = document.getElementById('faq-search').value.toLowerCase();
            const faqItems = document.querySelectorAll('.faq-item');
            const noResults = document.getElementById('no-results');
            let visibleCount = 0;

            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question span').textContent.toLowerCase();
                const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
                
                if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        // Show New Ticket Modal
        function showNewTicketModal() {
            const modal = new bootstrap.Modal(document.getElementById('newTicketModal'));
            modal.show();
        }

        // Submit Ticket
        function submitTicket(event) {
            event.preventDefault();
            
            // Close ticket modal
            const ticketModal = bootstrap.Modal.getInstance(document.getElementById('newTicketModal'));
            ticketModal.hide();

            // Show success modal
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            document.getElementById('successMessage').textContent = 'Your support ticket has been submitted successfully. Our team will respond within 24 hours.';
            successModal.show();

            // Reset form
            document.getElementById('newTicketForm').reset();
        }

        // Show Ticket Details
        function showTicketDetails(ticketId) {
            alert(`Viewing details for ticket ${ticketId}\n\nThis would open a detailed view showing:\n- Full ticket conversation\n- Attachments\n- Status updates\n- Response from support team`);
        }

        // Switch Tab
        function switchTab(tabName) {
            const tabButton = document.getElementById(`${tabName}-tab`);
            const tab = new bootstrap.Tab(tabButton);
            tab.show();
        }

        // Scroll to Contact
        function scrollToContact() {
            document.getElementById('contactSupport').scrollIntoView({ behavior: 'smooth' });
        }

        // Select Report Type
        let selectedReportType = null;

        function selectReportType(element, type) {
            document.querySelectorAll('.report-type').forEach(rt => {
                rt.classList.remove('selected');
            });
            element.classList.add('selected');
            selectedReportType = type;
        }

        // Date Range Change
        document.getElementById('dateRange')?.addEventListener('change', function() {
            const customRange = document.getElementById('customDateRange');
            if (this.value === 'custom') {
                customRange.style.display = 'flex';
            } else {
                customRange.style.display = 'none';
            }
        });

        // Generate Report
        function generateReport(event) {
            event.preventDefault();

            if (!selectedReportType) {
                alert('Please select a report type first.');
                return;
            }

            const reportType = selectedReportType;
            const dateRange = document.getElementById('dateRange').value;
            const format = document.getElementById('reportFormat').value;

            // Show loading state
            const button = event.target.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Generating...';
            button.disabled = true;

            // Simulate report generation
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;

                // Show success modal
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                document.getElementById('successMessage').textContent = `Your ${getReportTypeName(reportType)} has been generated successfully and is ready for download.`;
                successModal.show();

                // Reset selection
                document.querySelectorAll('.report-type').forEach(rt => {
                    rt.classList.remove('selected');
                });
                selectedReportType = null;
            }, 2000);
        }

        function getReportTypeName(type) {
            const names = {
                'complete': 'Complete Vaccination History',
                'summary': 'Immunization Summary',
                'upcoming': 'Upcoming Vaccinations Report',
                'travel': 'Travel Vaccination Report'
            };
            return names[type] || 'report';
        }

        // Report History Actions
        document.addEventListener('click', function(e) {
            if (e.target.closest('.btn-view')) {
                alert('Opening report preview...\n\nThis would open the report in a viewer.');
            }
            
            if (e.target.closest('.btn-download')) {
                alert('Downloading report...\n\nYour report will be downloaded shortly.');
            }
            
            if (e.target.closest('.btn-delete')) {
                if (confirm('Are you sure you want to delete this report? This action cannot be undone.')) {
                    e.target.closest('.report-history-item').remove();
                }
            }
        });

        // Contact Methods
        document.querySelectorAll('.contact-method').forEach(method => {
            method.addEventListener('click', function() {
                const text = this.querySelector('p').textContent;
                if (text.includes('@')) {
                    window.location.href = `mailto:${text}`;
                } else if (text.includes('-')) {
                    window.location.href = `tel:${text}`;
                } else {
                    alert('Opening live chat...\n\nThis would open a live chat interface with our support team.');
                }
            });
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Help & Reports dashboard loaded successfully');
        });
    </script>
</body>
</html>
