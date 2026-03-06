<section class="hero-header d-flex align-items-center justify-content-center text-center text-white mb-5 shadow-sm" style="
    background: linear-gradient(rgba(13, 110, 253, 0.7), rgba(0, 66, 165, 0.7)), 
    url('https://images.unsplash.com/photo-1576091160550-2173dbc999ef?q=80&w=2070&auto=format&fit=crop'); 
    background-size: cover; 
    background-position: center; 
    min-height: 400px;
    width: 100%;">
    
    <div class="container" data-aos="zoom-in">
        <h1 class="fw-bold display-3 mb-3 text-shadow">Tentang Kami</h1>
        <p class="lead fw-normal mx-auto text-shadow" style="max-width: 800px;">
            Bergabunglah dengan tim Techno Medic dan jadilah bagian dari transformasi layanan kesehatan digital masa depan.
        </p>
        <p class="opacity-75 text-shadow">Mengenal lebih dekat PT. Indo Techno Medic</p>
    </div>
</section>

<div class="container mb-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6" data-aos="fade-right">
            <h2 class="fw-bold text-primary mb-4 border-start border-4 border-primary ps-3">Profil Perusahaan</h2>
            <p class="text-muted lh-lg">
                <strong>PT. Indo Techno Medic</strong> adalah perusahaan teknologi informasi yang berdedikasi tinggi dalam menyediakan solusi digital inovatif, khususnya di bidang kesehatan. Kami percaya bahwa teknologi dapat mempercepat dan mempermudah akses layanan medis bagi seluruh lapisan masyarakat.
            </p>
            <p class="text-muted lh-lg">
                Berlokasi di Yogyakarta, kami terus berkembang melalui riset dan pengembangan yang berfokus pada kebutuhan pengguna, integritas data, dan keamanan sistem.
            </p>
        </div>
        <div class="col-lg-6" data-aos="zoom-in">
            <div class="p-4 bg-light rounded-4 shadow-sm border border-2 border-white text-center">
                <i class="bi bi-buildings-fill display-1 text-primary mb-3"></i>
                <h5 class="fw-bold mb-0">Solusi Digital Kesehatan</h5>
                <small class="text-muted">Inovasi Tanpa Henti untuk Indonesia</small>
            </div>
        </div>
    </div>

    <hr class="my-5 opacity-25">

    <div class="row g-4">
        <div class="col-md-6" data-aos="fade-up">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
                <div class="icon-circle bg-primary text-white mb-4">
                    <i class="bi bi-eye-fill fs-3"></i>
                </div>
                <h4 class="fw-bold">Visi Kami</h4>
                <p class="text-muted">Menjadi perusahaan teknologi kesehatan terdepan di Indonesia yang memberikan dampak positif melalui transformasi digital yang inklusif dan berkelanjutan.</p>
            </div>
        </div>
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
                <div class="icon-circle bg-success text-white mb-4">
                    <i class="bi bi-rocket-takeoff-fill fs-3"></i>
                </div>
                <h4 class="fw-bold">Misi Kami</h4>
                <ul class="text-muted ps-3">
                    <li>Mengembangkan sistem informasi medis yang aman dan efisien.</li>
                    <li>Meningkatkan kualitas SDM melalui teknologi digital.</li>
                    <li>Memberikan layanan purna jual terbaik bagi mitra kami.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling Header Background */
    .hero-header {
        position: relative;
        overflow: hidden;
    }

    .text-shadow {
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
    }

    /* CSS Tambahan Kamu */
    .icon-circle {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
    }
    
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-10px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.1) !important;
    }

    .border-start {
        border-width: 6px !important;
    }
</style>

<section id="karir" class="py-5 bg-white">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="zoom-in">
                
                <div class="mb-3">
                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(13, 110, 253, 0.1); color: #0d6efd; font-weight: 700;">
                        WE ARE HIRING!
                    </span>
                </div>

                <h2 class="fw-bold mb-3" style="color: #1a1a1a; font-size: 2.8rem; letter-spacing: -1px;">
                    Kesempatan Berkarir
                </h2>
                
                <p class="text-muted fs-5 mb-5 mx-auto" style="max-width: 600px; line-height: 1.8;">
                    Bergabunglah bersama kami di <span class="text-dark fw-bold">PT. Indo Techno Medic</span> yang penuh semangat, inovasi, dan peluang tak terbatas untuk masa depan kesehatan Indonesia.
                </p>

                <div class="career-cta">
                    <a href="<?php echo base_url('index.php/home/lowongan'); ?>" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold shadow-lg">
                        <i class="bi bi-briefcase me-2"></i> Lihat Lowongan Kerja
                    </a>

                <p class="mt-4 text-muted small">
                    <i class="bi bi-info-circle me-1"></i> Update terakhir: 2026
                </p>

            </div>
        </div>
    </div>
</section>

<style>
    /* Dasar Putih Murni */
    #karir {
        background-color: #ffffff !important;
        position: relative;
    }

    /* Efek Tombol Karir */
    .career-button {
        background: linear-gradient(45deg, #0d6efd, #004dc7);
        border: none;
        transition: all 0.3s ease;
        font-size: 1.1rem;
    }

    .career-button:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(13, 110, 253, 0.3) !important;
        background: linear-gradient(45deg, #004dc7, #0d6efd);
    }

    /* Dekorasi Halus di Background (Opsional, tetap putih tapi elegan) */
    #karir::before {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(13, 110, 253, 0.03) 0%, rgba(255,255,255,0) 70%);
        top: -50px;
        left: -50px;
        z-index: 0;
    }

    @media (max-width: 768px) {
        #karir h2 { font-size: 2.2rem; }
        .career-button { width: 100%; }
    }
</style>