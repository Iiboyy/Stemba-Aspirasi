<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <div class="logo-placeholder me-2">
                    <img src="assets/img/logo.png" alt="logo" width="55" height="50">
                </div>
                <div class="brand-text">
                    <span class="fw-bold text-dark">SMK NEGERI 7</span>
                    <small class="text-muted d-block">Stemba Parking </small>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">
                            <i class="fas fa-info-circle me-1"></i>Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#panduan">
                            <i class="fas fa-book me-1"></i>Panduan Kendaraan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#alur">
                            <i class="fas fa-route me-1"></i>Alur Pendaftaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">
                            <i class="fas fa-phone me-1"></i>Kontak
                        </a>
                    </li>
                </ul>

                <div class="navbar-auth d-flex align-items-center">
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="dropdown">

                <a href="#"
                class="d-flex align-items-center text-decoration-none"
                data-bs-toggle="dropdown"
                aria-expanded="false">

                    <?php if (!empty($_SESSION['foto'])): ?>
                        <img src="assets/img/profile/<?= htmlspecialchars($_SESSION['foto']) ?>"
                            class="rounded-circle"
                            width="40" height="40"
                            style="object-fit:cover;border:2px solid #0d6efd;">
                    <?php else: ?>
                        <div class="rounded-circle bg-primary text-white d-flex
                                    align-items-center justify-content-center"
                            style="width:40px;height:40px;">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:230px;">
                    <li class="px-3 py-3 text-center">
                        <?php if (!empty($_SESSION['foto'])): ?>
                            <img src="assets/img/profile/<?= htmlspecialchars($_SESSION['foto']) ?>"
                                class="rounded-circle mb-2"
                                width="70" height="70"
                                style="object-fit:cover;border:3px solid #0d6efd;">
                        <?php else: ?>
                            <i class="fas fa-user-circle fa-3x text-primary mb-2"></i>
                        <?php endif; ?>

                        <div class="fw-bold">
                            <?= htmlspecialchars($_SESSION['username']); ?>
                        </div>
                        <small class="text-muted d-block">
                            Kelas <?= htmlspecialchars($_SESSION['kelas'] ?? '-'); ?>
                        </small>
                        <small class="text-muted d-block">
                            Jurusan <?= htmlspecialchars($_SESSION['jurusan'] ?? '-'); ?>
                        </small>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li>
                            <a class="dropdown-item" href="admin/index.php">
                                <i class="fas fa-user-shield me-2"></i>Admin Panel
                            </a>
                        </li>
                    <?php endif; ?>

                    <li>
                        <a class="dropdown-item" href="edit-profile.php">
                            <i class="fas fa-user-edit me-2"></i>Edit Profil
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        <?php else: ?>

                        <a href="login.php" class="btn btn-outline-primary btn-sm me-2">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                        <a href="register.php" class="btn btn-primary btn-sm">
                            <i class="fas fa-user-plus me-1"></i>Daftar
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>