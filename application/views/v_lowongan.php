<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karir - Techno Medic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; color: #333; }
        
        /* CSS UNTUK HERO DENGAN BACKGROUND GAMBAR */
        .hero-karir { 
            position: relative;
            /* Ganti URL di bawah dengan link gambar medismu sendiri jika ada */
            background-image: url('data:image/jpeg;base64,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'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Membuat efek parallax saat scroll */
            padding: 120px 0;
            color: white;
            text-shadow: 0px 2px 10px rgba(0,0,0,0.3);
        }

        /* Overlay Biru Gelap agar Teks Terbaca Jelas */
        .hero-karir::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(45deg, rgba(13, 110, 253, 0.8), rgba(0, 0, 0, 0.6));
            z-index: 1;
        }

        .hero-karir .container {
            position: relative;
            z-index: 2;
        }

        .card-job { border: none; border-radius: 15px; transition: 0.3s; margin-bottom: 20px; border-left: 5px solid #0d6efd; }
        .card-job:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .btn-lamar { background-color: #0d6efd; border-radius: 10px; font-weight: 600; border: none; }
        
        /* Badge dibuat transparan agar estetik di atas gambar */
        .badge-kategori { background-color: rgba(255, 255, 255, 0.2); color: white; border: 1px solid rgba(255, 255, 255, 0.5); backdrop-filter: blur(5px); }
        
        .section-title { position: relative; padding-bottom: 10px; margin-bottom: 30px; font-weight: 700; }
        .section-title::after { content: ''; position: absolute; left: 0; bottom: 0; width: 50px; height: 3px; background: #0d6efd; }
        .form-container { background: white; border-radius: 15px; padding: 40px; border: 1px solid #eee; }
    </style>
</head>
<body>

<div class="hero-karir text-center">
    <div class="container">
        <span class="badge rounded-pill badge-kategori px-3 py-2 mb-3 fw-bold shadow-sm">WE ARE HIRING!</span>
        <h1 class="fw-bold display-4 mb-3">Kesempatan Berkarir</h1>
        <p class="lead mx-auto" style="max-width: 700px; opacity: 0.9;">Bergabunglah dengan tim Techno Medic dan jadilah bagian dari transformasi layanan kesehatan digital masa depan.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            
            <h4 class="section-title">Posisi Tersedia</h4>
            
            <div class="card card-job shadow-sm p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="fw-bold mb-1">Full Stack Developer</h5>
                        <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i> Jakarta / Remote</p>
                        <div class="detail-singkat">
                            <small class="text-secondary bg-light px-2 py-1 rounded">React.js</small>
                            <small class="text-secondary bg-light px-2 py-1 rounded">Node.js</small>
                            <small class="text-secondary bg-light px-2 py-1 rounded">CodeIgniter</small>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="#form-lamaran" onclick="isiPosisi('Full Stack Developer')" class="btn btn-primary btn-lamar px-4 py-2">Lamar Sekarang</a>
                    </div>
                </div>
            </div>

            <div class="card card-job shadow-sm p-4" style="border-left-color: #198754;">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="fw-bold mb-1">Implementation Specialist</h5>
                        <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i> On-site (Rumah Sakit)</p>
                        <div class="detail-singkat">
                            <small class="text-secondary bg-light px-2 py-1 rounded">IT Support</small>
                            <small class="text-secondary bg-light px-2 py-1 rounded">HIS System</small>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="#form-lamaran" onclick="isiPosisi('Implementation Specialist')" class="btn btn-success btn-lamar px-4 py-2" style="background-color: #198754;">Lamar Sekarang</a>
                    </div>
                </div>
            </div>

            <div class="my-5 text-center">
                <div style="height: 1px; background: #eee; width: 100%;"></div>
            </div>

            <div id="form-lamaran" class="form-container shadow">
                <h4 class="fw-bold mb-4 text-center">Isi Data Diri Anda</h4>
                
                <form action="https://formspree.io/f/KODE_UNIK_KAMU" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Posisi yang Dilamar</label>
                            <input type="text" name="posisi" id="input_posisi" class="form-control bg-light fw-bold" readonly placeholder="Klik 'Lamar Sekarang' di atas">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Sesuai KTP" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Alamat Email</label>
                            <input type="email" name="email" class="form-control" placeholder="email@aktif.com" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nomor WhatsApp</label>
                            <input type="tel" name="whatsapp" class="form-control" placeholder="08xxxx" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Link Portfolio / LinkedIn</label>
                        <input type="url" name="portfolio" class="form-control" placeholder="https://...">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Upload CV (PDF, Maks 2MB)</label>
                        <input type="file" name="cv" class="form-control" accept=".pdf" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lamar px-5 py-3 w-100 shadow-sm">
                        <i class="bi bi-send-fill me-2"></i>Kirim Lamaran Kerja
                    </button>
                    <p class="text-center text-muted small mt-3">Dengan mengirim, Anda setuju dengan proses rekrutmen kami.</p>
                </form>
            </div>
            
            <style>
                /* ... kode lainnya ... */

                .back-btn-container {
                    margin-top: 50px;
                    margin-bottom: 50px;
                    text-align: center;
                }

                .btn-kembali {
                    display: inline-flex;
                    align-items: center;
                    background-color: #f0f2f5; /* Warna abu-abu muda yang bersih */
                    color: #495057;
                    font-weight: 600;
                    padding: 12px 30px;
                    border-radius: 12px; /* Sama dengan radius tombol lamar */
                    text-decoration: none;
                    transition: all 0.3s ease;
                    border: 1px solid #dee2e6;
                }

                .btn-kembali:hover {
                    background-color: #e2e6ea;
                    color: #0d6efd; /* Berubah jadi biru khas Techno Medic saat disentuh */
                    transform: translateY(-3px); /* Efek melayang sedikit */
                    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
                }

                .btn-kembali i {
                    margin-right: 10px;
                    font-size: 1.1rem;
                }
            </style>
            <div class="back-btn-container">
                <a href="<?php echo base_url(); ?>" class="btn-kembali">
                <i class="bi bi-arrow-left-circle-fill"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function isiPosisi(namaPosisi) {
        document.getElementById('input_posisi').value = namaPosisi;
        // Scroll halus ke form
        document.getElementById('form-lamaran').scrollIntoView({ behavior: 'smooth' });
    }
</script>

</body>
</html>