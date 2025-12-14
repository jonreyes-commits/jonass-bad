<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VacciTrack - Logout</title>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Animated Background */
        .background-animation {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 20s infinite ease-in-out;
        }

        .circle:nth-child(1) {
            width: 300px;
            height: 300px;
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }

        .circle:nth-child(2) {
            width: 200px;
            height: 200px;
            top: 50%;
            right: -100px;
            animation-delay: 4s;
        }

        .circle:nth-child(3) {
            width: 400px;
            height: 400px;
            bottom: -200px;
            left: 20%;
            animation-delay: 2s;
        }

        .circle:nth-child(4) {
            width: 150px;
            height: 150px;
            top: 20%;
            right: 20%;
            animation-delay: 6s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.3;
            }
            50% {
                transform: translateY(-50px) rotate(180deg);
                opacity: 0.6;
            }
        }

        /* Logout Container */
        .logout-container {
            position: relative;
            z-index: 1;
            max-width: 500px;
            width: 90%;
        }

        .logout-card {
            background: white;
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logout-icon-container {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto 2rem;
        }

        .logout-icon-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.3;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.5;
            }
        }

        .logout-icon {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 50%;
            color: white;
            font-size: 3rem;
        }

        .logout-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 1rem;
        }

        .logout-message {
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .logout-progress {
            margin: 2rem 0;
        }

        .progress {
            height: 8px;
            border-radius: 10px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
            border-radius: 10px;
            animation: progressFill 3s ease-out forwards;
        }

        @keyframes progressFill {
            from {
                width: 0%;
            }
            to {
                width: 100%;
            }
        }

        .logout-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin: 2rem 0;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 15px;
        }

        .info-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #64748b;
            font-size: 0.95rem;
        }

        .info-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-label i {
            color: var(--primary-blue);
        }

        .info-value {
            font-weight: 600;
            color: var(--dark-blue);
        }

        .logout-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-logout {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-logout.primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
        }

        .btn-logout.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        }

        .btn-logout.secondary {
            background: #e2e8f0;
            color: var(--dark-blue);
        }

        .btn-logout.secondary:hover {
            background: #cbd5e1;
            transform: translateY(-2px);
        }

        .success-checkmark {
            display: none;
            width: 100px;
            height: 100px;
            margin: 0 auto 2rem;
        }

        .success-checkmark.show {
            display: block;
            animation: scaleIn 0.5s ease-out;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }

        .checkmark-circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 3;
            stroke: var(--success-green);
            fill: none;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .checkmark-check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            stroke: var(--success-green);
            stroke-width: 3;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.5s forwards;
        }

        @keyframes stroke {
            100% {
                stroke-dashoffset: 0;
            }
        }

        .logout-footer {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
            font-size: 0.85rem;
            color: #94a3b8;
        }

        .logout-footer a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
        }

        .logout-footer a:hover {
            text-decoration: underline;
        }

        /* Security Tips */
        .security-tips {
            text-align: left;
            background: #fff7ed;
            border-left: 4px solid var(--warning-orange);
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }

        .security-tips-title {
            font-weight: 700;
            color: var(--warning-orange);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .security-tips-list {
            font-size: 0.85rem;
            color: #78716c;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .security-tips-list li {
            padding: 0.25rem 0;
            padding-left: 1.5rem;
            position: relative;
        }

        .security-tips-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--warning-orange);
            font-weight: 700;
        }

        @media (max-width: 576px) {
            .logout-card {
                padding: 2rem;
            }

            .logout-title {
                font-size: 1.5rem;
            }

            .logout-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="background-animation">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <div class="logout-container">
        <div class="logout-card">
            <div class="logout-icon-container">
                <div class="logout-icon-bg"></div>
                <div class="logout-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
            </div>

            <h1 class="logout-title">Logout Confirmation</h1>
            <p class="logout-message">
                Are you sure you want to log out from VacciTrack Admin Panel? 
                Your session will be securely terminated.
            </p>

            <div class="logout-info">
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-user"></i>
                        <span>Current User</span>
                    </span>
                    <span class="info-value">{{ Auth::user()->name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-clock"></i>
                        <span>Session Duration</span>
                    </span>
                    <span class="info-value">2h 45m</span>
                </div>
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-calendar"></i>
                        <span>Last Login</span>
                    </span>
                    <span class="info-value">Today, 10:30 AM</span>
                </div>
            </div>

            <div class="security-tips">
                <div class="security-tips-title">
                    <i class="fas fa-shield-alt"></i>
                    Security Reminder
                </div>
                <ul class="security-tips-list">
                    <li>Always logout when using shared computers</li>
                    <li>Clear browser cache on public devices</li>
                    <li>Never save passwords on public machines</li>
                </ul>
            </div>

            <div class="logout-actions">
                <button class="btn-logout secondary" onclick="cancelLogout()">
                    <i class="fas fa-times"></i>
                    Cancel
                </button>
                <button class="btn-logout primary" onclick="confirmLogout()">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </div>

            <div class="logout-footer">
                Need help? <a href="{{ url('admindashboard/help-support') }}">Contact Support</a>
            </div>
        </div>
    </div>

    <!-- Logout Progress Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none;">
                <div class="modal-body text-center" style="padding: 3rem;">
                    <div id="loggingOutState">
                        <div class="spinner-border text-primary" role="status" style="width: 4rem; height: 4rem; margin-bottom: 1.5rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <h4 style="color: var(--dark-blue); font-weight: 700; margin-bottom: 1rem;">Logging Out...</h4>
                        <p style="color: #64748b;">Please wait while we securely end your session</p>
                        <div class="logout-progress">
                            <div class="progress">
                                <div class="progress-bar"></div>
                            </div>
                        </div>
                    </div>

                    <div id="loggedOutState" style="display: none;">
                        <svg class="success-checkmark show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                            <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
                            <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                        </svg>
                        <h4 style="color: var(--success-green); font-weight: 700; margin-bottom: 1rem;">Logged Out Successfully!</h4>
                        <p style="color: #64748b; margin-bottom: 1.5rem;">Your session has been securely terminated</p>
                        <button class="btn-logout primary" onclick="redirectToLogin()">
                            <i class="fas fa-arrow-right"></i>
                            Go to Login
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function cancelLogout() {
            // Redirect back to dashboard
            window.location.href = "{{ url('admindashboard/') }}";
        }

        function confirmLogout() {
            // Show logout modal
            const logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));
            logoutModal.show();

            // Perform actual logout
            setTimeout(() => {
                document.getElementById('loggingOutState').style.display = 'none';
                document.getElementById('loggedOutState').style.display = 'block';
                
                // Logout after 2 seconds
                setTimeout(() => {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route("logout") }}';
                    
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';
                    
                    form.appendChild(csrfToken);
                    document.body.appendChild(form);
                    form.submit();
                }, 2000);
            }, 1500);
        }

        function redirectToLogin() {
            // Perform logout
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("logout") }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            form.appendChild(csrfToken);
            document.body.appendChild(form);
            form.submit();
        }

        // Auto-redirect after 5 seconds if user is inactive
        let inactivityTimeout;

        function resetInactivityTimer() {
            clearTimeout(inactivityTimeout);
            inactivityTimeout = setTimeout(() => {
                // Optional: Auto-logout after prolonged inactivity
            }, 300000); // 5 minutes
        }

        // Listen for user activity
        document.addEventListener('mousemove', resetInactivityTimer);
        document.addEventListener('keypress', resetInactivityTimer);
        document.addEventListener('click', resetInactivityTimer);
        
        // Initialize timer
        resetInactivityTimer();

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Press Enter to confirm logout
            if (e.key === 'Enter') {
                confirmLogout();
            }
            // Press Escape to cancel
            if (e.key === 'Escape') {
                cancelLogout();
            }
        });
    </script>
</body>
</html>
