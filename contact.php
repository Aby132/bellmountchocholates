<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Bell Mount Chocolates</title>
    <link rel="canonical" href="http://bellmountchocolates.in/contact.php" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .contact-page-hero {
            height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: radial-gradient(circle at center, rgba(60, 20, 20, 0.4) 0%, rgba(10, 5, 5, 0.95) 100%);
            position: relative;
            overflow: hidden;
            padding-top: 100px;
            /* Adjusted for better centering */
        }

        .contact-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin-top: 4rem;
        }

        .contact-info-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            padding: 3rem;
            border-radius: 15px;
            border: 1px solid rgba(212, 175, 55, 0.1);
            height: 100%;
        }

        .contact-detail-item {
            margin-bottom: 2rem;
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
        }

        .contact-detail-icon {
            font-size: 1.5rem;
            color: var(--color-gold);
        }

        .contact-detail-text h4 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: var(--color-cream);
        }

        .contact-detail-text p, .contact-detail-text a {
            color: rgba(255, 253, 208, 0.7);
            text-decoration: none;
            transition: var(--transition);
        }

        .contact-detail-text a:hover {
            color: var(--color-gold);
        }

        .full-contact-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            position: relative;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 5px;
            color: var(--color-cream);
            font-family: var(--font-body);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--color-gold);
            background: rgba(255, 255, 255, 0.08);
        }

        .form-group label {
            position: absolute;
            left: 1rem;
            top: 1rem;
            color: rgba(255, 253, 208, 0.5);
            transition: var(--transition);
            pointer-events: none;
        }

        .form-group input:focus ~ label,
        .form-group input:not(:placeholder-shown) ~ label,
        .form-group textarea:focus ~ label,
        .form-group textarea:not(:placeholder-shown) ~ label {
            top: -0.8rem;
            left: 0.5rem;
            font-size: 0.8rem;
            color: var(--color-gold);
            background: #050202; /* Match background to hide line */
            padding: 0 0.5rem;
        }


    </style>

    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="shortcut icon" type="image/png" href="assets/favicon.png">
    <meta property="og:image" content="assets/favicon.png">
</head>

<body>
    <?php include 'components/header.php'; ?>

    <main>
        <section class="contact-page-hero d-flex align-items-center justify-content-center text-center position-relative overflow-hidden" style="height: 60vh; background: radial-gradient(circle at center, rgba(60, 20, 20, 0.4) 0%, rgba(10, 5, 5, 0.95) 100%); padding-top: 100px;">
            <div class="hero__bg-elements">
                <div class="floating-particle p1"></div>
                <!-- Reusing particles for consistency -->
                <div class="floating-particle p2"></div>
            </div>
            <div class="container position-relative z-2">
                <h1 class="hero__title display-3 fw-bold mb-3">Connect <br><span class="highlight">With Us</span></h1>
                <p class="hero__subtitle lead text-cream opacity-75 mx-auto" style="max-width: 600px;">We'd love to hear from you. Experience the taste of perfection.</p>
            </div>
        </section>

        <section class="contact-section py-5 bg-gradient-chocolate">
            <div class="container py-5">
                <div class="row gy-5 gx-lg-5 align-items-stretch">
                    <!-- Left Column: Contact Info Card -->
                    <div class="col-lg-5">
                        <div class="h-100 p-5 rounded-4 card-glass position-relative">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-gold opacity-10 rounded-4" style="filter: blur(50px); z-index: -1;"></div>
                            
                            <h2 class="h3 text-gold mb-5 font-heading text-uppercase text-decoration-underline underline-gold" style="text-underline-offset: 8px; text-decoration-color: rgba(212, 175, 55, 0.3) !important;">Get In Touch</h2>
                            
                            <!-- Address -->
                            <div class="d-flex gap-4 mb-4 icon-box align-items-center">
                                <div class="icon-wrapper d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(212, 175, 55, 0.1); border-radius: 50%;">
                                    <i class="bi bi-geo-alt-fill fs-4 icon-glow-gold"></i>
                                </div>
                                <div>
                                    <h5 class="text-white h6 mb-1 text-uppercase letter-spacing-1 font-heading">Location</h5>
                                    <p class="text-white-50 small mb-0">Bellmountchocolates, Mooleplavu<br>Kerala, 686543</p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="d-flex gap-4 mb-4 icon-box align-items-center">
                                <div class="icon-wrapper d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(212, 175, 55, 0.1); border-radius: 50%;">
                                    <i class="bi bi-telephone-fill fs-4 icon-glow-gold"></i>
                                </div>
                                <div>
                                    <h5 class="text-white h6 mb-1 text-uppercase letter-spacing-1 font-heading">Phone</h5>
                                    <p class="text-white-50 small mb-0">+91 7025393910</p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="d-flex gap-4 mb-4 icon-box align-items-center">
                                <div class="icon-wrapper d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(212, 175, 55, 0.1); border-radius: 50%;">
                                    <i class="bi bi-envelope-fill fs-4 icon-glow-gold"></i>
                                </div>
                                <div>
                                    <h5 class="text-white h6 mb-1 text-uppercase letter-spacing-1 font-heading">Email</h5>
                                    <p class="text-white-50 small mb-0">bellmountchocolates@gmail.com</p>
                                </div>
                            </div>

                            <!-- Socials -->
                            <div class="d-flex gap-4 mt-5 icon-box align-items-center pt-4 border-top border-secondary">
                                <div class="icon-wrapper d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(212, 175, 55, 0.1); border-radius: 50%;">
                                    <i class="bi bi-globe fs-4 icon-glow-gold"></i>
                                </div>
                                <div>
                                    <h5 class="text-white h6 mb-1 text-uppercase letter-spacing-1 font-heading">Socials</h5>
                                    <div class="d-flex gap-3">
                                        <a href="https://www.instagram.com/bellmount_chocolates?igsh=MWZnNDN2ZXBvNTRseA==" target="_blank" class="text-gold text-decoration-none small hover-opacity-100 border-bottom border-transparent hover-border-gold transition-all"><i class="bi bi-instagram me-1"></i>Instagram</a>
                                        <a href="https://www.facebook.com/share/1AND61skcf/" target="_blank" class="text-gold text-decoration-none small hover-opacity-100 border-bottom border-transparent hover-border-gold transition-all"><i class="bi bi-facebook me-1"></i>Facebook</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Form -->
                    <div class="col-lg-7">
                        <div class="p-4 p-md-5">
                            <h2 class="h3 text-gold mb-2 font-heading">Send us a Message</h2>
                            <p class="text-white-50 mb-5 small">We usually respond within 24 hours.</p>
                            
                            <div id="formResponse" class="mb-4"></div>
                            
                            <form id="contactForm" class="contact-form" novalidate>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <input type="text" name="name" class="form-control input-premium" placeholder="Your Name" required>
                                        <div class="invalid-feedback text-warning small mt-1"><i class="bi bi-exclamation-circle me-1"></i>Please enter your name.</div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <input type="email" name="email" class="form-control input-premium" placeholder="Your Email" required>
                                        <div class="invalid-feedback text-warning small mt-1"><i class="bi bi-exclamation-circle me-1"></i>Please enter a valid email.</div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <input type="text" name="subject" class="form-control input-premium" placeholder="Subject" required>
                                    <div class="invalid-feedback text-warning small mt-1"><i class="bi bi-exclamation-circle me-1"></i>Please enter a subject.</div>
                                </div>
                                <div class="mb-5">
                                    <textarea name="message" class="form-control input-premium" rows="4" placeholder="Your Message..." required style="resize: none;"></textarea>
                                    <div class="invalid-feedback text-warning small mt-1"><i class="bi bi-exclamation-circle me-1"></i>Please enter your message.</div>
                                </div>
                                <div class="text-end position-relative">
                                    <button type="submit" id="submitBtn" class="btn btn-custom btn-glow px-5 py-3 rounded-0">
                                        <span class="btn-text">SEND MESSAGE</span>
                                        <span class="spinner-border spinner-border-sm text-gold ms-2 d-none" role="status" aria-hidden="true"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <?php include 'components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const btn = document.getElementById('submitBtn');
            const btnText = btn.querySelector('.btn-text');
            const spinner = btn.querySelector('.spinner-border');
            const responseDiv = document.getElementById('formResponse');

            // Reset generic validation styles
            form.classList.add('was-validated');

            // Simple Validation Check
            if (!form.checkValidity()) {
                e.stopPropagation();
                // Custom shake animation for button if invalid? (Optional)
                return;
            }

            // UI Loading State
            btn.disabled = true;
            btnText.textContent = 'SENDING...';
            spinner.classList.remove('d-none');
            responseDiv.innerHTML = '';

            const formData = new FormData(form);

            fetch('send_mail.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Success Message
                    responseDiv.innerHTML = `
                        <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                            <div>${data.message}</div>
                        </div>`;
                    form.reset();
                    form.classList.remove('was-validated');
                } else {
                    // Error Message
                    responseDiv.innerHTML = `
                        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <div>${data.message}</div>
                        </div>`;
                }
            })
            .catch(error => {
                // Network Error
                responseDiv.innerHTML = `
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-wifi-off me-2 fs-5"></i>
                        <div>Network error. Please try again later.</div>
                    </div>`;
            })
            .finally(() => {
                // Reset Button
                btn.disabled = false;
                btnText.textContent = 'SEND MESSAGE';
                spinner.classList.add('d-none');
            });
        });
    </script>
</body>
</html>
