<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('cms.company_name') }} - Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-dark: #0a2540;
            --primary-blue: #1e5a8e;
            --accent-teal: #00bcd4;
            --accent-light: #4dd0e1;
            --light-bg: #f0f8ff;
            --text-dark: #1a1a2e;
            --border-color: #e0e0e0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 50%, #004d73 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated wave background */
        .wave-container {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 200px;
            opacity: 0.1;
            z-index: 0;
            pointer-events: none;
        }

        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"><path d="M0,50 Q300,0 600,50 T1200,50 L1200,120 L0,120 Z" fill="white"/></svg>');
            background-size: 50% 100%;
            animation: wave 15s linear infinite;
        }

        .wave:nth-child(2) {
            bottom: 10px;
            animation: wave 10s linear infinite reverse;
            opacity: 0.5;
        }

        @keyframes wave {
            0% { transform: translateX(0); }
            100% { transform: translateX(50%); }
        }

        /* Floating particles */
        .particle {
            position: fixed;
            background: var(--accent-teal);
            border-radius: 50%;
            opacity: 0.1;
            pointer-events: none;
        }

        .particle-1 { width: 100px; height: 100px; top: 10%; left: 10%; animation: float 6s ease-in-out infinite; }
        .particle-2 { width: 60px; height: 60px; top: 60%; right: 10%; animation: float 8s ease-in-out infinite 1s; }
        .particle-3 { width: 80px; height: 80px; bottom: 20%; left: 5%; animation: float 7s ease-in-out infinite 2s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            25% { transform: translateY(-20px) translateX(10px); }
            50% { transform: translateY(20px) translateX(-10px); }
            75% { transform: translateY(-10px) translateX(-5px); }
        }

        /* Main container */
        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        /* Card styling */
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(10, 37, 64, 0.3);
            padding: 50px 40px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header section */
        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-icon {
            display: inline-block;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-teal) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(0, 188, 212, 0.3); }
            50% { box-shadow: 0 0 0 10px rgba(0, 188, 212, 0); }
        }

        .logo-icon i {
            font-size: 32px;
            color: white;
        }

        .company-name {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-dark);
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .company-tagline {
            font-size: 13px;
            color: #999;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Form styling */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .form-control {
            border: 2px solid var(--border-color);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        .form-control:focus {
            background: white;
            border-color: var(--accent-teal);
            box-shadow: 0 0 0 3px rgba(0, 188, 212, 0.1);
        }

        .form-control::placeholder {
            color: #bbb;
        }

        /* Input icon styling */
        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-teal);
            font-size: 14px;
            pointer-events: none;
        }

        .input-group-has-icon .form-control {
            padding-right: 40px;
        }

        /* Error message */
        .error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .form-control.is-invalid {
            border-color: #e74c3c;
        }

        /* Remember me checkbox */
        .form-check {
            margin-bottom: 25px;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            border: 2px solid var(--border-color);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-check-input:checked {
            background-color: var(--accent-teal);
            border-color: var(--accent-teal);
        }

        .form-check-label {
            font-size: 14px;
            color: #666;
            cursor: pointer;
            margin-left: 8px;
        }

        /* Login button */
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-teal) 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 188, 212, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Forgot password link */
        .forgot-password-container {
            text-align: center;
        }

        .forgot-password {
            font-size: 13px;
            color: var(--primary-blue);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .forgot-password:hover {
            color: var(--accent-teal);
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .login-card {
                padding: 35px 25px;
            }

            .company-name {
                font-size: 24px;
            }

            .form-control {
                padding: 10px 14px;
                font-size: 14px;
            }
        }

        /* Loading state */
        .btn-login.loading {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .btn-login.loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin: -8px 0 0 -8px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Animated background elements -->
    <div class="particle particle-1"></div>
    <div class="particle particle-2"></div>
    <div class="particle particle-3"></div>

    <div class="wave-container">
        <div class="wave"></div>
        <div class="wave"></div>
    </div>

    <!-- Login container -->
    <div class="login-wrapper">
        <div class="login-card">
            <!-- Header -->
            <div class="login-header">

                <h1 class="">
                    <img src="{{ asset('logo.png') }}" alt="" width="100px">
                </h1>
                <p class="company-tagline">{{ config('cms.company_name') }}</p>
            </div>
            <!-- Login form -->
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <!-- Email field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group input-group-has-icon">
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="you@example.com"
                            required
                        >
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="error-message" id="emailError"></div>
                </div>

                <!-- Password field -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group input-group-has-icon">
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="error-message" id="passwordError"></div>
                </div>

                <!-- Remember me -->
                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="remember"
                        name="remember"
                    >
                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>

                <!-- Login button -->
                <button type="submit" class="btn-login">
                    <span id="btnText">Sign In</span>
                </button>

                <!-- Forgot password -->
                <div class="forgot-password-container">
                    <a href="#" class="forgot-password">Forgot your password?</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation and handling
        const form = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const rememberCheckbox = document.getElementById('remember');
        const btnLogin = document.querySelector('.btn-login');
        const btnText = document.getElementById('btnText');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');

        // Validate email
        function validateEmail(email) {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return regex.test(email);
        }

        // Show error
        function showError(input, errorElement, message) {
            input.classList.add('is-invalid');
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }

        // Clear error
        function clearError(input, errorElement) {
            input.classList.remove('is-invalid');
            errorElement.style.display = 'none';
        }

        // Real-time validation
        emailInput.addEventListener('blur', () => {
            if (emailInput.value && !validateEmail(emailInput.value)) {
                showError(emailInput, emailError, 'Please enter a valid email address');
            } else {
                clearError(emailInput, emailError);
            }
        });

        passwordInput.addEventListener('blur', () => {
            if (passwordInput.value.length < 6) {
                showError(passwordInput, passwordError, 'Password must be at least 6 characters');
            } else {
                clearError(passwordInput, passwordError);
            }
        });

        // Clear errors on input
        emailInput.addEventListener('input', () => {
            clearError(emailInput, emailError);
        });

        passwordInput.addEventListener('input', () => {
            clearError(passwordInput, passwordError);
        });

        // Form submission
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            let isValid = true;

            // Validate email
            if (!emailInput.value) {
                showError(emailInput, emailError, 'Email is required');
                isValid = false;
            } else if (!validateEmail(emailInput.value)) {
                showError(emailInput, emailError, 'Please enter a valid email address');
                isValid = false;
            } else {
                clearError(emailInput, emailError);
            }

            // Validate password
            if (!passwordInput.value) {
                showError(passwordInput, passwordError, 'Password is required');
                isValid = false;
            } else if (passwordInput.value.length < 6) {
                showError(passwordInput, passwordError, 'Password must be at least 6 characters');
                isValid = false;
            } else {
                clearError(passwordInput, passwordError);
            }

            if (isValid) {
                // Simulate login
                btnLogin.classList.add('loading');
                btnText.textContent = 'Signing In...';

                // Store remember me preference
                if (rememberCheckbox.checked) {
                    localStorage.setItem('rememberEmail', emailInput.value);
                } else {
                    localStorage.removeItem('rememberEmail');
                }

                // Simulate API call
                setTimeout(() => {
                    alert(`Login successful!\nEmail: ${emailInput.value}\nRemember Me: ${rememberCheckbox.checked}`);
                    btnLogin.classList.remove('loading');
                    btnText.textContent = 'Sign In';
                    form.reset();
                }, 2000);
            }
        });

        // Load remembered email
        window.addEventListener('load', () => {
            const rememberedEmail = localStorage.getItem('rememberEmail');
            if (rememberedEmail) {
                emailInput.value = rememberedEmail;
                rememberCheckbox.checked = true;
            }
        });

        // Password visibility toggle (optional enhancement)
        const passwordField = document.querySelector('.fa-lock').parentElement;
        passwordField.style.cursor = 'pointer';
        passwordField.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        });
    </script>
</body>
</html>
