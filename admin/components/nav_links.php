<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?> text-white-50" href="dashboard.php">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?> text-white-50" href="products.php">
            <i class="bi bi-box-seam"></i> Products
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?> text-white-50" href="users.php">
            <i class="bi bi-people"></i> Users
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?> text-white-50" href="categories.php">
            <i class="bi bi-tags"></i> Categories
        </a>
    </li>
    <li class="nav-item mt-5 border-top border-secondary border-opacity-25 pt-3">
        <a class="nav-link text-danger" href="../logout.php">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </li>
</ul>
<style>
    .nav-link:hover, .nav-link.active {
        background: rgba(212, 175, 55, 0.1);
        color: #D4AF37 !important;
        border-right: 3px solid #D4AF37;
    }
    .text-white-50 { color: rgba(255,255,255,0.7) !important; }
</style>
