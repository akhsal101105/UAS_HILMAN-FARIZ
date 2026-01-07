<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Rapor Sekolah - SMAN 10 Palembang</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container landing-page">
        <!-- Header -->
        <header class="header">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                <h1>Sistem Rapor Digital</h1>
            </div>
            <nav>
                <a href="#tentang">Tentang</a>
                <a href="#fitur">Fitur</a>
                <a href="#kontak">Kontak</a>
                <a href="login.php" class="btn-login">Masuk</a>
            </nav>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h2>Selamat Datang di Sistem Pengelolaan Rapor Sekolah</h2>
                <p>Sistem digital untuk mengelola nilai siswa, mencetak rapor, dan memantau perkembangan akademik dengan mudah dan efisien.</p>
                <div class="hero-buttons">
                    <a href="login.php" class="btn-primary">Masuk ke Sistem</a>
                    <a href="#demo" class="btn-secondary">Lihat Demo</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://cdn.pixabay.com/photo/2016/11/14/03/16/book-1822474_1280.jpg" alt="Sistem Rapor Digital">
            </div>
        </section>

        <!-- Fitur Section -->
        <section class="features" id="fitur">
            <h2>Fitur Utama Sistem</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <i class="fas fa-users"></i>
                    <h3>Manajemen Siswa</h3>
                    <p>Kelola data siswa dengan lengkap termasuk biodata dan informasi kelas.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-book-open"></i>
                    <h3>Manajemen Mata Pelajaran</h3>
                    <p>Atur mata pelajaran, KKM, dan kategori pelajaran dengan mudah.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Input Nilai</h3>
                    <p>Input nilai harian, UTS, dan UAS dengan sistem perhitungan otomatis.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-print"></i>
                    <h3>Cetak Rapor</h3>
                    <p>Cetak rapor siswa dengan tampilan profesional dan rapi.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-user-tie"></i>
                    <h3>Manajemen Guru</h3>
                    <p>Kelola data guru dan mata pelajaran yang diampu.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-calculator"></i>
                    <h3>Perhitungan Nilai</h3>
                    <p>Perhitungan otomatis nilai akhir dengan bobot yang dapat disesuaikan.</p>
                </div>
            </div>
        </section>

        <!-- Tentang Sistem -->
        <section class="about" id="tentang">
            <h2>Tentang Sistem Ini</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>Sistem Rapor Digital ini dikembangkan untuk mempermudah sekolah dalam mengelola nilai siswa dan mencetak rapor secara otomatis. Sistem ini menggunakan teknologi web-based sehingga dapat diakses dari mana saja.</p>
                    <p>Dengan sistem ini, guru dapat dengan mudah menginput nilai, wali kelas dapat mencetak rapor, dan kepala sekolah dapat memantau perkembangan akademik siswa secara keseluruhan.</p>
                </div>
                <div class="about-stats">
                    <div class="stat">
                        <h3>5+</h3>
                        <p>Form Pengelolaan</p>
                    </div>
                    <div class="stat">
                        <h3>100%</h3>
                        <p>Native PHP & MySQL</p>
                    </div>
                    <div class="stat">
                        <h3>24/7</h3>
                        <p>Akses Sistem</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer" id="kontak">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Sistem Rapor Sekolah</h3>
                    <p>SMAN 10 Palembang</p>
                    <p>Jl. Pendidikan No. 123, Kota Pintar</p>
                </div>
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <p><i class="fas fa-phone"></i> (021) 1234-5678</p>
                    <p><i class="fas fa-envelope"></i> info@sman1cerdas.sch.id</p>
                </div>
                <div class="footer-section">
                    <h3>Pengembang</h3>
                    <p>Sistem ini dikembangkan dengan PHP Native, MySQL, HTML, dan CSS untuk memenuhi kebutuhan administrasi sekolah.</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 Sistem Rapor Sekolah. Semua hak dilindungi.</p>
            </div>
        </footer>
    </div>
</body>
</html>