<?php session_start(); 
require_once 'db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bell Mount Chocolates | Out of This World</title>
    <link rel="canonical" href="http://bellmountchocolates.in/index.php" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" href="assets/new_logo.png">
    <link rel="shortcut icon" type="image/png" href="assets/new_logo.png">
    <meta property="og:image" content="assets/new_logo.png">
</head>

<body>
    <?php include 'components/header.php'; ?>

    <main>
        <section id="hero" class="hero d-flex align-items-center position-relative min-vh-100 overflow-hidden">
            <div class="hero__bg-elements">
                <div class="floating-particle p1"></div>
                <div class="floating-particle p2"></div>
                <div class="floating-particle p3"></div>
            </div>
            <div class="container position-relative z-2">
                <div class="row align-items-center">
                    <div class="col-lg-6 order-2 order-lg-1 hero__content" data-parallax="0.2">
                        <h1 class="hero__title display-3 fw-bold mb-4">Taste <br><span class="highlight">The Purest Cocoa</span></h1>
                        <p class="hero__subtitle lead text-cream opacity-75 mb-5" style="max-width: 450px;">Experience chocolate that defines perfection. Pure, intense, unforgettable.</p>
                        <a href="products.php" class="btn btn-custom btn-glow">Explore Products</a>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 hero__visual text-center" data-parallax="-0.1">
                        <div class="hero__glow position-absolute top-50 start-50 translate-middle"></div>
                        <img src="assets/hero-chocolate.png" alt="Premium Cocoa Chocolate" class="img-fluid hero__img float-animation" style="max-width: 100%;">
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="py-5">
            <div class="container py-5">
                <div class="row align-items-center gy-5 gx-lg-5">
                    <div class="col-lg-6">
                        <div class="about__img-wrapper position-relative">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-gold opacity-10 rounded-4" style="transform: translate(-15px, -15px);"></div>
                            <div id="aboutCarousel" class="carousel slide carousel-fade rounded-4 shadow-lg position-relative z-2 overflow-hidden" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="assets/in1.jpg" class="d-block w-100 object-fit-cover" alt="Bell Mount Chocolate Process 1" style="height: 400px;">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/in2.jpg" class="d-block w-100 object-fit-cover" alt="Bell Mount Chocolate Process 2" style="height: 400px;">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/in3.jpg" class="d-block w-100 object-fit-cover" alt="Bell Mount Chocolate Process 3" style="height: 400px;">
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#aboutCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#aboutCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="ps-lg-4">
                            <h2 class="section-title mb-4 text-start">The Bell Mount Standard</h2>
                            <p class="lead text-gold mb-4">100% Pure. 100% Natural. Zero Compromise.</p>
                            <p class="text-white-50 mb-4">
                                Founded in 2023, Bell Mount Chocolates began with a simple mission: to bring you cocoa products in their purest form. 
                                We source our cocoa directly from local farmers, ensuring that every bite is free from preservatives, chemicals, and artificial additives.
                            </p>
                            <p class="text-white-50 mb-5">
                                From the farm to your hands, our process is rooted in authenticity and sustainability. Experience the true taste of cocoa, handcrafted with care and passion.
                            </p>
                            <a href="about.php" class="btn btn-custom btn--glow">Discover Our Story</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="benefits" class="py-5 position-relative" style="background: url('assets/benefits_bg.png') no-repeat center/cover;">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-75"></div>
            <div class="container position-relative z-2 py-5">
                <h2 class="section-title text-center mb-5">Why Choosing Pure?</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100 bg-transparent border border-warning border-opacity-25 text-center p-4 cursor-pointer benefit-card" style="backdrop-filter: blur(10px); transition: all 0.3s ease;" data-bs-toggle="modal" data-bs-target="#benefitModal" data-title="Antioxidant Rich" data-description="Cocoa is one of the richest sources of polyphenols. These antioxidants neutralize free radicals, reduce inflammation, and improve blood flow, protecting your body at a cellular level.">
                            <div class="mb-4 d-flex justify-content-center">
                                <div class="rounded-circle overflow-hidden p-1 border border-warning border-opacity-25" style="width: 120px; height: 120px;">
                                    <img src="assets/benefit_antioxidant.png" alt="Antioxidant Rich" class="w-100 h-100 object-fit-cover rounded-circle">
                                </div>
                            </div>
                            <h3 class="text-gold h4 mb-3">Antioxidant Rich</h3>
                            <p class="text-white-50 mb-0">Packed with flavonoids that help protect nature's design—your body.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 bg-transparent border border-warning border-opacity-25 text-center p-4 cursor-pointer benefit-card" style="backdrop-filter: blur(10px); transition: all 0.3s ease;" data-bs-toggle="modal" data-bs-target="#benefitModal" data-title="Mood Elevation" data-description="Chocolate contains phenylethylamine (PEA), the same chemical your brain creates when you feel like you're falling in love. Combined with serotonin-boosting properties, it's a natural antidepressant.">
                            <div class="mb-4 d-flex justify-content-center">
                                <div class="rounded-circle overflow-hidden p-1 border border-warning border-opacity-25" style="width: 120px; height: 120px;">
                                    <img src="assets/benefit_mood.png" alt="Mood Elevation" class="w-100 h-100 object-fit-cover rounded-circle">
                                </div>
                            </div>
                            <h3 class="text-gold h4 mb-3">Mood Elevation</h3>
                            <p class="text-white-50 mb-0">Pure theobromine stimulates natural happiness, lifting your spirits with every bite.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 bg-transparent border border-warning border-opacity-25 text-center p-4 cursor-pointer benefit-card" style="backdrop-filter: blur(10px); transition: all 0.3s ease;" data-bs-toggle="modal" data-bs-target="#benefitModal" data-title="Heart Health" data-description="Regular consumption of dark chocolate has been linked to lower blood pressure and reduced risk of heart disease. It improves lipid profiles, supports healthy circulation, and is ethically sourced for a guilt-free conscience.">
                            <div class="mb-4 d-flex justify-content-center">
                                <div class="rounded-circle overflow-hidden p-1 border border-warning border-opacity-25" style="width: 120px; height: 120px;">
                                    <img src="assets/benefit_heart.png" alt="Heart Health" class="w-100 h-100 object-fit-cover rounded-circle">
                                </div>
                            </div>
                            <h3 class="text-gold h4 mb-3">Heart Health</h3>
                            <p class="text-white-50 mb-0">Ethically sourced ingredients that are as good for your heart as they are for the community.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="products" class="py-5">
            <div class="container py-5">
                <h2 class="section-title text-center mb-5">Signature Products</h2>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    <?php
                    // Fetch top 4 products
                    $products_query = "SELECT * FROM products ORDER BY id DESC LIMIT 4";
                    $products_result = $conn->query($products_query);

                    if ($products_result && $products_result->num_rows > 0) {
                        while($prod = $products_result->fetch_assoc()) {
                            // Determine badge based on category (similar to product.php logic)
                            // Ideally this should be a DB field or helper function, but following existing patterns:
                            $badge = '';
                            if ($prod['category'] == 'dark') $badge = 'Best Seller';
                            if ($prod['category'] == 'white') $badge = 'New';
                            if ($prod['category'] == 'spicy') $badge = 'Exotic';
                            ?>
                            <div class="col">
                                <a href="product.php?id=<?php echo $prod['id']; ?>" class="text-decoration-none">
                                    <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                                        <?php if($badge): ?>
                                            <span class="product-badge"><?php echo $badge; ?></span>
                                        <?php endif; ?>
                                        <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 250px; background: rgba(255,255,255,0.02);">
                                            <img src="<?php echo htmlspecialchars($prod['image_url']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" class="img-fluid" style="max-height: 200px; transition: transform 0.5s ease;">
                                        </div>
                                        <div class="card-body text-center p-4">
                                            <h3 class="text-white h5 mb-2 font-heading"><?php echo htmlspecialchars($prod['name']); ?></h3>
                                            <p class="text-white-50 small mb-3"><?php echo htmlspecialchars(substr($prod['description'], 0, 50)) . '...'; ?></p>
                                            <span class="d-block product-price fs-5 mb-3">Rs. <?php echo number_format($prod['price'], 2); ?></span>
                                            <button class="btn btn-custom btn-sm rounded-pill px-4 w-100">View Details</button>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<div class="col-12 text-center text-white-50 py-5">No products found.</div>';
                    }
                    ?>
                </div>

                <div class="text-center mt-5">
                    <a href="products.php" class="btn btn-custom btn--glow px-5">View All Products</a>
                </div>
            </div>
        </section>

        <section id="contact" class="py-5" style="background: radial-gradient(circle at center, #2e1d1a 0%, var(--color-cocoa-dark) 100%);">
            <div class="container py-5">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="text-center mb-5">
                             <h2 class="section-title mb-3">Get in Touch</h2>
                             <p class="text-white-50">Have a question or just want to say hello? We'd love to hear from you.</p>
                        </div>

                        <div class="card-glass p-4 p-md-5">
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
                                <div class="text-center position-relative">
                                    <button type="submit" id="submitBtn" class="btn btn-custom btn--glow px-5 py-3 rounded-pill w-100">
                                        <span class="btn-text">SEND MESSAGE</span>
                                        <span class="spinner-border spinner-border-sm text-gold ms-2 d-none" role="status" aria-hidden="true"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <div class="d-flex justify-content-center gap-4 social-links mt-5">
                            <a href="https://www.instagram.com/bellmount_chocolates?igsh=MWZnNDN2ZXBvNTRseA==" target="_blank" class="text-gold text-decoration-none text-uppercase small opacity-75 hover-opacity-100">Instagram</a>
                            <a href="https://www.facebook.com/share/1AND61skcf/" target="_blank" class="text-gold text-decoration-none text-uppercase small opacity-75 hover-opacity-100">Facebook</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const form = document.getElementById('contactForm');
                    if (!form) return;

                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const btn = document.getElementById('submitBtn');
                        const btnText = btn.querySelector('.btn-text');
                        const spinner = btn.querySelector('.spinner-border');
                        const responseDiv = document.getElementById('formResponse');

                        // Reset generic validation styles
                        form.classList.add('was-validated');

                        // Simple Validation Check
                        if (!form.checkValidity()) {
                            e.stopPropagation();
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
                                    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" role="alert">
                                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                                        <div>${data.message}</div>
                                    </div>`;
                                form.reset();
                                form.classList.remove('was-validated');
                            } else {
                                // Error Message
                                responseDiv.innerHTML = `
                                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                                        <div>${data.message}</div>
                                    </div>`;
                            }
                        })
                        .catch(error => {
                            // Network Error
                            responseDiv.innerHTML = `
                                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center" role="alert">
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
                });
            </script>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>

    <!-- Benefit Modal -->
    <div class="modal fade" id="benefitModal" tabindex="-1" aria-labelledby="benefitModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content card-glass border-0" style="background: rgba(20, 10, 10, 0.95); backdrop-filter: blur(20px);">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-5 text-center pt-2">
                    <h3 class="modal-title text-gold font-heading mb-4 display-6" id="benefitModalLabel"></h3>
                    <p id="benefitModalDescription" class="text-cream opacity-75 lead mb-0" style="line-height: 1.8;"></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const benefitModal = document.getElementById('benefitModal');
            if (benefitModal) {
                benefitModal.addEventListener('show.bs.modal', event => {
                    const button = event.relatedTarget;
                    const title = button.getAttribute('data-title');
                    const description = button.getAttribute('data-description');
                    
                    const modalTitle = benefitModal.querySelector('.modal-title');
                    const modalBodyInput = benefitModal.querySelector('#benefitModalDescription');
                    
                    modalTitle.textContent = title;
                    modalBodyInput.textContent = description;
                });
            }
        });
    </script>
</body>

</html>