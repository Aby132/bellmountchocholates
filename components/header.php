<nav class="navbar navbar-expand-lg fixed-top" style="background: rgba(26, 15, 13, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(212, 175, 55, 0.1); padding: 0.5rem 0;">
    <div class="container">
        <!-- JSON-LD for Search Engine Logo -->
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Organization",
          "url": "http://bellmountchocolates.in",
          "logo": "http://bellmountchocolates.in/assets/new_logo.png"
        }
        </script>

        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="assets/logo.png" alt="Bell Mount Chocolates" style="width: 85px; height: auto;">
            <div class="d-flex flex-column">
                <span style="font-family: 'Playfair Display', serif; color: #D4AF37; font-size: 1.4rem; font-weight: 700; line-height: 1;">Bell Mount</span>
                <span style="font-family: 'Montserrat', sans-serif; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; color: #FFFDD0;">Chocolates</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="border-color: #D4AF37;">
            <span class="navbar-toggler-icon" style="background-image: url(&quot;data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(212, 175, 55, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e&quot;);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-lg-4 gap-2 text-center pt-3 pt-lg-0">
                <li class="nav-item"><a class="nav-link text-uppercase text-light" href="index.php" style="font-size: 0.8rem; letter-spacing: 2px;">Home</a></li>
                <li class="nav-item"><a class="nav-link text-uppercase text-light" href="about.php" style="font-size: 0.8rem; letter-spacing: 2px;">About</a></li>
                <li class="nav-item"><a class="nav-link text-uppercase text-light" href="products.php" style="font-size: 0.8rem; letter-spacing: 2px;">Our Products</a></li>
                <li class="nav-item mb-3 mb-lg-0"><a class="nav-link text-uppercase text-light" href="contact.php" style="font-size: 0.8rem; letter-spacing: 2px;">Contact</a></li>
                <li class="nav-item ms-lg-4 d-flex align-items-center justify-content-center gap-3">
                    <?php 
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    
                    // Cart Logic
                    $cartUrl = isset($_SESSION['user_name']) ? 'cart.php' : 'signin.php';
                    $cartCount = 0;
                    if (isset($_SESSION['user_id'])) {
                        require_once 'db_connection.php';
                        // Count total items (sum of quantities)
                        $countSql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
                        $stmt = $conn->prepare($countSql);
                        $stmt->bind_param("i", $_SESSION['user_id']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        if ($row = $result->fetch_assoc()) {
                            $cartCount = (int)($row['total'] ?? 0);
                        }
                        $stmt->close();
                    }
                    ?>
                    
                    <!-- Cart Icon -->
                    <a href="<?php echo $cartUrl; ?>" class="text-gold position-relative text-decoration-none hover-opacity-100 transition-all" style="font-size: 1.3rem;">
                        <i class="bi bi-cart3"></i>
                        <?php if ($cartCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; padding: 0.25em 0.5em;">
                                <?php echo $cartCount; ?>
                                <span class="visually-hidden">items in cart</span>
                            </span>
                        <?php endif; ?>
                    </a>

                    <?php
                    if (isset($_SESSION['user_name'])): 
                        $displayName = htmlspecialchars((string)($_SESSION['user_name'] ?? ''), ENT_QUOTES, 'UTF-8');
                    ?>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light rounded-pill px-4 text-dark fw-bold dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: #D4AF37; border: none;">
                                <i class="bi bi-person-circle"></i> <?php echo $displayName; ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end bg-dark border border-secondary mt-2 shadow-lg" style="backdrop-filter: blur(10px); min-width: 200px;">
                                <li><span class="dropdown-header text-gold text-uppercase small" style="letter-spacing: 1px;">Account</span></li>
                                <li><a class="dropdown-item text-white-50 hover-text-white small" href="settings.php"><i class="bi bi-gear me-2"></i> Settings</a></li>
                                <li><hr class="dropdown-divider bg-secondary opacity-25"></li>
                                <li><a class="dropdown-item text-white-50 hover-text-white small" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="signin.php" class="btn btn-sm btn-light rounded-pill px-4 text-dark fw-bold" style="background: #D4AF37; border: none;">Sign In</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>