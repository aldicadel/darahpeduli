    <!-- Sidebar -->
    <div class="clay-sidebar flex-shrink-0 p-3 bg-white d-none d-md-block" style="width: 280px;">
        <a href="index.php" class="d-flex align-items-center pb-3 mb-3 link-dark text-decoration-none border-bottom">
            <i class="fa-solid fa-droplet text-red fa-2x me-2"></i>
            <span class="fs-5 fw-bold text-red">Admin Panel</span>
        </a>
        <ul class="list-unstyled ps-0">
            <li class="mb-1">
                <a href="index.php" class="sidebar-link <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-house me-2"></i> Dashboard
                </a>
            </li>
            <li class="mb-1">
                <a href="pendonor.php" class="sidebar-link <?= (basename($_SERVER['PHP_SELF']) == 'pendonor.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-users me-2"></i> Data Pendonor
                </a>
            </li>
            <li class="mb-1">
                <a href="kegiatan.php" class="sidebar-link <?= (basename($_SERVER['PHP_SELF']) == 'kegiatan.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-calendar-days me-2"></i> Data Kegiatan
                </a>
            </li>
            <li class="mb-1">
                <a href="berita.php" class="sidebar-link <?= (basename($_SERVER['PHP_SELF']) == 'berita.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-newspaper me-2"></i> Data Berita
                </a>
            </li>
            <li class="mb-1">
                <a href="stok_darah.php" class="sidebar-link <?= (basename($_SERVER['PHP_SELF']) == 'stok_darah.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-truck-medical me-2"></i> Stok Darah
                </a>
            </li>
            <li class="mb-1">
                <a href="laporan.php" class="sidebar-link <?= (basename($_SERVER['PHP_SELF']) == 'laporan.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-envelope me-2"></i> Kotak Pesan
                </a>
            </li>
            <li class="border-top my-3"></li>
            <li class="mb-1">
                <a href="logout.php" class="sidebar-link text-danger">
                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Mobile Navbar (Only visible on small screens) -->
    <div class="d-md-none w-100 position-fixed top-0 z-3">
        <nav class="navbar navbar-expand-lg clay-navbar">
            <div class="container-fluid">
                <a class="navbar-brand text-red fw-bold" href="index.php">
                    <i class="fa-solid fa-droplet me-2"></i>Admin Panel
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="adminNavbar">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="pendonor.php">Data Pendonor</a></li>
                        <li class="nav-item"><a class="nav-link" href="kegiatan.php">Data Kegiatan</a></li>
                        <li class="nav-item"><a class="nav-link" href="berita.php">Data Berita</a></li>
                        <li class="nav-item"><a class="nav-link" href="stok_darah.php">Stok Darah</a></li>
                        <li class="nav-item"><a class="nav-link" href="laporan.php">Kotak Pesan</a></li>
                        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <!-- Main Content Area -->
    <div class="flex-grow-1 p-4" style="margin-top: 60px; /* offset for mobile navbar */">
        <div class="d-md-none mt-4"></div> <!-- Extra space for mobile -->
