<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --medic-green: #28a745;
            --medic-dark: #333333;
            --medic-light-bg: #f8f9fa;
        }

        body { 
            font-family: 'Montserrat', sans-serif; 
            color: var(--medic-dark);
            overflow-x: hidden;
        }

        /* Navbar Styling */
        .navbar { 
            background-color: #ffffff;
            border-bottom: 1px solid #f1f1f1;
            padding: 15px 0;
        }

        .navbar-brand img { 
            height: 45px; 
            object-fit: contain;
        }

        .navbar-brand span {
            font-size: 0.85rem;
            color: var(--medic-dark);
            letter-spacing: 1.5px;
        }

        .nav-link { 
            font-weight: 500; 
            color: var(--medic-dark) !important;
            transition: color 0.3s ease;
            font-size: 0.95rem;
        }

        .nav-link:hover { 
            color: var(--medic-green) !important; 
        }

        .btn-outline-success {
            border-color: var(--medic-green);
            color: var(--medic-green);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-success:hover {
            background-color: var(--medic-green);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(40, 167, 69, 0.2);
        }

        /* 1. Slider Logo Mitra (Warna Asli & Smooth) */
        .logos-slider {
            padding: 30px 0;
            display: flex;
            overflow: hidden;
            background: white;
            user-select: none;
        }

        .logos-track {
            display: flex;
            align-items: center;
            width: calc(200px * 50); 
            animation: scrollMitra 45s linear infinite;
        }

        .logo-scroll {
            height: 70px; /* Ukuran seragam */
            width: auto;
            margin: 0 40px;
            object-fit: contain;
            filter: none !important; /* Menampilkan warna asli */
            opacity: 1 !important;    /* Full terang */
            transition: transform 0.3s ease;
        }

        .logo-scroll:hover {
            transform: scale(1.1);
        }

        @keyframes scrollMitra {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(-200px * 25)); }
        }

        /* 2. Hero Image Laptop (Lebih Besar & Menonjol) */
        .dashboard-hero-custom {
            transform: scale(1.3); /* Memperbesar gambar */
            transform-origin: center right;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.15));
            transition: transform 0.6s ease-in-out;
            max-width: 100%;
        }

        /* 3. Penyesuaian Responsif Mobile */
        @media (max-width: 991px) {
            .dashboard-hero-custom {
                transform: scale(1);
                transform-origin: center;
                margin-top: 40px;
            }
            .logos-track {
                animation-duration: 25s; /* Lebih cepat di mobile */
            }
            .logo-scroll {
                height: 50px;
                margin: 0 20px;
            }
        }

        .italic { font-style: italic; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo base_url(); ?>">
            <img src="<?php echo base_url('assets/img/logo.jpg'); ?>" alt="Logo" class="me-2">
            <div class="d-flex flex-column">
                <span class="fw-bolder text-dark" style="font-size: 1.5rem; letter-spacing: 1px; font-family: 'Inter', sans-serif;">TECHNO MEDIC</span>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link px-lg-3" href="<?php echo base_url(); ?>" style="font-weight: 400; color: #333;">Beranda</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link px-lg-3 dropdown-toggle" href="#" id="produkDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-weight: 400; color: #333;">Tentang Kami <i class="bi bi-chevron-down ms-1" style="font-size: 0.7rem;"></i></a>
            <ul class="dropdown-menu border-0 shadow-sm rounded-3" aria-labelledby="produkDropdown">
                <li><a class="dropdown-item" href="<?php echo base_url('index.php/home/tentang'); ?>">Profil Perusahaan</a></li>
                <li><a class="dropdown-item" href="<?php echo base_url('index.php/home/artikel'); ?>">Artikel Kesehatan</a></li>
                <li><a class="dropdown-item" href="<?php echo base_url('index.php/home/berita'); ?>">Berita Terbaru</a></li>
            </ul>
                </li>
                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                   <a href="<?php echo base_url('index.php/home/lowongan'); ?>" 
                        class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" 
                        style="font-size: 0.9rem; background-color: #0d6efd; border: none;">
                        <i class="bi bi-briefcase me-2"></i> Kesempatan Berkarir
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>