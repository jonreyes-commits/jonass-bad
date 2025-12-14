<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VacciTrack - Settings</title>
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

        /* Settings Layout */
        .settings-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 2rem;
        }

        /* Settings Sidebar */
        .settings-sidebar {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .settings-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .settings-nav li {
            margin-bottom: 0.5rem;
        }

        .settings-nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 10px;
            color: #64748b;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .settings-nav-link:hover,
        .settings-nav-link.active {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-blue);
        }

        .settings-nav-link i {
            font-size: 1.1rem;
            width: 24px;
        }

        /* Settings Content */
        .settings-content {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .settings-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            font-size: 1.75rem;
            color: var(--primary-blue);
        }

        .section-description {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-text {
            font-size: 0.85rem;
            color: #94a3b8;
            margin-top: 0.5rem;
        }

        /* Toggle Switch */
        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .setting-item:last-child {
            border-bottom: none;
        }

        .setting-info {
            flex: 1;
        }

        .setting-label {
            font-weight: 600;
            color: var(--dark-blue);
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .setting-desc {
            font-size: 0.85rem;
            color: #64748b;
        }

        .toggle-switch {
            position: relative;
            width: 50px;
            height: 26px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: 0.4s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        .toggle-switch input:checked + .toggle-slider {
            background-color: var(--primary-blue);
        }

        .toggle-switch input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }

        /* Buttons */
        .btn-primary {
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

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: var(--dark-blue);
            padding: 0.75rem 2rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .btn-danger {
            background: var(--danger-red);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        /* Profile Image Upload */
        .profile-image-section {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 12px;
        }

        .profile-image-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
        }

        .profile-image-actions {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .btn-upload {
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            border: 1px solid var(--primary-blue);
            background: white;
            color: var(--primary-blue);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-upload:hover {
            background: var(--primary-blue);
            color: white;
        }

        /* Alert Box */
        .alert-box {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert-box.warning {
            background: rgba(245, 158, 11, 0.1);
            border-left: 4px solid var(--warning-orange);
            color: #92400e;
        }

        .alert-box.info {
            background: rgba(37, 99, 235, 0.1);
            border-left: 4px solid var(--primary-blue);
            color: var(--dark-blue);
        }

        .alert-box i {
            font-size: 1.5rem;
        }

        /* Danger Zone */
        .danger-zone {
            border: 2px solid var(--danger-red);
            border-radius: 12px;
            padding: 1.5rem;
            background: rgba(239, 68, 68, 0.05);
        }

        .danger-zone-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .danger-zone-header h4 {
            color: var(--danger-red);
            font-weight: 700;
            margin: 0;
        }

        .danger-zone-header i {
            font-size: 1.5rem;
            color: var(--danger-red);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .settings-layout {
                grid-template-columns: 1fr;
            }

            .settings-sidebar {
                position: static;
            }

            .settings-nav {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 0.5rem;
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

            .settings-nav {
                grid-template-columns: 1fr;
            }

            .profile-image-section {
                flex-direction: column;
                text-align: center;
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
                <a href="{{ url('admindashboard/settings') }}" class="active">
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
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">{{ Auth::user()->role }}</div>
                    </div>
                    <div class="user-avatar">AU</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <div class="settings-layout">
                <!-- Settings Sidebar -->
                <div class="settings-sidebar">
                    <ul class="settings-nav">
                        <li>
                            <a href="#profile" class="settings-nav-link active">
                                <i class="fas fa-user"></i>
                                <span>Profile</span>
                            </a>
                        </li>
                        <li>
                            <a href="#security" class="settings-nav-link">
                                <i class="fas fa-lock"></i>
                                <span>Security</span>
                            </a>
                        </li>
                        <li>
                            <a href="#notifications" class="settings-nav-link">
                                <i class="fas fa-bell"></i>
                                <span>Notifications</span>
                            </a>
                        </li>
                        <li>
                            <a href="#system" class="settings-nav-link">
                                <i class="fas fa-cogs"></i>
                                <span>System</span>
                            </a>
                        </li>
                        <li>
                            <a href="#privacy" class="settings-nav-link">
                                <i class="fas fa-shield-alt"></i>
                                <span>Privacy</span>
                            </a>
                        </li>
                        <li>
                            <a href="#backup" class="settings-nav-link">
                                <i class="fas fa-database"></i>
                                <span>Backup</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Settings Content -->
                <div class="settings-content">
                    <!-- Profile Settings -->
                    <div class="settings-section" id="profile">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-user"></i>
                                Profile Settings
                            </h2>
                        </div>
                        <p class="section-description">Update your personal information and profile details</p>

                        <div class="profile-image-section">
                            <div class="profile-image-preview">AU</div>
                            <div class="profile-image-actions">
                                <button class="btn-upload">
                                    <i class="fas fa-upload"></i> Upload New Photo
                                </button>
                                <button class="btn-secondary" style="padding: 0.5rem 1.5rem;">Remove Photo</button>
                                <small class="form-text">JPG, PNG or GIF. Max size 2MB</small>
                            </div>
                        </div>

                        <form>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input type="text" class="form-control" value="Admin">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <input type="text" class="form-control" value="User">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" class="form-control" value="admin@vaccitrack.com">
                                <small class="form-text">This email will be used for account recovery</small>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="tel" class="form-control" value="+1 (555) 123-4567">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Role</label>
                                        <input type="text" class="form-control" value="System Administrator" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Bio</label>
                                <textarea class="form-control" rows="3">Experienced healthcare administrator managing VacciTrack system.</textarea>
                            </div>

                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </form>
                    </div>

                    <!-- Security Settings -->
                    <div class="settings-section" id="security">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-lock"></i>
                                Security Settings
                            </h2>
                        </div>
                        <p class="section-description">Manage your password and security preferences</p>

                        <div class="alert-box info">
                            <i class="fas fa-info-circle"></i>
                            <div>
                                <strong>Password last changed:</strong> 45 days ago. We recommend changing your password every 90 days.
                            </div>
                        </div>

                        <form>
                            <div class="form-group">
                                <label>Current Password</label>
                                <input type="password" class="form-control" placeholder="Enter current password">
                            </div>

                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" class="form-control" placeholder="Enter new password">
                                <small class="form-text">Must be at least 8 characters with uppercase, lowercase, and numbers</small>
                            </div>

                            <div class="form-group">
                                <label>Confirm New Password</label>
                                <input type="password" class="form-control" placeholder="Confirm new password">
                            </div>

                            <button type="submit" class="btn-primary">
                                <i class="fas fa-key"></i> Update Password
                            </button>
                        </form>

                        <hr style="margin: 2rem 0; border-color: #f1f5f9;">

                        <h4 style="font-weight: 700; color: var(--dark-blue); margin-bottom: 1rem;">Two-Factor Authentication</h4>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Enable 2FA</div>
                                <div class="setting-desc">Add an extra layer of security to your account</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Login Alerts</div>
                                <div class="setting-desc">Get notified of new login attempts</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Notification Settings -->
                    <div class="settings-section" id="notifications">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-bell"></i>
                                Notification Preferences
                            </h2>
                        </div>
                        <p class="section-description">Choose what notifications you want to receive</p>

                        <h4 style="font-weight: 700; color: var(--dark-blue); margin-bottom: 1rem;">Email Notifications</h4>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">System Updates</div>
                                <div class="setting-desc">Receive updates about system maintenance and new features</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Low Stock Alerts</div>
                                <div class="setting-desc">Get notified when vaccine stock is running low</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Appointment Reminders</div>
                                <div class="setting-desc">Receive reminders about upcoming appointments</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Weekly Reports</div>
                                <div class="setting-desc">Get weekly summary reports via email</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <hr style="margin: 2rem 0; border-color: #f1f5f9;">

                        <h4 style="font-weight: 700; color: var(--dark-blue); margin-bottom: 1rem;">Push Notifications</h4>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Browser Notifications</div>
                                <div class="setting-desc">Receive real-time alerts in your browser</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Sound Effects</div>
                                <div class="setting-desc">Play sounds for important notifications</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <!-- System Settings -->
                    <div class="settings-section" id="system">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-cogs"></i>
                                System Configuration
                            </h2>
                        </div>
                        <p class="section-description">Configure system-wide settings and preferences</p>

                        <div class="form-group">
                            <label>System Language</label>
                            <select class="form-control">
                                <option>English (US)</option>
                                <option>English (UK)</option>
                                <option>Spanish</option>
                                <option>French</option>
                                <option>German</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Timezone</label>
                            <select class="form-control">
                                <option>Eastern Time (ET)</option>
                                <option>Central Time (CT)</option>
                                <option>Mountain Time (MT)</option>
                                <option>Pacific Time (PT)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Date Format</label>
                            <select class="form-control">
                                <option>MM/DD/YYYY</option>
                                <option>DD/MM/YYYY</option>
                                <option>YYYY-MM-DD</option>
                            </select>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Dark Mode</div>
                                <div class="setting-desc">Enable dark theme for reduced eye strain</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Auto-Save</div>
                                <div class="setting-desc">Automatically save changes as you work</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <button class="btn-primary">
                            <i class="fas fa-save"></i> Save System Settings
                        </button>
                    </div>

                    <!-- Privacy Settings -->
                    <div class="settings-section" id="privacy">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-shield-alt"></i>
                                Privacy & Data
                            </h2>
                        </div>
                        <p class="section-description">Control your data and privacy preferences</p>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Data Collection</div>
                                <div class="setting-desc">Allow anonymous usage data collection for improvement</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Activity Logging</div>
                                <div class="setting-desc">Keep detailed logs of system activities</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <hr style="margin: 2rem 0; border-color: #f1f5f9;">

                        <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                            <button class="btn-primary">
                                <i class="fas fa-download"></i> Download My Data
                            </button>
                            <button class="btn-secondary">
                                <i class="fas fa-file-export"></i> Export Activity Log
                            </button>
                        </div>
                    </div>

                    <!-- Backup Settings -->
                    <div class="settings-section" id="backup">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-database"></i>
                                Backup & Restore
                            </h2>
                        </div>
                        <p class="section-description">Manage system backups and data recovery</p>

                        <div class="alert-box info">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Last backup:</strong> December 5, 2025 at 2:00 AM
                                <br>
                                <small>Next scheduled backup: December 6, 2025 at 2:00 AM</small>
                            </div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">Automatic Backups</div>
                                <div class="setting-desc">Daily automatic backups at 2:00 AM</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="form-group">
                            <label>Backup Retention Period</label>
                            <select class="form-control">
                                <option>7 Days</option>
                                <option>14 Days</option>
                                <option selected>30 Days</option>
                                <option>60 Days</option>
                                <option>90 Days</option>
                            </select>
                        </div>

                        <div style="display: flex; gap: 1rem;">
                            <button class="btn-primary">
                                <i class="fas fa-play"></i> Create Backup Now
                            </button>
                            <button class="btn-secondary">
                                <i class="fas fa-history"></i> View Backup History
                            </button>
                        </div>
                    </div>

                    <!-- Danger Zone -->
                    <div class="settings-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-exclamation-triangle"></i>
                                Danger Zone
                            </h2>
                        </div>

                        <div class="danger-zone">
                            <div class="danger-zone-header">
                                <i class="fas fa-exclamation-circle"></i>
                                <h4>Delete Account</h4>
                            </div>
                            <p style="margin-bottom: 1rem; color: #64748b;">
                                Once you delete your account, there is no going back. All data will be permanently removed.
                            </p>
                            <button class="btn-danger">
                                <i class="fas fa-trash"></i> Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Settings Navigation
        document.querySelectorAll('.settings-nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Update active state
                document.querySelectorAll('.settings-nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                
                // Smooth scroll to section
                const targetId = this.getAttribute('href');
                const targetSection = document.querySelector(targetId);
                if (targetSection) {
                    targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Form Submissions
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Settings saved successfully!');
            });
        });

        // Toggle Switches
        document.querySelectorAll('.toggle-switch input').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const label = this.closest('.setting-item').querySelector('.setting-label').textContent;
                const state = this.checked ? 'enabled' : 'disabled';
                console.log(`${label} ${state}`);
            });
        });

        // Delete Account
        document.querySelector('.btn-danger').addEventListener('click', function() {
            if (confirm('Are you absolutely sure? This action cannot be undone.')) {
                if (confirm('Please confirm again. All your data will be permanently deleted.')) {
                    alert('Account deletion initiated. You will be logged out.');
                }
            }
        });

        // Upload Photo
        document.querySelector('.btn-upload').addEventListener('click', function() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            input.onchange = function(e) {
                alert('Photo uploaded successfully!');
            };
            input.click();
        });

        // Backup Now
        document.querySelector('.btn-primary[title="Create Backup Now"]')?.addEventListener('click', function() {
            alert('Creating backup... This may take a few minutes.');
        });
    </script>
</body>
</html>
