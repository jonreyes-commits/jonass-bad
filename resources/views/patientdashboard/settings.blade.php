<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - VacciTrack</title>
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

        /* Content Area */
        .content-area {
            padding: 2rem;
        }

        /* Settings Navigation Tabs */
        .settings-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e2e8f0;
            overflow-x: auto;
            padding-bottom: 0;
        }

        .settings-tab {
            padding: 1rem 1.5rem;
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

        .settings-tab.active {
            color: var(--primary-blue);
        }

        .settings-tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary-blue);
        }

        .settings-tab:hover {
            color: var(--primary-blue);
        }

        /* Settings Content */
        .settings-content {
            display: none;
        }

        .settings-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Settings Card */
        .settings-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
        }

        .settings-card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .settings-card-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
        }

        .settings-card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .settings-card-description {
            font-size: 0.9rem;
            color: #64748b;
            margin: 0;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.1);
            outline: none;
        }

        .form-text {
            color: #64748b;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        /* Toggle Switch */
        .toggle-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .toggle-group:last-child {
            border-bottom: none;
        }

        .toggle-info {
            flex: 1;
        }

        .toggle-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .toggle-description {
            color: #64748b;
            font-size: 0.85rem;
        }

        .toggle-switch {
            position: relative;
            width: 60px;
            height: 32px;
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
            transition: 0.3s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 24px;
            width: 24px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
        }

        .toggle-switch input:checked + .toggle-slider {
            background-color: var(--primary-blue);
        }

        .toggle-switch input:checked + .toggle-slider:before {
            transform: translateX(28px);
        }

        /* Avatar Upload */
        .avatar-upload-section {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            font-weight: 700;
            position: relative;
            overflow: hidden;
        }

        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-actions {
            flex: 1;
        }

        .btn-upload {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-right: 0.5rem;
        }

        .btn-upload:hover {
            background: var(--dark-blue);
            transform: translateY(-2px);
        }

        .btn-remove {
            background: white;
            color: #ef4444;
            border: 2px solid #ef4444;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-remove:hover {
            background: #fef2f2;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #e2e8f0;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        .btn-secondary-custom {
            background: white;
            color: #64748b;
            border: 2px solid #e2e8f0;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary-custom:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        /* Alert Box */
        .alert-box {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert-box.info {
            background: #dbeafe;
            color: var(--primary-blue);
        }

        .alert-box.warning {
            background: #fef3c7;
            color: #f59e0b;
        }

        .alert-box.success {
            background: #d1fae5;
            color: #22c55e;
        }

        .alert-box.danger {
            background: #fee2e2;
            color: #ef4444;
        }

        .alert-icon {
            font-size: 1.5rem;
        }

        /* Security Settings */
        .security-item {
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 10px;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .security-info h4 {
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .security-info p {
            color: #64748b;
            font-size: 0.85rem;
            margin: 0;
        }

        .btn-security {
            background: white;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-security:hover {
            background: var(--light-blue);
        }

        /* Danger Zone */
        .danger-zone {
            background: #fef2f2;
            border: 2px solid #fecaca;
            border-radius: 15px;
            padding: 2rem;
            margin-top: 2rem;
        }

        .danger-zone-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .danger-icon {
            color: #ef4444;
            font-size: 2rem;
        }

        .danger-zone h3 {
            color: #991b1b;
            font-size: 1.3rem;
            font-weight: 700;
            margin: 0;
        }

        .danger-zone p {
            color: #991b1b;
            margin-bottom: 1.5rem;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .settings-tabs {
                overflow-x: scroll;
            }

            .avatar-upload-section {
                flex-direction: column;
                text-align: center;
            }

            .action-buttons {
                flex-direction: column;
            }

            .security-item {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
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
                <a href="{{ url('patientdashboard/settings') }}" class="menu-link active">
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
                    <i class="fas fa-cog"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ Auth::user()->name }}</h1>
                    <p class="page-subtitle">{{ Auth::user()->role }}</p>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Settings Navigation Tabs -->
            <div class="settings-tabs">
                <button class="settings-tab active" data-tab="profile">
                    <i class="fas fa-user"></i> Profile
                </button>
                <button class="settings-tab" data-tab="account">
                    <i class="fas fa-user-cog"></i> Account
                </button>
                <button class="settings-tab" data-tab="security">
                    <i class="fas fa-shield-alt"></i> Security
                </button>
                <button class="settings-tab" data-tab="notifications">
                    <i class="fas fa-bell"></i> Notifications
                </button>
                <button class="settings-tab" data-tab="privacy">
                    <i class="fas fa-lock"></i> Privacy
                </button>
                <button class="settings-tab" data-tab="preferences">
                    <i class="fas fa-sliders-h"></i> Preferences
                </button>
            </div>

            <!-- Profile Settings -->
            <div class="settings-content active" id="profile-content">
                <div class="settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h2 class="settings-card-title">Profile Information</h2>
                            <p class="settings-card-description">Update your personal information and profile picture</p>
                        </div>
                    </div>

                    <!-- Avatar Upload -->
                    <div class="avatar-upload-section">
                        <div class="avatar-preview" id="avatarPreview">
                            JD
                        </div>
                        <div class="avatar-actions">
                            <h4 style="margin-bottom: 0.5rem; color: #1e293b;">Profile Photo</h4>
                            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 1rem;">JPG, GIF or PNG. Max size of 2MB</p>
                            <input type="file" id="avatarInput" style="display: none;" accept="image/*">
                            <button class="btn-upload" onclick="document.getElementById('avatarInput').click()">
                                <i class="fas fa-upload"></i> Upload Photo
                            </button>
                            <button class="btn-remove">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>

                    <!-- Profile Form -->
                    <form id="profileForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">First Name *</label>
                                    <input type="text" class="form-control" value="John" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Last Name *</label>
                                    <input type="text" class="form-control" value="Doe" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" value="john.doe@email.com" required>
                                    <small class="form-text">We'll never share your email with anyone else.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" value="+1 (555) 123-4567">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" value="1990-05-15">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Gender</label>
                                    <select class="form-select">
                                        <option selected>Male</option>
                                        <option>Female</option>
                                        <option>Other</option>
                                        <option>Prefer not to say</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" value="123 Main Street">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" value="New York">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">State</label>
                                    <input type="text" class="form-control" value="NY">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">ZIP Code</label>
                                    <input type="text" class="form-control" value="10001">
                                </div>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <button type="submit" class="btn-primary-custom">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                            <button type="button" class="btn-secondary-custom">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account Settings -->
            <div class="settings-content" id="account-content">
                <div class="settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-icon">
                            <i class="fas fa-user-cog"></i>
                        </div>
                        <div>
                            <h2 class="settings-card-title">Account Settings</h2>
                            <p class="settings-card-description">Manage your account credentials and preferences</p>
                        </div>
                    </div>

                    <div class="alert-box info">
                        <i class="fas fa-info-circle alert-icon"></i>
                        <div>
                            <strong>Account Status:</strong> Your account is active and verified.
                        </div>
                    </div>

                    <form id="accountForm">
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="johndoe123" readonly>
                            <small class="form-text">Username cannot be changed</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="john.doe@email.com">
                            <small class="form-text">Change your email address</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Language</label>
                            <select class="form-select">
                                <option selected>English (US)</option>
                                <option>Spanish</option>
                                <option>French</option>
                                <option>German</option>
                                <option>Chinese</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Timezone</label>
                            <select class="form-select">
                                <option selected>Eastern Time (ET)</option>
                                <option>Pacific Time (PT)</option>
                                <option>Central Time (CT)</option>
                                <option>Mountain Time (MT)</option>
                            </select>
                        </div>

                        <div class="action-buttons">
                            <button type="submit" class="btn-primary-custom">
                                <i class="fas fa-save"></i> Update Account
                            </button>
                            <button type="button" class="btn-secondary-custom">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="settings-content" id="security-content">
                <div class="settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h2 class="settings-card-title">Security Settings</h2>
                            <p class="settings-card-description">Keep your account secure with these options</p>
                        </div>
                    </div>

                    <div class="security-item">
                        <div class="security-info">
                            <h4>Change Password</h4>
                            <p>Last changed 2 months ago</p>
                        </div>
                        <button class="btn-security" onclick="showPasswordModal()">
                            Change Password
                        </button>
                    </div>

                    <div class="security-item">
                        <div class="security-info">
                            <h4>Two-Factor Authentication</h4>
                            <p>Add an extra layer of security to your account</p>
                        </div>
                        <button class="btn-security">
                            Enable 2FA
                        </button>
                    </div>

                    <div class="security-item">
                        <div class="security-info">
                            <h4>Active Sessions</h4>
                            <p>Manage devices where you're currently logged in</p>
                        </div>
                        <button class="btn-security">
                            View Sessions
                        </button>
                    </div>

                    <div class="security-item">
                        <div class="security-info">
                            <h4>Login History</h4>
                            <p>Review your recent login activity</p>
                        </div>
                        <button class="btn-security">
                            View History
                        </button>
                    </div>
                </div>

                <!-- Danger Zone -->
                <div class="danger-zone">
                    <div class="danger-zone-header">
                        <i class="fas fa-exclamation-triangle danger-icon"></i>
                        <h3>Danger Zone</h3>
                    </div>
                    <p>Once you delete your account, there is no going back. Please be certain.</p>
                    <button class="btn-danger" onclick="confirmDeleteAccount()">
                        <i class="fas fa-trash-alt"></i> Delete Account
                    </button>
                </div>
            </div>

            <!-- Notifications Settings -->
            <div class="settings-content" id="notifications-content">
                <div class="settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div>
                            <h2 class="settings-card-title">Notification Preferences</h2>
                            <p class="settings-card-description">Choose how you want to be notified</p>
                        </div>
                    </div>

                    <h4 style="margin-bottom: 1rem; color: #1e293b;">Email Notifications</h4>
                    <div class="toggle-group">
                        <div class="toggle-info">
                            <div class="toggle-title">Vaccination Reminders</div>
                            <div class="toggle-description">Get reminded about upcoming vaccinations</div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-group">
                        <div class="toggle-info">
                            <div class="toggle-title">Appointment Confirmations</div>
                            <div class="toggle-description">Receive email confirmations for appointments</div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-group">
                        <div class="toggle-info">
                            <div class="toggle-title">Family Updates</div>
                            <div class="toggle-description">Get notified about family member vaccinations</div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-group">
                        <div class="toggle-info">
                            <div class="toggle-title">Newsletter</div>
                            <div class="toggle-description">Receive health tips and vaccination news</div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <h4 style="margin: 2rem 0 1rem; color: #1e293b;">Push Notifications</h4>
                    <div class="toggle-group">
                        <div class="toggle-info">
                            <div class="toggle-title">Mobile Push Notifications</div>
                            <div class="toggle-description">Receive push notifications on your mobile device</div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-group">
                        <div class="toggle-info">
                            <div class="toggle-title">Desktop Notifications</div>
                            <div class="toggle-description">Show notifications on your desktop browser</div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="action-buttons">
                        <button class="btn-primary-custom">
                            <i class="fas fa-save"></i> Save Preferences
                        </button>
                    </div>
                </div>
            </div>

            <!-- Privacy Settings -->
            <div class="settings-content" id="privacy-content">
                <div class="settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div>
                            <h2 class="settings-card-title">Privacy Settings</h2>
                            <p class="settings-card-description">Control who can see your information</p>
                        </div>
                    </div>

                    <div class="toggle-group">
                        <div class="toggle-info">
                            <div class="toggle-title">Profile Visibility</div>
                            <div class="toggle-description">Make your profile visible to healthcare providers</div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-group">
                        <div class="toggle-info">
                            <div class="toggle-title">Share Vaccination History</div>
                            <div class="toggle-description">Allow sharing of vaccination records with providers</div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-group">
                        <div class="toggle-info">
                            <div class="toggle-title">Data Analytics</div>
                            <div class="toggle-description">Help us improve by sharing anonymous usage data</div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="toggle-group">
                        <div class="toggle-info">
                            <div class="toggle-title">Marketing Communications</div>
                            <div class="toggle-description">Receive promotional offers and updates</div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="alert-box info" style="margin-top: 2rem;">
                        <i class="fas fa-shield-alt alert-icon"></i>
                        <div>
                            <strong>Your Privacy Matters:</strong> We take your privacy seriously and will never sell your personal information.
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button class="btn-primary-custom">
                            <i class="fas fa-save"></i> Update Privacy Settings
                        </button>
                        <button class="btn-secondary-custom">
                            <i class="fas fa-download"></i> Download My Data
                        </button>
                    </div>
                </div>
            </div>

            <!-- Preferences Settings -->
            <div class="settings-content" id="preferences-content">
                <div class="settings-card">
                    <div class="settings-card-header">
                        <div class="settings-card-icon">
                            <i class="fas fa-sliders-h"></i>
                        </div>
                        <div>
                            <h2 class="settings-card-title">App Preferences</h2>
                            <p class="settings-card-description">Customize your VacciTrack experience</p>
                        </div>
                    </div>

                    <form id="preferencesForm">
                        <div class="form-group">
                            <label class="form-label">Theme</label>
                            <select class="form-select">
                                <option selected>Light Mode</option>
                                <option>Dark Mode</option>
                                <option>Auto (System)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Date Format</label>
                            <select class="form-select">
                                <option selected>MM/DD/YYYY</option>
                                <option>DD/MM/YYYY</option>
                                <option>YYYY-MM-DD</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Time Format</label>
                            <select class="form-select">
                                <option selected>12-hour (AM/PM)</option>
                                <option>24-hour</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Default Dashboard View</label>
                            <select class="form-select">
                                <option selected>Overview</option>
                                <option>My Vaccinations</option>
                                <option>Appointments</option>
                                <option>Family Members</option>
                            </select>
                        </div>

                        <h4 style="margin: 2rem 0 1rem; color: #1e293b;">Display Preferences</h4>

                        <div class="toggle-group">
                            <div class="toggle-info">
                                <div class="toggle-title">Show Vaccination Reminders on Dashboard</div>
                                <div class="toggle-description">Display upcoming vaccination reminders</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-group">
                            <div class="toggle-info">
                                <div class="toggle-title">Show Family Member Cards</div>
                                <div class="toggle-description">Display family member information on dashboard</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-group">
                            <div class="toggle-info">
                                <div class="toggle-title">Compact View</div>
                                <div class="toggle-description">Show more content in less space</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="action-buttons">
                            <button type="submit" class="btn-primary-custom">
                                <i class="fas fa-save"></i> Save Preferences
                            </button>
                            <button type="button" class="btn-secondary-custom">
                                <i class="fas fa-undo"></i> Reset to Default
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tab Switching
        document.querySelectorAll('.settings-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const targetTab = this.getAttribute('data-tab');
                
                // Remove active class from all tabs and contents
                document.querySelectorAll('.settings-tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.settings-content').forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked tab and corresponding content
                this.classList.add('active');
                document.getElementById(targetTab + '-content').classList.add('active');
                
                console.log('Switched to tab:', targetTab);
            });
        });

        // Profile Form Submit
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Profile information updated successfully!');
            console.log('Profile form submitted');
        });

        // Account Form Submit
        document.getElementById('accountForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Account settings updated successfully!');
            console.log('Account form submitted');
        });

        // Preferences Form Submit
        document.getElementById('preferencesForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Preferences saved successfully!');
            console.log('Preferences form submitted');
        });

        // Avatar Upload
        document.getElementById('avatarInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatarPreview').innerHTML = 
                        '<img src="' + e.target.result + '" alt="Avatar">';
                };
                reader.readAsDataURL(file);
                console.log('Avatar uploaded:', file.name);
            }
        });

        // Remove Avatar
        document.querySelector('.btn-remove').addEventListener('click', function() {
            if (confirm('Are you sure you want to remove your profile photo?')) {
                document.getElementById('avatarPreview').innerHTML = 'JD';
                document.getElementById('avatarInput').value = '';
                alert('Profile photo removed');
            }
        });

        // Password Modal
        function showPasswordModal() {
            const currentPassword = prompt('Enter your current password:');
            if (currentPassword) {
                const newPassword = prompt('Enter your new password:');
                if (newPassword) {
                    const confirmPassword = prompt('Confirm your new password:');
                    if (newPassword === confirmPassword) {
                        alert('Password changed successfully!');
                    } else {
                        alert('Passwords do not match!');
                    }
                }
            }
        }

        // Delete Account
        function confirmDeleteAccount() {
            const confirmation = prompt('Type "DELETE" to confirm account deletion:');
            if (confirmation === 'DELETE') {
                alert('Account deletion initiated. You will receive a confirmation email.');
                console.log('Account deletion confirmed');
            } else if (confirmation !== null) {
                alert('Account deletion cancelled. Text did not match.');
            }
        }

        // Toggle Switches
        document.querySelectorAll('.toggle-switch input').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const label = this.closest('.toggle-group').querySelector('.toggle-title').textContent;
                const status = this.checked ? 'enabled' : 'disabled';
                console.log(label + ' ' + status);
            });
        });

        // Save Notifications
        document.querySelectorAll('.btn-primary-custom').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (this.textContent.includes('Save Preferences') || 
                    this.textContent.includes('Update Privacy Settings') ||
                    this.textContent.includes('Update Account')) {
                    e.preventDefault();
                    alert('Settings saved successfully!');
                }
            });
        });

        // Security Buttons
        document.querySelectorAll('.btn-security').forEach(btn => {
            btn.addEventListener('click', function() {
                const action = this.textContent.trim();
                alert('Opening: ' + action);
                console.log('Security action:', action);
            });
        });

        // Cancel Buttons
        document.querySelectorAll('.btn-secondary-custom').forEach(btn => {
            btn.addEventListener('click', function() {
                if (this.textContent.includes('Cancel')) {
                    if (confirm('Are you sure you want to cancel? Any unsaved changes will be lost.')) {
                        console.log('Changes cancelled');
                        location.reload();
                    }
                } else if (this.textContent.includes('Download My Data')) {
                    alert('Your data download has been initiated. You will receive an email shortly.');
                } else if (this.textContent.includes('Reset to Default')) {
                    if (confirm('Reset all preferences to default values?')) {
                        alert('Preferences reset to default!');
                        location.reload();
                    }
                }
            });
        });

        console.log('Settings page loaded successfully');
    </script>
</body>
</html>
