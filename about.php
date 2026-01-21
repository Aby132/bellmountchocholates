<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Bell Mount Chocolates | The Essence of Purity</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
                        <h2>Rooted in Authenticity</h2>
                        <p>Bell Mount Chocolates is crafted from <span class="highlight-text">100% pure chocolate
                                ingredients</span>, sourced directly from local farmers to ensure freshness, quality,
                            and sustainability. Every product is made using only natural ingredients, preserving the
                            true taste and richness of real chocolate.</p>
                        <p>We source the finest cocoa from the best farms on Earth to
                            bring you a chocolate experience that embodies perfection.</p>
                    </div>
                    <div class="about-visual" data-parallax="0.1">
                        <img src="assets/about_cocoa_floating.png" alt="Cocoa Beans">
                    </div>
                </div>
            </div>
        </section>

        <section class="about-section about-section--dark">
            <div class="container">
                <div class="split-layout">
                    <div class="about-visual" data-parallax="-0.1">
                        <img src="assets/about_liquid_gold_chocolate.png" alt="Liquid Gold Chocolate">
                    </div>
                    <div class="text-content">
                        <h2>Uncompromised Quality</h2>
                        <p>We believe in purity and transparency—<span class="highlight-text">no preservatives, no
                                artificial additives, and no compromises</span>. By working closely with local farming
                            communities, Bell Mount Chocolates supports ethical sourcing while delivering chocolate in
                            its most authentic form.</p>
                        <p>The result is a chocolate experience that is rich, wholesome, and genuinely natural,
                            celebrating the essence of pure cocoa and traditional craftsmanship.</p>
                        <p>Our unique conching process ensures a texture so smooth, it melts before it even
                            touches your tongue.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact">
            <div class="container contact__container">
                <h2 class="section-title">Taste the Difference</h2>
                <a href="products.php" class="btn btn--glow">Shop Collection</a>
            </div>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>

</html>