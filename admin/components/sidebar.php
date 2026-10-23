<!-- Desktop Sidebar -->
<div class="col-md-3 col-lg-2 d-none d-md-block sidebar p-0 text-white" style="position: fixed; top: 0; bottom: 0; left: 0; z-index: 100; overflow-y: auto; background: rgba(26, 15, 13, 0.95); border-right: 1px solid rgba(212, 175, 55, 0.2);">
    <div class="d-flex align-items-center justify-content-center py-4 border-bottom border-secondary border-opacity-25">
        <span class="text-gold fw-bold h5 mb-0">Bell Mount Admin</span>
    </div>
    <div class="position-sticky pt-3">
        <?php include 'nav_links.php'; ?>
    </div>
</div>

<!-- Mobile Offcanvas -->
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel" style="background: rgba(26, 15, 13, 0.98) !important; border-right: 1px solid rgba(212, 175, 55, 0.2);">
    <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
        <h5 class="offcanvas-title text-gold" id="sidebarMenuLabel">Bell Mount Admin</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <?php include 'nav_links.php'; ?>
    </div>
</div>
