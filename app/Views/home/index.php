<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Digital MoU Repository</title>

    <!-- Font Futuristik -->
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;600;700&family=Orbitron:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'white-primary': '#ffffff',
                        'black-secondary': '#000000',
                        'gray-description': '#6b7280',
                    },
                    fontFamily: {
                        'exo': ['Exo 2', 'sans-serif'],
                        'orbitron': ['Orbitron', 'sans-serif'],
                    },
                    animation: {
                        'count-up': 'countUp 2s ease-out forwards'
                    },
                    backdropBlur: {
                        xs: '2px',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes countUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        html {
            scroll-behavior: smooth;
        }

        .stat-number {
            counter-reset: count;
        }

        .stat-number::after {
            content: counter(count) "+";
            animation: countUp 2s ease-out forwards;
        }
    </style>
</head>

<body class="font-exo bg-white-primary text-black-secondary min-h-screen relative overflow-x-hidden leading-relaxed">
    <!-- Header & Navigation -->
    <header class="p-6 sticky top-0 z-[1000] bg-[rgba(255,255,255,0.8)] backdrop-blur-sm border-b border-black-secondary/10">
        <nav class="flex justify-between items-center max-w-6xl mx-auto px-8">
            <div class="flex items-center">
                <a href="#beranda" class="font-orbitron text-3xl font-bold text-black-secondary tracking-wider">DIGITAL MoU</a>
            </div>

            <ul class="nav-menu flex flex-col md:flex-row list-none gap-2 md:gap-7 fixed md:static top-24 left-0 w-full h-[calc(100vh-6rem)] bg-white-primary p-8 md:p-0 md:h-auto md:w-auto md:bg-transparent z-50 transition-transform duration-300 ease-in-out translate-x-full md:translate-x-0">
                <li class="relative w-full md:w-auto"><a href="#beranda" class="text-black-secondary/80 no-underline font-medium py-2 border-b-2 border-transparent hover:text-black-secondary hover:border-black-secondary transition-colors duration-300 active:text-black-secondary active:border-black-secondary block md:inline-block w-full text-left md:text-center">Beranda</a></li>
                <li class="relative w-full md:w-auto"><a href="#program" class="text-black-secondary/80 no-underline font-medium py-2 border-b-2 border-transparent hover:text-black-secondary hover:border-black-secondary transition-colors duration-300 block md:inline-block w-full text-left md:text-center">Program</a></li>
                <li class="relative w-full md:w-auto"><a href="#dokumen" class="text-black-secondary/80 no-underline font-medium py-2 border-b-2 border-transparent hover:text-black-secondary hover:border-black-secondary transition-colors duration-300 block md:inline-block w-full text-left md:text-center">Dokumen</a></li>
                <li class="relative w-full md:w-auto"><a href="#pengajuan" class="text-black-secondary/80 no-underline font-medium py-2 border-b-2 border-transparent hover:text-black-secondary hover:border-black-secondary transition-colors duration-300 block md:inline-block w-full text-left md:text-center">Pengajuan</a></li>
                <li class="relative w-full md:w-auto"><a href="#kontak" class="text-black-secondary/80 no-underline font-medium py-2 border-b-2 border-transparent hover:text-black-secondary hover:border-black-secondary transition-colors duration-300 block md:inline-block w-full text-left md:text-center">Kontak</a></li>
                <li class="relative w-full md:w-auto mt-4 md:mt-0"><a href="/auth/login" class="bg-black-secondary text-white-primary px-6 py-2 rounded-full no-underline font-semibold transition-all duration-300 shadow-[0_0_15px_rgba(0,0,0,0.3)] hover:-translate-y-0.5 hover:shadow-[0_0_25px_rgba(0,0,0,0.5)] block md:inline-block w-full md:w-auto text-center">Login</a></li>
            </ul>

            <button class="mobile-menu-btn md:hidden bg-transparent border-none text-black-secondary text-2xl cursor-pointer" aria-label="Toggle menu">
                <i class="fas fa-bars"></i>
            </button>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="beranda" class="py-16 px-8 max-w-6xl mx-auto flex flex-col md:flex-row items-center md:items-start min-h-[80vh] text-center md:text-left">
        <div class="flex-1 pr-0 md:pr-8 mb-12 md:mb-0" data-aos="fade-right" data-aos-duration="1000">
            <h1 class="text-4xl md:text-6xl font-black mb-6 leading-tight">
                Kelola Dokumen <span class="text-black-secondary">MoU & Kerjasama</span> dengan Efisien
            </h1>
            <p class="text-lg text-gray-description mb-8 max-w-xl">
                Sistem repository digital dengan tampilan futuristik untuk mengelola, melacak,
                dan memantau semua dokumen kerjasama institusi Anda di satu tempat.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 mt-8 justify-center md:justify-start">
                <a href="#pengajuan" class="bg-black-secondary text-white-primary px-8 py-4 rounded-full no-underline font-semibold transition-all duration-300 shadow-[0_0_15px_rgba(0,0,0,0.3)] hover:-translate-y-1 hover:shadow-[0_0_25px_rgba(0,0,0,0.5)] self-start">Pengajuan Kerjasama</a>
                <a href="#program" class="bg-transparent text-black-secondary px-8 py-4 rounded-full no-underline font-semibold transition-all duration-300 border-2 border-black-secondary hover:bg-black-secondary/10 hover:-translate-y-1 self-start">Lihat Program</a>
            </div>
        </div>

        <div class="flex-1 text-center relative" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=2070&auto=format&fit=crop" alt="Ilustrasi Kerjasama Digital" class="max-w-full rounded-3xl shadow-2xl shadow-black/50">
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 px-8 max-w-6xl mx-auto" data-aos="fade-up" data-aos-duration="1000">
        <h2 class="text-center text-4xl md:text-5xl mb-4 text-black-secondary font-bold" data-aos="fade-down">Fitur Unggulan</h2>
        <p class="text-center text-lg text-gray-description max-w-2xl mx-auto mb-12" data-aos="fade-up" data-aos-delay="100">Kami menyediakan solusi lengkap untuk manajemen dokumen kerjasama</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-[rgba(255,255,255,0.6)] backdrop-blur-xl rounded-2xl border border-black-secondary/10 shadow-2xl shadow-black/30 p-8 text-center transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_40px_rgba(0,0,0,0.25)] hover:border-black-secondary/30" data-aos="fade-up" data-aos-delay="100">
                <div class="text-6xl text-black-secondary mb-6">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="text-2xl mb-4 text-black-secondary">Pencarian Canggih</h3>
                <p class="text-gray-description">
                    Temukan dokumen MoU dengan cepat menggunakan fitur pencarian canggih
                    berdasarkan kata kunci, kategori, atau periode waktu.
                </p>
            </div>

            <div class="bg-[rgba(255,255,255,0.6)] backdrop-blur-xl rounded-2xl border border-black-secondary/10 shadow-2xl shadow-black/30 p-8 text-center transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_40px_rgba(0,0,0,0.25)] hover:border-black-secondary/30" data-aos="fade-up" data-aos-delay="200">
                <div class="text-6xl text-black-secondary mb-6">
                    <i class="fas fa-bell"></i>
                </div>
                <h3 class="text-2xl mb-4 text-black-secondary">Notifikasi Otomatis</h3>
                <p class="text-gray-description">
                    Dapatkan pemberitahuan otomatis ketika masa berlaku MoU akan berakhir
                    untuk perpanjangan tepat waktu.
                </p>
            </div>

            <div class="bg-[rgba(255,255,255,0.6)] backdrop-blur-xl rounded-2xl border border-black-secondary/10 shadow-2xl shadow-black/30 p-8 text-center transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_40px_rgba(0,0,0,0.25)] hover:border-black-secondary/30" data-aos="fade-up" data-aos-delay="300">
                <div class="text-6xl text-black-secondary mb-6">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="text-2xl mb-4 text-black-secondary">Analitik & Pelaporan</h3>
                <p class="text-gray-description">
                    Analisis data kerjasama dengan visualisasi interaktif untuk pengambilan
                    keputusan yang lebih baik.
                </p>
            </div>
        </div>
    </section>

    <!-- Program Section -->
    <section id="program" class="py-20 px-8 bg-[rgba(255,255,255,0.5)]" data-aos="fade-up" data-aos-duration="1000">
        <h2 class="text-center text-4xl md:text-5xl mb-4 text-black-secondary font-bold" data-aos="fade-down">Program Terbaru</h2>
        <p class="text-center text-lg text-gray-description max-w-2xl mx-auto mb-12" data-aos="fade-up" data-aos-delay="100">Update terbaru seputar program kerjasama dan kegiatan institusi</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <?php foreach ($programs as $program): ?>
                <div class="overflow-hidden rounded-2xl bg-[rgba(255,255,255,0.6)] backdrop-blur-xl border border-black-secondary/10 shadow-2xl shadow-black/30" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-6">
                        <span class="text-black-secondary text-sm mb-2 inline-flex items-center"><i class="fas fa-calendar-alt mr-2"></i> <?= date('d M Y', strtotime($program['created_at'])) ?></span>
                        <h3 class="text-2xl mb-4 text-black-secondary"><?= esc($program['nama_program']) ?></h3>
                        <p class="text-gray-description mb-6">
                            <?= esc(substr($program['deskripsi_program'], 0, 150)) ?>...
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($programs)): ?>
                <div class="col-span-full text-center text-gray-description">Belum ada program tersedia.</div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 px-8 max-w-6xl mx-auto" data-aos="fade-up" data-aos-duration="1000">
        <h2 class="text-center text-4xl md:text-5xl mb-4 text-black-secondary font-bold" data-aos="fade-down">Dalam Angka</h2>
        <p class="text-center text-lg text-gray-description max-w-2xl mx-auto mb-12" data-aos="fade-up" data-aos-delay="100">Pencapaian kerjasama institusi hingga saat ini</p>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center stats-section">
            <div class="bg-[rgba(255,255,255,0.6)] backdrop-blur-xl rounded-2xl border border-black-secondary/10 shadow-2xl shadow-black/30 py-8 stat-number" data-aos="fade-up" data-aos-delay="100" data-count="<?= $stats['dokumen_mou'] ?>">
                <div class="text-5xl font-black mb-2 text-black-secondary">0</div>
                <div class="text-gray-description text-lg">Dokumen MoU</div>
            </div>

            <div class="bg-[rgba(255,255,255,0.6)] backdrop-blur-xl rounded-2xl border border-black-secondary/10 shadow-2xl shadow-black/30 py-8 stat-number" data-aos="fade-up" data-aos-delay="200" data-count="<?= $stats['mitra_kerjasama'] ?>">
                <div class="text-5xl font-black mb-2 text-black-secondary">0</div>
                <div class="text-gray-description text-lg">Mitra Kerjasama</div>
            </div>

            <div class="bg-[rgba(255,255,255,0.6)] backdrop-blur-xl rounded-2xl border border-black-secondary/10 shadow-2xl shadow-black/30 py-8 stat-number" data-aos="fade-up" data-aos-delay="300" data-count="<?= $stats['bidang_kerjasama'] ?>">
                <div class="text-5xl font-black mb-2 text-black-secondary">0</div>
                <div class="text-gray-description text-lg">Bidang Kerjasama</div>
            </div>

            <div class="bg-[rgba(255,255,255,0.6)] backdrop-blur-xl rounded-2xl border border-black-secondary/10 shadow-2xl shadow-black/30 py-8" data-aos="fade-up" data-aos-delay="400">
                <div class="text-5xl font-black mb-2 text-black-secondary"><?= $stats['tahun_pengalaman'] ?>+</div>
                <div class="text-gray-description text-lg">Tahun Pengalaman</div>
            </div>
        </div>
    </section>

    <!-- Dokumen Section -->
    <section id="dokumen" class="py-20 px-8 max-w-6xl mx-auto" data-aos="fade-up" data-aos-duration="1000">
        <h2 class="text-center text-4xl md:text-5xl mb-4 text-black-secondary font-bold" data-aos="fade-down">Dokumen Terbaru</h2>
        <p class="text-center text-lg text-gray-description max-w-2xl mx-auto mb-12" data-aos="fade-up" data-aos-delay="100">Dokumen kerjasama terkini yang tersedia di repository kami.</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($dokumens as $dokumen): ?>
                <div class="bg-[rgba(255,255,255,0.6)] backdrop-blur-xl rounded-2xl border border-black-secondary/10 shadow-2xl shadow-black/30 p-8 text-center" data-aos="fade-up" data-aos-delay="100">
                    <i class="fas fa-file-pdf text-6xl text-black-secondary mb-4"></i>
                    <h3 class="text-xl text-black-secondary mb-2"><?= esc($dokumen['nama_file']) ?></h3>
                    <p class="text-gray-description mb-4">Uploaded: <?= date('d M Y', strtotime($dokumen['created_at'])) ?></p>
                    <a href="<?= base_url('/' . $dokumen['path_file']) ?>" class="bg-black-secondary text-white-primary px-4 py-2 rounded-full no-underline font-semibold transition-all duration-300 shadow-[0_0_15px_rgba(0,0,0,0.3)] hover:-translate-y-0.5 hover:shadow-[0_0_25px_rgba(0,0,0,0.5)]">Download</a>
                </div>
            <?php endforeach; ?>
            <?php if (empty($dokumens)): ?>
                <div class="col-span-full text-center text-gray-description">Belum ada dokumen tersedia.</div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Form Pengajuan Kerjasama Section -->
    <section id="pengajuan" class="py-20 px-8 bg-[rgba(255,255,255,0.5)]" data-aos="fade-up" data-aos-duration="1000">
        <h2 class="text-center text-4xl md:text-5xl mb-4 text-black-secondary font-bold" data-aos="fade-down">Pengajuan Kerjasama</h2>
        <p class="text-center text-lg text-gray-description max-w-2xl mx-auto mb-12" data-aos="fade-up" data-aos-delay="100">Ajukan proposal kerjasama Anda melalui form di bawah ini. Tim kami akan meninjau dan menghubungi Anda segera.</p>

        <div class="max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-500/20 border border-green-500/50 text-green-300 p-4 rounded-xl mb-6 text-center">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-500/20 border border-red-500/50 text-red-300 p-4 rounded-xl mb-6 text-center">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('home/store') ?>" method="post" class="space-y-6 bg-[rgba(255,255,255,0.6)] backdrop-blur-xl rounded-2xl border border-black-secondary/10 shadow-2xl shadow-black/30 p-8">
                <?= csrf_field() ?>

                <div>
                    <label for="nama" class="block text-sm font-medium text-black-secondary mb-2">Nama Lengkap <span class="text-black-secondary">*</span></label>
                    <input type="text" id="nama" name="nama" value="<?= old('nama') ?>" class="w-full px-4 py-3 bg-transparent border border-black-secondary/20 rounded-xl text-black-secondary placeholder-gray-description focus:border-black-secondary focus:outline-none transition-colors" placeholder="Masukkan nama lengkap Anda" required>
                    <?php if ($errors = session()->getFlashdata('errors')): ?>
                        <?php if (isset($errors['nama'])): ?><p class="text-red-300 text-sm mt-1"><?= $errors['nama'] ?></p><?php endif; ?>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-black-secondary mb-2">Email <span class="text-black-secondary">*</span></label>
                    <input type="email" id="email" name="email" value="<?= old('email') ?>" class="w-full px-4 py-3 bg-transparent border border-black-secondary/20 rounded-xl text-black-secondary placeholder-gray-description focus:border-black-secondary focus:outline-none transition-colors" placeholder="Masukkan alamat email Anda" required>
                    <?php if ($errors = session()->getFlashdata('errors')): ?>
                        <?php if (isset($errors['email'])): ?><p class="text-red-300 text-sm mt-1"><?= $errors['email'] ?></p><?php endif; ?>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="instansi" class="block text-sm font-medium text-black-secondary mb-2">Instansi/Perusahaan <span class="text-black-secondary">*</span></label>
                    <input type="text" id="instansi" name="instansi" value="<?= old('instansi') ?>" class="w-full px-4 py-3 bg-transparent border border-black-secondary/20 rounded-xl text-black-secondary placeholder-gray-description focus:border-black-secondary focus:outline-none transition-colors" placeholder="Masukkan nama instansi/perusahaan" required>
                    <?php if ($errors = session()->getFlashdata('errors')): ?>
                        <?php if (isset($errors['instansi'])): ?><p class="text-red-300 text-sm mt-1"><?= $errors['instansi'] ?></p><?php endif; ?>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-black-secondary mb-2">Deskripsi Pengajuan <span class="text-black-secondary">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" class="w-full px-4 py-3 bg-transparent border border-black-secondary/20 rounded-xl text-black-secondary placeholder-gray-description focus:border-black-secondary focus:outline-none transition-colors" placeholder="Jelaskan secara singkat tentang pengajuan kerjasama Anda (minimal 10 karakter)"><?= old('deskripsi') ?></textarea>
                    <?php if ($errors = session()->getFlashdata('errors')): ?>
                        <?php if (isset($errors['deskripsi'])): ?><p class="text-red-300 text-sm mt-1"><?= $errors['deskripsi'] ?></p><?php endif; ?>
                    <?php endif; ?>
                </div>

                <button type="submit" class="w-full bg-black-secondary text-white-primary py-4 rounded-xl font-semibold transition-all duration-300 shadow-[0_0_15px_rgba(0,0,0,0.3)] hover:-translate-y-0.5 hover:shadow-[0_0_25px_rgba(0,0,0,0.5)]">Kirim Pengajuan</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak" class="py-16 px-8 bg-[rgba(248,249,250,0.8)] border-t border-black-secondary/10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 max-w-6xl mx-auto">
            <div>
                <div class="font-orbitron text-4xl font-bold text-black-secondary mb-4">DIGITAL MoU</div>
                <p class="text-gray-description mb-6">
                    Sistem repository digital untuk manajemen dokumen MoU dan kerjasama
                    dengan tampilan futuristik dan fitur lengkap.
                </p>
                <div class="flex gap-4">
                    <a href="https://www.facebook.com/PoliteknikNegeriSriwijaya" class="flex items-center justify-center w-10 h-10 rounded-full bg-black-secondary/10 text-black-secondary no-underline transition-all duration-300 hover:bg-black-secondary hover:text-white-primary hover:-translate-y-0.5"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/polsriofficial" class="flex items-center justify-center w-10 h-10 rounded-full bg-black-secondary/10 text-black-secondary no-underline transition-all duration-300 hover:bg-black-secondary hover:text-white-primary hover:-translate-y-0.5"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/polsriofficial" class="flex items-center justify-center w-10 h-10 rounded-full bg-black-secondary/10 text-black-secondary no-underline transition-all duration-300 hover:bg-black-secondary hover:text-white-primary hover:-translate-y-0.5"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="flex items-center justify-center w-10 h-10 rounded-full bg-black-secondary/10 text-black-secondary no-underline transition-all duration-300 hover:bg-black-secondary hover:text-white-primary hover:-translate-y-0.5"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div>
                <h3 class="text-xl text-black-secondary mb-6 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-12 after:h-0.5 after:bg-black-secondary">Tautan Cepat</h3>
                <ul class="list-none space-y-3">
                    <li><a href="#beranda" class="text-gray-description no-underline transition-all duration-300 flex items-center hover:text-black-secondary hover:translate-x-1"><i class="fas fa-chevron-right mr-2 text-black-secondary w-5"></i> Beranda</a></li>
                    <li><a href="#program" class="text-gray-description no-underline transition-all duration-300 flex items-center hover:text-black-secondary hover:translate-x-1"><i class="fas fa-chevron-right mr-2 text-black-secondary w-5"></i> Program</a></li>
                    <li><a href="#dokumen" class="text-gray-description no-underline transition-all duration-300 flex items-center hover:text-black-secondary hover:translate-x-1"><i class="fas fa-chevron-right mr-2 text-black-secondary w-5"></i> Dokumen</a></li>
                    <li><a href="#pengajuan" class="text-gray-description no-underline transition-all duration-300 flex items-center hover:text-black-secondary hover:translate-x-1"><i class="fas fa-chevron-right mr-2 text-black-secondary w-5"></i> Pengajuan</a></li>
                    <li><a href="#kontak" class="text-gray-description no-underline transition-all duration-300 flex items-center hover:text-black-secondary hover:translate-x-1"><i class="fas fa-chevron-right mr-2 text-black-secondary w-5"></i> Kontak</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xl text-black-secondary mb-6 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-12 after:h-0.5 after:bg-black-secondary">Layanan Kami</h3>
                <ul class="list-none space-y-3">
                    <li><a href="#" class="text-gray-description no-underline transition-all duration-300 flex items-center hover:text-black-secondary hover:translate-x-1"><i class="fas fa-chevron-right mr-2 text-black-secondary w-5"></i> Repository MoU</a></li>
                    <li><a href="#" class="text-gray-description no-underline transition-all duration-300 flex items-center hover:text-black-secondary hover:translate-x-1"><i class="fas fa-chevron-right mr-2 text-black-secondary w-5"></i> Manajemen Kerjasama</a></li>
                    <li><a href="#" class="text-gray-description no-underline transition-all duration-300 flex items-center hover:text-black-secondary hover:translate-x-1"><i class="fas fa-chevron-right mr-2 text-black-secondary w-5"></i> Pelaporan</a></li>
                    <li><a href="#" class="text-gray-description no-underline transition-all duration-300 flex items-center hover:text-black-secondary hover:translate-x-1"><i class="fas fa-chevron-right mr-2 text-black-secondary w-5"></i> Notifikasi</a></li>
                    <li><a href="#" class="text-gray-description no-underline transition-all duration-300 flex items-center hover:text-black-secondary hover:translate-x-1"><i class="fas fa-chevron-right mr-2 text-black-secondary w-5"></i> Analitik</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xl text-black-secondary mb-6 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-12 after:h-0.5 after:bg-black-secondary">Kontak Kami</h3>
                <ul class="list-none space-y-4">
                    <li class="flex items-start"><i class="fas fa-map-marker-alt text-black-secondary mr-4 mt-1"></i><span>Jl. Srijaya Negara Bukit Besar, Palembang, Sumatera Selatan Indonesia 30139</span></li>
                    <li class="flex items-start"><i class="fas fa-phone text-black-secondary mr-4 mt-1"></i><span>62711 353414</span></li>
                    <li class="flex items-start"><i class="fas fa-fax text-black-secondary mr-4 mt-1"></i><span>62711 355918</span></li>
                    <li class="flex items-start"><i class="fas fa-envelope text-black-secondary mr-4 mt-1"></i><span>info@kerjasama.polsri.ac.id</span></li>
                </ul>
            </div>
        </div>

        <div class="text-center pt-8 mt-12 border-t border-black-secondary/10 text-gray-description">
            &copy; 2023 Digital MoU Repository. Hak Cipta Dilindungi.
        </div>
    </footer>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Inisialisasi AOS
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 1000,
                once: true
            });

            // Mobile menu toggle
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            const navMenu = document.querySelector('.nav-menu');
            let isOpen = false;

            if (mobileMenuBtn && navMenu) {
                mobileMenuBtn.addEventListener('click', function() {
                    isOpen = !isOpen;
                    if (isOpen) {
                        navMenu.classList.remove('translate-x-full');
                        mobileMenuBtn.innerHTML = '<i class="fas fa-times"></i>';
                    } else {
                        navMenu.classList.add('translate-x-full');
                        mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                    }
                });
            }

            // Close mobile menu when clicking a link
            const navLinks = document.querySelectorAll('.nav-menu a');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    navMenu.classList.add('translate-x-full');
                    isOpen = false;
                    mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                });
            });

            // Animate counters on scroll
            const statsSections = document.querySelectorAll('.py-20.max-w-6xl.mx-auto');
            const statsSection = statsSections[2]; // Stats section (index 2, setelah hero, features, program)
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counters = entry.target.querySelectorAll('.stat-number');
                        counters.forEach(counter => {
                            const target = parseInt(counter.dataset.count);
                            const current = {
                                value: 0
                            };
                            const increment = target / 100;
                            const timer = setInterval(() => {
                                current.value += increment;
                                if (current.value >= target) {
                                    current.value = target;
                                    clearInterval(timer);
                                }
                                counter.querySelector('div').textContent = Math.floor(current.value);
                            }, 20);
                        });
                        observer.unobserve(entry.target); // Hanya animate sekali
                    }
                });
            });
            if (statsSection) {
                observer.observe(statsSection);
            }
        });
    </script>
</body>

</html>