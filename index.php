<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bell Mount Chocolates | Out of This World</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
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
                        <a href="#products" class="btn btn-custom btn-glow">Explore Flavors</a>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 hero__visual text-center" data-parallax="-0.1">
                        <div class="hero__glow position-absolute top-50 start-50 translate-middle"></div>
                        <img src="assets/hero-chocolate.png" alt="Premium Cocoa Chocolate" class="img-fluid hero__img float-animation" style="max-width: 120%;">
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="py-5 bg-cocoa-dark">
            <div class="container text-center py-5">
                <h2 class="section-title mb-5">The Bell Mount Standard</h2>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <p class="fs-5 text-white-50 mb-4">Bell Mount Chocolates is crafted from 100% pure chocolate ingredients, sourced directly from local farmers to ensure freshness, quality, and sustainability.</p>
                        <a href="about.php" class="btn btn-custom mt-3">Read More</a>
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
                        <div class="card h-100 bg-transparent border border-warning border-opacity-25 text-center p-4" style="backdrop-filter: blur(10px);">
                            <div class="display-4 mb-3">🛡️</div>
                            <h3 class="text-gold h4 mb-3">Antioxidant Rich</h3>
                            <p class="text-white-50 mb-0">Packed with flavonoids that help protect nature's design—your body.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 bg-transparent border border-warning border-opacity-25 text-center p-4" style="backdrop-filter: blur(10px);">
                            <div class="display-4 mb-3">✨</div>
                            <h3 class="text-gold h4 mb-3">Mood Elevation</h3>
                            <p class="text-white-50 mb-0">Pure theobromine stimulates natural happiness, lifting your spirits with every bite.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 bg-transparent border border-warning border-opacity-25 text-center p-4" style="backdrop-filter: blur(10px);">
                            <div class="display-4 mb-3">❤️</div>
                            <h3 class="text-gold h4 mb-3">Heart Health</h3>
                            <p class="text-white-50 mb-0">Ethically sourced ingredients that are as good for your heart as they are for the community.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="products" class="py-5">
            <div class="container py-5">
                <h2 class="section-title text-center mb-5">Signature Flavors</h2>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    <!-- Product 1 -->
                    <div class="col">
                        <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                            <span class="product-badge">Best Seller</span>
                            <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 250px; background: rgba(255,255,255,0.02);">
                                <img src="assets/product-dark.png" alt="Midnight Dark" class="img-fluid" style="max-height: 200px; transition: transform 0.5s ease;">
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="text-white h5 mb-2 font-heading">Midnight Dark</h3>
                                <p class="text-white-50 small mb-3">72% Cocoa. Deep, intense, and mysterious.</p>
                                <span class="d-block product-price fs-5 mb-3">$12.00</span>
                                <button class="btn btn-custom btn-sm rounded-pill px-4 w-100">Add to Cart</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="col">
                        <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                            <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 250px; background: rgba(255,255,255,0.02);">
                                <img src="assets/product-milk.png" alt="Creamy Silk" class="img-fluid" style="max-height: 200px; transition: transform 0.5s ease;">
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="text-white h5 mb-2 font-heading">Creamy Silk</h3>
                                <p class="text-white-50 small mb-3">Smooth, creamy milk chocolate that melts effortlessly.</p>
                                <span class="d-block product-price fs-5 mb-3">$12.00</span>
                                <button class="btn btn-custom btn-sm rounded-pill px-4 w-100">Add to Cart</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="col">
                         <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                            <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 250px; background: rgba(255,255,255,0.02);">
                                <img src="assets/product-white.png" alt="Ivory Velvet" class="img-fluid" style="max-height: 200px; transition: transform 0.5s ease;">
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="text-white h5 mb-2 font-heading">Ivory Velvet</h3>
                                <p class="text-white-50 small mb-3">Pristine ivory cocoa butter with Madagascar vanilla.</p>
                                <span class="d-block product-price fs-5 mb-3">$12.00</span>
                                <button class="btn btn-custom btn-sm rounded-pill px-4 w-100">Add to Cart</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="col">
                         <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                            <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 250px; background: rgba(255,255,255,0.02);">
                                <img src="assets/product-spicy.png" alt="Spicy Truffle" class="img-fluid" style="max-height: 200px; transition: transform 0.5s ease;">
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="text-white h5 mb-2 font-heading">Spicy Truffle</h3>
                                <p class="text-white-50 small mb-3">Dark chocolate infused with chili. A slow burn.</p>
                                <span class="d-block product-price fs-5 mb-3">$14.00</span>
                                <button class="btn btn-custom btn-sm rounded-pill px-4 w-100">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="products.php" class="btn btn-custom btn--glow px-5">View All Chocolates</a>
                </div>
            </div>
        </section>

        <section id="contact" class="py-5" style="background: radial-gradient(circle at center, #2e1d1a 0%, var(--color-cocoa-dark) 100%);">
            <div class="container text-center py-5">
                <h2 class="section-title mb-4">Join Our Community</h2>
                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-4">
                        <form class="d-flex gap-2 mb-4 border-bottom border-warning border-opacity-50 pb-2">
                            <input type="email" class="form-control bg-transparent border-0 text-white text-center shadow-none placeholder-cream" placeholder="Enter your email" required style="color: #FFFDD0;">
                            <button type="submit" class="btn text-gold fs-4 p-0">→</button>
                        </form>
                    </div>
                </div>
                <div class="d-flex justify-content-center gap-4 social-links">
                    <a href="#" class="text-gold text-decoration-none text-uppercase small opacity-75 hover-opacity-100">Insta</a>
                    <a href="#" class="text-gold text-decoration-none text-uppercase small opacity-75 hover-opacity-100">Twitter</a>
                    <a href="#" class="text-gold text-decoration-none text-uppercase small opacity-75 hover-opacity-100">Facebook</a>
                </div>
            </div>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>

</html>