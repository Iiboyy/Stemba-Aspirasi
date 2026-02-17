<?php
include 'includes/config.php';
include 'includes/navbar.php';

try {
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $status_filter = isset($_GET['status']) ? $_GET['status'] : '';
    $date_filter = isset($_GET['date']) ? $_GET['date'] : '';

    $sql = "SELECT r.*, u.username 
            FROM reports r 
            JOIN users u ON r.user_id = u.id 
            WHERE 1=1";

    $params = [];

    if (!empty($search)) {
        $sql .= " AND (r.title LIKE ? OR r.description LIKE ? OR r.location LIKE ?)";
        $search_term = "%$search%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }

    if (!empty($status_filter)) {
        $sql .= " AND r.status = ?";
        $params[] = $status_filter;
    }

    if (!empty($date_filter)) {
        $sql .= " AND r.date_lost = ?";
        $params[] = $date_filter;
    }

    $sql .= " ORDER BY r.created_at DESC LIMIT 6";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $reports = $stmt->fetchAll();
} catch (PDOException $e) {
    $reports = [];
    $error = "Terjadi kesalahan saat mengambil data laporan.";
}

function timeAgo($timestamp)
{
    $current_time = time();
    $timestamp = strtotime($timestamp);
    $time_difference = $current_time - $timestamp;

    if ($time_difference < 60) {
        return 'Baru saja';
    } elseif ($time_difference < 3600) {
        $minutes = floor($time_difference / 60);
        return $minutes . ' menit lalu';
    } elseif ($time_difference < 86400) {
        $hours = floor($time_difference / 3600);
        return $hours . ' jam lalu';
    } else {
        $days = floor($time_difference / 86400);
        return $days . ' hari lalu';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stemba Parking - Sistem Pendaftaran Kendaraan Pribadi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
    
   <style>
.hero-professional {
    position: relative;
    min-height: 90vh;
    background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
    overflow: hidden;
    display: flex;
    align-items: center;
    padding: 100px 0 80px;
}

/* Background Elements */
.hero-professional::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 30%, rgba(0,0,0,0.03) 1px, transparent 1px),
        radial-gradient(circle at 80% 70%, rgba(0,0,0,0.03) 1px, transparent 1px);
    background-size: 50px 50px;
    pointer-events: none;
    z-index: 0;
}

/* Animated gradient orbs */
.hero-professional::after {
    content: '';
    position: absolute;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(0,0,0,0.03) 0%, transparent 70%);
    border-radius: 50%;
    top: -200px;
    right: -200px;
    animation: pulse-orb 8s ease-in-out infinite;
    z-index: 0;
}

@keyframes pulse-orb {
    0%, 100% { 
        transform: scale(1);
        opacity: 0.5;
    }
    50% { 
        transform: scale(1.2);
        opacity: 0.3;
    }
}

.grid-lines {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        linear-gradient(rgba(0,0,0,0.02) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,0,0,0.02) 1px, transparent 1px);
    background-size: 100px 100px;
    pointer-events: none;
    z-index: 0;
}

/* Decorative circles */
.decorative-circle {
    position: absolute;
    border: 2px solid rgba(0,0,0,0.08);
    border-radius: 50%;
    pointer-events: none;
}

.circle-1 {
    width: 500px;
    height: 500px;
    top: -100px;
    left: -150px;
    animation: rotate 25s linear infinite;
}

.circle-2 {
    width: 350px;
    height: 350px;
    top: 40%;
    right: -100px;
    animation: rotate 20s linear infinite reverse;
}

.circle-3 {
    width: 250px;
    height: 250px;
    bottom: -50px;
    left: 15%;
    animation: float-hero 8s ease-in-out infinite;
}

.circle-4 {
    width: 150px;
    height: 150px;
    top: 20%;
    right: 20%;
    animation: float-hero 6s ease-in-out infinite;
    animation-delay: 1s;
}

/* Additional decorative shapes */
.decorative-shape {
    position: absolute;
    pointer-events: none;
    z-index: 1;
}

.shape-square {
    width: 80px;
    height: 80px;
    border: 2px solid rgba(0,0,0,0.06);
    top: 15%;
    left: 10%;
    animation: rotate-reverse 30s linear infinite;
}

.shape-triangle {
    width: 0;
    height: 0;
    border-left: 50px solid transparent;
    border-right: 50px solid transparent;
    border-bottom: 86px solid rgba(0,0,0,0.05);
    bottom: 20%;
    right: 15%;
    animation: float-hero 10s ease-in-out infinite;
    animation-delay: 2s;
}

.shape-dots {
    top: 60%;
    left: 5%;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.shape-dots .dot {
    width: 12px;
    height: 12px;
    background: rgba(0,0,0,0.1);
    border-radius: 50%;
    animation: pulse-dot 3s ease-in-out infinite;
}

.shape-dots .dot:nth-child(1) { animation-delay: 0s; }
.shape-dots .dot:nth-child(2) { animation-delay: 0.3s; }
.shape-dots .dot:nth-child(3) { animation-delay: 0.6s; }
.shape-dots .dot:nth-child(4) { animation-delay: 0.9s; }
.shape-dots .dot:nth-child(5) { animation-delay: 1.2s; }
.shape-dots .dot:nth-child(6) { animation-delay: 1.5s; }

@keyframes pulse-dot {
    0%, 100% { 
        transform: scale(1);
        opacity: 0.3;
    }
    50% { 
        transform: scale(1.5);
        opacity: 0.8;
    }
}

.floating-line {
    position: absolute;
    height: 2px;
    background: linear-gradient(90deg, transparent, rgba(0,0,0,0.1), transparent);
    pointer-events: none;
    z-index: 1;
}

.line-1 {
    width: 200px;
    top: 25%;
    right: 10%;
    animation: slide-line 8s ease-in-out infinite;
}

.line-2 {
    width: 150px;
    bottom: 30%;
    left: 8%;
    animation: slide-line 10s ease-in-out infinite;
    animation-delay: 2s;
}

@keyframes slide-line {
    0%, 100% { 
        transform: translateX(0);
        opacity: 0.3;
    }
    50% { 
        transform: translateX(30px);
        opacity: 0.8;
    }
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes rotate-reverse {
    from { transform: rotate(360deg); }
    to { transform: rotate(0deg); }
}

@keyframes float-hero {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

/* Hero Content */
.hero-content {
    position: relative;
    z-index: 10;
}

.hero-badge {
    display: inline-block;
    background: white;
    padding: 12px 24px;
    border-radius: 50px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    margin-bottom: 30px;
    animation: float-hero 4s ease-in-out infinite;
}

.hero-badge span {
    font-size: 14px;
    font-weight: 600;
    color: #000;
}

.hero-title {
    font-size: 72px;
    font-weight: 800;
    color: #000;
    line-height: 1.1;
    margin-bottom: 24px;
    letter-spacing: -2px;
}

.hero-description {
    font-size: 20px;
    color: #666;
    line-height: 1.6;
    margin-bottom: 40px;
    max-width: 600px;
}

.hero-actions {
    display: flex;
    gap: 15px;
    margin-bottom: 60px;
    flex-wrap: wrap;
}

.hero-actions .btn-dark {
    padding: 16px 40px;
    background: #000;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s;
}

.hero-actions .btn-dark:hover {
    background: #333;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.hero-actions .btn-outline-dark {
    padding: 16px 40px;
    background: white;
    color: #000;
    border: 2px solid #000;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s;
}

.hero-actions .btn-outline-dark:hover {
    background: #000;
    color: white;
    transform: translateY(-3px);
}

/* Hero Stats */
.hero-stats {
    display: flex;
    gap: 50px;
    flex-wrap: wrap;
}

.stat-item {
    text-align: left;
}

.stat-item h4 {
    font-size: 48px;
    font-weight: 800;
    color: #000;
    margin-bottom: 5px;
}

.stat-item p {
    color: #666;
    font-size: 14px;
    font-weight: 500;
    margin: 0;
}

/* Floating Cards */
.hero-badge-security {
    position: absolute;
    top: 80px;
    right: 100px;
    background: white;
    padding: 18px 30px;
    border-radius: 50px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 12px;
    animation: float-hero 5s ease-in-out infinite;
    animation-delay: 0.5s;
    z-index: 5;
}

.hero-badge-icon {
    width: 28px;
    height: 28px;
    background: #000;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
    font-weight: bold;
}

/* Visual Elements */
.hero-visual-element {
    position: absolute;
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.1);
    z-index: 5;
}

.hero-visual-left {
    bottom: 150px;
    left: 80px;
    animation: float-hero 6s ease-in-out infinite;
    animation-delay: 1s;
}

.hero-visual-right {
    top: 180px;
    right: 150px;
    animation: float-hero 5s ease-in-out infinite;
    animation-delay: 2s;
}

.hero-visual-center {
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    animation: float-hero 7s ease-in-out infinite;
    animation-delay: 1.5s;
}

.hero-avatar-group {
    display: flex;
    gap: 15px;
}

.hero-avatar {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
    border: 3px solid white;
    border-radius: 50%;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.hero-icon-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.hero-icon-box {
    width: 50px;
    height: 50px;
    background: #f5f5f5;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

/* Card Stats */
.hero-card-stats {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    min-width: 150px;
}

.hero-card-stats .number {
    font-size: 32px;
    font-weight: 800;
    color: #000;
    margin-bottom: 5px;
}

.hero-card-stats .label {
    font-size: 13px;
    color: #666;
    font-weight: 500;
}

/* Progress bars decoration */
.hero-progress-decoration {
    position: absolute;
    bottom: 80px;
    right: 120px;
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 6px 30px rgba(0,0,0,0.1);
    animation: float-hero 6s ease-in-out infinite;
    animation-delay: 3s;
    z-index: 5;
}

.progress-bar-item {
    margin-bottom: 15px;
}

.progress-bar-item:last-child {
    margin-bottom: 0;
}

.progress-label {
    font-size: 12px;
    color: #666;
    margin-bottom: 5px;
    font-weight: 600;
}

.progress-bar-custom {
    height: 8px;
    background: #f5f5f5;
    border-radius: 10px;
    overflow: hidden;
    position: relative;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #000, #333);
    border-radius: 10px;
    animation: fill-progress 2s ease-out;
}

@keyframes fill-progress {
    from { width: 0; }
}

.number-badge-decoration {
    position: absolute;
    top: 140px;
    left: 60px;
    display: flex;
    gap: 10px;
    z-index: 5;
}

.number-badge {
    width: 50px;
    height: 50px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 20px;
    color: #000;
    animation: bounce-badge 2s ease-in-out infinite;
}

.number-badge:nth-child(1) { animation-delay: 0s; }
.number-badge:nth-child(2) { animation-delay: 0.2s; }
.number-badge:nth-child(3) { animation-delay: 0.4s; }

@keyframes bounce-badge {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

/* Responsive */
@media (max-width: 992px) {
    .hero-badge-security,
    .hero-visual-element,
    .hero-progress-decoration,
    .number-badge-decoration,
    .decorative-shape,
    .floating-line {
        display: none !important;
    }
    
    .circle-1, .circle-2, .circle-3, .circle-4 {
        display: none;
    }
}

@media (max-width: 768px) {
    .hero-professional {
        min-height: auto;
        padding: 80px 0 60px;
    }
    
    .hero-title {
        font-size: 42px;
        letter-spacing: -1px;
    }
    
    .hero-description {
        font-size: 18px;
    }
    
    .hero-actions {
        flex-direction: column;
    }
    
    .hero-actions .btn-dark,
    .hero-actions .btn-outline-dark {
        width: 100%;
    }
    
    .hero-stats {
        gap: 30px;
    }
    
    .stat-item h4 {
        font-size: 36px;
    }
}
</style>

<section class="hero-professional">
    <div class="grid-lines"></div>
    <div class="decorative-circle circle-1"></div>
    <div class="decorative-circle circle-2"></div>
    <div class="decorative-circle circle-3"></div>
    <div class="decorative-circle circle-4"></div>
    
    <div class="decorative-shape shape-square"></div>
    <div class="decorative-shape shape-triangle"></div>
    <div class="decorative-shape shape-dots">
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
    </div>
    
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-xl-7">
                <div class="hero-content">
                    <div class="hero-badge">
                        <span>
                            <i class="fas fa-shield-alt me-2"></i>Sistem Terintegrasi
                        </span>
                    </div>

                    <h1 class="hero-title">Stemba Parking</h1>

                    <p class="hero-description">
                        Sistem pendaftaran dan pengelolaan kendaraan pribadi siswa STEMBA
                        yang terpusat untuk menciptakan parkir sekolah yang tertib, aman,
                        dan terorganisir.
                    </p>

                    <div class="hero-actions">
                        <a href="register.php" class="btn btn-dark btn-lg">
                            Masuk Dashboard
                        </a>
                        <a href="login.php" class="btn btn-outline-dark btn-lg">
                            Alur Pendaftaran
                        </a>
                    </div>

                <div class="hero-stats">
                    <div class="stat-item">
                        <h4 class="count" data-target="50">0</h4>
                        <p>Kendaraan Terdaftar</p>
                    </div>
                    <div class="stat-item">
                        <h4 class="count" data-target="85" data-suffix="%">0</h4>
                        <p>Persetujuan</p>
                    </div>
                    <div class="stat-item">
                        <h4 class="count" data-target="24" data-suffix="/7">0</h4>
                        <p>Layanan</p>
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <section class="process-section py-5 bg-white">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="fw-bold">Alur Pendaftaran Kendaraan</h2>
                <p class="text-muted">Proses pendaftaran kendaraan siswa STEMBA</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="process-steps">
                        <div class="process-step">
                            <div class="step-number">
                                <span>1</span>
                            </div>
                            <div class="step-content">
                                <div class="step-icon">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                                <h5 class="fw-semibold"> Pembuatan</h5>
                                <p class="text-muted mb-0">
                                    Siswa mengisi data identitas diri dan kendaraan melalui formulir pendaftaran
                                </p>
                            </div>
                        </div>

                        <div class="process-step">
                            <div class="step-number">
                                <span>2</span>
                            </div>
                            <div class="step-content">
                                <div class="step-icon">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <h5 class="fw-semibold">Konfirmasi dari Kesiswaan dan MPK</h5>
                                <p class="text-muted mb-0">
                                    Pihak Kesiswaan dan MPK memverifikasi data dan memberikan persetujuan
                                    pendaftaran kendaraan.
                                </p>
                            </div>
                        </div>

                        <div class="process-step">
                            <div class="step-number">
                                <span>3</span>
                            </div>
                            <div class="step-content">
                                <div class="step-icon">
                                    <i class="fas fa-door-open"></i>
                                </div>
                                <h5 class="fw-semibold">Ambil stiker di Ruang Kesiswaan</h5>
                                <p class="text-muted mb-0">
                                    Siswa mengambil stiker kendaraan yang telah disetujui
                                    di Ruang Kesiswaan untuk ditempel pada kendaraannya.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="info-card mt-5">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <div class="info-icon">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                            </div>
                            <div class="col-md-10">
                                <h6 class="fw-semibold mb-2">Informasi Penting</h6>
                                <p class="mb-0">
                                    <strong>Waktu Pengambilan:</strong> Senin - Jumat, 07.00 - 15.00 WIB<br>
                                    <strong>Lokasi:</strong> Ruang Kesiswaan SMKN Negeri 7 Semarang<br>
                                    <strong>Kontak:</strong> Guru Kesiswaan (08XX-XXXX-XXXX)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-section bg-dark text-light pt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <img src="assets/img/logo-white.png" alt="SMK Negeri 7" width="50" height="53" class="me-3">
                            <div>
                                <h5 class="fw-bold text-white mb-0">SMK NEGERI 7</h5>
                                <small class="text-muted">Stemba Parking</small>
                            </div>
                        </div>
                        <p class="text-muted mb-3">
                            Sistem pendaftaran dan pengelolaan kendaraan pribadi siswa
                            untuk SMKN Negeri 7 Semarang yang tertib, aman, dan terorganisir.   
                        </p>
                        <div class="social-links">
                            <a href="https://www.facebook.com/smknegeri7semarang/?_rdc=1&_rdr#" class="social-link">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com/smknegeri7semarang" class="social-link">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://www.tiktok.com/@smknegeri7semarang" class="social-link">
                                <i class="fab fa-tiktok"></i>
                            </a>
                            <a href="https://www.youtube.com/@SMKNegeri7Semarang" class="social-link">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="https://www.linkedin.com/school/smk-negeri-7-semarang/" class="social-link">
                                <i class="fab fa-linkedin"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="text-white fw-semibold mb-3">Quick Links</h6>
                    <ul class="footer-links list-unstyled">
                        <li class="mb-2">
                            <a href="index.php" class="text-decoration-none">
                                <i class="fas fa-chevron-right me-2 small"></i>Beranda
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="#laporan" class="text-decoration-none">
                                <i class="fas fa-chevron-right me-2 small"></i>Laporan
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="login.php" class="text-decoration-none">
                                <i class="fas fa-chevron-right me-2 small"></i>Login
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="register.php" class="text-decoration-none">
                                <i class="fas fa-chevron-right me-2 small"></i>Daftar
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-semibold mb-3">Kontak Kami</h6>
                    <div class="contact-info">
                        <div class="contact-item d-flex align-items-start mb-3">
                            <i class="fas fa-map-marker-alt text-primary mt-1 me-3"></i>
                            <div>
                                <p class="mb-0 small">
                                    Jl. Simpang Lima No.1, RT.02/RW.01, Mugassari,
                                    Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50249
                                </p>
                            </div>
                        </div>
                        <div class="contact-item d-flex align-items-center mb-3">
                            <i class="fas fa-phone text-primary me-3"></i>
                            <span class="small">(024) 8311532</span>
                        </div>
                        <div class="contact-item d-flex align-items-center mb-3">
                            <i class="fas fa-envelope text-primary me-3"></i>
                            <span class="small">admin@smkn7semarang.sch.id</span>
                        </div>
                        <div class="contact-item d-flex align-items-center">
                            <i class="fas fa-clock text-primary me-3"></i>
                            <span class="small">Senin - Jumat: 07.00 - 15.00</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-semibold mb-3">Statistik</h6>
                    <div class="stats-grid">
                        <div class="stat-item text-center p-3 bg-dark border border-secondary rounded mb-3">
                            <h4 class="text-primary mb-1">50+</h4>
                            <small class="text-muted">Laporan Aktif</small>
                        </div>
                        <div class="stat-item text-center p-3 bg-dark border border-secondary rounded mb-3">
                            <h4 class="text-success mb-1">85%</h4>
                            <small class="text-muted">Rate Berhasil</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom border-top border-secondary pt-4 mt-4">
                <div class="row">
                    <div class="col-12 text-center">
                        <p class="mb-2 small">
                            &copy; 2025 SMKN Negeri 7 Semarang. All rights reserved. Powered by Iqbalpra.
                        </p>
                    </div>
                </div>
            </div>

        </div>
        </div>
        </div>
    </footer>
    <script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll(".count");

    const animateCounter = (counter) => {
        const target = +counter.dataset.target;
        const suffix = counter.dataset.suffix || "";
        let current = 0;
        const increment = target / 300;

        const update = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.ceil(current) + suffix;
                requestAnimationFrame(update);
            } else {
                counter.textContent = target + suffix;
            }
        };

        update();
    };

    const observer = new IntersectionObserver(
        entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.6 }
    );

    counters.forEach(counter => observer.observe(counter));
});
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>