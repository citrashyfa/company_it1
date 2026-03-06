<footer id="kontak" class="pt-5 pb-4 border-top bg-white text-dark">
    <div class="container">
        <div class="row align-items-center"> <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up">
                <h5 class="fw-bold mb-4 text-primary text-uppercase">PT. Indo Techno Medic</h5>
                <p class="text-muted small mb-4">Solusi digital kesehatan terpercaya untuk transformasi layanan medis masa depan.</p>
                
                <div class="d-flex mb-3">
                    <i class="bi bi-geo-alt-fill text-danger me-3 fs-5"></i>
                    <p class="mb-0 small">Jl. Ringroad Selatan, Menayu Lor, Tirtonirmolo, Kec. Kasihan, Bantul, DIY 55184</p>
                </div>

                <div class="d-flex mb-3">
                    <i class="bi bi-telephone-fill text-success me-3 fs-5"></i>
                    <p class="mb-0 small">+62 856-4158-4013</p>
                </div>

                <div class="d-flex mb-4">
                    <i class="bi bi-envelope-fill text-info me-3 fs-5"></i>
                    <p class="mb-0 small">info@technomedic.id</p>
                </div>

                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-danger btn-sm rounded-circle"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-outline-info btn-sm rounded-circle"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <div class="col-lg-7 offset-lg-1 ps-lg-5 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 shadow-sm overflow-hidden rounded-4">
                    <div class="ratio ratio-21x9" style="min-height: 280px;">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.645710260383!2d110.34228117405105!3d-7.827299177745229!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a57be6960c55d%3A0x4aae052d40c1fbc6!2sPT.%20INDO%20TECHNO%20MEDIC!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12 text-center">
                <hr class="mb-4 opacity-25">
                <p class="text-muted small mb-0">© <?php echo date('Y'); ?> <span class="fw-bold text-dark">PT. Indo Techno Medic</span>. All rights reserved.</p>
                <p class="text-muted" style="font-size: 10px;">Yogyakarta, Indonesia</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
      AOS.init({ duration: 800, once: true });
  });
</script>

<style>
    /* Menggeser kolom maps di desktop */
    @media (min-width: 992px) {
        .offset-lg-1 {
            margin-left: 8.333333%; /* Standar offset Bootstrap */
        }
    }

    .btn-whatsapp {
        transition: all 0.3s ease;
        font-weight: 600;
    }
    .btn-whatsapp:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(40, 167, 69, 0.2);
    }

    .btn-outline-primary:hover, .btn-outline-danger:hover, .btn-outline-info:hover {
        color: white !important;
    }

    @media (max-width: 991px) {
        .text-end { text-align: center !important; }
    }
</style>