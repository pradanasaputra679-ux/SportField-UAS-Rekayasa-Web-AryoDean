<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aryo Dean | SportField Portfolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #142342;
            background: #ffffff;
        }

        .navbar {
            padding: 18px 0;
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(30,60,100,.06);
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            color: #1675e9;
            text-decoration: none;
        }

        .brand small {
            display: block;
            font-size: 11px;
            color: #72809a;
            font-weight: normal;
            letter-spacing: 1px;
        }

        .nav-link {
            color: #263650;
            font-weight: 600;
            margin-left: 18px;
        }

        .nav-link:hover {
            color: #1675e9;
        }

        .hero {
            min-height: 650px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #edf7ff 0%, #ffffff 65%);
        }

        .wave {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 210px;
            background: linear-gradient(110deg, #82d5f4, #8dbaff, #a5a0fa);
            clip-path: polygon(0 0,100% 0,100% 48%,80% 35%,60% 65%,35% 85%,15% 65%,0 40%);
            opacity: .85;
        }

        .profile-image {
            width: 330px;
            height: 330px;
            object-fit: cover;
            object-position: center 25%;
            border-radius: 50%;
            border: 9px solid white;
            box-shadow: 0 15px 45px rgba(55,115,220,.2);
            background: #d9ebff;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 54px);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .hero h4 {
            color: #64799d;
            margin-bottom: 24px;
        }

        .hero p {
            color: #536784;
            font-size: 18px;
            line-height: 1.8;
            max-width: 650px;
        }

        .btn-primary-custom {
            display: inline-block;
            padding: 14px 30px;
            border-radius: 12px;
            background: linear-gradient(110deg, #1684f8, #5145e8);
            color: white;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(50,100,230,.2);
            transition: .3s;
        }

        .btn-primary-custom:hover {
            color: white;
            transform: translateY(-3px);
        }

        .section {
            padding: 90px 0;
        }

        .section-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .section-subtitle {
            color: #71809a;
            margin-bottom: 40px;
        }

        .info-card {
            height: 100%;
            padding: 30px;
            border-radius: 18px;
            background: white;
            box-shadow: 0 8px 35px rgba(30,60,100,.08);
            border: 1px solid #edf1f7;
            transition: .3s;
        }

        .info-card:hover {
            transform: translateY(-5px);
        }

        .info-icon {
            font-size: 35px;
            color: #287de9;
            margin-bottom: 18px;
        }

        .project-card {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 35px rgba(30,60,100,.08);
            height: 100%;
        }

        .project-card img {
            height: 210px;
            width: 100%;
            object-fit: cover;
        }

        .project-card .card-body {
            padding: 25px;
        }

        .contact-link {
            color: #287de9;
            text-decoration: none;
        }

        footer {
            background: #142342;
            color: white;
            padding: 25px;
            text-align: center;
        }

        @media(max-width: 768px) {
            .hero {
                padding: 100px 0 60px;
                text-align: center;
            }

            .profile-image {
                width: 220px;
                height: 220px;
                margin-bottom: 30px;
            }

            .hero p {
                font-size: 15px;
                margin-left: auto;
                margin-right: auto;
            }

            .nav-link {
                margin-left: 0;
            }

            .section {
                padding: 60px 0;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a href="/" class="brand">
            <i class="bi bi-dribbble"></i> SportField
            <small>Manage Your Field</small>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                <li class="nav-item ms-lg-3">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-3">
                        Admin Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="wave"></div>

    <div class="container hero-content">
        <div class="row align-items-center justify-content-center g-5">

            <div class="col-md-4 text-center">
                <img
                    src="{{ asset('images/aryo-profile.webp') }}"
                    alt="Foto Aryo Dean"
                    class="profile-image"
                >
            </div>

            <div class="col-md-8">
                <h1>Aryo Dean Pradana Saputra</h1>

                <h4>Student & Web Developer</h4>

                <p>
                    Saya adalah mahasiswa Teknik Informatika yang memiliki
                    ketertarikan di bidang pengembangan website, teknologi
                    informasi, dan sistem informasi. Saya terus belajar
                    mengembangkan kemampuan dalam membangun aplikasi web
                    menggunakan Laravel dan teknologi modern lainnya.
                </p>

                <a href="#about" class="btn-primary-custom">
                    View Detail
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- EXPERIENCE -->
<section class="section" id="experience">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Experience</h2>
            <p class="section-subtitle">
                Pengalaman organisasi dan perjalanan belajar saya.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card">
                    <i class="bi bi-people info-icon"></i>
                    <h5>Organisasi OSIS</h5>
                    <p class="text-muted">
                        Memiliki pengalaman dalam kegiatan organisasi,
                        kerja sama tim, dan tanggung jawab.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <i class="bi bi-flag info-icon"></i>
                    <h5>Paskibra</h5>
                    <p class="text-muted">
                        Mengembangkan kedisiplinan, kepemimpinan,
                        dan kemampuan bekerja dalam tim.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <i class="bi bi-code-slash info-icon"></i>
                    <h5>Web Development</h5>
                    <p class="text-muted">
                        Mempelajari pengembangan aplikasi web
                        menggunakan PHP, Laravel, HTML, CSS, dan MySQL.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROJECTS -->
<section class="section bg-light" id="projects">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">My Projects</h2>
            <p class="section-subtitle">
                Beberapa proyek yang saya kembangkan.
            </p>
        </div>

        <div class="row justify-content-center g-4">
            <div class="col-md-7">
                <div class="card project-card">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi bi-dribbble info-icon"></i>
                        </div>

                        <h4>SportField Management System</h4>

                        <p class="text-muted">
                            Aplikasi sistem informasi manajemen lapangan
                            olahraga berbasis Laravel 13. Memiliki fitur
                            login admin, dashboard statistik, CRUD data
                            lapangan, pencarian, filter, dan export laporan
                            PDF serta Excel.
                        </p>

                        <span class="badge bg-primary">Laravel 13</span>
                        <span class="badge bg-success">MySQL</span>
                        <span class="badge bg-secondary">Bootstrap 5</span>

                        <div class="mt-4">
                            <a href="{{ route('login') }}"
                               class="btn btn-primary">
                                Lihat Aplikasi
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="section" id="about">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">About Me</h2>
            <p class="section-subtitle">
                Informasi singkat mengenai diri saya.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="info-card">
                    <p><strong>Nama:</strong> Aryo Dean Pradana Saputra</p>
                    <p><strong>NIM:</strong> 251011700269</p>
                    <p><strong>Kelas:</strong> 03SIFE003</p>
                    <p><strong>Program Studi:</strong> Teknik Informatika</p>
                    <p><strong>Minat:</strong> Web Development dan Teknologi Informasi</p>
                    <p class="mb-0">
                        Saya memiliki semangat untuk terus belajar,
                        meningkatkan keterampilan, dan mengembangkan
                        solusi digital yang bermanfaat.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="section bg-light" id="contact">
    <div class="container text-center">
        <h2 class="section-title">Contact Me</h2>

        <p class="section-subtitle">
            Terima kasih sudah mengunjungi portfolio saya.
        </p>

        <div class="info-card mx-auto" style="max-width:550px;">
            <i class="bi bi-envelope info-icon"></i>
            <h5>Let's Connect</h5>
            <p class="text-muted">
                Silakan hubungi saya untuk berdiskusi mengenai
                teknologi dan pengembangan website.
            </p>
        </div>
    </div>
</section>

<footer>
    <p class="mb-1">
        &copy; {{ date('Y') }} Aryo Dean Pradana Saputra
    </p>
    <small>SportField Portfolio | Rekayasa Web</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
