<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Collection | Bell Mount Chocolates</title>
    <link rel="canonical" href="http://bellmountchocolates.in/products.php" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="shortcut icon" type="image/png" href="assets/favicon.png">
    <meta property="og:image" content="assets/favicon.png">
</head>

<body>
    <?php 
    require_once 'db_connection.php';
    include 'components/header.php'; 
    ?>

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
                <h1 class="hero__title display-3 fw-bold mb-3">Our <br><span class="highlight">Products</span></h1>
                <p class="hero__subtitle lead text-cream opacity-75 mx-auto" style="max-width: 600px;">
                    Natural pure cocoa products.
                </p>
            </div>
        </section>

        <!-- Product Catalogue -->
        <section class="py-5 bg-gradient-chocolate" style="min-height: 100vh;">
            <div class="container py-5">
                
                <!-- Filter Bar -->
                <div class="filter-section mb-5">
                    <!-- Mobile Toggle -->
                    <button class="btn btn-custom w-100 d-lg-none mb-3 d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#filterContainer" aria-expanded="false" aria-controls="filterContainer">
                        <span>Filter Categories</span>
                        <i class="bi bi-funnel"></i>
                    </button>

                    <!-- Filter Container -->
                    <div class="collapse d-lg-block" id="filterContainer">
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <button class="filter-btn active" data-filter="all">All</button>
                            <?php
                            // Fetch Categories dynamically
                            $cat_res = $conn->query("SELECT * FROM categories ORDER BY id ASC");
                            while($cat = $cat_res->fetch_assoc()):
                            ?>
                                <button class="filter-btn" data-filter="<?php echo htmlspecialchars($cat['slug']); ?>"><?php echo htmlspecialchars($cat['name']); ?></button>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    <?php
                    // Fetch Products with Category Details
                    $result = $conn->query("SELECT p.*, c.name as cat_name, c.slug as cat_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id ASC");
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()):
                            // Fallback if category_id matches nothing (shouldn't happen with FK)
                            $cat_slug = !empty($row['cat_slug']) ? $row['cat_slug'] : ($row['category'] ?? '');
                            $cat_name = !empty($row['cat_name']) ? $row['cat_name'] : ucfirst((string)($row['category'] ?? ''));

                            // Determine Badge (Visuals)
                            $badge = '';
                            if ($cat_slug == 'dark') $badge = 'Best Seller';
                            if ($cat_slug == 'white') $badge = 'New';
                            if ($cat_slug == 'spicy') $badge = 'Exotic';
                    ?>
                    
                    <div class="col product-item" data-category="<?php echo htmlspecialchars($cat_slug); ?>">
                        <a href="product.php?id=<?php echo $row['id']; ?>" class="text-decoration-none">
                            <div class="card h-100 card-glass border-0 position-relative overflow-hidden group">
                                <?php if($badge): ?>
                                    <span class="product-badge" style="<?php echo ($badge == 'New') ? 'background: #f0f0f0; color: #333;' : ''; ?>"><?php echo $badge; ?></span>
                                <?php endif; ?>
                                <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 300px; background: rgba(255,255,255,0.02);">
                                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="img-fluid" style="max-height: 220px; transition: transform 0.5s ease;">
                                </div>
                                <div class="card-body text-center p-4">
                                    <div class="mb-2">
                                        <span class="badge border border-warning text-warning bg-transparent fw-normal" style="font-size: 0.7rem; letter-spacing: 1px;"><?php echo htmlspecialchars(strtoupper((string)$cat_name), ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <h3 class="text-white h4 mb-2 font-heading"><?php echo htmlspecialchars($row['name']); ?></h3>
                                    <p class="text-white-50 small mb-4"><?php echo mb_substr(htmlspecialchars((string)($row['description'] ?? ''), ENT_QUOTES, 'UTF-8'), 0, 60) . '...'; ?></p>
                                    <div class="d-flex align-items-center justify-content-between mt-auto">
                                        <span class="product-price">Rs. <?php echo number_format((float)($row['price'] ?? 0), 2); ?></span>
                                        <button class="btn btn-custom btn-sm rounded-pill px-4"><i class="bi bi-cart-plus me-2"></i>View</button>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <?php 
                        endwhile; 
                    } else {
                        echo '<div class="col-12 text-center text-white-50"><p>No products found.</p></div>';
                    }
                    ?>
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
