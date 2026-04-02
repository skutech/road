<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RoadReport | Smart Infrastructure Monitoring</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* HERO SLIDER */
        .hero {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
        }

        .slides {
            position: absolute;
            inset: 0;
        }

        .slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }

        .slide.active {
            opacity: 1;
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(2, 6, 23, .75), rgba(2, 6, 23, .85));
        }

        /* NAV */
        .nav-glass {
            background: rgba(255, 255, 255, .85);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(0, 0, 0, .05);
        }
    </style>
</head>

<body class="bg-dark text-white antialiased">

    <!-- NAVIGATION -->
    <nav id="nav" class="navbar navbar-expand navbar-dark fixed-top transition-all" style="height: 80px;">
        <div class="container">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success p-2 rounded-3 text-white"><i class="bi bi-intersect"></i></div>
                <span class="fs-4 fw-bold">Road<span class="text-success">Report</span></span>
            </div>
            <div class="d-none d-md-flex gap-4 align-items-center small fw-bold text-secondary tracking-widest">
                <a href="{{ route('home') }}" class="text-decoration-none text-secondary hover-text-success">HOME</a>
                <a href="{{ route('reports.public') }}"
                    class="text-decoration-none text-secondary hover-text-success">PUBLIC LOG</a>
                <a href="{{ route('reports.create') }}"
                    class="btn btn-success text-white fw-bold px-4 py-2 rounded-3 shadow-sm">
                    REPORT NOW
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero d-flex align-items-center justify-content-center text-center">
        <div class="slides">
            <div class="slide active" style="background-image:url('/images/slide1.png')"></div>
            <div class="slide" style="background-image:url('/images/slide2.png')"></div>
            <div class="slide" style="background-image:url('/images/slide3.png')"></div>
            <div class="overlay"></div>
        </div>

        <div class="position-relative z-1 container d-flex flex-column align-items-center justify-content-center">
            <h1 class="display-3 fw-bold mb-5">
                Welcome to <span class="text-success">RoadReport</span>
            </h1>

            <!-- PRIMARY CTA -->
            <a href="{{ route('reports.public') }}"
                class="btn btn-success btn-lg px-5 py-3 fw-bold rounded-pill fs-3 shadow-lg">
                EXPLORE NOW
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-black py-5 text-center text-secondary small">
        © {{ date('Y') }} RoadReport. All rights reserved.
    </footer>

    <script>
        // Slider
        const slides = document.querySelectorAll('.slide');
        let i = 0;
        setInterval(() => {
            slides[i].classList.remove('active');
            i = (i + 1) % slides.length;
            slides[i].classList.add('active');
        }, 5000);

        // Nav scroll
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('nav');
            window.scrollY > 40 ? nav.classList.add('nav-glass', 'h-16') : nav.classList.remove('nav-glass', 'h-16');
        });
    </script>

</body>

</html>