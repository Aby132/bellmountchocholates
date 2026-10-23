<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us | Bell Mount Chocolates</title>
    <link rel="canonical" href="http://bellmountchocolates.in/signup.php" />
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
            <img src="assets/signup.png" alt="Join the Bell Mount Club">

            <div class="position-absolute bottom-0 start-0 p-5 text-white" style="background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);">
                <h3 class="font-heading text-gold mb-2">Join the Club</h3>
                <p class="text-white-50 mb-0" style="max-width: 400px;">Unlock exclusive flavors, members-only events, and early access to new collections.</p>
            </div>
        </div>

        <!-- Right Side: Content -->
        <div class="content-side">
            <!-- Background Elements -->
            <div class="hero__bg-elements opacity-25">
                <div class="particle p2" style="right: 15%; top: 15%;"></div>
                <div class="particle p3" style="left: 5%; bottom: 5%;"></div>
            </div>

            <div class="auth-wrapper">
                <div class="auth-glass-card">
                    <div class="text-center mb-4">
                        <a href="index.php">
                            <img src="assets/logo.png" alt="Bell Mount" style="width: 70px; height: auto; margin-bottom: 1.5rem;">
                        </a>
                        <h1 class="h2 font-heading text-gold mb-2">Create Account</h1>
                        <p class="text-white-50">Be part of our exclusive chocolate community</p>
                    </div>

                    <div id="responseMessage" class="mb-3"></div>
                    <form id="signupForm">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control floating-input" id="fullname" name="fullname" placeholder="Full Name" required>
                            <label for="fullname">Full Name</label>
                        </div>

                        <div class="input-group mb-3">
                            <div class="form-floating flex-grow-1">
                                <input type="email" class="form-control floating-input" id="email" name="email" placeholder="name@example.com" required>
                                <label for="email">Email address</label>
                            </div>
                            <button type="button" id="sendOtpBtn" class="btn btn-custom border border-start-0" style="border-color: rgba(212, 175, 55, 0.5) !important;">Send OTP</button>
                        </div>

                        <!-- OTP Field (Hidden initially or shown always for simplicity) -->
                        <div class="form-floating mb-3" id="otpGroup">
                            <input type="text" class="form-control floating-input" id="otp" name="otp" placeholder="Enter OTP" required>
                            <label for="otp">Enter Verification Code</label>
                            <div class="form-text text-white-50 small">Code sent to your email</div>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="password" class="form-control floating-input" id="password" name="password" placeholder="Password" required>
                            <label for="password">Password</label>
                        </div>
                        
                         <div class="form-floating mb-4">
                            <input type="password" class="form-control floating-input" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                            <label for="confirm_password">Confirm Password</label>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input bg-transparent border-secondary" type="checkbox" value="" id="terms" required>
                            <label class="form-check-label small text-white-50" for="terms">
                                I agree to the <a href="#" class="text-gold text-decoration-none">Privacy Policy</a> and <a href="#" class="text-gold text-decoration-none">Terms of Service</a>.
                            </label>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" id="submitBtn" class="btn btn-custom btn--glow py-3 rounded-pill fw-bold">CREATE ACCOUNT</button>
                            
                            <a href="google_login.php" class="btn btn-outline-light py-2 rounded-pill d-flex align-items-center justify-content-center gap-2 bg-transparent border-opacity-10 hover-bg-gold-10 transition-all text-decoration-none text-white">
                                <i class="bi bi-google"></i> Sign up with Google
                            </a>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-white-50 small">Already a member? <a href="signin.php" class="text-gold fw-bold text-decoration-none">Sign In</a></p>
                        </div>
                    </form>

    <script src="assets/js/auth-validation.js"></script>
    <script>
        // Init Validation
        document.addEventListener('DOMContentLoaded', function() {
            AuthValidation.initSignup();
        });

        // Send OTP
        document.getElementById('sendOtpBtn').addEventListener('click', function() {
            const email = document.getElementById('email').value;
            const btn = this;
            const msgDiv = document.getElementById('responseMessage');

            if(!email) {
                msgDiv.innerHTML = '<div class="alert alert-warning py-1 small">Please enter email first</div>';
                return;
            }

            btn.disabled = true;
            btn.innerText = "Sending...";
            msgDiv.innerHTML = '';

            const formData = new FormData();
            formData.append('email', email);

            fetch('send_otp.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                btn.disabled = false;
                btn.innerText = "Send OTP"; // potentially start a countdown here
                if(data.status === 'success') {
                    msgDiv.innerHTML = `<div class="alert alert-success py-1 small">${data.message}</div>`;
                } else {
                    msgDiv.innerHTML = `<div class="alert alert-danger py-1 small">${data.message}</div>`;
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerText = "Send OTP";
                msgDiv.innerHTML = '<div class="alert alert-danger py-1 small">Network Error</div>';
            });
        });

        // Register
        document.getElementById('signupForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            const msgDiv = document.getElementById('responseMessage');

            if(password !== confirm) {
                msgDiv.innerHTML = '<div class="alert alert-warning py-1 small">Passwords do not match</div>';
                return;
            }

            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerText = "Creating...";

            const formData = new FormData(form);

            fetch('register_process.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                btn.disabled = false;
                btn.innerText = "CREATE ACCOUNT";
                
                if(data.status === 'success') {
                    msgDiv.innerHTML = `<div class="alert alert-success py-1 small">${data.message}</div>`;
                    setTimeout(() => window.location.href = 'signin.php', 2000);
                } else {
                    msgDiv.innerHTML = `<div class="alert alert-danger py-1 small">${data.message}</div>`;
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerText = "CREATE ACCOUNT";
                msgDiv.innerHTML = '<div class="alert alert-danger py-1 small">Network Error</div>';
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

    <?php include 'components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
