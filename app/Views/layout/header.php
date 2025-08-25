<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>
        <?= esc(is_array($page_title) ? implode(' ', $page_title) : $page_title ?? 'SUN MINIMEAL | Bringt die Sonne in dein Leben!') ?>
    </title>
    <link rel="shortcut icon" href="https://minimeal.com/public/uploads/logo/favicon/favicon.ico?v=1"
        type='image/x-icon' />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&family=Outfit:wght@100..900&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="/node_modules/owl.carousel/dist/assets/owl.carousel.min.css" />
    <link rel="stylesheet" href="/bower_components/owl.carousel/dist/assets/owl.carousel.min.css" />
    <link rel="stylesheet" href="<?= base_url('assets/style/utility.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/home.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style/media.css') ?>">
</head>
<body>
    <div class="w-100">




        <section class="navbar">
            <div class="container">

                <div class="row w-100 py-3 px-md-0 px-4 d-flex justify-content-center align-items-center g-0">
                    <div id="full">
                        <div class="d-flex justify-content-between align-items-center" style="padding: 20px 40px;">
                            <a href="<?= site_url('login') ?>" class="text-green-600">

                                <img src="../assets/image/Home_img/user-3-line.svg" alt="" class="img-fluid"
                                    style="background-color: #004E4234; width: 30px; height: 30px; padding: 6px; border-radius: 50px;" />
                            </a>
                            <a href="<?= site_url('product') ?>">
                                <p class=" btn btn-primary fs-14 fw-medium" style="margin: 0 !important">
                                    Shop
                                </p>
                            </a>
                        </div>
                        <div class="row mb-5">
                            <div class="accordion p" id="faqAccordion" style="padding: 20px 40px;">
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button navSlide collapsed fw-regular py-1"
                                            type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                                            MINIMEAL
                                        </button>
                                        <hr class="hr-toggle">
                                    </h2>
                                    <div id="q1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body text-start">
                                            <p class="fs-16 fw-regular text-green">
                                                <a href="<?= site_url('naturlich_alles_drin') ?>"
                                                    class="text-green-600">
                                                    Natürlich alles drin

                                                </a>
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                <a href="<?= site_url('forschung') ?>" class="text-green-600">
                                                    Forschung
                                                </a>
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                <a href="<?= site_url('qualitat') ?>" class="text-green-600">
                                                    Qualität
                                                </a>
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                Minimeal
                                                </a>
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                Choc Minimeal
                                            </p>

                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button navSlide collapsed fw-regular py-1"
                                            type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                                            Entdecken
                                        </button>
                                        <hr class="hr-toggle">
                                    </h2>
                                    <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body text-start">
                                            <p class="fs-16 fw-regular text-green">
                                                <a href="<?= site_url('unsere_store') ?>" class="text-green-600">
                                                    Unsere Story
                                                </a>
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                <a href="<?= site_url('unsere_mission') ?>" class="text-green-600">
                                                    Unsere Mission
                                                </a>
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                <a href="<?= site_url('magazin') ?>" class="text-green-600">
                                                    Magazin
                                                </a>
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                Minimeal
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                Choc Minimeal
                                            </p>

                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button navSlide collapsed fw-regular py-1"
                                            type="button" data-bs-toggle="collapse" data-bs-target="#q3">
                                            Rewards
                                        </button>
                                        <hr class="hr-toggle">
                                    </h2>
                                    <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body text-start">
                                            <p class="fs-16 fw-regular text-green">
                                                Natürlich alles drin
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                Forschung
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                Qualität
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                Minimeal
                                            </p>
                                            <p class="fs-16 fw-regular text-green-600">
                                                Choc Minimeal
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <img src="../assets/image/Home_img/close-line.svg" class="close" style="    width: 8%;
    position: absolute;
    left: -8%;
    top: 0%;
    background: #fff;" alt="">
                    </div>
                    <div class="nav_minimeal text-green-600 px-4">
                        <div class="row p-5 d-flex">
                            <div class="d-flex flex-column col-3 gap-2 p-3">
                                <a href="<?= site_url('naturlich_alles_drin') ?>"
                                    class="text-green-600 fs-14 fw-medium">Natürlich alles
                                    drin</a>
                                <a href="<?= site_url('forschung') ?>"
                                    class="text-green-600 fs-14 fw-medium">Forschung</a>

                                <a href="<?= site_url('qualitat') ?>"
                                    class="text-green-600 fs-14 fw-medium">Qualität</a>
                            </div>
                            <div class="d-flex p-3 col-2 flex-column justify-content-center align-items-center">
                                <img src="../assets/image/Home_img/VERPACKUNG-Mockup_original@2x.png"
                                    class="img-fluid col-4" alt="">
                                <p class="mt-lg-2 fs-14 fw-regular">ORIGINAL</p>
                                <a href="" class="fs-14 text-green-600 navMidSection fw-regular"><u> SHOP</u></a>
                            </div>
                            <div class="d-flex p-3 col-2 flex-column justify-content-center align-items-center">
                                <img src="../assets/image/Home_img/VERPACKUNG-Mockup_choc@2x.png"
                                    class="img-fluid col-4" alt="">
                                <p class="mt-lg-2 fs-14 fw-regular">CHOC</p>
                                <a href="" class="fs-14 text-green-600 navMidSection fw-regular"><u> SHOP</u></a>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <a href="<?= site_url('') ?>">
                            <img src="../assets/image/Home_img/Gruppe 230 (1).svg" alt="SUN Logo" class="sun-logo" />
                        </a>
                    </div>
                    <div class="col-md-4 d-none d-md-inline justify-content-md-center align-items-md-center d-md-flex">
                        <div
                            class="d-flex gap-md-3 gap-lg-5  position-absolute text-center justify-content-center align-items-center h-100 top-0 navMid">
                            <a href="#" class="fs-13 fw-light navMidSection nav_minimeal_open">MINIMEAL</a>
                            <div class="hover-dropdown position-relative">
                                <button class="dropdown-toggle navMidSection fw-13" type="button">
                                    Entdecken
                                </button>
                                <div class="dropdown-menu position-absolute" style="top:90%;">
                                    <a class="dropdown-item fs-13 fw-regular text-green-600"
                                        href="<?= site_url('unsere_store') ?>"
                                        style="border-bottom: 1px solid black;">Unsere Story</a>
                                    <a class="dropdown-item fs-13 fw-regular text-green-600"
                                        href="<?= site_url('unsere_mission') ?>"
                                        style="border-bottom: 1px solid black;">Unsere Mission</a>
                                    <a class="dropdown-item fs-13 fw-regular text-green-600"
                                        href="<?= site_url('magazin') ?>">Magazin</a>
                                </div>
                            </div>
                            <div class="hover-dropdown position-relative">
                                <button class="dropdown-toggle navMidSection fw-13" type="button">
                                    Rewards
                                </button>
                                <div class="dropdown-menu position-absolute" style="top:90%;">
                                    <a class="dropdown-item fs-13 fw-regular text-green-600"
                                        href="<?= site_url('unsere_store') ?>"
                                        style="border-bottom: 1px solid black;">SOIL kaufen</a>
                                    <a class="dropdown-item fs-13 fw-regular text-green-600"
                                        href="<?= site_url('unsere_mission') ?>"
                                        style="border-bottom: 1px solid black;">SOIL Infos</a>
                                    <a class="dropdown-item fs-13 fw-regular text-green-600"
                                        href="<?= site_url('magazin') ?>">Rewards</a>
                                </div>
                            </div>
                        </div>
                    </div>










                    <div class="col-md-4 col-6 d-flex justify-content-end align-items-center gap-4"
                        style="max-height:40px">


                        <div class="hover-dropdown position-relative">
                            <button class="dropdown-toggle navMidSection fw-13" type="button">
                                <img src="../assets/image/Home_img/Icon feather-user.svg" alt=""
                                    class="img-fluid d-md-inline d-sm-none d-none userSvg" style="cursor: pointer" />
                            </button>
                            <div class="dropdown-menu position-absolute userAuth" style="top:90%">

                                <?php if (isset($_SESSION['user'])): ?>
                                     <a class="dropdown-item w-100 fs-13 fw-regular text-green-600 gap-1"
                                        href="<?= site_url('user') ?>" style="border-bottom: 1px solid black; text-transform: capitalize;"><i class="ri-user-fill fs-5"></i>
                                    
                                        Profile
                                    </a>
                                    <a class="dropdown-item w-100 fs-13 fw-regular text-green-600 gap-1"
                                        href="<?= site_url('logout') ?>" style="border-bottom: 1px solid black;"><i class="ri-logout-box-line fs-5"></i> Logout</a>
                                   
                                <?php else: ?>
                                    <a class="dropdown-item w-100  fs-13 fw-regular text-green-600 gap-1" href="<?= site_url('login') ?>"
                                        style="border-bottom: 1px solid black;"><i class="ri-logout-box-r-line fs-5"></i> Login</a>
                                             <a class="dropdown-item w-100 fs-13 fw-regular text-green-600 gap-1"
                                    href="<?= site_url('register') ?>"
                                    style="border-bottom: 1px solid black;"><i class="ri-user-add-fill fs-5"></i> Registration</a>
                            <?php endif; ?>
                            </div>
                        </div>

  
    

                        
                                  <a class="nav-link position-relative" href="<?= site_url('cart') ?>">
    <img src="../assets/image/Home_img/Icon feather-shopping-cart.svg" alt=""
        class="img-fluid cursor-pointer" style="cursor: pointer;" />
    <span class="badge bg-danger d-none d-sm-inline rounded-5 position-absolute" id="cart-count"><?= esc($cartCount ?? 0) ?></span>
</a>

                            </a>
                        <a href="<?= site_url('product_list') ?>">
                            <p class=" btn btn-primary fs-14 fw-medium" style="margin: 0 !important;">
                                Shop
                            </p>
                        </a>


                        <img src="../assets/image/Home_img/menu-3-line.svg"
                            class="img-fluid cursor-pointer menu d-md-none d-sm-inline"
                            style="width: 20px; cursor: pointer;" alt="" />
                    </div>

                </div>
        </section>






<!-- bootstrap alert success start -->
<?php if (session()->getFlashdata('success')): ?>
    <div role="alert" id="alertBox" class="col-3 position-fixed overflow-hidden rounded-2" style="right:-140px; height: 80px; top:92%;z-index:200;transform: translate(-50%, -50%); box-shadow: 0 0.2px 3px rgba(0, 0, 0, 1);">
        <p class="w-100 m-0 d-flex bg-green-600 px-3 align-items-center justify-content-end" style="height: 35px;">
            <button type="button" class="btn-close bg-light" data-bs-dismiss="alert" aria-label="Close"></button>
        </p>
        <p class="w-100 m-0 d-flex px-3 align-items-center bg-white" style="height: 45px;font-size:14px;opacity:0.88">
            <?= session()->getFlashdata('success')?>
        </p>        
    </div>
    <script>
        setTimeout(() => {
            let alert = document.getElementById('alertBox');
            if (alert) {
                setTimeout(() => alert.remove(), 0);
            }
        }, 2000);
    </script>
<?php endif; ?>
<!-- bootstrap alert end -->

<!-- bootstrap alert error start -->
<?php if (session()->getFlashdata('error')): ?>
    <div role="alert" id="alertBox" class="col-3 position-fixed overflow-hidden rounded-2" style="right:-140px; height: 80px; top:92%;z-index:200;transform: translate(-50%, -50%); box-shadow: 0 0.2px 3px rgba(0, 0, 0, 1);">
        <p class="w-100 m-0 d-flex bg-danger px-3 align-items-center justify-content-end" style="height: 35px;">
            <button type="button" class="btn-close bg-light" data-bs-dismiss="alert" aria-label="Close"></button>
        </p>
        <p class="w-100 m-0 d-flex px-3 align-items-center bg-white" style="height: 45px;font-size:14px;opacity:0.88">
            <?=session()->getFlashdata('error') ?>
        </p>        
    </div>
    <script>
        setTimeout(() => {
            let alert = document.getElementById('alertBox');
            if (alert) {
                setTimeout(() => alert.remove(), 0);
            }
        }, 2000);
    </script>
<?php endif; ?>
<!-- bootstrap alert end -->












       
