<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Collection | Bell Mount Chocolates</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include 'components/header.php'; ?>

    <main>
        <!-- Hero Section -->
        <section class="d-flex align-items-center justify-content-center text-center position-relative overflow-hidden" 
            style="height: 60vh; background: radial-gradient(circle at center, rgba(60, 20, 20, 0.4) 0%, rgba(10, 5, 5, 0.95) 100%); padding-top: 100px;">
            <div class="hero__bg-elements">
                <div class="floating-particle p1"></div>
                <div class="floating-particle p2"></div>
                <div class="floating-particle p3"></div>
            </div>
            <div class="container position-relative z-2">
                <h1 class="hero__title display-3 fw-bold mb-3">Our <br><span class="highlight">Chocolates</span></h1>
                <p class="hero__subtitle lead text-cream opacity-75 mx-auto" style="max-width: 600px;">
                    Natural pure chocolates.
                </p>
            </div>
        </section>

        <!-- Product Catalogue -->
        <section class="py-5 bg-gradient-chocolate" style="min-height: 100vh;">
            <div class="container py-5">
                
                <!-- Filter Bar -->
                <div class="d-flex justify-content-center gap-3 mb-5 flex-wrap">
                    <button class="filter-btn active" data-filter="all">All</button>
                    <button class="filter-btn" data-filter="dark">Dark</button>
                    <button class="filter-btn" data-filter="milk">Milk</button>
                    <button class="filter-btn" data-filter="white">White</button>
                    <button class="filter-btn" data-filter="spicy">Exotic</button>
                </div>

                <!-- Product Grid -->
                <!-- Note: Using Bootstrap Grid with responsive columns -->
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    
                    <!-- Product 1: Dark -->
                    <div class="col product-item" data-category="dark">
                        <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                            <span class="product-badge">Best Seller</span>
                            <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 300px; background: rgba(255,255,255,0.02);">
                                <img src="assets/product-dark.png" alt="Midnight Noir" class="img-fluid" style="max-height: 220px; transition: transform 0.5s ease;">
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="text-white h4 mb-2 font-heading">Midnight Noir</h3>
                                <p class="text-white-50 small mb-4">85% Cocoa. Intense, earthy, and profoundly satisfying.</p>
                                <div class="d-flex align-items-center justify-content-between mt-auto">
                                    <span class="product-price">$15.00</span>
                                    <button class="btn btn-custom btn-sm rounded-pill px-4"><i class="bi bi-cart-plus me-2"></i>Add</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product 2: Milk -->
                    <div class="col product-item" data-category="milk">
                        <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                            <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 300px; background: rgba(255,255,255,0.02);">
                                <img src="assets/product-milk.png" alt="Creamy Silk" class="img-fluid" style="max-height: 220px; transition: transform 0.5s ease;">
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="text-white h4 mb-2 font-heading">Creamy Silk</h3>
                                <p class="text-white-50 small mb-4">Velvety smooth milk chocolate that melts effortlessly.</p>
                                <div class="d-flex align-items-center justify-content-between mt-auto">
                                    <span class="product-price">$12.00</span>
                                    <button class="btn btn-custom btn-sm rounded-pill px-4"><i class="bi bi-cart-plus me-2"></i>Add</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3: White -->
                    <div class="col product-item" data-category="white">
                        <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                            <span class="product-badge" style="background: #f0f0f0; color: #333;">New</span>
                            <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 300px; background: rgba(255,255,255,0.02);">
                                <img src="assets/product-white.png" alt="Ivory Velvet" class="img-fluid" style="max-height: 220px; transition: transform 0.5s ease;">
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="text-white h4 mb-2 font-heading">Ivory Velvet</h3>
                                <p class="text-white-50 small mb-4">Pristine ivory cocoa butter with Madagascar vanilla.</p>
                                <div class="d-flex align-items-center justify-content-between mt-auto">
                                    <span class="product-price">$12.00</span>
                                    <button class="btn btn-custom btn-sm rounded-pill px-4"><i class="bi bi-cart-plus me-2"></i>Add</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product 4: Spicy -->
                    <div class="col product-item" data-category="spicy">
                        <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                            <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 300px; background: rgba(255,255,255,0.02);">
                                <img src="assets/product-spicy.png" alt="Spicy Truffle" class="img-fluid" style="max-height: 220px; transition: transform 0.5s ease;">
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="text-white h4 mb-2 font-heading">Spicy Truffle</h3>
                                <p class="text-white-50 small mb-4">Dark chocolate infused with chili. A slow burn.</p>
                                <div class="d-flex align-items-center justify-content-between mt-auto">
                                    <span class="product-price">$14.00</span>
                                    <button class="btn btn-custom btn-sm rounded-pill px-4"><i class="bi bi-cart-plus me-2"></i>Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                     <!-- Product 5: Gift Set -->
                     <div class="col product-item" data-category="dark">
                        <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                            <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 300px; background: rgba(255,255,255,0.02);">
                                <img src="assets/product-dark.png" alt="Eclipse Gift Box" class="img-fluid" style="max-height: 220px; filter: hue-rotate(15deg); transition: transform 0.5s ease;">
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="text-white h4 mb-2 font-heading">Eclipse Gift Box</h3>
                                <p class="text-white-50 small mb-4">A curated selection of our finest dark roasts.</p>
                                <div class="d-flex align-items-center justify-content-between mt-auto">
                                    <span class="product-price">$45.00</span>
                                    <button class="btn btn-custom btn-sm rounded-pill px-4"><i class="bi bi-cart-plus me-2"></i>Add</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product 6: Truffles -->
                    <div class="col product-item" data-category="milk">
                        <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                            <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 300px; background: rgba(255,255,255,0.02);">
                                <img src="assets/product-milk.png" alt="Hazelnut Drift" class="img-fluid" style="max-height: 220px; transform: scale(0.9); transition: transform 0.5s ease;">
                            </div>
                            <div class="card-body text-center p-4">
                                <h3 class="text-white h4 mb-2 font-heading">Hazelnut Drift</h3>
                                <p class="text-white-50 small mb-4">Whole roasted hazelnuts in creamy milk chocolate.</p>
                                <div class="d-flex align-items-center justify-content-between mt-auto">
                                    <span class="product-price">$18.00</span>
                                    <button class="btn btn-custom btn-sm rounded-pill px-4"><i class="bi bi-cart-plus me-2"></i>Add</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        // Simple Filter Script
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', () => {
                // Update Active State
                document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                // Filter Items
                const filter = button.dataset.filter;
                document.querySelectorAll('.product-item').forEach(item => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Hover Effect on Cards
        document.querySelectorAll('.product-item').forEach(item => {
            item.addEventListener('mouseenter', () => {
                const img = item.querySelector('img');
                if(img) img.style.transform = 'scale(1.1) rotate(5deg)';
            });
            item.addEventListener('mouseleave', () => {
                const img = item.querySelector('img');
                if(img) img.style.transform = 'scale(1) rotate(0deg)';
            });
        });
    </script>
</body>

</html>
