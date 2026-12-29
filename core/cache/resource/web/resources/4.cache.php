<?php  return array (
  'resourceClass' => 'MODX\\Revolution\\modDocument',
  'resource' => 
  array (
    'id' => 4,
    'type' => 'document',
    'pagetitle' => 'FAQ',
    'longtitle' => '',
    'description' => '',
    'alias' => 'faq',
    'link_attributes' => '',
    'published' => 1,
    'pub_date' => 0,
    'unpub_date' => 0,
    'parent' => 0,
    'isfolder' => 0,
    'introtext' => '',
    'content' => '<body id="faqPage">
    <!-- Hero starts -->
    <section id="hero">
        <img src="assets/images/faq-hero.jpg" alt="Airport Parking - FAQ">
        <div class="hero-content">
            <h1>FAQ</h1>
        </div>
    </section>
    <!-- Hero ends -->

    <!-- FAQ section starts -->
    <section id="faq" class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col text-center">
                    <h2 class="heading text-center">Frequently Asked Questions</h2>
                    <p class="supportive-text text-center">
                        Find answers to common questions about our airport parking services
                    </p>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="faq-item">
                        <button class="faq-question">
                            Can I send different driver to collect the vehicle?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                <b>NO </b>. We recommend you to come and collect the vehicle all the times due to security reasons.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Do we need to sign an agreement
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes, you have to fill some details for the vehicle before you leave, we recommend you to be their 15 Mts before your departure
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                           Can I get my vehicle cleaned when I return?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes of course we can do the clean-up on the day of your arrival with an additional charge.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            What would be the daily parking price?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                You can check the price online.  Just enter your departure date & time and your arrival date & time. Then you\'ll get the exact amount which you need to pay.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            How can I book a parking lot?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Reserve your parking slot via the Reserve Slot section on our main page or WhatsApp us your vehicle number and booking time at <b>+94 76 1414 557</b>                     
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="faq-item">
                        <button class="faq-question">
                            Can I send the details in advance and what are the details
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes, if you can send the following details by email, so you don’t need to wait longer filling the documents 
                                <ul class="list-unstyled">
                                    <li>i. Vehicle Book copy</li>
                                    <li>ii. Owners National Identification Card (NIC) and the Owners Driving License Copy</li>
                                    <li>iii. Residence Prof document for the owner of the vehicle</li>
                                </ul>
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Safety of the Vehicle
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                You will get a GPS tracking when you park the vehicle and any part of the world you can simply log in and check your vehicle
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                           How can I make the payments?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                We have 2 payment methods for you.
                                <ul>
                                    <li>Do a bank transfer and send us the slip by Viber / WhatsApp.</li>
                                    <li>You can pay on the spot when you park the vehicle</li>
                                </ul>
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Can I book online?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes, you can book online! Just use the <strong>Reserve Slot</strong> section
                                on the main page and submit your details to reserve your parking slot in advance.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- FAQ section ends -->

    <script>
        document.querySelectorAll(\'.faq-question\').forEach(button => {
            button.addEventListener(\'click\', () => {
                const item = button.closest(\'.faq-item\');
                document.querySelectorAll(\'.faq-item\').forEach(i => {
                    if (i !== item) i.classList.remove(\'active\');
                });

                item.classList.toggle(\'active\');
            });
        });
    </script>
</body>',
    'richtext' => 1,
    'template' => 2,
    'menuindex' => 3,
    'searchable' => 1,
    'cacheable' => 1,
    'createdby' => 1,
    'createdon' => 1766639462,
    'editedby' => 1,
    'editedon' => 1776426213,
    'deleted' => 0,
    'deletedon' => 0,
    'deletedby' => 0,
    'publishedon' => 1766639460,
    'publishedby' => 1,
    'menutitle' => '',
    'content_dispo' => 0,
    'hidemenu' => 0,
    'class_key' => 'MODX\\Revolution\\modDocument',
    'context_key' => 'web',
    'content_type' => 1,
    'uri' => 'faq.html',
    'uri_override' => 0,
    'hide_children_in_tree' => 0,
    'show_in_tree' => 1,
    'properties' => NULL,
    'alias_visible' => 1,
    '_content' => '<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo WEBSITE_DESCRIPTION; ?>">
    <meta name="keywords" content="<?php echo WEBSITE_KEYWORDS; ?>">
    <meta name="author" content="Airport Parking">
    <meta name="robots" content="index, follow">

    <!-- Page Title -->
    <title>Airport Parking</title>

    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon.ico?v=2" type="image/x-icon">

    <!-- Canonical URL -->
    <link rel="canonical" href="">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="node_modules/@fortawesome/fontawesome-free/css/all.min.css">
    <!-- Swiper JS -->
    <link rel="stylesheet" href="node_modules/swiper/swiper-bundle.min.css">
    <!-- AOS Animations CSS -->
    <link href="node_modules/aos/dist/aos.css" rel="stylesheet">
    <!-- Lightgallery -->
    <link type="text/css" rel="stylesheet" href="node_modules/lightgallery/css/lightgallery-bundle.css" />
    <!-- Stylesheets -->
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/overrides.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
     <!-- SweetAlert2 CSS & JS -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap -->
    <script src="node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- Swiper JS -->
    <script src="node_modules/swiper/swiper-bundle.min.js"></script>
    <!-- AOS Animations JS -->
    <script src="node_modules/aos/dist/aos.js"></script>
    <!-- Whatsapp widget JS -->
    <script src="assets/js/whatsapp-widget.js"></script>
    <!-- Lightgallery -->
    <script src="node_modules/lightgallery/lightgallery.umd.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn" title="Go to top"><img src="assets/images/top-icon.png" alt="top-icon" class="img-fluid" style="
        width: 20px;
        height: 20px;
        display: flex;
    "></button>

</body>

<script>
    //Get the button
    const scrollTopBtn = document.getElementById("scrollTopBtn");

    // Show button when user scrolls down 100px
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollTopBtn.style.display = "block";
        } else {
            scrollTopBtn.style.display = "none";
        }
    }

    // Scroll to top smoothly when clicked
    scrollTopBtn.addEventListener(\'click\', () => {
        window.scrollTo({
            top: 0,
            behavior: \'smooth\'
        });
    });
</script>

</html>
<header>

    <!-- Top Info Bar -->
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="top-left">
                <a href="https://wa.me/94761414557" target="_blank" class="top-link">
                    <i class="fa-brands fa-whatsapp fa-lg"></i> +94 76 1414 557
                </a>
                <a href="mailto:info@airportparking.lk" class="top-link">
                    <i class="fa-regular fa-envelope fa-lg"></i> info@airportparking.lk
                </a>
            </div>
            <div class="top-right">
                <a href="https://www.skyscanner.net/" class="top-link" target="_blank">
                    <i class="fa-solid fa-plane"></i> Flight Info
                </a>
                <a href="https://srilankarentacar.com/" class="top-btn" target="_blank">
                    Rent a Car
                </a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg p-lg-0">
        <div class="container d-flex align-items-center justify-content-between">

            <!-- inline-block + no padding so the % positions of holly/stars match the logo image -->
            <a class="navbar-brand" href="./" style="position:relative;display:inline-block;flex:0 0 150px;width:150px;padding:0;">
                <img class="navbar-logo" src="assets/images/logo-christmas.png" alt="Airport Parking | Logo" style="display:block;width:100%;height:auto;max-height:54px;object-fit:contain;">
            </a>

            <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Explore Vacations</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link active" href="./">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?id=2">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?id=4">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?id=5">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?id=3">Contact</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?id=6" style="white-space: nowrap;">My Account</a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </nav>

</header>

<script>
/* ---------- Navbar: add "scrolled" class on scroll ---------- */
window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

/* ---------- Seasonal: falling snow (home page only) ---------- */
(function () {
    var path = window.location.pathname.replace(/\\/+$/, \'\');
    var pageId = new URLSearchParams(window.location.search).get(\'id\');
    var isHome = document.body.classList.contains(\'home-page\') || path === \'\' || path === \'/airport\' || path.endsWith(\'/index.html\') || (path.endsWith(\'/index.php\') && (!pageId || pageId === \'1\'));
    if (!isHome) return;

    var snowLayer = document.createElement(\'div\');
    snowLayer.className = \'hd-snow-layer\';
    snowLayer.setAttribute(\'aria-hidden\', \'true\');
    document.body.appendChild(snowLayer);

    var flakeCount = window.innerWidth <= 768 ? 22 : 38;
    for (var i = 0; i < flakeCount; i++) {
        var flake = document.createElement(\'span\');
        var dot = document.createElement(\'span\');
        var isGlyph = i % 3 === 0;
        var fallDuration = (8 + Math.random() * 7).toFixed(2);
        var swayDuration = (3 + Math.random() * 3).toFixed(2);
        var delay = (-Math.random() * parseFloat(fallDuration)).toFixed(2);
        var swayDist = (8 + Math.random() * 16).toFixed(1);
        var opacity = (0.45 + Math.random() * 0.45).toFixed(2);

        flake.className = \'hd-snowflake\' + (isGlyph ? \' hd-snowflake--glyph\' : \'\');
        dot.className = \'hd-snowflake-dot\';

        flake.style.left = (Math.random() * 100).toFixed(2) + \'%\';
        flake.style.animationDuration = fallDuration + \'s\';
        flake.style.animationDelay = delay + \'s\';
        flake.style.setProperty(\'--hd-snow-opacity\', opacity);

        dot.style.animationDuration = swayDuration + \'s\';
        dot.style.animationDelay = (-Math.random() * 4).toFixed(2) + \'s\';
        dot.style.setProperty(\'--hd-sway\', swayDist + \'px\');

        if (isGlyph) {
            var glyphSize = (13 + Math.random() * 8).toFixed(1) + \'px\';
            flake.style.width = glyphSize;
            flake.style.height = glyphSize;
            dot.style.fontSize = glyphSize;
            dot.textContent = \'\\u2744\\uFE0E\';
            dot.style.setProperty(\'color\', \'rgba(255,255,255,0.92)\', \'important\');
            dot.style.setProperty(\'background\', \'none\', \'important\');
            dot.style.borderRadius = \'0\';
            dot.style.textShadow = \'0 0 2px rgba(255,255,255,0.25)\';
        } else {
            var dotSize = (5 + Math.random() * 6).toFixed(1) + \'px\';
            flake.style.width = dotSize;
            flake.style.height = dotSize;
            /* light-blue dot (delete this line for white snow on dark pages) */
            dot.style.background = \'radial-gradient(circle, rgba(120,175,230,0.95) 0%, rgba(120,175,230,0.6) 55%, rgba(120,175,230,0) 100%)\';
        }

        flake.appendChild(dot);
        snowLayer.appendChild(flake);
    }
})();

/* ---------- Seasonal: holly + twinkling stars on logo (no hat) ---------- */
/* Positions are set inline so the existing CSS does not need to change */
(function () {
    var star = function (n, color, pos) {
        return \'<svg class="hd-xmas-star hd-xmas-star--\' + n + \'" style="\' + pos + \'" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">\' +
            \'<path d="M12 1 L14.5 9.5 L23 12 L14.5 14.5 L12 23 L9.5 14.5 L1 12 L9.5 9.5 Z" fill="\' + color + \'"/>\' +
        \'</svg>\';
    };

    var xmasDecor =
        \'<svg class="hd-xmas-holly" style="left:50.5%;top:-2%;width:11%;" viewBox="0 0 44 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">\' +
            \'<path d="M26 24 C17 25, 10 21, 4 14 C9 13, 12 10, 11 5 C17 8, 22 13, 26 21 Z" fill="#1E7A46"/>\' +
            \'<path d="M26 24 C17 25, 10 21, 4 14 C12 17, 19 20, 26 22 Z" fill="#145A32" opacity="0.55"/>\' +
            \'<path d="M24 22 C24 13, 28 7, 35 3 C35 8, 38 11, 42 12 C38 17, 33 21, 26 23 Z" fill="#259254"/>\' +
            \'<circle cx="24.5" cy="24.5" r="4.2" fill="#D62828"/>\' +
            \'<circle cx="29.5" cy="26.5" r="3.8" fill="#B91C1C"/>\' +
            \'<circle cx="23" cy="29.5" r="3.5" fill="#EF4444"/>\' +
            \'<circle cx="23.2" cy="23.2" r="1.1" fill="#FFD6D6"/>\' +
            \'<circle cx="28.3" cy="25.3" r="0.9" fill="#FFD6D6"/>\' +
        \'</svg>\' +
        star(1, \'#F6D365\', \'left:54%;top:4%;width:6%;\') +
        star(2, \'#C5A15A\', \'left:92%;top:60%;width:5%;\') +
        star(3, \'#C5A15A\', \'left:36%;top:30%;width:4.5%;\');

    document.querySelectorAll(\'.navbar-brand, .footer-brand\').forEach(function (brand) {
        if (brand.querySelector(\'.navbar-logo, .footer-logo\') && !brand.querySelector(\'.hd-xmas-holly\')) {
            brand.insertAdjacentHTML(\'beforeend\', xmasDecor);
        }
    });
})();
</script>
<body id="faqPage">
    <!-- Hero starts -->
    <section id="hero">
        <img src="assets/images/faq-hero.jpg" alt="Airport Parking - FAQ">
        <div class="hero-content">
            <h1>FAQ</h1>
        </div>
    </section>
    <!-- Hero ends -->

    <!-- FAQ section starts -->
    <section id="faq" class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col text-center">
                    <h2 class="heading text-center">Frequently Asked Questions</h2>
                    <p class="supportive-text text-center">
                        Find answers to common questions about our airport parking services
                    </p>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="faq-item">
                        <button class="faq-question">
                            Can I send different driver to collect the vehicle?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                <b>NO </b>. We recommend you to come and collect the vehicle all the times due to security reasons.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Do we need to sign an agreement
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes, you have to fill some details for the vehicle before you leave, we recommend you to be their 15 Mts before your departure
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                           Can I get my vehicle cleaned when I return?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes of course we can do the clean-up on the day of your arrival with an additional charge.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            What would be the daily parking price?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                You can check the price online.  Just enter your departure date & time and your arrival date & time. Then you\'ll get the exact amount which you need to pay.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            How can I book a parking lot?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Reserve your parking slot via the Reserve Slot section on our main page or WhatsApp us your vehicle number and booking time at <b>+94 76 1414 557</b>                     
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="faq-item">
                        <button class="faq-question">
                            Can I send the details in advance and what are the details
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes, if you can send the following details by email, so you don’t need to wait longer filling the documents 
                                <ul class="list-unstyled">
                                    <li>i. Vehicle Book copy</li>
                                    <li>ii. Owners National Identification Card (NIC) and the Owners Driving License Copy</li>
                                    <li>iii. Residence Prof document for the owner of the vehicle</li>
                                </ul>
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Safety of the Vehicle
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                You will get a GPS tracking when you park the vehicle and any part of the world you can simply log in and check your vehicle
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                           How can I make the payments?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                We have 2 payment methods for you.
                                <ul>
                                    <li>Do a bank transfer and send us the slip by Viber / WhatsApp.</li>
                                    <li>You can pay on the spot when you park the vehicle</li>
                                </ul>
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question">
                            Can I book online?
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes, you can book online! Just use the <strong>Reserve Slot</strong> section
                                on the main page and submit your details to reserve your parking slot in advance.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- FAQ section ends -->

    <script>
        document.querySelectorAll(\'.faq-question\').forEach(button => {
            button.addEventListener(\'click\', () => {
                const item = button.closest(\'.faq-item\');
                document.querySelectorAll(\'.faq-item\').forEach(i => {
                    if (i !== item) i.classList.remove(\'active\');
                });

                item.classList.toggle(\'active\');
            });
        });
    </script>
</body>
<footer>
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-4 col order-lg-1 ">
                <h6 class="footer-logo m-0"><img src="assets/images/footer-logo.png" alt="Airport Parking | Logo"></h6>
                <p class="my-3 my-lg-4">Start your journey stress-free,<br>with secure and easy parking.
                </p>
                <ul class="list-unstyled d-flex" id="footer-social-list">
                    <li class="me-2">
                        <a href="https://www.facebook.com/airportparkinglk" target="_blank" alt="facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    </li>
                    <li class="mx-2">
                        <a href="https://www.instagram.com/airportparking.lk/" target="_blank" alt="instragram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </li>
                    <li class="ms-2">
                        <a href="https://wa.me/94761414557" target="_blank" alt="whatsapp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-md-6 col-lg-4 order-lg-2">
                <h2 class="my-4 mt-lg-0">Links</h2>
                <ul class="list-unstyled" id="footer-nav-link-list">
                    <li>
                        <a href="./">Home</a>
                    </li>
                    <li>
                        <a href="index.php?id=2">About</a>
                    </li>
                    <li>
                        <a href="index.php?id=4">FAQ</a>
                    </li>
                    <li>
                        <a href="index.php?id=5">Gallery</a>
                    </li>
                    <li>
                        <a href="index.php?id=3">Contact</a>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-md-6 col-lg-4 order-lg-4">
                <h2 class="my-4 mt-lg-0">Contact</h2>
                <ul class="list-unstyled" id="footer-contact-list">
                   <li>
                        <img src="assets/images/icons/footer-phone.svg" 
                            alt="Airport Parking | Footer Contact Icon" 
                            class="me-1">

                        <a href="tel:+94761414557">+94 76 141 4557</a>
                    </li>
                    <li class="d-flex align-items-center">
                        <img src="assets/images/icons/footer-email.svg" alt="Airport Parking | Footer Contact Icon" class="me-1">
                        <div class="d-inline-block">
                            <a href="mailto:info@airportparking.lk">info@airportparking.lk</a> 
                        </div>
                    </li>
                    <li>
                        <img src="assets/images/icons/footer-location.svg" alt="Airport Parking | Footer Contact Icon" class="me-1">
                        <a href="https://maps.app.goo.gl/GYYZrAGs9UKBf7j5A" target="_blank">371/5 Negombo Rd, Seeduwa</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row">
    <div class="col-12">
    <p class="m-0 py-4">
        Designed and Developed by 
        <a href="https://explore.vacations/" target="_blank">Explore Vacations</a>. 
        <br class="d-md-none">© <span id="year"></span>
    </p>
</div>

<script>
    document.getElementById("year").textContent = new Date().getFullYear();
</script>
        </div>
    </div>
</footer>

<!--Whatsapp widget-->
<div id="whatsapp-widget">
    <div class="chat-header" id="chat-header">
        <div class="avatar-container">
            <img src="assets/images/whatsapp-img.jpg" alt="logo">
            <div class="online-dot"></div>
        </div>
        <div class="chat-header-info">
            <span style="transform: translateY(2px);">Airport Parking</span>
            <div style="color: #eeeeee;">online</div>

        </div>
        <button class="close-btn" id="close-btn">&times;</button>
    </div>
    <div class="chat-content" id="chat-content">
    </div>
    <div class="message-input" id="message-input">
        <button class="whatsapp-btn" id="whatsapp-btn">Chat in WhatsApp</button>
    </div>
    <div class="chat-icon" id="chat-icon">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
    </div>
</div>',
    '_isForward' => false,
  ),
  'contentType' => 
  array (
    'id' => 1,
    'name' => 'HTML',
    'description' => 'HTML content',
    'mime_type' => 'text/html',
    'file_extensions' => '.html',
    'icon' => '',
    'headers' => NULL,
    'binary' => 0,
  ),
  'policyCache' => 
  array (
  ),
  'elementCache' => 
  array (
    '[[$header?]]' => '<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo WEBSITE_DESCRIPTION; ?>">
    <meta name="keywords" content="<?php echo WEBSITE_KEYWORDS; ?>">
    <meta name="author" content="Airport Parking">
    <meta name="robots" content="index, follow">

    <!-- Page Title -->
    <title>Airport Parking</title>

    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon.ico?v=2" type="image/x-icon">

    <!-- Canonical URL -->
    <link rel="canonical" href="">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="node_modules/@fortawesome/fontawesome-free/css/all.min.css">
    <!-- Swiper JS -->
    <link rel="stylesheet" href="node_modules/swiper/swiper-bundle.min.css">
    <!-- AOS Animations CSS -->
    <link href="node_modules/aos/dist/aos.css" rel="stylesheet">
    <!-- Lightgallery -->
    <link type="text/css" rel="stylesheet" href="node_modules/lightgallery/css/lightgallery-bundle.css" />
    <!-- Stylesheets -->
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/overrides.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
     <!-- SweetAlert2 CSS & JS -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap -->
    <script src="node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- Swiper JS -->
    <script src="node_modules/swiper/swiper-bundle.min.js"></script>
    <!-- AOS Animations JS -->
    <script src="node_modules/aos/dist/aos.js"></script>
    <!-- Whatsapp widget JS -->
    <script src="assets/js/whatsapp-widget.js"></script>
    <!-- Lightgallery -->
    <script src="node_modules/lightgallery/lightgallery.umd.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn" title="Go to top"><img src="assets/images/top-icon.png" alt="top-icon" class="img-fluid" style="
        width: 20px;
        height: 20px;
        display: flex;
    "></button>

</body>

<script>
    //Get the button
    const scrollTopBtn = document.getElementById("scrollTopBtn");

    // Show button when user scrolls down 100px
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollTopBtn.style.display = "block";
        } else {
            scrollTopBtn.style.display = "none";
        }
    }

    // Scroll to top smoothly when clicked
    scrollTopBtn.addEventListener(\'click\', () => {
        window.scrollTo({
            top: 0,
            behavior: \'smooth\'
        });
    });
</script>

</html>',
    '[[~2]]' => 'index.php?id=2',
    '[[~4]]' => 'index.php?id=4',
    '[[~5]]' => 'index.php?id=5',
    '[[~3]]' => 'index.php?id=3',
    '[[~6]]' => 'index.php?id=6',
    '[[$navbar?]]' => '<header>

    <!-- Top Info Bar -->
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="top-left">
                <a href="https://wa.me/94761414557" target="_blank" class="top-link">
                    <i class="fa-brands fa-whatsapp fa-lg"></i> +94 76 1414 557
                </a>
                <a href="mailto:info@airportparking.lk" class="top-link">
                    <i class="fa-regular fa-envelope fa-lg"></i> info@airportparking.lk
                </a>
            </div>
            <div class="top-right">
                <a href="https://www.skyscanner.net/" class="top-link" target="_blank">
                    <i class="fa-solid fa-plane"></i> Flight Info
                </a>
                <a href="https://srilankarentacar.com/" class="top-btn" target="_blank">
                    Rent a Car
                </a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg p-lg-0">
        <div class="container d-flex align-items-center justify-content-between">

            <!-- inline-block + no padding so the % positions of holly/stars match the logo image -->
            <a class="navbar-brand" href="./" style="position:relative;display:inline-block;flex:0 0 150px;width:150px;padding:0;">
                <img class="navbar-logo" src="assets/images/logo-christmas.png" alt="Airport Parking | Logo" style="display:block;width:100%;height:auto;max-height:54px;object-fit:contain;">
            </a>

            <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Explore Vacations</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link active" href="./">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?id=2">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?id=4">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?id=5">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?id=3">Contact</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?id=6" style="white-space: nowrap;">My Account</a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </nav>

</header>

<script>
/* ---------- Navbar: add "scrolled" class on scroll ---------- */
window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

/* ---------- Seasonal: falling snow (home page only) ---------- */
(function () {
    var path = window.location.pathname.replace(/\\/+$/, \'\');
    var pageId = new URLSearchParams(window.location.search).get(\'id\');
    var isHome = document.body.classList.contains(\'home-page\') || path === \'\' || path === \'/airport\' || path.endsWith(\'/index.html\') || (path.endsWith(\'/index.php\') && (!pageId || pageId === \'1\'));
    if (!isHome) return;

    var snowLayer = document.createElement(\'div\');
    snowLayer.className = \'hd-snow-layer\';
    snowLayer.setAttribute(\'aria-hidden\', \'true\');
    document.body.appendChild(snowLayer);

    var flakeCount = window.innerWidth <= 768 ? 22 : 38;
    for (var i = 0; i < flakeCount; i++) {
        var flake = document.createElement(\'span\');
        var dot = document.createElement(\'span\');
        var isGlyph = i % 3 === 0;
        var fallDuration = (8 + Math.random() * 7).toFixed(2);
        var swayDuration = (3 + Math.random() * 3).toFixed(2);
        var delay = (-Math.random() * parseFloat(fallDuration)).toFixed(2);
        var swayDist = (8 + Math.random() * 16).toFixed(1);
        var opacity = (0.45 + Math.random() * 0.45).toFixed(2);

        flake.className = \'hd-snowflake\' + (isGlyph ? \' hd-snowflake--glyph\' : \'\');
        dot.className = \'hd-snowflake-dot\';

        flake.style.left = (Math.random() * 100).toFixed(2) + \'%\';
        flake.style.animationDuration = fallDuration + \'s\';
        flake.style.animationDelay = delay + \'s\';
        flake.style.setProperty(\'--hd-snow-opacity\', opacity);

        dot.style.animationDuration = swayDuration + \'s\';
        dot.style.animationDelay = (-Math.random() * 4).toFixed(2) + \'s\';
        dot.style.setProperty(\'--hd-sway\', swayDist + \'px\');

        if (isGlyph) {
            var glyphSize = (13 + Math.random() * 8).toFixed(1) + \'px\';
            flake.style.width = glyphSize;
            flake.style.height = glyphSize;
            dot.style.fontSize = glyphSize;
            dot.textContent = \'\\u2744\\uFE0E\';
            dot.style.setProperty(\'color\', \'rgba(255,255,255,0.92)\', \'important\');
            dot.style.setProperty(\'background\', \'none\', \'important\');
            dot.style.borderRadius = \'0\';
            dot.style.textShadow = \'0 0 2px rgba(255,255,255,0.25)\';
        } else {
            var dotSize = (5 + Math.random() * 6).toFixed(1) + \'px\';
            flake.style.width = dotSize;
            flake.style.height = dotSize;
            /* light-blue dot (delete this line for white snow on dark pages) */
            dot.style.background = \'radial-gradient(circle, rgba(120,175,230,0.95) 0%, rgba(120,175,230,0.6) 55%, rgba(120,175,230,0) 100%)\';
        }

        flake.appendChild(dot);
        snowLayer.appendChild(flake);
    }
})();

/* ---------- Seasonal: holly + twinkling stars on logo (no hat) ---------- */
/* Positions are set inline so the existing CSS does not need to change */
(function () {
    var star = function (n, color, pos) {
        return \'<svg class="hd-xmas-star hd-xmas-star--\' + n + \'" style="\' + pos + \'" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">\' +
            \'<path d="M12 1 L14.5 9.5 L23 12 L14.5 14.5 L12 23 L9.5 14.5 L1 12 L9.5 9.5 Z" fill="\' + color + \'"/>\' +
        \'</svg>\';
    };

    var xmasDecor =
        \'<svg class="hd-xmas-holly" style="left:50.5%;top:-2%;width:11%;" viewBox="0 0 44 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">\' +
            \'<path d="M26 24 C17 25, 10 21, 4 14 C9 13, 12 10, 11 5 C17 8, 22 13, 26 21 Z" fill="#1E7A46"/>\' +
            \'<path d="M26 24 C17 25, 10 21, 4 14 C12 17, 19 20, 26 22 Z" fill="#145A32" opacity="0.55"/>\' +
            \'<path d="M24 22 C24 13, 28 7, 35 3 C35 8, 38 11, 42 12 C38 17, 33 21, 26 23 Z" fill="#259254"/>\' +
            \'<circle cx="24.5" cy="24.5" r="4.2" fill="#D62828"/>\' +
            \'<circle cx="29.5" cy="26.5" r="3.8" fill="#B91C1C"/>\' +
            \'<circle cx="23" cy="29.5" r="3.5" fill="#EF4444"/>\' +
            \'<circle cx="23.2" cy="23.2" r="1.1" fill="#FFD6D6"/>\' +
            \'<circle cx="28.3" cy="25.3" r="0.9" fill="#FFD6D6"/>\' +
        \'</svg>\' +
        star(1, \'#F6D365\', \'left:54%;top:4%;width:6%;\') +
        star(2, \'#C5A15A\', \'left:92%;top:60%;width:5%;\') +
        star(3, \'#C5A15A\', \'left:36%;top:30%;width:4.5%;\');

    document.querySelectorAll(\'.navbar-brand, .footer-brand\').forEach(function (brand) {
        if (brand.querySelector(\'.navbar-logo, .footer-logo\') && !brand.querySelector(\'.hd-xmas-holly\')) {
            brand.insertAdjacentHTML(\'beforeend\', xmasDecor);
        }
    });
})();
</script>',
    '[[$footer?]]' => '<footer>
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-4 col order-lg-1 ">
                <h6 class="footer-logo m-0"><img src="assets/images/footer-logo.png" alt="Airport Parking | Logo"></h6>
                <p class="my-3 my-lg-4">Start your journey stress-free,<br>with secure and easy parking.
                </p>
                <ul class="list-unstyled d-flex" id="footer-social-list">
                    <li class="me-2">
                        <a href="https://www.facebook.com/airportparkinglk" target="_blank" alt="facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    </li>
                    <li class="mx-2">
                        <a href="https://www.instagram.com/airportparking.lk/" target="_blank" alt="instragram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </li>
                    <li class="ms-2">
                        <a href="https://wa.me/94761414557" target="_blank" alt="whatsapp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-md-6 col-lg-4 order-lg-2">
                <h2 class="my-4 mt-lg-0">Links</h2>
                <ul class="list-unstyled" id="footer-nav-link-list">
                    <li>
                        <a href="./">Home</a>
                    </li>
                    <li>
                        <a href="index.php?id=2">About</a>
                    </li>
                    <li>
                        <a href="index.php?id=4">FAQ</a>
                    </li>
                    <li>
                        <a href="index.php?id=5">Gallery</a>
                    </li>
                    <li>
                        <a href="index.php?id=3">Contact</a>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-md-6 col-lg-4 order-lg-4">
                <h2 class="my-4 mt-lg-0">Contact</h2>
                <ul class="list-unstyled" id="footer-contact-list">
                   <li>
                        <img src="assets/images/icons/footer-phone.svg" 
                            alt="Airport Parking | Footer Contact Icon" 
                            class="me-1">

                        <a href="tel:+94761414557">+94 76 141 4557</a>
                    </li>
                    <li class="d-flex align-items-center">
                        <img src="assets/images/icons/footer-email.svg" alt="Airport Parking | Footer Contact Icon" class="me-1">
                        <div class="d-inline-block">
                            <a href="mailto:info@airportparking.lk">info@airportparking.lk</a> 
                        </div>
                    </li>
                    <li>
                        <img src="assets/images/icons/footer-location.svg" alt="Airport Parking | Footer Contact Icon" class="me-1">
                        <a href="https://maps.app.goo.gl/GYYZrAGs9UKBf7j5A" target="_blank">371/5 Negombo Rd, Seeduwa</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row">
    <div class="col-12">
    <p class="m-0 py-4">
        Designed and Developed by 
        <a href="https://explore.vacations/" target="_blank">Explore Vacations</a>. 
        <br class="d-md-none">© <span id="year"></span>
    </p>
</div>

<script>
    document.getElementById("year").textContent = new Date().getFullYear();
</script>
        </div>
    </div>
</footer>

<!--Whatsapp widget-->
<div id="whatsapp-widget">
    <div class="chat-header" id="chat-header">
        <div class="avatar-container">
            <img src="assets/images/whatsapp-img.jpg" alt="logo">
            <div class="online-dot"></div>
        </div>
        <div class="chat-header-info">
            <span style="transform: translateY(2px);">Airport Parking</span>
            <div style="color: #eeeeee;">online</div>

        </div>
        <button class="close-btn" id="close-btn">&times;</button>
    </div>
    <div class="chat-content" id="chat-content">
    </div>
    <div class="message-input" id="message-input">
        <button class="whatsapp-btn" id="whatsapp-btn">Chat in WhatsApp</button>
    </div>
    <div class="chat-icon" id="chat-icon">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
    </div>
</div>',
  ),
  'sourceCache' => 
  array (
    'MODX\\Revolution\\modChunk' => 
    array (
      'header' => 
      array (
        'fields' => 
        array (
          'id' => 2,
          'source' => 1,
          'property_preprocess' => false,
          'name' => 'header',
          'description' => '',
          'editor_type' => 0,
          'category' => 0,
          'cache_type' => 0,
          'snippet' => '<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo WEBSITE_DESCRIPTION; ?>">
    <meta name="keywords" content="<?php echo WEBSITE_KEYWORDS; ?>">
    <meta name="author" content="Airport Parking">
    <meta name="robots" content="index, follow">

    <!-- Page Title -->
    <title>Airport Parking</title>

    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon.ico?v=2" type="image/x-icon">

    <!-- Canonical URL -->
    <link rel="canonical" href="">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="node_modules/@fortawesome/fontawesome-free/css/all.min.css">
    <!-- Swiper JS -->
    <link rel="stylesheet" href="node_modules/swiper/swiper-bundle.min.css">
    <!-- AOS Animations CSS -->
    <link href="node_modules/aos/dist/aos.css" rel="stylesheet">
    <!-- Lightgallery -->
    <link type="text/css" rel="stylesheet" href="node_modules/lightgallery/css/lightgallery-bundle.css" />
    <!-- Stylesheets -->
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/overrides.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
     <!-- SweetAlert2 CSS & JS -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap -->
    <script src="node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- Swiper JS -->
    <script src="node_modules/swiper/swiper-bundle.min.js"></script>
    <!-- AOS Animations JS -->
    <script src="node_modules/aos/dist/aos.js"></script>
    <!-- Whatsapp widget JS -->
    <script src="assets/js/whatsapp-widget.js"></script>
    <!-- Lightgallery -->
    <script src="node_modules/lightgallery/lightgallery.umd.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn" title="Go to top"><img src="assets/images/top-icon.png" alt="top-icon" class="img-fluid" style="
        width: 20px;
        height: 20px;
        display: flex;
    "></button>

</body>

<script>
    //Get the button
    const scrollTopBtn = document.getElementById("scrollTopBtn");

    // Show button when user scrolls down 100px
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollTopBtn.style.display = "block";
        } else {
            scrollTopBtn.style.display = "none";
        }
    }

    // Scroll to top smoothly when clicked
    scrollTopBtn.addEventListener(\'click\', () => {
        window.scrollTo({
            top: 0,
            behavior: \'smooth\'
        });
    });
</script>

</html>',
          'locked' => false,
          'properties' => 
          array (
          ),
          'static' => false,
          'static_file' => '',
          'content' => '<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo WEBSITE_DESCRIPTION; ?>">
    <meta name="keywords" content="<?php echo WEBSITE_KEYWORDS; ?>">
    <meta name="author" content="Airport Parking">
    <meta name="robots" content="index, follow">

    <!-- Page Title -->
    <title>Airport Parking</title>

    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon.ico?v=2" type="image/x-icon">

    <!-- Canonical URL -->
    <link rel="canonical" href="">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="node_modules/@fortawesome/fontawesome-free/css/all.min.css">
    <!-- Swiper JS -->
    <link rel="stylesheet" href="node_modules/swiper/swiper-bundle.min.css">
    <!-- AOS Animations CSS -->
    <link href="node_modules/aos/dist/aos.css" rel="stylesheet">
    <!-- Lightgallery -->
    <link type="text/css" rel="stylesheet" href="node_modules/lightgallery/css/lightgallery-bundle.css" />
    <!-- Stylesheets -->
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/overrides.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
     <!-- SweetAlert2 CSS & JS -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap -->
    <script src="node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- Swiper JS -->
    <script src="node_modules/swiper/swiper-bundle.min.js"></script>
    <!-- AOS Animations JS -->
    <script src="node_modules/aos/dist/aos.js"></script>
    <!-- Whatsapp widget JS -->
    <script src="assets/js/whatsapp-widget.js"></script>
    <!-- Lightgallery -->
    <script src="node_modules/lightgallery/lightgallery.umd.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn" title="Go to top"><img src="assets/images/top-icon.png" alt="top-icon" class="img-fluid" style="
        width: 20px;
        height: 20px;
        display: flex;
    "></button>

</body>

<script>
    //Get the button
    const scrollTopBtn = document.getElementById("scrollTopBtn");

    // Show button when user scrolls down 100px
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollTopBtn.style.display = "block";
        } else {
            scrollTopBtn.style.display = "none";
        }
    }

    // Scroll to top smoothly when clicked
    scrollTopBtn.addEventListener(\'click\', () => {
        window.scrollTo({
            top: 0,
            behavior: \'smooth\'
        });
    });
</script>

</html>',
        ),
        'policies' => 
        array (
        ),
        'source' => 
        array (
          'id' => 1,
          'name' => 'Filesystem',
          'description' => '',
          'class_key' => 'MODX\\Revolution\\Sources\\modFileMediaSource',
          'properties' => 
          array (
          ),
          'is_stream' => true,
        ),
      ),
      'navbar' => 
      array (
        'fields' => 
        array (
          'id' => 3,
          'source' => 1,
          'property_preprocess' => false,
          'name' => 'navbar',
          'description' => '',
          'editor_type' => 0,
          'category' => 0,
          'cache_type' => 0,
          'snippet' => '<header>

    <!-- Top Info Bar -->
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="top-left">
                <a href="https://wa.me/94761414557" target="_blank" class="top-link">
                    <i class="fa-brands fa-whatsapp fa-lg"></i> +94 76 1414 557
                </a>
                <a href="mailto:info@airportparking.lk" class="top-link">
                    <i class="fa-regular fa-envelope fa-lg"></i> info@airportparking.lk
                </a>
            </div>
            <div class="top-right">
                <a href="https://www.skyscanner.net/" class="top-link" target="_blank">
                    <i class="fa-solid fa-plane"></i> Flight Info
                </a>
                <a href="https://srilankarentacar.com/" class="top-btn" target="_blank">
                    Rent a Car
                </a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg p-lg-0">
        <div class="container d-flex align-items-center justify-content-between">

            <!-- inline-block + no padding so the % positions of holly/stars match the logo image -->
            <a class="navbar-brand" href="./" style="position:relative;display:inline-block;flex:0 0 150px;width:150px;padding:0;">
                <img class="navbar-logo" src="assets/images/logo-christmas.png" alt="Airport Parking | Logo" style="display:block;width:100%;height:auto;max-height:54px;object-fit:contain;">
            </a>

            <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Explore Vacations</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link active" href="./">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="[[~2]]">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="[[~4]]">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link" href="[[~5]]">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link" href="[[~3]]">Contact</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="[[~6]]" style="white-space: nowrap;">My Account</a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </nav>

</header>

<script>
/* ---------- Navbar: add "scrolled" class on scroll ---------- */
window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

/* ---------- Seasonal: falling snow (home page only) ---------- */
(function () {
    var path = window.location.pathname.replace(/\\/+$/, \'\');
    var pageId = new URLSearchParams(window.location.search).get(\'id\');
    var isHome = document.body.classList.contains(\'home-page\') || path === \'\' || path === \'/airport\' || path.endsWith(\'/index.html\') || (path.endsWith(\'/index.php\') && (!pageId || pageId === \'1\'));
    if (!isHome) return;

    var snowLayer = document.createElement(\'div\');
    snowLayer.className = \'hd-snow-layer\';
    snowLayer.setAttribute(\'aria-hidden\', \'true\');
    document.body.appendChild(snowLayer);

    var flakeCount = window.innerWidth <= 768 ? 22 : 38;
    for (var i = 0; i < flakeCount; i++) {
        var flake = document.createElement(\'span\');
        var dot = document.createElement(\'span\');
        var isGlyph = i % 3 === 0;
        var fallDuration = (8 + Math.random() * 7).toFixed(2);
        var swayDuration = (3 + Math.random() * 3).toFixed(2);
        var delay = (-Math.random() * parseFloat(fallDuration)).toFixed(2);
        var swayDist = (8 + Math.random() * 16).toFixed(1);
        var opacity = (0.45 + Math.random() * 0.45).toFixed(2);

        flake.className = \'hd-snowflake\' + (isGlyph ? \' hd-snowflake--glyph\' : \'\');
        dot.className = \'hd-snowflake-dot\';

        flake.style.left = (Math.random() * 100).toFixed(2) + \'%\';
        flake.style.animationDuration = fallDuration + \'s\';
        flake.style.animationDelay = delay + \'s\';
        flake.style.setProperty(\'--hd-snow-opacity\', opacity);

        dot.style.animationDuration = swayDuration + \'s\';
        dot.style.animationDelay = (-Math.random() * 4).toFixed(2) + \'s\';
        dot.style.setProperty(\'--hd-sway\', swayDist + \'px\');

        if (isGlyph) {
            var glyphSize = (13 + Math.random() * 8).toFixed(1) + \'px\';
            flake.style.width = glyphSize;
            flake.style.height = glyphSize;
            dot.style.fontSize = glyphSize;
            dot.textContent = \'\\u2744\\uFE0E\';
            dot.style.setProperty(\'color\', \'rgba(255,255,255,0.92)\', \'important\');
            dot.style.setProperty(\'background\', \'none\', \'important\');
            dot.style.borderRadius = \'0\';
            dot.style.textShadow = \'0 0 2px rgba(255,255,255,0.25)\';
        } else {
            var dotSize = (5 + Math.random() * 6).toFixed(1) + \'px\';
            flake.style.width = dotSize;
            flake.style.height = dotSize;
            /* light-blue dot (delete this line for white snow on dark pages) */
            dot.style.background = \'radial-gradient(circle, rgba(120,175,230,0.95) 0%, rgba(120,175,230,0.6) 55%, rgba(120,175,230,0) 100%)\';
        }

        flake.appendChild(dot);
        snowLayer.appendChild(flake);
    }
})();

/* ---------- Seasonal: holly + twinkling stars on logo (no hat) ---------- */
/* Positions are set inline so the existing CSS does not need to change */
(function () {
    var star = function (n, color, pos) {
        return \'<svg class="hd-xmas-star hd-xmas-star--\' + n + \'" style="\' + pos + \'" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">\' +
            \'<path d="M12 1 L14.5 9.5 L23 12 L14.5 14.5 L12 23 L9.5 14.5 L1 12 L9.5 9.5 Z" fill="\' + color + \'"/>\' +
        \'</svg>\';
    };

    var xmasDecor =
        \'<svg class="hd-xmas-holly" style="left:50.5%;top:-2%;width:11%;" viewBox="0 0 44 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">\' +
            \'<path d="M26 24 C17 25, 10 21, 4 14 C9 13, 12 10, 11 5 C17 8, 22 13, 26 21 Z" fill="#1E7A46"/>\' +
            \'<path d="M26 24 C17 25, 10 21, 4 14 C12 17, 19 20, 26 22 Z" fill="#145A32" opacity="0.55"/>\' +
            \'<path d="M24 22 C24 13, 28 7, 35 3 C35 8, 38 11, 42 12 C38 17, 33 21, 26 23 Z" fill="#259254"/>\' +
            \'<circle cx="24.5" cy="24.5" r="4.2" fill="#D62828"/>\' +
            \'<circle cx="29.5" cy="26.5" r="3.8" fill="#B91C1C"/>\' +
            \'<circle cx="23" cy="29.5" r="3.5" fill="#EF4444"/>\' +
            \'<circle cx="23.2" cy="23.2" r="1.1" fill="#FFD6D6"/>\' +
            \'<circle cx="28.3" cy="25.3" r="0.9" fill="#FFD6D6"/>\' +
        \'</svg>\' +
        star(1, \'#F6D365\', \'left:54%;top:4%;width:6%;\') +
        star(2, \'#C5A15A\', \'left:92%;top:60%;width:5%;\') +
        star(3, \'#C5A15A\', \'left:36%;top:30%;width:4.5%;\');

    document.querySelectorAll(\'.navbar-brand, .footer-brand\').forEach(function (brand) {
        if (brand.querySelector(\'.navbar-logo, .footer-logo\') && !brand.querySelector(\'.hd-xmas-holly\')) {
            brand.insertAdjacentHTML(\'beforeend\', xmasDecor);
        }
    });
})();
</script>',
          'locked' => false,
          'properties' => 
          array (
          ),
          'static' => false,
          'static_file' => '',
          'content' => '<header>

    <!-- Top Info Bar -->
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="top-left">
                <a href="https://wa.me/94761414557" target="_blank" class="top-link">
                    <i class="fa-brands fa-whatsapp fa-lg"></i> +94 76 1414 557
                </a>
                <a href="mailto:info@airportparking.lk" class="top-link">
                    <i class="fa-regular fa-envelope fa-lg"></i> info@airportparking.lk
                </a>
            </div>
            <div class="top-right">
                <a href="https://www.skyscanner.net/" class="top-link" target="_blank">
                    <i class="fa-solid fa-plane"></i> Flight Info
                </a>
                <a href="https://srilankarentacar.com/" class="top-btn" target="_blank">
                    Rent a Car
                </a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg p-lg-0">
        <div class="container d-flex align-items-center justify-content-between">

            <!-- inline-block + no padding so the % positions of holly/stars match the logo image -->
            <a class="navbar-brand" href="./" style="position:relative;display:inline-block;flex:0 0 150px;width:150px;padding:0;">
                <img class="navbar-logo" src="assets/images/logo-christmas.png" alt="Airport Parking | Logo" style="display:block;width:100%;height:auto;max-height:54px;object-fit:contain;">
            </a>

            <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Explore Vacations</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link active" href="./">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="[[~2]]">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="[[~4]]">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link" href="[[~5]]">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link" href="[[~3]]">Contact</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="[[~6]]" style="white-space: nowrap;">My Account</a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </nav>

</header>

<script>
/* ---------- Navbar: add "scrolled" class on scroll ---------- */
window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

/* ---------- Seasonal: falling snow (home page only) ---------- */
(function () {
    var path = window.location.pathname.replace(/\\/+$/, \'\');
    var pageId = new URLSearchParams(window.location.search).get(\'id\');
    var isHome = document.body.classList.contains(\'home-page\') || path === \'\' || path === \'/airport\' || path.endsWith(\'/index.html\') || (path.endsWith(\'/index.php\') && (!pageId || pageId === \'1\'));
    if (!isHome) return;

    var snowLayer = document.createElement(\'div\');
    snowLayer.className = \'hd-snow-layer\';
    snowLayer.setAttribute(\'aria-hidden\', \'true\');
    document.body.appendChild(snowLayer);

    var flakeCount = window.innerWidth <= 768 ? 22 : 38;
    for (var i = 0; i < flakeCount; i++) {
        var flake = document.createElement(\'span\');
        var dot = document.createElement(\'span\');
        var isGlyph = i % 3 === 0;
        var fallDuration = (8 + Math.random() * 7).toFixed(2);
        var swayDuration = (3 + Math.random() * 3).toFixed(2);
        var delay = (-Math.random() * parseFloat(fallDuration)).toFixed(2);
        var swayDist = (8 + Math.random() * 16).toFixed(1);
        var opacity = (0.45 + Math.random() * 0.45).toFixed(2);

        flake.className = \'hd-snowflake\' + (isGlyph ? \' hd-snowflake--glyph\' : \'\');
        dot.className = \'hd-snowflake-dot\';

        flake.style.left = (Math.random() * 100).toFixed(2) + \'%\';
        flake.style.animationDuration = fallDuration + \'s\';
        flake.style.animationDelay = delay + \'s\';
        flake.style.setProperty(\'--hd-snow-opacity\', opacity);

        dot.style.animationDuration = swayDuration + \'s\';
        dot.style.animationDelay = (-Math.random() * 4).toFixed(2) + \'s\';
        dot.style.setProperty(\'--hd-sway\', swayDist + \'px\');

        if (isGlyph) {
            var glyphSize = (13 + Math.random() * 8).toFixed(1) + \'px\';
            flake.style.width = glyphSize;
            flake.style.height = glyphSize;
            dot.style.fontSize = glyphSize;
            dot.textContent = \'\\u2744\\uFE0E\';
            dot.style.setProperty(\'color\', \'rgba(255,255,255,0.92)\', \'important\');
            dot.style.setProperty(\'background\', \'none\', \'important\');
            dot.style.borderRadius = \'0\';
            dot.style.textShadow = \'0 0 2px rgba(255,255,255,0.25)\';
        } else {
            var dotSize = (5 + Math.random() * 6).toFixed(1) + \'px\';
            flake.style.width = dotSize;
            flake.style.height = dotSize;
            /* light-blue dot (delete this line for white snow on dark pages) */
            dot.style.background = \'radial-gradient(circle, rgba(120,175,230,0.95) 0%, rgba(120,175,230,0.6) 55%, rgba(120,175,230,0) 100%)\';
        }

        flake.appendChild(dot);
        snowLayer.appendChild(flake);
    }
})();

/* ---------- Seasonal: holly + twinkling stars on logo (no hat) ---------- */
/* Positions are set inline so the existing CSS does not need to change */
(function () {
    var star = function (n, color, pos) {
        return \'<svg class="hd-xmas-star hd-xmas-star--\' + n + \'" style="\' + pos + \'" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">\' +
            \'<path d="M12 1 L14.5 9.5 L23 12 L14.5 14.5 L12 23 L9.5 14.5 L1 12 L9.5 9.5 Z" fill="\' + color + \'"/>\' +
        \'</svg>\';
    };

    var xmasDecor =
        \'<svg class="hd-xmas-holly" style="left:50.5%;top:-2%;width:11%;" viewBox="0 0 44 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">\' +
            \'<path d="M26 24 C17 25, 10 21, 4 14 C9 13, 12 10, 11 5 C17 8, 22 13, 26 21 Z" fill="#1E7A46"/>\' +
            \'<path d="M26 24 C17 25, 10 21, 4 14 C12 17, 19 20, 26 22 Z" fill="#145A32" opacity="0.55"/>\' +
            \'<path d="M24 22 C24 13, 28 7, 35 3 C35 8, 38 11, 42 12 C38 17, 33 21, 26 23 Z" fill="#259254"/>\' +
            \'<circle cx="24.5" cy="24.5" r="4.2" fill="#D62828"/>\' +
            \'<circle cx="29.5" cy="26.5" r="3.8" fill="#B91C1C"/>\' +
            \'<circle cx="23" cy="29.5" r="3.5" fill="#EF4444"/>\' +
            \'<circle cx="23.2" cy="23.2" r="1.1" fill="#FFD6D6"/>\' +
            \'<circle cx="28.3" cy="25.3" r="0.9" fill="#FFD6D6"/>\' +
        \'</svg>\' +
        star(1, \'#F6D365\', \'left:54%;top:4%;width:6%;\') +
        star(2, \'#C5A15A\', \'left:92%;top:60%;width:5%;\') +
        star(3, \'#C5A15A\', \'left:36%;top:30%;width:4.5%;\');

    document.querySelectorAll(\'.navbar-brand, .footer-brand\').forEach(function (brand) {
        if (brand.querySelector(\'.navbar-logo, .footer-logo\') && !brand.querySelector(\'.hd-xmas-holly\')) {
            brand.insertAdjacentHTML(\'beforeend\', xmasDecor);
        }
    });
})();
</script>',
        ),
        'policies' => 
        array (
        ),
        'source' => 
        array (
          'id' => 1,
          'name' => 'Filesystem',
          'description' => '',
          'class_key' => 'MODX\\Revolution\\Sources\\modFileMediaSource',
          'properties' => 
          array (
          ),
          'is_stream' => true,
        ),
      ),
      'footer' => 
      array (
        'fields' => 
        array (
          'id' => 1,
          'source' => 1,
          'property_preprocess' => false,
          'name' => 'footer',
          'description' => '',
          'editor_type' => 0,
          'category' => 0,
          'cache_type' => 0,
          'snippet' => '<footer>
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-4 col order-lg-1 ">
                <h6 class="footer-logo m-0"><img src="assets/images/footer-logo.png" alt="Airport Parking | Logo"></h6>
                <p class="my-3 my-lg-4">Start your journey stress-free,<br>with secure and easy parking.
                </p>
                <ul class="list-unstyled d-flex" id="footer-social-list">
                    <li class="me-2">
                        <a href="https://www.facebook.com/airportparkinglk" target="_blank" alt="facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    </li>
                    <li class="mx-2">
                        <a href="https://www.instagram.com/airportparking.lk/" target="_blank" alt="instragram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </li>
                    <li class="ms-2">
                        <a href="https://wa.me/94761414557" target="_blank" alt="whatsapp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-md-6 col-lg-4 order-lg-2">
                <h2 class="my-4 mt-lg-0">Links</h2>
                <ul class="list-unstyled" id="footer-nav-link-list">
                    <li>
                        <a href="./">Home</a>
                    </li>
                    <li>
                        <a href="[[~2]]">About</a>
                    </li>
                    <li>
                        <a href="[[~4]]">FAQ</a>
                    </li>
                    <li>
                        <a href="[[~5]]">Gallery</a>
                    </li>
                    <li>
                        <a href="[[~3]]">Contact</a>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-md-6 col-lg-4 order-lg-4">
                <h2 class="my-4 mt-lg-0">Contact</h2>
                <ul class="list-unstyled" id="footer-contact-list">
                   <li>
                        <img src="assets/images/icons/footer-phone.svg" 
                            alt="Airport Parking | Footer Contact Icon" 
                            class="me-1">

                        <a href="tel:+94761414557">+94 76 141 4557</a>
                    </li>
                    <li class="d-flex align-items-center">
                        <img src="assets/images/icons/footer-email.svg" alt="Airport Parking | Footer Contact Icon" class="me-1">
                        <div class="d-inline-block">
                            <a href="mailto:info@airportparking.lk">info@airportparking.lk</a> 
                        </div>
                    </li>
                    <li>
                        <img src="assets/images/icons/footer-location.svg" alt="Airport Parking | Footer Contact Icon" class="me-1">
                        <a href="https://maps.app.goo.gl/GYYZrAGs9UKBf7j5A" target="_blank">371/5 Negombo Rd, Seeduwa</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row">
    <div class="col-12">
    <p class="m-0 py-4">
        Designed and Developed by 
        <a href="https://explore.vacations/" target="_blank">Explore Vacations</a>. 
        <br class="d-md-none">© <span id="year"></span>
    </p>
</div>

<script>
    document.getElementById("year").textContent = new Date().getFullYear();
</script>
        </div>
    </div>
</footer>

<!--Whatsapp widget-->
<div id="whatsapp-widget">
    <div class="chat-header" id="chat-header">
        <div class="avatar-container">
            <img src="assets/images/whatsapp-img.jpg" alt="logo">
            <div class="online-dot"></div>
        </div>
        <div class="chat-header-info">
            <span style="transform: translateY(2px);">Airport Parking</span>
            <div style="color: #eeeeee;">online</div>

        </div>
        <button class="close-btn" id="close-btn">&times;</button>
    </div>
    <div class="chat-content" id="chat-content">
    </div>
    <div class="message-input" id="message-input">
        <button class="whatsapp-btn" id="whatsapp-btn">Chat in WhatsApp</button>
    </div>
    <div class="chat-icon" id="chat-icon">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
    </div>
</div>',
          'locked' => false,
          'properties' => 
          array (
          ),
          'static' => false,
          'static_file' => '',
          'content' => '<footer>
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-4 col order-lg-1 ">
                <h6 class="footer-logo m-0"><img src="assets/images/footer-logo.png" alt="Airport Parking | Logo"></h6>
                <p class="my-3 my-lg-4">Start your journey stress-free,<br>with secure and easy parking.
                </p>
                <ul class="list-unstyled d-flex" id="footer-social-list">
                    <li class="me-2">
                        <a href="https://www.facebook.com/airportparkinglk" target="_blank" alt="facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    </li>
                    <li class="mx-2">
                        <a href="https://www.instagram.com/airportparking.lk/" target="_blank" alt="instragram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </li>
                    <li class="ms-2">
                        <a href="https://wa.me/94761414557" target="_blank" alt="whatsapp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-md-6 col-lg-4 order-lg-2">
                <h2 class="my-4 mt-lg-0">Links</h2>
                <ul class="list-unstyled" id="footer-nav-link-list">
                    <li>
                        <a href="./">Home</a>
                    </li>
                    <li>
                        <a href="[[~2]]">About</a>
                    </li>
                    <li>
                        <a href="[[~4]]">FAQ</a>
                    </li>
                    <li>
                        <a href="[[~5]]">Gallery</a>
                    </li>
                    <li>
                        <a href="[[~3]]">Contact</a>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-md-6 col-lg-4 order-lg-4">
                <h2 class="my-4 mt-lg-0">Contact</h2>
                <ul class="list-unstyled" id="footer-contact-list">
                   <li>
                        <img src="assets/images/icons/footer-phone.svg" 
                            alt="Airport Parking | Footer Contact Icon" 
                            class="me-1">

                        <a href="tel:+94761414557">+94 76 141 4557</a>
                    </li>
                    <li class="d-flex align-items-center">
                        <img src="assets/images/icons/footer-email.svg" alt="Airport Parking | Footer Contact Icon" class="me-1">
                        <div class="d-inline-block">
                            <a href="mailto:info@airportparking.lk">info@airportparking.lk</a> 
                        </div>
                    </li>
                    <li>
                        <img src="assets/images/icons/footer-location.svg" alt="Airport Parking | Footer Contact Icon" class="me-1">
                        <a href="https://maps.app.goo.gl/GYYZrAGs9UKBf7j5A" target="_blank">371/5 Negombo Rd, Seeduwa</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row">
    <div class="col-12">
    <p class="m-0 py-4">
        Designed and Developed by 
        <a href="https://explore.vacations/" target="_blank">Explore Vacations</a>. 
        <br class="d-md-none">© <span id="year"></span>
    </p>
</div>

<script>
    document.getElementById("year").textContent = new Date().getFullYear();
</script>
        </div>
    </div>
</footer>

<!--Whatsapp widget-->
<div id="whatsapp-widget">
    <div class="chat-header" id="chat-header">
        <div class="avatar-container">
            <img src="assets/images/whatsapp-img.jpg" alt="logo">
            <div class="online-dot"></div>
        </div>
        <div class="chat-header-info">
            <span style="transform: translateY(2px);">Airport Parking</span>
            <div style="color: #eeeeee;">online</div>

        </div>
        <button class="close-btn" id="close-btn">&times;</button>
    </div>
    <div class="chat-content" id="chat-content">
    </div>
    <div class="message-input" id="message-input">
        <button class="whatsapp-btn" id="whatsapp-btn">Chat in WhatsApp</button>
    </div>
    <div class="chat-icon" id="chat-icon">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
    </div>
</div>',
        ),
        'policies' => 
        array (
        ),
        'source' => 
        array (
          'id' => 1,
          'name' => 'Filesystem',
          'description' => '',
          'class_key' => 'MODX\\Revolution\\Sources\\modFileMediaSource',
          'properties' => 
          array (
          ),
          'is_stream' => true,
        ),
      ),
    ),
    'MODX\\Revolution\\modSnippet' => 
    array (
    ),
    'MODX\\Revolution\\modTemplateVar' => 
    array (
    ),
  ),
);