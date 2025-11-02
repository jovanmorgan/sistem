<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>SMP ANGKASA LANUD ELTARI PENFUI KUPANG NTT </title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="../../assets/img/smp/lg1.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="prekoneksiect" href="https://fonts.googleapis.com">
    <link rel="prekoneksiect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary"><img src="../../assets/img/smp/lg1.png" width="45px"
                    style="margin-right: 10px; margin-bottom: 10px;" alt="">SMP ANGKASA KUPANG
            </h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="#home" class="nav-item nav-link active">Home</a>
                <a href="#sejarah" class="nav-item nav-link">Sejarah</a>
                <a href="#visi-misi" class="nav-item nav-link">Visi&Misi</a>
                <a href="#struktur" class="nav-item nav-link">Struktur</a>
                <a href="#berita" class="nav-item nav-link">Berita</a>
                <a href="#kontak" class="nav-item nav-link">Kontak</a>
            </div>
            <a href="../../berlangganan/login" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Login<i
                    class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Ambil semua link di navbar
        let navLinks = document.querySelectorAll(".navbar-nav .nav-link");

        function onScroll() {
            let scrollPosition = window.scrollY;

            navLinks.forEach(link => {
                let section = document.querySelector(link.getAttribute("href"));
                if (section) {
                    let sectionTop = section.offsetTop - 100; // Offset untuk navbar
                    let sectionHeight = section.offsetHeight;

                    if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                        navLinks.forEach(nav => nav.classList.remove("active"));
                        link.classList.add("active");
                    }
                }
            });
        }

        // Jalankan saat pertama kali halaman dimuat
        onScroll();

        // Jalankan setiap kali pengguna menggulir
        window.addEventListener("scroll", onScroll);
    });
    </script>
    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5" id="home">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="../../assets/img/smp/2.jpg" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                    style="background: rgba(15, 23, 42, 0.7);">
                    <div class="text-center px-4" style="max-width: 800px;">
                        <h5 class="text-primary text-uppercase mb-3 animated fadeInDown">SMP Angkasa Kupang</h5>
                        <h1 class="display-4 fw-bold text-white mb-3 animated fadeInDown">
                            Membangun Generasi Unggul dan Berkarakter
                        </h1>
                        <p class="fs-5 text-white mb-4 animated fadeInUp">
                            Di bawah naungan Yayasan Ardhya Garini Lanud El Tari, kami berkomitmen mencetak siswa
                            berprestasi dengan semangat juang dan nilai kebangsaan.
                        </p>
                        <a href="#tentang" class="btn btn-primary py-md-3 px-md-5 me-2 animated fadeInLeft">Tentang
                            Kami</a>
                        <a href="#kontak" class="btn btn-light py-md-3 px-md-5 animated fadeInRight">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-chalkboard-teacher text-primary mb-4"></i>
                            <h5 class="mb-3">Guru Berpengalaman</h5>
                            <p>SMP ANGKASA memiliki guru-guru yang berpengalaman dan berdedikasi tinggi
                                dalam
                                mendidik
                                siswa.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-book text-primary mb-4"></i>
                            <h5 class="mb-3">Perpustakaan Lengkap</h5>
                            <p>Perpustakaan kami menyediakan berbagai buku untuk mendukung proses belajar siswa.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-users text-primary mb-4"></i>
                            <h5 class="mb-3">Pembelajaran Interaktif</h5>
                            <p>Metode pembelajaran yang interaktif membuat siswa lebih aktif dan mudah memahami materi.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-award text-primary mb-4"></i>
                            <h5 class="mb-3">Prestasi Akademik</h5>
                            <p>Siswa SMP ANGKASA telah meraih banyak prestasi di bidang akademik dan
                                non-akademik.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- About Start -->
    <div class="container-xxl py-5" id="sejarah">
        <div class="container">
            <div class="row g-5">
                <!-- Gambar Sekolah -->
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="../../assets/img/smp/2.jpg"
                            alt="SMP Angkasa Kupang" style="object-fit: cover;">
                    </div>
                </div>

                <!-- Konten Tentang Kami -->
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">Tentang Sekolah</h6>
                    <h1 class="mb-4">SMP Angkasa Kupang</h1>

                    <p class="mb-4">
                        <strong>SMP Angkasa Kupang</strong> merupakan sekolah swasta yang berlokasi di
                        <strong>Jl. Adisucipto, Komplek Lanud El Tari Kupang, Nusa Tenggara Timur</strong>.
                        Berdiri kokoh sejak <strong>1 Juli 1973</strong> berdasarkan Nomor SK Pendirian
                        <strong>25/Skep/Yasarini</strong>, sekolah ini berada di bawah naungan
                        <strong>Yayasan Ardhya Garini Cabang Lanud El Tari</strong>.
                    </p>

                    <p class="mb-4">
                        Dengan lebih dari setengah abad pengalaman, SMP Angkasa telah mencetak generasi penerus bangsa
                        yang berprestasi dan berkarakter. Pada tahun <strong>2014</strong>, sekolah ini memperoleh
                        <strong>akreditasi B</strong> dengan Nomor SK Akreditasi
                        <strong>73/SK/BAP-S/M NTT/XI/2014</strong>.
                    </p>

                    <p class="mb-4">
                        Sebagai sekolah dengan sistem pembelajaran penuh selama lima hari, SMP Angkasa memberikan ruang
                        luas bagi peserta didik untuk mengembangkan potensi akademik dan non-akademik. Fasilitas
                        memadai,
                        akses internet, serta dukungan tenaga pengajar profesional menjadikan proses belajar lebih
                        efektif
                        dan menyenangkan.
                    </p>

                    <p class="mb-4">
                        Untuk informasi lebih lanjut, dapat menghubungi
                        <strong>Email:</strong> smpangkasakupang1@gmail.com atau
                        <strong>Telepon:</strong> 0380-882079.
                    </p>
                </div>
            </div>

            <!-- Bagian Visi Misi -->
            <div class="row g-5 mt-5" id="visi-misi">
                <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="text-center mb-5">
                        <h2 class="text-primary fw-bold">VISI</h2>
                        <p class="fst-italic fs-5 px-lg-5">
                            “Terwujudnya Sekolah Angkasa yang unggul, dan rujukan dalam menghasilkan abdi yang beragama,
                            berbangsa, dan bernegara serta berilmu demi kejayaan Nusantara.”
                        </p>
                    </div>

                    <h2 class="text-primary fw-bold text-center mb-4">MISI</h2>
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <ul class="list-group list-group-flush fs-6">
                                <li class="list-group-item">
                                    Menyelenggarakan pendidikan dan pembelajaran agama guna menghasilkan lulusan yang
                                    beriman
                                    dan bertaqwa terhadap Tuhan Yang Maha Esa serta berakhlak mulia.
                                </li>
                                <li class="list-group-item">
                                    Menyelenggarakan pendidikan dan pembelajaran kebangsaan guna menghasilkan lulusan
                                    yang cinta
                                    tanah air, cinta alam sekitar, cinta sesama, dan cinta diri sendiri.
                                </li>
                                <li class="list-group-item">
                                    Menyelenggarakan pendidikan dan pembelajaran ilmu pengetahuan serta teknologi guna
                                    menghasilkan
                                    lulusan yang cerdas intelektual, kinestetis, estetis, dan cinta ilmu pengetahuan
                                    serta unggul
                                    sesuai dengan minat dan bakat peserta didik.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- About End -->

    <!-- Struktur Keren Start -->
    <section id="struktur" class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h3 class="fw-bold">Struktur Organisasi</h3>
                <p class="text-muted mb-0">Visi kepemimpinan & tata kelola SMP Angkasa Kupang</p>
            </div>

            <div class="d-flex justify-content-center">
                <!-- wrapper membatasi lebar -->
                <div class="struktur-card text-center">
                    <!-- klik untuk membuka modal -->
                    <button type="button" class="btn p-0 border-0 bg-transparent w-100" data-bs-toggle="modal"
                        data-bs-target="#modalStruktur" aria-label="Buka gambar struktur">
                        <figure class="m-0 position-relative overflow-hidden rounded-3">
                            <img src="../../assets/img/smp/struktur.png" alt="Struktur Organisasi SMP Angkasa Kupang"
                                class="img-fluid struktur-img">
                            <figcaption class="position-absolute bottom-0 start-0 w-100 text-white py-2">
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <span class="badge bg-primary">Struktur</span>
                                    <small class="text-white-50">Klik untuk perbesar</small>
                                </div>
                            </figcaption>
                        </figure>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Lightbox -->
    <div class="modal fade" id="modalStruktur" tabindex="-1" aria-labelledby="modalStrukturLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0">
                    <div class="position-relative rounded-3 overflow-hidden shadow-lg bg-white">
                        <img src="../../assets/img/smp/struktur.png"
                            alt="Struktur Organisasi SMP Angkasa Kupang (perbesar)" id="modalStrukturImg"
                            class="img-fluid w-100">
                        <div class="position-absolute top-0 end-0 m-3">
                            <a id="downloadStruktur" href="../../assets/img/smp/struktur.png" download
                                class="btn btn-sm btn-outline-light me-2" title="Download gambar">
                                <i class="bi bi-download"></i> Unduh
                            </a>
                            <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal"
                                aria-label="Tutup">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient">
                            <div class="text-white small">SMP Angkasa Kupang — Struktur Organisasi</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Styles (tambahkan ke CSS global atau <style> di atas) -->
    <style>
    /* wrapper ukuran agar tidak terlalu lebar */
    .struktur-card {
        max-width: 820px;
        width: 100%;
    }

    /* gambar utama: hover efek */
    .struktur-img {
        transition: transform .45s cubic-bezier(.2, .9, .2, 1), box-shadow .45s;
        max-height: 520px;
        object-fit: contain;
        width: 100%;
        display: block;
        box-shadow: 0 6px 18px rgba(8, 12, 24, 0.25);
    }

    /* zoom saat hover tombol */
    .struktur-card figure:hover .struktur-img {
        transform: scale(1.03);
        box-shadow: 0 18px 40px rgba(8, 12, 24, 0.35);
    }

    /* caption bawah di gambar */
    .struktur-card figcaption {
        background: linear-gradient(180deg, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.45) 100%);
        transition: background .25s;
        padding-top: 10px;
    }

    /* modal overlay bottom text gradient */
    .bg-gradient {
        background: linear-gradient(180deg, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.45) 100%);
    }

    /* responsive tweak */
    @media (max-width: 576px) {
        .struktur-card {
            max-width: 92%;
        }

        .struktur-img {
            max-height: 420px;
        }
    }

    /* jika ingin ikon bootstrap icons, pastikan terpasang */
    </style>

    <!-- Script: butuh Bootstrap 5 JS; sisipkan ini di akhir body jika belum ada -->
    <script>
    // Optional: saat modal terbuka, fokus pada gambar; dan update link download untuk memastikan ukuran besar
    const modalEl = document.getElementById('modalStruktur');
    modalEl?.addEventListener('shown.bs.modal', function() {
        const img = document.getElementById('modalStrukturImg');
        const dl = document.getElementById('downloadStruktur');
        if (img && dl) {
            dl.href = img.src; // pastikan download mengarah ke sumber yang sama
        }
    });
    </script>



    <!-- Service Start -->
    <div class="container-xxl py-5" id="berita">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Berita Terkini</h6>
                <h1 class="mb-5">Berita</h1>
            </div>
            <div class="col-12" id="load_data">
                <?php
                include '../../keamanan/koneksi.php';

                $search = isset($_GET['search']) ? $_GET['search'] : '';
                $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $limit  = 8;
                $offset = ($page - 1) * $limit;

                $query = "
        SELECT id_pengumuman, judul, deskripsi, waktu, foto
        FROM pengumuman
        WHERE judul LIKE ? OR deskripsi LIKE ?
        ORDER BY waktu DESC
        LIMIT ?, ?
    ";
                $stmt = $koneksi->prepare($query);
                $param = '%' . $search . '%';
                $stmt->bind_param("ssii", $param, $param, $offset, $limit);
                $stmt->execute();
                $result = $stmt->get_result();

                $total_q = "
        SELECT COUNT(*) as total
        FROM pengumuman
        WHERE judul LIKE ? OR deskripsi LIKE ?
    ";
                $stmt2 = $koneksi->prepare($total_q);
                $stmt2->bind_param("ss", $param, $param);
                $stmt2->execute();
                ?>

                <?php if ($result->num_rows > 0): ?>
                <div class="row">
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card card-pengumuman shadow-sm h-100">
                            <img src="../../assets/img/sd/<?= htmlspecialchars($row['foto']); ?>"
                                alt="<?= htmlspecialchars($row['judul']); ?>">

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($row['judul']); ?></h5>
                                <p class="card-text text-muted small mb-2">
                                    <?= date_format(date_create($row['waktu']), 'd M Y H:i'); ?>
                                </p>
                                <p class="card-text flex-grow-1">
                                    <?= nl2br(htmlspecialchars(substr($row['deskripsi'], 0, 100))) . (strlen($row['deskripsi']) > 100 ? '…' : ''); ?>
                                </p>
                            </div>

                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <p class="text-center mt-4">Belum ada pengumuman.</p>
                <?php endif; ?>
            </div>


            <style>
            .card-pengumuman {
                border-radius: 16px;
                overflow: hidden;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                background-color: #fff;
                border: none;
            }

            .card-pengumuman:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            }

            .card-pengumuman img {
                height: 180px;
                object-fit: cover;
                width: 100%;
            }

            .card-pengumuman .card-title {
                font-size: 1.1rem;
                font-weight: bold;
                color: #2c3e50;
                margin-bottom: 0.4rem;
            }

            .card-pengumuman .card-text {
                font-size: 0.88rem;
                color: #555;
            }

            .card-pengumuman .card-footer {
                background-color: transparent;
                border-top: none;
                padding-top: 0;
            }
            </style>
        </div>
    </div>
    <!-- Service End -->

    <?php mysqli_close($koneksi); ?>

    <!-- Contact Start -->
    <div class="container-xxl py-5" id="kontak">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Kontak Kami</h6>
                <h1 class="mb-5">Hubungi SMP Angkasa Kupang</h1>
            </div>
            <div class="row g-4">
                <!-- Informasi Kontak -->
                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h5>Informasi Kontak</h5>
                    <p class="mb-4">
                        Jika Anda memiliki pertanyaan atau ingin mengetahui informasi lebih lanjut tentang
                        <strong>SMP Angkasa Kupang</strong>, silakan hubungi kami melalui informasi di bawah ini atau
                        kirim pesan melalui formulir kontak.
                    </p>

                    <div class="d-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary"
                            style="width: 50px; height: 50px;">
                            <i class="fa fa-map-marker-alt text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Alamat</h5>
                            <p class="mb-0">Jl. Adisucipto, Komplek Lanud El Tari Kupang, Nusa Tenggara Timur</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary"
                            style="width: 50px; height: 50px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Telepon</h5>
                            <p class="mb-0">0380-882079</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary"
                            style="width: 50px; height: 50px;">
                            <i class="fa fa-envelope-open text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-primary">Email</h5>
                            <p class="mb-0">smpangkasakupang1@gmail.com</p>
                        </div>
                    </div>
                </div>

                <!-- Peta Lokasi -->
                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <iframe class="position-relative rounded w-100 h-100"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3927.0269660497406!2d123.6574794504435!3d-10.178463398512516!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2c568367d44bb1ad%3A0x79ab6e490d70ab4c!2sSMP%20Angkasa%20Kupang!5e0!3m2!1sid!2sid!4v1759933821296!5m2!1sid!2sid"
                        frameborder="0" style="min-height: 300px; border:0;" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->



    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <!-- Tautan Cepat -->
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Tautan Cepat</h4>
                    <a class="btn btn-link" href="#tentang">Tentang Kami</a>
                    <a class="btn btn-link" href="#kontak">Kontak</a>
                    <a class="btn btn-link" href="#">Kebijakan Privasi</a>
                    <a class="btn btn-link" href="#">Syarat & Ketentuan</a>
                    <a class="btn btn-link" href="#">FAQ & Bantuan</a>
                </div>

                <!-- Kontak -->
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Kontak</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Jl. Adisucipto, Komplek Lanud El Tari
                        Kupang, NTT</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>0380-882079</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>smpangkasakupang1@gmail.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Galeri -->
                <div class="col-lg-6 col-md-6">
                    <h4 class="text-white mb-3">Galeri</h4>
                    <div class="row g-2 pt-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="../../assets/img/smp/1.jpg"
                                alt="Galeri SMP Angkasa">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="../../assets/img/smp/2.jpg"
                                alt="Galeri SMP Angkasa">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="../../assets/img/smp/struktur.png"
                                alt="Galeri SMP Angkasa">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">SMP ANGKASA LANUD ELTARI PENFUI KUPANG NTT</a>, Seluruh
                        Hak Cipta Dilindungi.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="#">Beranda</a>
                            <a href="#">Cookies</a>
                            <a href="#">Bantuan</a>
                            <a href="#">FAQ</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->



    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>