<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Bell Mount Chocolates</title>
    <link rel="canonical" href="http://bellmountchocolates.in/signin.php" />
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <style>
        /* Full Screen Split Layout */
        body {
            overflow-x: hidden;
            background-color: #1a0f0d;
        }

        .split-layout {
            min-height: 100vh;
            display: flex;
        }

        .image-side {
            position: relative;
            background-color: #000;
            display: none; /* Hidden on mobile */
        }
        
        .image-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            filter: none;

        }

        .content-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: linear-gradient(135deg, #231614 0%, #100806 100%);
            position: relative;
        }

        /* Desktop: Show image */
        @media (min-width: 992px) {
            .image-side {
                display: block;
                flex: 0 0 50%;
                max-width: 50%;
            }
            .content-side {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }

        /* Large Screen adjustment */
        @media (min-width: 1400px) {
            .image-side {
                flex: 0 0 55%;
                max-width: 55%;
            }
            .content-side {
                flex: 0 0 45%;
                max-width: 45%;
            }
        }

        /* Form Styling override */
        .auth-wrapper {
            width: 100%;
            max-width: 450px;
            z-index: 2;
        }

        .input-premium {
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }
        
        .input-premium:focus {
            border-bottom-color: var(--color-gold);
        }

        .btn-close-custom {
            position: absolute;
            top: 30px;
            right: 30px;
            z-index: 10;
            color: rgba(255,255,255,0.5);
            font-size: 1.5rem;
            transition: all 0.3s;
        }
        .btn-close-custom:hover {
            color: var(--color-gold);
            transform: rotate(90deg);
        }
    </style>

    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="shortcut icon" type="image/png" href="assets/favicon.png">
    <meta property="og:image" content="assets/favicon.png">
</head>
<body class="bg-dark text-white">
    
    <?php include 'components/header.php'; ?>

    <div class="split-layout" style="padding-top: 100px;">
        <!-- Close Button Removed -->

        <!-- Left Side: Image -->
        <div class="image-side">
            <img src="assets/signin.png" alt="Bell Mount Experience">

            <div class="position-absolute bottom-0 start-0 p-5 text-white" style="background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);">
                <h3 class="font-heading text-gold mb-2">Artistry in Every Bite</h3>
                <p class="text-white-50 mb-0" style="max-width: 400px;">Experience the finest selection of handcrafted chocolates tailored to your taste.</p>
            </div>
        </div>

        <!-- Right Side: Content -->
        <div class="content-side">
            <!-- Background Elements -->
            <div class="hero__bg-elements opacity-25">
                <div class="particle p2" style="right: 10%; top: 20%;"></div>
                <div class="particle p3" style="left: 10%; bottom: 10%;"></div>
            </div>

            <div class="auth-wrapper">
                <div class="auth-glass-card">
                    <div class="text-center mb-5">
                        <a href="index.php">
                            <img src="assets/logo.png" alt="Bell Mount" style="width: 70px; height: auto; margin-bottom: 1.5rem;">
                        </a>
                        <h1 class="h2 font-heading text-gold mb-2">Welcome Back</h1>
                        <p class="text-white-50">Please enter your details to sign in</p>
                    </div>

                    <div id="loginMessage" class="mb-3"></div>
                    <form id="signinForm">
                        <div class="form-floating mb-4">
                            <input type="email" class="form-control floating-input" id="email" name="email" placeholder="name@example.com" required>
                            <label for="email">Email address</label>
                        </div>
                        <div class="form-floating mb-2 password-wrapper">
                            <input type="password" class="form-control floating-input" id="password" name="password" placeholder="Password" required>
                            <label for="password">Password</label>
                            <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-5 mt-3">
                            <div class="form-check">
                                <input class="form-check-input bg-transparent border-secondary" type="checkbox" value="" id="remember">
                                <label class="form-check-label small text-white-50" for="remember">
                                    Remember for 30 days
                                </label>
                            </div>
                            <a href="#" class="small text-gold text-decoration-none" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot Password?</a>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" id="loginBtn" class="btn btn-custom btn--glow py-3 rounded-pill fw-bold">SIGN IN</button>
                            
                            <a href="google_login.php" class="btn btn-outline-light py-2 rounded-pill d-flex align-items-center justify-content-center gap-2 bg-transparent border-opacity-10 hover-bg-gold-10 transition-all text-decoration-none text-white">
                                <i class="bi bi-google"></i> Sign in with Google
                            </a>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-white-50 small">Don't have an account? <a href="signup.php" class="text-gold fw-bold text-decoration-none">Create account</a></p>
                        </div>
                    </form>

    <script src="assets/js/auth-validation.js"></script>
    <script>
        // Init Validation
        document.addEventListener('DOMContentLoaded', function() {
            AuthValidation.initSignin();
        });

        document.getElementById('signinForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('loginBtn');
            const originalBtnText = submitBtn.innerText;
            const msgDiv = document.getElementById('loginMessage');
            const formData = new FormData(this);
            
            // Capture redirect param
            const urlParams = new URLSearchParams(window.location.search);
            const redirectParams = urlParams.get('redirect');
            if(redirectParams) {
                formData.append('redirect', redirectParams);
            }

            fetch('login_process.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text()) // Get text first to debug
            .then(text => {
                try {
                    return JSON.parse(text); // Try parsing
                } catch (e) {
                    console.error('Server Response:', text); // Log raw PHP error
                    throw new Error('Server returned invalid JSON: ' + text.substring(0, 100) + '...');
                }
            })
            .then(data => {
                submitBtn.innerHTML = originalBtnText;
                submitBtn.disabled = false;
                
                if(data.status === 'success') {
                    msgDiv.innerHTML = `<div class="alert alert-success py-1 small">${data.message}</div>`;
                    // Redirect to the URL provided by backend (admin or user)
                    setTimeout(() => window.location.href = data.redirect || 'index.php', 1000);
                } else {
                    msgDiv.innerHTML = `<div class="alert alert-danger py-1 small">${data.message}</div>`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                submitBtn.innerHTML = originalBtnText;
                submitBtn.disabled = false;
                msgDiv.innerHTML = `<div class="alert alert-danger py-1 small">Error: ${error.message}</div>`;
            });
        });

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    </script>
                </div>
            </div>

        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-white" style="background: rgba(20, 10, 8, 0.95); backdrop-filter: blur(15px); border: 1px solid rgba(212, 175, 55, 0.3);">
                <div class="modal-header border-bottom border-warning border-opacity-25">
                    <h5 class="modal-title font-heading text-gold">Reset Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="forgotAlert"></div>

                    <!-- Step 1: Email -->
                    <div id="step1">
                        <p class="text-white-50 mb-3">Enter your registered email address to receive a verification code.</p>
                        <div class="mb-3">
                            <label class="form-label text-white-50">Email Address</label>
                            <input type="email" id="forgotEmail" class="form-control bg-transparent text-white border-secondary" placeholder="name@example.com">
                        </div>
                        <button class="btn btn-custom w-100" id="sendForgotOtpBtn" onclick="sendForgotOtp()">Send Verification Code</button>
                    </div>

                    <!-- Step 2: OTP & New Password -->
                    <div id="step2" style="display: none;">
                        <p class="text-white-50 mb-3">Code sent! Please enter the OTP and your new password.</p>
                        <form id="resetPassForm" onsubmit="resetPassword(event)">
                            <div class="mb-3">
                                <label class="form-label text-white-50">OTP Code</label>
                                <input type="text" id="forgotOtp" class="form-control bg-transparent text-white border-secondary" placeholder="6-digit code" required maxlength="6">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-white-50">New Password</label>
                                <input type="password" id="newPass" class="form-control bg-transparent text-white border-secondary" placeholder="Min 6 characters" required minlength="6">
                            </div>
                             <div class="mb-3">
                                <label class="form-label text-white-50">Confirm Password</label>
                                <input type="password" id="confirmPass" class="form-control bg-transparent text-white border-secondary" placeholder="Re-enter password" required>
                            </div>
                            <button type="submit" class="btn btn-custom w-100" id="resetBtn">Reset Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function sendForgotOtp() {
            const email = document.getElementById('forgotEmail').value;
            const btn = document.getElementById('sendForgotOtpBtn');
            const alertDiv = document.getElementById('forgotAlert');

            if(!email) {
                alertDiv.innerHTML = '<div class="alert alert-danger py-2">Please enter your email.</div>';
                return;
            }

            btn.disabled = true;
            btn.innerHTML = 'Sending...';
            alertDiv.innerHTML = '';

            const formData = new FormData();
            formData.append('email', email);
            formData.append('type', 'forgot');

            fetch('send_otp.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    alertDiv.innerHTML = '<div class="alert alert-success py-2">OTP Sent! check your email.</div>';
                    document.getElementById('step1').style.display = 'none';
                    document.getElementById('step2').style.display = 'block';
                } else {
                    alertDiv.innerHTML = `<div class="alert alert-danger py-2">${data.message}</div>`;
                    btn.disabled = false;
                    btn.innerHTML = 'Send Verification Code';
                }
            })
            .catch(err => {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = 'Send Verification Code';
                 alertDiv.innerHTML = `<div class="alert alert-danger py-2">Error sending OTP.</div>`;
            });
        }

        function resetPassword(e) {
            e.preventDefault();
            const email = document.getElementById('forgotEmail').value;
            const otp = document.getElementById('forgotOtp').value;
            const pass = document.getElementById('newPass').value;
            const confirm = document.getElementById('confirmPass').value;
            const alertDiv = document.getElementById('forgotAlert');
            const btn = document.getElementById('resetBtn');

            if (pass !== confirm) {
                alertDiv.innerHTML = '<div class="alert alert-danger py-2">Passwords do not match.</div>';
                return;
            }
             if (pass.length < 6) {
                alertDiv.innerHTML = '<div class="alert alert-danger py-2">Password must be at least 6 characters.</div>';
                return;
            }

            btn.disabled = true;
            btn.innerHTML = 'Resetting...';

            const formData = new FormData();
            formData.append('email', email);
            formData.append('otp', otp);
            formData.append('new_password', pass);

            fetch('reset_password_action.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    alertDiv.innerHTML = `<div class="alert alert-success py-2">${data.message}</div>`;
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    alertDiv.innerHTML = `<div class="alert alert-danger py-2">${data.message}</div>`;
                    btn.disabled = false;
                    btn.innerHTML = 'Reset Password';
                }
            })
            .catch(err => {
                 btn.disabled = false;
                 btn.innerHTML = 'Reset Password';
                 alertDiv.innerHTML = `<div class="alert alert-danger py-2">Error resetting password.</div>`;
            });
        }
    </script>
</body>
</html>
