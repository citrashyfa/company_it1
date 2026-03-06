<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    /* Slider Animasi (TETAP) */
    .logos-slider { overflow: hidden; padding: 30px 0; white-space: nowrap; position: relative; }
    .logos-track { display: inline-block; animation: scroll 40s linear infinite; }
    .logo-scroll { height: 60px; transition: all 0.3s ease; }
    .logo-scroll:hover { filter: grayscale(0%) !important; opacity: 1 !important; transform: scale(1.1); }
    @keyframes scroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }
    
    /* Layout Beranda - PUTIH BERSIH TOTAL */
    #beranda {
        display: flex;
        align-items: center;
        background-color: #ffffff !important; /* Putih murni */
        min-height: 90vh;
        overflow: hidden;
        position: relative;
    }

    .hero-title-fix {
        font-size: clamp(2.5rem, 5vw, 3.8rem);
        line-height: 1.1;
        font-weight: 800;
        white-space: nowrap; 
        color: #212529;
    }

    .hero-desc {
        font-size: 1.25rem;
        max-width: 520px;
        color: #6c757d;
        line-height: 1.6;
    }

    /* KUNCI GAMBAR BESAR & BACKGROUND GAMBAR JADI PUTIH BERSIH */
    .hero-img-container {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        position: relative;
    }

    .hero-img-custom {
        width: 180% !important; /* Ukuran besar sesuai coretan biru */
        max-width: 1500px !important; 
        height: auto;
        margin-right: -10%; 
        /* TRIK KUNCI: Menghilangkan background abu-abu dari file gambar dashboard1.jpg */
        mix-blend-mode: multiply; 
        filter: contrast(105%); /* Biar gambar dashboard makin tajam di atas putih */
    }

    /* Responsif Mobile */
    @media (max-width: 991.98px) {
        .hero-title-fix { font-size: 2.5rem; white-space: normal; }
        .hero-img-custom { width: 100% !important; margin-right: 0; mix-blend-mode: normal; }
        #beranda { min-height: auto; padding: 80px 0; }
    }
</style>

<section id="beranda" class="py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-5 col-md-12 text-center text-lg-start" data-aos="fade-right">
                <h1 class="hero-title-fix mb-3">
                    One Stop Health <br> 
                    <span style="color: #28a745;">Solution System</span>
                </h1>
                <p class="hero-desc my-4">
                    Tim kami akan membantu anda untuk mempermudah pelayanan kesehatan dengan solusi yang kami miliki secara efektif dan efisien.
                </p>
                <div class="mt-5">
                    <a href="https://wa.me/085641584013" target="_blank" class="btn btn-success btn-lg rounded-pill px-4 shadow-sm btn-whatsapp">
                        <i class="bi bi-whatsapp me-2"></i> HUBUNGI KAMI SEKARANG!
                    </a>
                </div>
            </div>
            
            <div class="col-lg-7 col-md-12 mt-5 mt-lg-0 hero-img-container" data-aos="zoom-in">
                <img src="<?php echo base_url('assets/img/dashboard1.jpg'); ?>" 
                     class="img-fluid hero-img-custom" 
                     alt="Dashboard Techno Medic">
            </div>
        </div>
    </div>
</section>

<section id="integrasi" class="py-5 bg-white">
    <div class="container-fluid px-lg-5"> <div class="row align-items-center">
            
            <div class="col-lg-6 col-md-12 text-center mb-4 mb-lg-0">
                <div class="pe-lg-4"> 
                    <img src="<?php echo base_url('assets/img/layanan1.jpg'); ?>" 
                         class="img-fluid w-100 shadow-sm rounded-4" 
                         style="object-fit: cover; max-height: 500px;" 
                         alt="Ilustrasi Integrasi">
                </div>
            </div>

            <div class="col-lg-6 col-md-12">
                <div class="ps-lg-2">
                    <h3 class="fw-bold mb-2" style="color: #1a1a1a; font-size: 2.2rem;">Integrasi dengan berbagai platform kesehatan</h3>
                    <p class="text-muted mb-4 fs-5">Terintegrasi dengan berbagai platform kesehatan untuk mempermudah dalam pelayanan.</p>

                    <div class="row g-3">
                        <?php 
                        $integrasi = [
                            ['img' => 'bpjs.jpg', 'name' => 'BPJS'],
                            ['img' => 'kesatuan.png', 'name' => 'SATU SEHAT'],
                            ['img' => 'rsonline.png', 'name' => 'RS ONLINE'],
                            ['img' => 'laborat.png', 'name' => 'LABORATORIUM'],
                            ['img' => 'radiologi.png', 'name' => 'RADIOLOGI'],
                            ['img' => 'pembayaran.png', 'name' => 'PEMBAYARAN'],
                            ['img' => 'e-claim.png', 'name' => 'E-KLAIM'],
                            ['img' => 'tte.jpg', 'name' => 'TTE'],
                            ['img' => 'dukcapil.jpg', 'name' => 'DUKCAPIL'],
                        ];
                        foreach ($integrasi as $item): ?>
                        <div class="col-4">
                            <div class="d-flex flex-column align-items-center justify-content-center p-3 border rounded-3 bg-white shadow-sm h-100 text-center" style="border-color: #f0f0f0 !important; transition: all 0.3s ease;">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                                    <img src="<?php echo base_url('assets/img/'.$item['img']); ?>" 
                                         style="width: 30px; height: 30px; object-fit: contain;" 
                                         alt="<?php echo $item['name']; ?>">
                                </div>
                                <p class="mb-0 fw-bold text-dark" style="font-size: 0.75rem; line-height: 1.2;">
                                    <?php echo $item['name']; ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    #integrasi {
        background-color: #ffffff !important;
        border: none !important;
    }
    
    /* Efek hover biar keren */
    #integrasi .border:hover {
        transform: translateY(-5px);
        border-color: #28a745 !important;
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }

    /* Penyesuaian Mobile */
    @media (max-width: 991.98px) {
        #integrasi .col-4 {
            col: 6; /* Di HP jadi 2 kolom biar gak kekecilan */
        }
    }
</style>

<section id="layanan" class="py-5 bg-white">
    <div class="container py-5">
        <div class="row align-items-center">
            
            <div class="col-lg-6 col-md-12 text-center mb-5 mb-lg-0" data-aos="fade-right">
                <div class="epasien-img-wrapper">
                    <img src="<?php echo base_url('assets/img/epasien.jpg'); ?>" 
                         class="img-fluid custom-epasien-img" 
                         alt="Aplikasi E-Pasien">
                </div>
            </div>

            <div class="col-lg-6 col-md-12 ps-lg-5" data-aos="fade-left">
                <h2 class="fw-bold mb-3" style="color: #1a1a1a; font-size: 2.5rem;">E-Pasien</h2>
                <p class="text-muted mb-4 fs-5">Akses layanan kesehatan dalam genggaman anda dengan fitur lengkap:</p>
                
                <div class="row g-3">
                    <div class="col-sm-6">
                        <ul class="list-unstyled">
                            <li class="mb-4 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                                <span class="fw-bold text-dark" style="font-size: 1.1rem;">Pendaftaran Online</span>
                            </li>
                            <li class="mb-4 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                                <span class="fw-bold text-dark" style="font-size: 1.1rem;">Antrean Terkini</span>
                            </li>
                            <li class="mb-4 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                                <span class="fw-bold text-dark" style="font-size: 1.1rem;">Ketersediaan Kamar</span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-sm-6">
                        <ul class="list-unstyled">
                            <li class="mb-4 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                                <span class="fw-bold text-dark" style="font-size: 1.1rem;">Riwayat Pemeriksaan</span>
                            </li>
                            <li class="mb-4 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                                <span class="fw-bold text-dark" style="font-size: 1.1rem;">Riwayat Billing</span>
                            </li>
                            <li class="mb-4 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                                <span class="fw-bold text-dark" style="font-size: 1.1rem;">Riwayat Pelayanan</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    /* RESET BACKGROUND */
    #layanan {
        background-color: #ffffff !important;
        overflow: hidden;
    }

    /* KUNCI GAMBAR BESAR & PUTIH BERSIH */
    .custom-epasien-img {
        width: 100%;
        max-width: 450px; /* Ukuran saya naikkan dari 320px ke 450px agar besar */
        height: auto;
        /* Menghilangkan noda/bayangan bawaan file gambar agar menyatu dengan background putih */
        mix-blend-mode: multiply; 
        filter: contrast(105%) brightness(102%);
    }

    .epasien-img-wrapper {
        padding: 20px;
        background: #ffffff;
    }

    /* Perbaikan icon dan teks agar presisi */
    #layanan .bi-check-circle-fill {
        line-height: 1;
        margin-top: 2px;
    }

    @media (max-width: 991.98px) {
        .custom-epasien-img {
            max-width: 300px; /* Menyesuaikan di layar HP */
        }
        #layanan h2 {
            font-size: 2rem;
        }
    }
</style>

<section id="jangkauan" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold text-dark" style="font-size: 2.5rem;">Jangkauan Layanan Nasional</h2>
            <p class="text-muted fs-5">Telah dipercayai berbagai Rumah Sakit dan Klinik di seluruh Indonesia</p>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0" data-aos="zoom-in">
                <div class="p-3 bg-white rounded-4 shadow-sm">
                    <img src="<?php echo base_url('assets/img/peta_sebaran.jpg'); ?>" 
                         class="img-fluid w-100" 
                         alt="Peta Sebaran Techno Medic"
                         style="filter: drop-shadow(0px 10px 20px rgba(0,0,0,0.05));">
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="ps-lg-4">
                    <div class="accordion custom-accordion" id="accordionWilayah">
                        
                        <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#sumatera">
                                    <i class="bi bi-geo-alt-fill text-success me-2"></i> Wilayah Sumatera
                                </button>
                            </h2>
                            <div id="sumatera" class="accordion-collapse collapse show" data-bs-parent="#accordionWilayah">
                                <div class="accordion-body text-muted small">
                                    Sumatera Utara, Jambi, Sumatera Selatan, Bangka Belitung.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#jawa">
                                    <i class="bi bi-geo-alt-fill text-success me-2"></i> Wilayah Jawa
                                </button>
                            </h2>
                            <div id="jawa" class="accordion-collapse collapse" data-bs-parent="#accordionWilayah">
                                <div class="accordion-body text-muted small">
                                    Jakarta, Jawa Barat, DIY, Jawa Tengah, Jawa Timur.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#kalsul">
                                    <i class="bi bi-geo-alt-fill text-success me-2"></i> Kalimantan & Sulawesi
                                </button>
                            </h2>
                            <div id="kalsul" class="accordion-collapse collapse" data-bs-parent="#accordionWilayah">
                                <div class="accordion-body text-muted small">
                                    Kalimantan (Utara, Timur, Tengah, Selatan), Sulawesi (Utara, Barat, Selatan).
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#timur">
                                    <i class="bi bi-geo-alt-fill text-success me-2"></i> Bali & Indonesia Timur
                                </button>
                            </h2>
                            <div id="timur" class="accordion-collapse collapse" data-bs-parent="#accordionWilayah">
                                <div class="accordion-body text-muted small">
                                    Bali, NTB, Ambon (Maluku).
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Styling agar match dengan desain Techno Medic kamu */
    .custom-accordion .accordion-button {
        background-color: #ffffff;
        color: #1a1a1a;
        padding: 1.2rem;
        border: none;
    }
    .custom-accordion .accordion-button:not(.collapsed) {
        background-color: #e9f7ef;
        color: #28a745;
        box-shadow: none;
    }
    .custom-accordion .accordion-button:focus {
        box-shadow: none;
        border-color: rgba(0,0,0,.125);
    }
    .custom-accordion .accordion-item {
        border-radius: 15px !important;
    }
</style>

<section class="py-5 bg-white border-top overflow-hidden">
    <div class="container text-center">
        <h5 class="text-dark mb-5" style="letter-spacing: 2px; font-weight: 900;">DIPERCAYA LEBIH DARI 100+ FASILITAS KESEHATAN </h5>
        
        <div class="logos-slider-container">
            <div class="logos-track">
                <?php 
                $logos = ['rs1.jpg', 'rs2.jpg', 'rs3.png', 'rs4.jpg', 'rs5.png', 'rs6.png', 'rs7.png', 'rs8.png', 'rs9.jpg', 'rs10.png', 'rs11.jpg', 'rs12.png', 'rs13.png', 'rs14.png', 'rs15.png', 'rs16.jpg', 'rs17.png', 'rs18.png', 'rs19.png', 'rs20.png', 'rs21.png', 'rs22.png', 'rs23.jpg', 'rs24.png', 'rs25.png'];
                
                // Looping 2 kali supaya slider tidak terputus saat berputar
                for($i=0; $i<2; $i++): 
                    foreach($logos as $l): ?>
                        <div class="logo-item">
                            <img src="<?php echo base_url('assets/img/'.$l); ?>" 
                                 class="logo-scroll-img" 
                                 alt="Logo RS">
                        </div>
                    <?php endforeach; 
                endfor; ?>
            </div>
        </div>
        <div class="mt-5 pt-5">
            <h4 class="fw-bold mb-4 px-lg-5" style="line-height: 1.5;">Hubungi kami sekarang dan rasakan kemudahan <br> pelayanan fasilitas kesehatan bersama Techno Medic !</h4>
            <a href="https://wa.me/085641584013" target="_blank" class="btn btn-success btn-lg rounded-pill px-4 shadow-sm btn-whatsapp">
                <i class="bi bi-whatsapp me-2"></i> HUBUNGI KAMI SEKARANG!
            </a>
        </div>
    </div>
</section>

<style>
    /* Container Utama Slider */
    .logos-slider-container {
        position: relative;
        width: 100%;
        overflow: hidden;
        background: #ffffff;
        padding: 20px 0;
    }

    /* Track yang berjalan */
    .logos-track {
        display: flex;
        align-items: center;
        /* Lebar dikalkulasi otomatis berdasarkan jumlah logo */
        width: calc(180px * 50); 
        animation: scrollLogos 40s linear infinite;
    }

    /* Item Logo */
    .logo-item {
        width: 180px; /* Jarak antar logo yang konsisten */
        display: flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        padding: 0 25px;
    }

    /* Gambar Logo (WARNA ASLI) */
    .logo-scroll-img {
        height: 65px; /* Ukuran tinggi seragam agar rapi */
        max-width: 130px;
        object-fit: contain;
        /* Menghapus filter grayscale agar warna asli muncul */
        filter: none !important; 
        opacity: 1 !important;
        transition: transform 0.3s ease;
    }

    .logo-scroll-img:hover {
        transform: scale(1.1);
    }

    /* Animasi Jalan Terus Tanpa Putus */
    @keyframes scrollLogos {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-180px * 25)); } /* Geser setengah dari total track */
    }

    /* Overlay halus di pinggir kiri & kanan (opsional, buat efek memudar di tepian) */
    .logos-slider-container::before,
    .logos-slider-container::after {
        content: "";
        height: 100%;
        position: absolute;
        width: 150px;
        z-index: 2;
        pointer-events: none;
    }
    .logos-slider-container::before {
        left: 0;
        background: linear-gradient(to right, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
    }
    .logos-slider-container::after {
        right: 0;
        background: linear-gradient(to left, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
    }
</style>

<section id="masalah-rs" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark" style="font-size: 2.5rem;">Masalah yang sering dialami?</h2>
            <p class="text-muted fs-5">Tantangan Operasional Rumah Sakit yang Sering Terjadi<br>Kami Paham, dan Kami Hadir dengan Solusi.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="bi bi-file-earmark-medical fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Proses klaim yang masih manual</h5>
                    </div>
                    <p class="text-muted small">Menyebabkan keterlambatan pencairan dana, beban administratif tinggi, dan risiko kesalahan input.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="bi bi-arrow-repeat fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Perubahan regulasi yang cepat dan dinamis</h5>
                    </div>
                    <p class="text-muted small">Rumah sakit kesulitan beradaptasi cepat terhadap kebijakan baru, mulai dari tarif INA-CBG hingga aturan pemanfaatan layanan.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="bi bi-capsule fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Pengeluaran Obat Melebihi Batas Maksimal</h5>
                    </div>
                    <p class="text-muted small">Kurangnya sistem kontrol menyebabkan pengeluaran obat yang tidak bisa diklaim, berisiko merugikan rumah sakit.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="bi bi-person-plus fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Pendaftaran Pasien Masih Manual</h5>
                    </div>
                    <p class="text-muted small">Antrean panjang, kesalahan data, dan duplikasi rekam medis masih menjadi masalah harian di banyak fasilitas.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="bi bi-receipt fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Billing Masih Manual</h5>
                    </div>
                    <p class="text-muted small">Proses penagihan tidak terintegrasi antar unit menyebabkan keterlambatan, kesalahan tagihan, dan pengalaman pasien yang kurang optimal.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    #masalah-rs {
        background-color: #f8f9fa !important;
    }
    .custom-card {
        border-radius: 20px !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .custom-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .icon-box {
        background: #e9f7ef;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
    .text-success {
        color: #28a745 !important;
    }
</style>

<section id="masalah-rs" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark" style="font-size: 2.5rem;">Solusi permasalahan yang terbaik dari Techno Medic</h2>
            <p class="text-muted fs-5">Techno Medic menyediakan solusi inovatif bagi fasilitas kesehatan melalui integrasi teknologi canggih dan kepatuhan regulasi.<br> Fokus utama kami adalah menciptakan efisiensi maksimal di seluruh lini operasional pelayanan kesehatan.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="bi bi-file-earmark-medical fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Otomatisasi Casemix</h5>
                    </div>
                    <p class="text-muted small">Techno Medic menghadirkan fitur otomatisasi penuh proses Casemix, mulai dari input hingga pelaporan, untuk mempercepat proses klaim JKN dan meminimalkan kesalahan administratif.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="bi bi-arrow-repeat fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Sistem Selalu Update Sesuai Regulasi</h5>
                    </div>
                    <p class="text-muted small">Techno Medic dibangun dengan arsitektur fleksibel dan tim pengembang yang siaga, sehingga dapat merespons dan menyesuaikan sistem secara cepat terhadap perubahan regulasi dari Kemenkes, BPJS, atau lembaga terkait.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="bi bi-capsule fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Notifikasi Harga Obat Melebihi Batas Klaim</h5>
                    </div>
                    <p class="text-muted small">Techno Medic menyediakan fitur pengendalian pengeluaran obat melalui sistem notifikasi otomatis yang aktif saat nilai resep melebihi batas maksimal klaim berdasarkan kelompok diagnosis (INA-CBG) atau skema asuransi pasien.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="bi bi-person-plus fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Digitalisasi Pendaftaran Pasien — APM & Mobile JKN</h5>
                    </div>
                    <p class="text-muted small">Techno Medic dibangun dengan arsitektur fleksibel dan tim pengembang yang siaga, sehingga dapat merespons dan menyesuaikan sistem secara cepat terhadap perubahan regulasi dari Kemenkes, BPJS, atau lembaga terkait.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm p-4 custom-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box me-3">
                            <i class="bi bi-receipt fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Otomatisasi Billing Rumah Sakit</h5>
                    </div>
                    <p class="text-muted small">NUHA menyediakan sistem billing terintegrasi dan otomatis untuk seluruh unit pelayanan, mulai dari pendaftaran hingga pembayaran, guna menghilangkan ketergantungan pada pencatatan manual yang rawan kesalahan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    #masalah-rs {
        background-color: #f8f9fa !important;
    }
    .custom-card {
        border-radius: 20px !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .custom-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .icon-box {
        background: #e9f7ef;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
    .text-success {
        color: #28a745 !important;
    }
</style>

<section id="transformasi-digital" class="py-5">
    <div class="container py-4">
        <div class="banner-wrapper shadow-lg">
            <div class="row align-items-center g-0">
                <div class="col-lg-8 p-4 p-md-5">
                    <h2 class="fw-bold mb-3 display-6">Transformasi Digital dan Integrasi Data adalah Masa Depan Bagi Rumah Sakit</h2>
                    <p class="mb-4 fs-5 opacity-90">
                        Menghasilkan Data Kesehatan Nasional yang Dapat Diandalkan Melalui Sistem Informasi Manajemen Rumah Sakit (SIMRS) & Rekam Medis Elektronik (RME)
                    </p>
                    <div class="mt-4">
                        <a href="https://wa.me/085641584013" target="_blank" class="btn btn-demo rounded-pill px-5 py-3 fw-bold">
                            DEMO GRATIS SEKARANG!
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-4 p-4 p-md-5 bg-regulasi">
                    <div class="border-start-custom">
                        <h6 class="fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Regulasi Pemerintah</h6>
                        <p class="small mb-0">
                            <strong>Undang-undang Nomor 17 Tahun 2023</strong> tentang Kesehatan (Pasal 173)<br><br>
                            Diwajibkan Seluruh Fasilitas Pelayanan Kesehatan di Indonesia menyelenggarakan Rekam Medis Elektronik.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* REVISI BACKGROUND AGAR TIDAK NABRAK TEKS */
    .banner-wrapper {
        background-color: #001a57; /* Warna dasar biru tua */
        /* Kita pakai gradasi halus saja agar teks tetap terbaca jelas */
        background: linear-gradient(135deg, #001a57 0%, #002d72 100%);
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        color: white;
        z-index: 1;
    }

    /* Trik membuat pola diamond halus di latar belakang tanpa menutupi teks */
    .banner-wrapper::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: url("https://www.transparenttextures.com/patterns/carbon-fibre.png"); /* Pola halus */
        opacity: 0.1; /* Sangat tipis supaya elegan */
        z-index: -1;
    }

    .bg-regulasi {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(5px); /* Efek kaca biar mewah */
        height: 100%;
    }

    .border-start-custom {
        border-left: 4px solid #00c897;
        padding-left: 20px;
    }

    /* Tombol diperbaiki agar lebih 'pop' */
    .btn-demo {
        background-color: #00c897;
        color: white !important;
        border: none;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 200, 151, 0.4);
    }

    .btn-demo:hover {
        background-color: #00e0a9;
        transform: scale(1.05);
    }
</style>

<div id="tm-chatbot-container">
    <div id="tm-chat-box">
        <div class="tm-chat-header">
            <div class="d-flex align-items-center">
                <div class="tm-online-bullet"></div>
                <span class="ms-2 fw-bold">Admin Techno Medic</span>
            </div>
            <button onclick="toggleTMChat()" class="tm-btn-close">✕</button>
        </div>
        
        <div id="tm-chat-content" class="tm-chat-body">
            <div class="tm-msg tm-msg-bot">
                Halo! 👋 Ada yang bisa kami bantu mengenai sistem Techno Medic?
            </div>
        </div>

        <div class="tm-chat-footer">
            <input type="text" id="tm-input-user" placeholder="Ketik pesan di sini..." onkeypress="handleTMEnter(event)">
            <button onclick="sendTMChat()"><i class="bi bi-send-fill"></i></button>
        </div>
    </div>

    <button id="tm-chat-trigger" onclick="toggleTMChat()">
        <i class="bi bi-chat-dots-fill"></i>
        <span>Chat Us</span>
    </button>
</div>

<style>
    /* CSS UNTUK MERAPIKAN TAMPILAN */
    #tm-chatbot-container {
        font-family: 'Inter', sans-serif;
    }

    #tm-chat-box {
        position: fixed;
        bottom: 100px;
        right: 30px;
        width: 320px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        display: none; /* Sembunyi awal */
        flex-direction: column;
        z-index: 10001;
        overflow: hidden;
        border: 1px solid #eee;
    }

    .tm-chat-header {
        background: #00c897;
        color: white;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .tm-online-bullet {
        width: 10px;
        height: 10px;
        background: #2bff00;
        border-radius: 50%;
        border: 2px solid white;
    }

    .tm-btn-close {
        background: none;
        border: none;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
    }

    .tm-chat-body {
        height: 350px;
        padding: 15px;
        background: #f8f9fa;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .tm-msg {
        padding: 10px 15px;
        font-size: 14px;
        max-width: 85%;
        line-height: 1.4;
    }

    .tm-msg-bot {
        background: white;
        color: #333;
        border-radius: 15px 15px 15px 0;
        align-self: flex-start;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .tm-msg-user {
        background: #00c897;
        color: white;
        border-radius: 15px 15px 0 15px;
        align-self: flex-end;
    }

    .tm-chat-footer {
        display: flex;
        padding: 10px;
        background: white;
        border-top: 1px solid #eee;
    }

    .tm-chat-footer input {
        flex: 1;
        border: none;
        outline: none;
        padding: 8px;
    }

    .tm-chat-footer button {
        background: none;
        border: none;
        color: #00c897;
        font-size: 1.3rem;
        cursor: pointer;
    }

    #tm-chat-trigger {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #00c897;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: bold;
        box-shadow: 0 5px 15px rgba(0,200,151,0.4);
        z-index: 10000;
        cursor: pointer;
        transition: transform 0.2s;
    }

    #tm-chat-trigger:hover { transform: scale(1.05); }
</style>

<script>
    function toggleTMChat() {
        const chatBox = document.getElementById('tm-chat-box');
        chatBox.style.display = (chatBox.style.display === 'none' || chatBox.style.display === '') ? 'flex' : 'none';
    }

    function handleTMEnter(e) {
        if (e.key === 'Enter') sendTMChat();
    }

    function addTMMessage(text, type) {
        const content = document.getElementById('tm-chat-content');
        const div = document.createElement('div');
        div.className = `tm-msg tm-msg-${type}`;
        div.innerText = text;
        content.appendChild(div);
        content.scrollTop = content.scrollHeight;
    }

    function sendTMChat() {
        const input = document.getElementById('tm-input-user');
        const val = input.value.trim();
        
        if(val !== "") {
            addTMMessage(val, 'user');
            input.value = "";

            // Bot Membalas Otomatis
            setTimeout(() => {
                let reply = "Mohon maaf, Admin sedang tidak ditempat. Ada yang bisa kami bantu mengenai SIMRS atau RME?";
                
                const lowerVal = val.toLowerCase();
                if(lowerVal.includes("halo") || lowerVal.includes("hai")) {
                    reply = "Halo! Senang bertemu Anda. Ada yang bisa kami bantu mengenai solusi Techno Medic?";
                } else if(lowerVal.includes("harga") || lowerVal.includes("biaya")) {
                    reply = "Untuk rincian biaya, tim kami akan menghubungi Anda segera. Boleh minta nomor WA atau Email Anda?";
                } else if(lowerVal.includes("demo")) {
                    reply = "Tentu! Kami bisa jadwalkan demo sistem. Kapan Anda ada waktu luang?";
                }

                addTMMessage(reply, 'bot');
            }, 1000);
        }
    }
</script>
