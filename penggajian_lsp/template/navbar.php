<nav class="navbar fixed-top bg-white border-bottom shadow-sm">
    <div class="container-fluid px-3 px-md-4 d-flex justify-content-between align-items-center">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary m-0 fs-5 text-decoration-none" href="<?= BASE_URL; ?>pages/dashboard.php">
            <div class="brand-icon-box bg-primary text-white rounded-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px;">
                <i class="bi bi-wallet2 fs-5"></i>
            </div>
            <div class="d-flex align-items-baseline">
                <span class="fs-4 fw-bold text-primary">Payroll</span>
                <span class="fs-4 fw-bold text-dark">Ku</span>
            </div>
        </a>

        <div class="user-profile-menu d-flex align-items-center gap-3">
            <div class="d-none d-lg-flex align-items-center text-secondary fs-7 me-2 bg-light px-3 py-1.5 rounded-pill border">
                <i class="bi bi-calendar3 me-2 text-primary"></i>
                <span class="fw-medium text-dark"><?= date('d M Y'); ?></span>
            </div>
            
            <div class="d-flex align-items-center gap-2 px-3 py-1.5 rounded-pill bg-light border user-avatar-pill">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 32px; height: 32px; font-size: 13px;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="d-flex flex-column leading-tight me-1">
                    <span class="fw-semibold text-dark fs-7"><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin'); ?></span>
                    <span class="text-muted fs-8">Administrator</span>
                </div>
            </div>
        </div>
    </div>
</nav>