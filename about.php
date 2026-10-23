<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Bell Mount Chocolates | The Essence of Purity</title>
    <link rel="canonical" href="http://bellmountchocolates.in/about.php" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Specific styles for about page */
        .about-page-hero {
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

        .about-section {
            padding: 8rem 0;
            position: relative;
        }

        .about-section--dark {
            background-color: #0b0505;
        }

        .split-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-visual img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            transition: transform 0.5s ease;
        }

        .about-visual img:hover {
            transform: scale(1.02);
        }

        .text-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--color-gold);
            margin-bottom: 2rem;
        }

        .text-content p {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #ddd;
            margin-bottom: 1.5rem;
            text-align: justify;
        }

        .highlight-text {
            color: var(--color-gold);
            font-weight: 600;
        }


    </style>

    <link rel="icon" type="image/png" href="assets/new_logo.png">
    <link rel="shortcut icon" type="image/png" href="assets/new_logo.png">
    <meta property="og:image" content="assets/new_logo.png">
</head>

<body>
    <?php include 'components/header.php'; ?>

    <main>
        <section class="about-page-hero d-flex align-items-center justify-content-center text-center position-relative overflow-hidden">
            <div class="hero__bg-elements">
                <div class="floating-particle p1"></div>
                <div class="floating-particle p2"></div>
                <div class="floating-particle p3"></div>
            </div>
            <div class="container position-relative z-2">
                <h1 class="hero__title display-3 fw-bold mb-3">The Essence <br><span class="highlight">Of Purity</span></h1>
                <p class="hero__subtitle lead text-cream opacity-75 mx-auto" style="max-width: 600px;">Crafted from 100% pure ingredients. No compromises.</p>
            </div>
        </section>

        <section class="about-section">
            <div class="container">
                <div class="split-layout">
                    <div class="text-content">
                        <h2>Our Beginning</h2>
                        <p>Bell Mount Chocolates is a <span class="highlight-text">100% pure cocoa based product brand</span> founded in 2023 with a simple yet powerful vision: to create real products using natural ingredients, sourced directly from local cocoa farmers.</p>
                        <p>What started as a small company driven by passion for authentic cocoa and ethical sourcing has grown into a trusted name for preservative-free, handmade cocoa products. From day one, Bell Mount Chocolates has focused on quality over quantity, ensuring every product reflects the richness of pure cocoa and traditional craftsmanship.</p>
                        <p>In 2023, we began by collecting fresh cocoa beans directly from local farmers, supporting rural communities and promoting sustainable production. Instead of relying on processed inputs, we chose <span class="highlight-text">natural cocoa, natural sweeteners, and pure ingredients</span>—keeping our products chemical-free.</p>
                    </div>
                    <div class="about-visual" data-parallax="0.1">
                        <img src="assets/farmer_hands.png" alt="Farmer holding cocoa pods">
                    </div>
                </div>
            </div>
        </section>

        <section class="about-section about-section--dark">
            <div class="container">
                <div class="split-layout">
                    <div class="about-visual" data-parallax="-0.1">
                        <img src="assets/making_chocolate.png" alt="Artisanal Chocolate Making">
                    </div>
                    <div class="text-content">
                        <h2>What Makes Us Different</h2>
                        <ul class="list-unstyled mt-4" style="font-size: 1.1rem; color: #ddd;">
                            <li class="mb-3"><i class="bi bi-check2-circle text-gold me-2"></i> 100% pure cocoa based ingredients</li>
                            <li class="mb-3"><i class="bi bi-check2-circle text-gold me-2"></i> Direct sourcing from local cocoa farmers</li>
                            <li class="mb-3"><i class="bi bi-check2-circle text-gold me-2"></i> No preservatives or artificial additives</li>
                            <li class="mb-3"><i class="bi bi-check2-circle text-gold me-2"></i> Natural, clean, and authentic flavors</li>
                            <li class="mb-3"><i class="bi bi-check2-circle text-gold me-2"></i> Handcrafted products made with care</li>
                        </ul>
                        <p class="mt-4">We believe that real cocoa products don’t need shortcuts. By avoiding preservatives and synthetic flavoring agents, we preserve the true taste of cocoa and deliver a healthier, more genuine experience.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-section position-relative" style="background: url('assets/cocoa_farm.png') no-repeat center center/cover;">
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-75"></div>
            <div class="container position-relative z-2 text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h2 class="mb-5">Our Mission & Vision</h2>
                        <div class="row gy-5 gx-lg-5 text-start">
                            <div class="col-md-6">
                                <div class="p-4 card-glass h-100">
                                    <h3 class="h4 text-gold mb-3">Mission</h3>
                                    <p class="text-white-50">To create pure, natural, preservative-free cocoa products while empowering local cocoa farmers and promoting sustainable manufacturing.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 card-glass h-100">
                                    <h3 class="h4 text-gold mb-3">Vision</h3>
                                    <p class="text-white-50">To become a leading natural brand known for authentic taste, ethical sourcing, and uncompromising quality, while staying rooted in our origins.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-5 pt-4">
                            <h3 class="h4 text-gold mb-4">Our Journey is Powered By</h3>
                            <div class="d-flex justify-content-center gap-4 flex-wrap">
                                <span class="badge border border-warning text-gold p-3 rounded-pill fw-normal">Support from Local Farmers</span>
                                <span class="badge border border-warning text-gold p-3 rounded-pill fw-normal">Love from Enthusiasts</span>
                                <span class="badge border border-warning text-gold p-3 rounded-pill fw-normal">Commitment to Clean-Label</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact py-5">
            <div class="container contact__container">
                <h2 class="section-title">Experience the Purity</h2>
                <a href="products.php" class="btn btn--glow">Shop Collection</a>
            </div>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>

</html>