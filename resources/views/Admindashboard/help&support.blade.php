<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VacciTrack - Help & Support</title>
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

        /* Hero Section */
        .help-hero {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            color: white;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .help-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        .help-hero-content {
            position: relative;
            z-index: 1;
        }

        .help-hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .help-hero p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 2rem;
        }

        .search-help-box {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }

        .search-help-input {
            width: 100%;
            padding: 1rem 3rem 1rem 3rem;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .search-help-input:focus {
            outline: none;
        }

        .search-help-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.25rem;
        }

        .search-help-btn {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-help-btn:hover {
            background: var(--dark-blue);
        }

        /* Quick Links */
        .quick-links-section {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 1.5rem;
        }

        .quick-links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .quick-link-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .quick-link-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .quick-link-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
        }

        .quick-link-icon.blue {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .quick-link-icon.green {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .quick-link-icon.orange {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .quick-link-icon.purple {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
        }

        .quick-link-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 0.5rem;
        }

        .quick-link-desc {
            font-size: 0.9rem;
            color: #64748b;
        }

        /* Support Content Grid */
        .support-content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        /* FAQ Section */
        .faq-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .faq-item {
            border-bottom: 1px solid #f1f5f9;
            padding: 1.5rem 0;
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
            color: var(--dark-blue);
            font-size: 1.1rem;
        }

        .faq-question:hover {
            color: var(--primary-blue);
        }

        .faq-icon {
            font-size: 1.25rem;
            transition: all 0.3s ease;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
            margin-top: 1rem;
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
        }

        /* Contact Support */
        .contact-support-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .contact-method {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            border-radius: 12px;
            background: #f8fafc;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .contact-method:hover {
            background: var(--light-blue);
            transform: translateX(5px);
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .contact-icon.blue {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .contact-icon.green {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .contact-icon.orange {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-orange);
        }

        .contact-info h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 0.25rem;
        }

        .contact-info p {
            font-size: 0.85rem;
            color: #64748b;
            margin: 0;
        }

        /* Ticket Section */
        .ticket-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .ticket-form .form-label {
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 0.5rem;
        }

        .ticket-form .form-control,
        .ticket-form .form-select {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.75rem;
            font-size: 0.95rem;
        }

        .ticket-form .form-control:focus,
        .ticket-form .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .submit-ticket-btn {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .submit-ticket-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        /* Resources Section */
        .resources-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .resource-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .resource-item:last-child {
            border-bottom: none;
        }

        .resource-item:hover {
            background: #f8fafc;
            padding-left: 1.5rem;
        }

        .resource-icon {
            font-size: 1.5rem;
            color: var(--primary-blue);
        }

        .resource-info {
            flex: 1;
        }

        .resource-title {
            font-weight: 600;
            color: var(--dark-blue);
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .resource-desc {
            font-size: 0.85rem;
            color: #64748b;
            margin: 0;
        }

        .resource-arrow {
            color: #94a3b8;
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

            .support-content-grid {
                grid-template-columns: 1fr;
            }

            .help-hero h1 {
                font-size: 1.75rem;
            }

            .quick-links-grid {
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
                <a href="{{ url('admindashboard/help-support') }}" class="active">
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
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">{{ Auth::user()->role }}</div>
                    </div>
                    <div class="user-avatar">AU</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Hero Section -->
            <div class="help-hero">
                <div class="help-hero-content">
                    <h1>How can we help you?</h1>
                    <p>Search our knowledge base or contact support for assistance</p>
                    <div class="search-help-box">
                        <i class="fas fa-search search-help-icon"></i>
                        <input type="text" class="search-help-input" placeholder="Search for help articles, guides, or FAQs...">
                        <button class="search-help-btn">Search</button>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="quick-links-section">
                <h2 class="section-title">Quick Links</h2>
                <div class="quick-links-grid">
                    <a href="#" class="quick-link-card">
                        <div class="quick-link-icon blue">
                            <i class="fas fa-book"></i>
                        </div>
                        <h3 class="quick-link-title">Documentation</h3>
                        <p class="quick-link-desc">Complete guides and API documentation</p>
                    </a>

                    <a href="#" class="quick-link-card">
                        <div class="quick-link-icon green">
                            <i class="fas fa-video"></i>
                        </div>
                        <h3 class="quick-link-title">Video Tutorials</h3>
                        <p class="quick-link-desc">Step-by-step video guides</p>
                    </a>

                    <a href="#" class="quick-link-card">
                        <div class="quick-link-icon orange">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h3 class="quick-link-title">Community Forum</h3>
                        <p class="quick-link-desc">Connect with other users</p>
                    </a>

                    <a href="#" class="quick-link-card">
                        <div class="quick-link-icon purple">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3 class="quick-link-title">Release Notes</h3>
                        <p class="quick-link-desc">Latest updates and changes</p>
                    </a>
                </div>
            </div>

            <!-- Support Content Grid -->
            <div class="support-content-grid">
                <!-- FAQ Section -->
                <div class="faq-section">
                    <h2 class="section-title">Frequently Asked Questions</h2>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>How do I add a new patient to the system?</span>
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </div>
                        <div class="faq-answer">
                            Navigate to the Patient Management section and click on the "Add New Patient" button. Fill in the required information including name, contact details, date of birth, and medical history. Once completed, click "Save" to add the patient to the system.
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>How do I schedule vaccination appointments?</span>
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </div>
                        <div class="faq-answer">
                            Go to the Appointments section and click "New Appointment". Select the patient, healthcare provider, vaccine type, and preferred date/time. The system will automatically check provider availability and vaccine inventory before confirming the appointment.
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>How do I manage vaccine inventory?</span>
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </div>
                        <div class="faq-answer">
                            Access the Vaccine Inventory section to view current stock levels, add new shipments, and track expiration dates. The system will automatically send alerts when stock is low or when vaccines are approaching expiration.
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>How can I generate vaccination reports?</span>
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </div>
                        <div class="faq-answer">
                            Navigate to Reports & Analytics section. Select the report type (vaccination coverage, patient demographics, provider performance, etc.), choose your date range and filters, then click "Generate Report". Reports can be exported as PDF or Excel files.
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>What should I do if I encounter a system error?</span>
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </div>
                        <div class="faq-answer">
                            First, try refreshing the page or clearing your browser cache. If the issue persists, take a screenshot of the error message and submit a support ticket below with detailed information about what you were doing when the error occurred.
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>How do I update patient vaccination records?</span>
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </div>
                        <div class="faq-answer">
                            Go to Vaccination Records, search for the patient, and click on their record. You can add new vaccination entries, update existing ones, or attach supporting documents. All changes are automatically logged for audit purposes.
                        </div>
                    </div>
                </div>

                <!-- Contact Support -->
                <div>
                    <div class="contact-support-section">
                        <h2 class="section-title">Contact Support</h2>

                        <div class="contact-method">
                            <div class="contact-icon blue">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-info">
                                <h4>Email Support</h4>
                                <p>support@vaccitrack.com</p>
                                <p style="margin-top: 0.25rem; font-size: 0.75rem; color: #94a3b8;">Response within 24 hours</p>
                            </div>
                        </div>

                        <div class="contact-method">
                            <div class="contact-icon green">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-info">
                                <h4>Phone Support</h4>
                                <p>+1 (800) 555-0123</p>
                                <p style="margin-top: 0.25rem; font-size: 0.75rem; color: #94a3b8;">Mon-Fri, 9AM-6PM EST</p>
                            </div>
                        </div>

                        <div class="contact-method">
                            <div class="contact-icon orange">
                                <i class="fas fa-comment-dots"></i>
                            </div>
                            <div class="contact-info">
                                <h4>Live Chat</h4>
                                <p>Chat with our support team</p>
                                <p style="margin-top: 0.25rem; font-size: 0.75rem; color: #94a3b8;">Available 24/7</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Ticket Section -->
            <div class="ticket-section">
                <h2 class="section-title">Submit a Support Ticket</h2>
                <form class="ticket-form">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" required>
                                <option value="">Select category</option>
                                <option>Technical Issue</option>
                                <option>Account Access</option>
                                <option>Feature Request</option>
                                <option>Bug Report</option>
                                <option>General Inquiry</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select" required>
                                <option value="">Select priority</option>
                                <option>Low</option>
                                <option>Medium</option>
                                <option>High</option>
                                <option>Critical</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" rows="5" placeholder="Please provide detailed information about your issue..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Attachments (Optional)</label>
                        <input type="file" class="form-control" multiple>
                    </div>

                    <button type="submit" class="submit-ticket-btn">
                        <i class="fas fa-paper-plane"></i> Submit Ticket
                    </button>
                </form>
            </div>

            <!-- Resources Section -->
            <div class="resources-section">
                <h2 class="section-title">Helpful Resources</h2>

                <div class="resource-item">
                    <i class="fas fa-file-pdf resource-icon"></i>
                    <div class="resource-info">
                        <div class="resource-title">User Manual (PDF)</div>
                        <p class="resource-desc">Complete guide for system administrators</p>
                    </div>
                    <i class="fas fa-arrow-right resource-arrow"></i>
                </div>

                <div class="resource-item">
                    <i class="fas fa-graduation-cap resource-icon"></i>
                    <div class="resource-info">
                        <div class="resource-title">Training Materials</div>
                        <p class="resource-desc">Interactive training courses and certifications</p>
                    </div>
                    <i class="fas fa-arrow-right resource-arrow"></i>
                </div>

                <div class="resource-item">
                    <i class="fas fa-code resource-icon"></i>
                    <div class="resource-info">
                        <div class="resource-title">API Documentation</div>
                        <p class="resource-desc">Integration guides for developers</p>
                    </div>
                    <i class="fas fa-arrow-right resource-arrow"></i>
                </div>

                <div class="resource-item">
                    <i class="fas fa-shield-alt resource-icon"></i>
                    <div class="resource-info">
                        <div class="resource-title">Security Best Practices</div>
                        <p class="resource-desc">Guidelines for data protection and compliance</p>
                    </div>
                    <i class="fas fa-arrow-right resource-arrow"></i>
                </div>

                <div class="resource-item">
                    <i class="fas fa-tools resource-icon"></i>
                    <div class="resource-info">
                        <div class="resource-title">Troubleshooting Guide</div>
                        <p class="resource-desc">Common issues and solutions</p>
                    </div>
                    <i class="fas fa-arrow-right resource-arrow"></i>
                </div>

                <div class="resource-item">
                    <i class="fas fa-rocket resource-icon"></i>
                    <div class="resource-info">
                        <div class="resource-title">Getting Started Guide</div>
                        <p class="resource-desc">Quick start tutorial for new users</p>
                    </div>
                    <i class="fas fa-arrow-right resource-arrow"></i>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // FAQ Accordion
        document.querySelectorAll('.faq-item').forEach(item => {
            item.querySelector('.faq-question').addEventListener('click', () => {
                // Close all other items
                document.querySelectorAll('.faq-item').forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });
                // Toggle current item
                item.classList.toggle('active');
            });
        });

        // Ticket Form Submission
        document.querySelector('.ticket-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Support ticket submitted successfully! Our team will respond within 24 hours.');
            this.reset();
        });

        // Search Help
        document.querySelector('.search-help-btn').addEventListener('click', () => {
            const searchTerm = document.querySelector('.search-help-input').value;
            if (searchTerm) {
                alert(`Searching for: ${searchTerm}`);
            }
        });

        // Contact Methods
        document.querySelectorAll('.contact-method').forEach(method => {
            method.addEventListener('click', function() {
                const title = this.querySelector('h4').textContent;
                alert(`Opening ${title}...`);
            });
        });

        // Resource Items
        document.querySelectorAll('.resource-item').forEach(item => {
            item.addEventListener('click', function() {
                const title = this.querySelector('.resource-title').textContent;
                alert(`Opening: ${title}`);
            });
        });

        // Quick Links
        document.querySelectorAll('.quick-link-card').forEach(card => {
            card.addEventListener('click', function(e) {
                e.preventDefault();
                const title = this.querySelector('.quick-link-title').textContent;
                alert(`Opening: ${title}`);
            });
        });
    </script>
</body>
</html>
