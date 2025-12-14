<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - VacciTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --secondary-blue: #3b82f6;
            --light-blue: #dbeafe;
            --dark-blue: #1e40af;
            --accent-blue: #60a5fa;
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
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Elements */
        .bg-decoration {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }

        .bg-decoration:nth-child(1) {
            width: 300px;
            height: 300px;
            background: white;
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }

        .bg-decoration:nth-child(2) {
            width: 200px;
            height: 200px;
            background: white;
            bottom: -50px;
            right: -50px;
            animation-delay: 5s;
        }

        .bg-decoration:nth-child(3) {
            width: 150px;
            height: 150px;
            background: white;
            top: 50%;
            right: 10%;
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) translateX(0) scale(1);
            }
            33% {
                transform: translateY(-30px) translateX(20px) scale(1.1);
            }
            66% {
                transform: translateY(20px) translateX(-20px) scale(0.9);
            }
        }

        /* Main Container */
        .logout-container {
            position: relative;
            z-index: 10;
            max-width: 500px;
            width: 100%;
        }

        .logout-card {
            background: white;
            border-radius: 25px;
            padding: 3rem 2.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Icon Animation */
        .logout-icon-wrapper {
            width: 120px;
            height: 120px;
            margin: 0 auto 2rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.7);
            }
            50% {
                box-shadow: 0 0 0 20px rgba(37, 99, 235, 0);
            }
        }

        .logout-icon {
            font-size: 4rem;
            color: white;
            animation: iconBounce 2s infinite;
        }

        @keyframes iconBounce {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        .checkmark-icon {
            color: #22c55e;
        }

        /* Typography */
        .logout-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1rem;
        }

        .logout-message {
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        /* Countdown */
        .countdown-wrapper {
            background: var(--light-blue);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .countdown-text {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .countdown-timer {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            font-family: 'Courier New', monospace;
        }

        /* Buttons */
        .button-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        }

        .btn-secondary-custom {
            background: white;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-secondary-custom:hover {
            background: var(--light-blue);
            transform: translateY(-2px);
        }

        /* Feature List */
        .feature-list {
            text-align: left;
            margin: 2rem 0;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 15px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            color: #64748b;
        }

        .feature-item:last-child {
            margin-bottom: 0;
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .feature-text {
            flex: 1;
            font-size: 0.95rem;
        }

        /* Brand Footer */
        .brand-footer {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 2px solid #e2e8f0;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            color: var(--primary-blue);
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .brand-logo i {
            font-size: 1.8rem;
        }

        .brand-tagline {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        /* Loading State */
        .loading-spinner {
            display: none;
            width: 40px;
            height: 40px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading .loading-spinner {
            display: block;
        }

        .loading .btn-text {
            display: none;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .logout-card {
                padding: 2rem 1.5rem;
            }

            .logout-title {
                font-size: 1.6rem;
            }

            .logout-message {
                font-size: 1rem;
            }

            .countdown-timer {
                font-size: 2rem;
            }

            .logout-icon-wrapper {
                width: 100px;
                height: 100px;
            }

            .logout-icon {
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Background Decorations -->
    <div class="bg-decoration"></div>
    <div class="bg-decoration"></div>
    <div class="bg-decoration"></div>

    <!-- Main Logout Container -->
    <div class="logout-container">
        <div class="logout-card">
            <!-- Icon -->
            <div class="logout-icon-wrapper">
                <i class="fas fa-check-circle logout-icon checkmark-icon"></i>
            </div>

            <!-- Title and Message -->
            <h1 class="logout-title">Successfully Logged Out</h1>
            <p class="logout-message">
                Thank you for using VacciTrack. Your session has been securely ended and all data has been saved.
            </p>

            <!-- Countdown -->
            <div class="countdown-wrapper">
                <div class="countdown-text">Redirecting to login page in</div>
                <div class="countdown-timer" id="countdown">5</div>
            </div>

            <!-- Feature Highlights -->
            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-text">
                        <strong>Secure:</strong> Your data is encrypted and protected
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-save"></i>
                    </div>
                    <div class="feature-text">
                        <strong>Saved:</strong> All your records are safely stored
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="feature-text">
                        <strong>Available:</strong> Access your account anytime, anywhere
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="button-group">
                <button class="btn-primary-custom" id="loginBtn">
                    <span class="btn-text">
                        <i class="fas fa-sign-in-alt"></i>
                        Back to Login
                    </span>
                    <div class="loading-spinner"></div>
                </button>
                <button class="btn-secondary-custom" id="homeBtn">
                    <i class="fas fa-home"></i>
                    Go to Homepage
                </button>
            </div>

            <!-- Brand Footer -->
            <div class="brand-footer">
                <div class="brand-logo">
                    <i class="fas fa-syringe"></i>
                    <span>VacciTrack</span>
                </div>
                <p class="brand-tagline">Your Health, Our Priority</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Countdown Timer
        let countdown = 5;
        const countdownElement = document.getElementById('countdown');
        const loginBtn = document.getElementById('loginBtn');
        const homeBtn = document.getElementById('homeBtn');

        // Update countdown every second
        const countdownInterval = setInterval(() => {
            countdown--;
            countdownElement.textContent = countdown;

            if (countdown <= 0) {
                clearInterval(countdownInterval);
                redirectToLogin();
            }
        }, 1000);

        // Redirect to login page
        function redirectToLogin() {
            loginBtn.classList.add('loading');
            
            // Perform logout via POST request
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

        // Login button click handler
        loginBtn.addEventListener('click', function() {
            clearInterval(countdownInterval);
            redirectToLogin();
        });

        // Home button click handler
        homeBtn.addEventListener('click', function() {
            clearInterval(countdownInterval);
            this.classList.add('loading');
            
            // Perform logout first, then redirect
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
        });

        // Cancel auto-redirect on user interaction
        document.querySelector('.logout-card').addEventListener('mouseenter', function() {
            // Optional: pause countdown on hover
            // clearInterval(countdownInterval);
        });

        // Prevent back button after logout
        window.history.pushState(null, null, window.location.href);
        window.onpopstate = function() {
            window.history.pushState(null, null, window.location.href);
        };

        // Clear any stored session data
        sessionStorage.clear();
        
        // Optional: Clear specific localStorage items
        // localStorage.removeItem('userToken');
        
        console.log('User successfully logged out at:', new Date().toLocaleString());
    </script>
</body>
</html>
