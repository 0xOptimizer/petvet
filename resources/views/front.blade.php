<!doctype html>
<html lang="en">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="{{ asset('css/style-v1.css') }}">
</head>

<body>
    <div class="wrapper">
        <header id="home" class="bg-primary">
            <!-- Nav tabs -->
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="index.html">
                        TeleDOC!
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="index.html">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">FAQ</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">About</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="consult.html">Book a Consultation</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <main>
            <div class="col-12 section-container text-light">
                <div class="container">

                    <div class="row align-items-center g-5">

                        <div class="col-12 col-lg-6 py-5 doc-desc-section">

                            <div class="doc-desc">
                                <h3 class="fw-bold lh-1 mb-3">
                                    Consult with
                                </h3>
                                <h1 class="fw-bold lh-1 mb-3">
                                    Doc. Abel Manalo
                                </h1>
                                <p class="lead">
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consequuntur, placeat
                                    repellendus sequi quia pariatur asperiores voluptatibus. Deserunt magnam
                                    laudantium eos
                                    doloremque ipsa quaerat. Laboriosam fuga, dolorem deleniti mollitia quia
                                    dolores?
                                </p>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                                    <!-- <button type="button" class="btn btn-primary btn-lg px-4 me-md-2"></button> -->
                                    <a href="{{ route('consult') }}" class="btn btn-success btn-lg px-4 rounded-pill">
                                        <span class="mdi mdi-chat-plus" style="font-size: 24px;"></span> Book a
                                        Consultation
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 doc-image-container position-relative">
                            <img class="rotating position-absolute" src="{{ asset('images/halo.png') }}" alt="Halo"
                                width="800" height="835" loading="lazy"
                                style="z-index: 0; left: -80px; top: -45px;">
                            <img id="doc-image" src="{{ asset('images/doc_abel_banner.png') }}"
                                class="d-block mx-lg-auto img-fluid position-relative" alt="Doc Abel" width="700"
                                height="500" loading="lazy" style="z-index: 1;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-100">
                <div class="container">
                    <div class="d-flex justify-content-center gap-3 p-3">
                        <div class="card" style="width: 22rem;">
                            <div class="text-center card-body">
                                <img src="{{ asset('images/icon_schedule_by_Freepik.png') }}"
                                    width="96" height="96" class="mb-2">
                                <h5 class="card-title">1. Schedule</h5>
                                <p class="card-text">Create an appointment at your most convenience day and time.</p>
                            </div>
                        </div>

                        <div class="card" style="width: 22rem;">
                            <div class="text-center card-body">
                                <img src="{{ asset('images/icon_fill-up_by_photo3idea_studio.png') }}"
                                    width="96" height="96" class="mb-2">
                                <h5 class="card-title">2. Fill-up</h5>
                                <p class="card-text">Fill-up details of your pet (or from their IAGD number).</p>
                            </div>
                        </div>

                        <div class="card" style="width: 22rem;">
                            <div class="text-center card-body">
                                <img src="{{ asset('images/icon_consult_by_Freepik.png') }}"
                                    width="96" height="96" class="mb-2">
                                <h5 class="card-title">3. Consult</h5>
                                <p class="card-text">Join the video call link and have a 1-on-1 consultation with Doc Abel!</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 py-5">
                            <div class="lead">
                                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Odio facilis similique
                                doloremque. In quo maxime consectetur consequuntur? Ratione iste deleniti odio,
                                voluptatibus odit voluptate temporibus, eaque eligendi facere consequuntur mollitia.
                            </div>
                        </div>

                        <div class="col-12 py-5">
                            <div class="lead">
                                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Odio facilis similique
                                doloremque. In quo maxime consectetur consequuntur? Ratione iste deleniti odio,
                                voluptatibus odit voluptate temporibus, eaque eligendi facere consequuntur mollitia.
                            </div>
                        </div>

                        <div class="col-12 py-5">
                            <div class="lead">
                                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Odio facilis similique
                                doloremque. In quo maxime consectetur consequuntur? Ratione iste deleniti odio,
                                voluptatibus odit voluptate temporibus, eaque eligendi facere consequuntur mollitia.
                <div class="container py-5">
                    <div class="row text-center mb-5">
                        <div class="col">
                            <h2 class="display-4 fw-bold">Choose Your Plan</h2>
                            <p class="text-muted">Select the perfect plan for your needs</p>
                        </div>
                    </div>
                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <!-- Basic Plan -->
                        <div class="col">
                            <div class="card h-100 pricing-card shadow-sm">
                                <div class="card-body p-5">
                                    <h5 class="card-title text-muted text-uppercase mb-4">Minimum</h5>
                                    <h1 class="display-5 mb-4">&#8369; 499<small class="text-muted fw-light">/sess.</small></h1>
                                    <ul class="list-unstyled feature-list">
                                        <li><i class="bi bi-check2 text-primary me-2"></i>30 mins session</li>
                                        <li><i class="bi bi-check2 text-primary me-2"></i>1 Pet Consultation</li>
                                        <li><i class="bi bi-check2 text-primary me-2"></i>Basic Support</li>
                                    </ul>
                                    <button class="btn btn-outline-primary btn-lg w-100 mt-4">Get Started</button>
                                </div>
                            </div>
                        </div>

                        <!-- Pro Plan -->
                        <div class="col">
                            <div class="card h-100 pricing-card shadow position-relative">
                                <span class="badge gradient-custom text-white popular-badge px-4 py-2">Popular</span>
                                <div class="card-body p-5">
                                    <h5 class="card-title text-primary text-uppercase mb-4">Regular</h5>
                                    <h1 class="display-5 mb-4">&#8369; 999<small class="text-muted fw-light">/sess.</small></h1>
                                    <ul class="list-unstyled feature-list">
                                        <li><i class="bi bi-check2 text-primary me-2"></i>1 hr session</li>
                                        <li><i class="bi bi-check2 text-primary me-2"></i>5 Pets Consultation</li>
                                        <li><i class="bi bi-check2 text-primary me-2"></i>Priority Support</li>
                                        <li><i class="bi bi-check2 text-primary me-2"></i>Advanced Features</li>
                                    </ul>
                                    <button class="btn gradient-custom text-white btn-lg w-100 mt-4">Get
                                        Started</button>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 py-5">
                            <div class="lead">
                                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Odio facilis similique
                                doloremque. In quo maxime consectetur consequuntur? Ratione iste deleniti odio,
                                voluptatibus odit voluptate temporibus, eaque eligendi facere consequuntur mollitia.
                        <!-- Enterprise Plan -->
                        <div class="col">
                            <div class="card h-100 pricing-card shadow-sm">
                                <div class="card-body p-5">
                                    <h5 class="card-title text-muted text-uppercase mb-4">Premium</h5>
                                    <h1 class="display-5 mb-4">&#8369; 1499<small class="text-muted fw-light">/sess.</small></h1>
                                    <ul class="list-unstyled feature-list">
                                        <li><i class="bi bi-check2 text-primary me-2"></i>2 hrs session</li>
                                        <li><i class="bi bi-check2 text-primary me-2"></i>Unlimited Pet Consultation</li>
                                        <li><i class="bi bi-check2 text-primary me-2"></i>24/7 Support</li>
                                        <li><i class="bi bi-check2 text-primary me-2"></i>Custom Features</li>
                                    </ul>
                                    <button class="btn btn-outline-primary btn-lg w-100 mt-4">Get Started</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="py-5"></div>

        </main>
        <div class="section-container">
            <div class="container">
                <footer class="d-flex flex-wrap justify-content-between align-items-center py-3 my-4 border-top">
                    <div class="col-md-4 d-flex align-items-center">
                        <a href="/" class="mb-3 me-2 mb-md-0 text-body-secondary text-decoration-none lh-1">
                            <svg class="bi" width="30" height="24">
                                <use xlink:href="#bootstrap"></use>
                            </svg>
                        </a>
                        <span class="mb-3 mb-md-0 text-body-secondary">© 2024 Manalok9</span>
                    </div>

                    <ul class="nav col-md-4 justify-content-end list-unstyled d-flex">
                        <li class="ms-3">
                            <a class="text-body-secondary text-dark" href="#">
                                <svg class="bi" width="24" height="24">
                                    <use xlink:href="#twitter"></use>
                                </svg>
                            </a>
                        </li>
                        <li class="ms-3">
                            <a class="text-body-secondary text-dark" href="#">
                                <svg class="bi" width="24" height="24">
                                    <use xlink:href="#instagram"></use>
                                </svg>
                            </a>
                        </li>
                        <li class="ms-3">
                            <a class="text-body-secondary text-dark" href="#">
                                <svg class="bi" width="24" height="24">
                                    <use xlink:href="#facebook"></use>
                                </svg>
                            </a>
                        </li>
                    </ul>
                </footer>
            </div>
        </div>
    </div>
    <!-- Bootstrap JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>

    <script src="{{ asset('js/main.js') }}"></script>
</body>

</html>
