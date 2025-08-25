<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nature Website</title>
    <link rel="shortcut icon" href="/assets/images/favou.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="icon" href="/assets/img/fy.png">

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">

    <meta name="csrf-token" content="l8FFezt0TQgI9fqAPAExqwbi1wcNYSFSOh6pF0m4">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">



    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">


</head>

<body>

    <div class="top-header bg-dark text-white py-2">
        <div class="container-fluid d-flex justify-content-between align-items-center">

            <div class="d-flex align-items-center">
                <a href="#" class="text-white me-3 small">English</a>
                <a href="#" class="text-white small">USD</a>
            </div>


            <div class="text-center flex-grow-1 small">
                NEW CUSTOMERS SAVE 10% WITH THE CODE <strong>GET10</strong>
            </div>


            <div class="d-flex align-items-center social">
                <a href="https://www.facebook.com/" target="_blank" class="text-white ms-3">
                    <i class="fa fa-facebook"></i>
                </a>
                <a href="#" target="_blank" class="text-white ms-3">
                    <i class="fa fa-youtube-play"></i>
                </a>
                <a href="https://www.instagram.com/" target="_blank" class="text-white ms-3">
                    <i class="fa fa-instagram"></i>
                </a>
            </div>

        </div>
    </div>


    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">The Nature Life</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Shop</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Shop by Age</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">B2B</a></li>
                </ul>

                <ul class="navbar-nav align-items-center ms-lg-auto">
                    <li class="nav-item ms-lg-3"><a class="nav-link" href="#"><i class="fa fa-search"></i></a></li>
                    <li class="nav-item ms-lg-3"><a class="nav-link" href="#"><i class="fa fa-user"></i></a></li>
                    <li class="nav-item ms-lg-3"><a class="nav-link" href="#"><i class="fa fa-heart"></i></a></li>
                    <li class="nav-item ms-lg-3"><a class="nav-link" href="#"><i class="fa fa-shopping-cart"></i></a></li>
                </ul>

                <div class="d-lg-none w-100 border-top pt-3 mt-2">
                    <div class="d-flex justify-content-center gap-3">
                        <a href="https://www.facebook.com/" target="_blank" class="text-dark"><i class="fa fa-facebook"></i></a>
                        <a href="#" target="_blank" class="text-dark"><i class="fa fa-youtube-play"></i></a>
                        <a href="https://www.instagram.com/" target="_blank" class="text-dark"><i class="fa fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">

            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            </div>

            <div class="carousel-inner">

                <div class="carousel-item active">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5>WELLNESS BACKED BY NATURE</h5>
                                <h1>Strength From Within Daily</h1>
                                <button class="btn btn-dark mt-3">Shop Now</button>
                            </div>
                            <div class="col-md-6 text-center">
                                <img src="/assets/img3.jpg" class="rounded heroimg" alt="Hero 1">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5>PURE INGREDIENTS</h5>
                                <h1>Nature’s Best For You</h1>
                                <button class="btn btn-dark mt-3">Shop Now</button>
                            </div>
                            <div class="col-md-6 text-center">
                                <img src="/assets/img4.jpg" class="img-fluid rounded heroimg" alt="Hero 2">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5>TRUSTED BY PARENTS</h5>
                                <h1>Safe & Gentle Care</h1>
                                <button class="btn btn-dark mt-3">Shop Now</button>
                            </div>
                            <div class="col-md-6 text-center">
                                <img src="/assets/img3.jpg" class="img-fluid rounded heroimg" alt="Hero 3">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>
    </section>


    <section class="trust-icons bg-white">
        <div class="container">
            <h3 class="mb-4 aos-init aos-animate" data-aos="fade-left" data-aos-duration="1800">Why Parents Trust Us</h3>
            <p class="aos-init aos-animate" data-aos="fade-right" data-aos-duration="2000">Crafted by moms, backed by experts, trusted by families nationwide.</p>

            <div class="row made">
                <div class="col-md-3 card1 aos-init aos-animate" data-aos="fade-right" data-aos-duration="1800">
                    <h6>Clean Ingredients</h6>
                    <p>Handmade in small batches by two moms with love and care
                    </p>
                </div>
                <div class="col-md-3 card1 aos-init aos-animate" data-aos="fade-left" data-aos-duration="1800">
                    <h6>Mother-Made Care</h6>
                    <p>Traditional wellness tested and recommended by beasth care experts</p>
                </div>
                <div class="col-md-3 card1 aos-init aos-animate" data-aos="fade-left" data-aos-duration="1800">
                    <h6>Pediatrician Approved</h6>
                    <p>Doctor trusted Every product tested and recommended by beasth care experts</p>
                </div>
                <div class="col-md-3 card1 aos-init aos-animate" data-aos="fade-right" data-aos-duration="1800">
                    <h6>Rooted in Tradition</h6>
                    <p>Ayurvedic values Every product tested by beasth care experts</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 img-fluid aos-init aos-animate" data-aos="fade-left" data-aos-duration="1800">
                    <div class="highlight-card1" style="background-image:url(/assets/img3.jpg);">
                        <p>Best Mega Fashion</p>
                        <p><a href="#" class="megalink">Shop Now</a></p>
                    </div>
                </div>
                <div class="col-md-4 aos-init aos-animate" data-aos="fade-right" data-aos-duration="1800">
                    <div class="highlight-card1" style="background-image:url(/assets/img3.jpg);">
                        <p>Summer Sale Collection</p>
                        <p><a href="#" class="megalink">Shop Now</a></p>
                    </div>
                </div>
                <div class="col-md-4 aos-init aos-animate" data-aos="fade-left" data-aos-duration="1800">
                    <div class="highlight-card1" style="background-image:url(/assets/img3.jpg);">
                        <p>20% Off Accessories</p>
                        <p><a href="#" class="megalink">Shop Now</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="py-5">
        <div class="container">
            <div class="week justify-content-between align-items-center mb-4">
                <h3 class="mb-0 high aos-init aos-animate" data-aos="fade-up" data-aos-duration="1800">This Week’s Highlights</h3>
                <ul class="nav aos-init aos-animate" data-aos="fade-down" data-aos-duration="1800" id="productTabs">
                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#best">Blanket</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#sale">Toy</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#new">Clothing</a></li>
                </ul>
            </div>


            <div class="tab-content">
                <div class="tab-pane fade show active" id="best">
                    <div id="bestCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="highlight-card"><span class="badge badge-new">NEW</span><img src="/assets/img1.jpg"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><span class="badge badge-sale">SALE</span><img src="/assets/img2.jpg"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><img src="/assets/img1.jpg"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><img src="/assets/img2.jpg"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="highlight-card"><img src="/assets/img2.jpg"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><span class="badge badge-sale">SALE</span><img src="/assets/img1.jpg"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><span class="badge badge-new">NEW</span><img src="/assets/img2.jpg"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><img src="/assets/img1.jpg"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#bestCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#bestCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>

                <div class="tab-pane fade" id="sale">
                    <div id="saleCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="highlight-card"><span class="badge badge-sale">SALE</span><img src="/assets/img2.jpg"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><span class="badge badge-sale">SALE</span><img src="/assets/img1.jpg"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><img src="/assets/img2.jpg"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><img src="/assets/img1.jpg"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="highlight-card"><img src="https://via.placeholder.com/1000"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><span class="badge badge-sale">SALE</span><img src="https://via.placeholder.com/1000"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><img src="https://via.placeholder.com/1000"></div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="highlight-card"><span class="badge badge-sale">SALE</span><img src="https://via.placeholder.com/1000"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#saleCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#saleCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>

                <div class="tab-pane fade" id="new">
                    <div id="newCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">

                            </div>

                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#newCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#newCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <section class="bg-light py-5">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="/assets/img6.avif" class="img-fluid rounded" alt="Product Image">
                </div>

                <div class="col-lg-6">
                    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">

                            <div class="carousel-item active position-relative">
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2">SALE</span>
                                <img src="/assets/img2.jpg" class="d-block w-100 rounded" alt="Product 1">
                                <p class="mt-2">Faux-Leather Trousers <br>
                                    <strong>$40.00</strong> <del>$50.00</del>
                                    <span class="text-success">-20%</span>
                                </p>
                            </div>

                            <div class="carousel-item position-relative">
                                <span class="badge bg-success position-absolute top-0 start-0 m-2">NEW</span>
                                <img src="/assets/img1.jpg" class="d-block w-100 rounded" alt="Product 2">
                                <p class="mt-2">Winter Jacket <br>
                                    <strong>$70.00</strong>
                                </p>
                            </div>

                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </section>




    <section class="py-5 text-center">
        <div class="container" style="background-image:url(/assets/img6.avif);background-repeat:round;">
            <div class="p-5 rounded" style="text-align:left" ;>
                <h5 class="text-light aos-init aos-animate" data-aos="fade-left" data-aos-duration="1800">GOODNESS & CARE IN EVERY CHOICE</h5>
                <h2 class="text-light aos-init aos-animate" data-aos="fade-right" data-aos-duration="1800">Experience The Best For Your Kid's Health And Well-Being</h2>
                <br>
                <button class="btn btn-light mt-3 aos-init aos-animate" data-aos="fade-left" data-aos-duration="1500">Shop Now</button>
            </div>
        </div>
    </section>



    <section class="py-5">
        <div class="container">
            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="testimonial">
                            <h4 class="aos-init aos-animate" data-aos="fade-left" data-aos-duration="1800">Happy Clients</h4>
                            <p class="aos-init aos-animate" data-aos="fade-right" data-aos-duration="1800">"I absolutely love this shop! The products are high-quality and the customer service is excellent. I always leave with exactly what I need and a smile on my face."</p>
                            <div class="text-center testimonialimg">
                                <img src="/assets/img1.jpg" class="img-fluid" alt="Hero 1">
                            </div>
                            <strong>- Georgina S.</strong>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="testimonial">
                            <h4 class="aos-init aos-animate" data-aos="fade-left" data-aos-duration="1800">Happy Clients</h4>
                            <p class="aos-init aos-animate" data-aos="fade-right" data-aos-duration="1800">"Amazing experience! Highly recommended for families who care about natural and safe products."</p>

                            <div class="text-center testimonialimg">
                                <img src="/assets/img1.jpg" class="img-fluid" alt="Hero 1">
                            </div>
                            <strong>- Rahul K.</strong>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev custom-control" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                    <i class="fa fa-chevron-left"></i>
                </button>
                <button class="carousel-control-next custom-control" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                    <i class="fa fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h3 class="mb-4 text-center aos-init aos-animate" data-aos="fade-up" data-aos-duration="1800">News Insight</h3>
            <div class="row">
                <div class="col-md-4">
                    <div class="news-card aos-init aos-animate" data-aos="fade-left" data-aos-duration="1800">
                        <img src="/assets/img3.jpg" class="img-fluid mb-3">
                        <span class="badge badge-sale mb-2">Perfume</span>
                        <h5>Bed Trends To Watch Out For In Summer 2024</h5>
                        <small>By Admin | Jan 12, 2024</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="news-card aos-init aos-animate" data-aos="fade-up" data-aos-duration="1800">
                        <img src="/assets/img3.jpg" class="img-fluid mb-3">
                        <span class="badge badge-sale mb-2">Toy</span>

                        <h5>How To Build A Sustainable And Stylish Wardrobe 2024</h5>
                        <small>By Admin | Jan 10, 2024</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="news-card aos-init aos-animate" data-aos="fade-right" data-aos-duration="1800">
                        <img src="/assets/img3.jpg" class="img-fluid mb-3">
                        <span class="badge badge-sale mb-2">Body lotion</span>
                        <h5>Blankets And Pads For Kids Trending In 2024</h5>
                        <small>By Admin | Jan 8, 2024</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-light text-light pt-5">
        <div class="container">
            <div class="row foot-text">
                <div class="col-md-4">
                    <h5>The Nature Life</h5>
                    <p style="max-width: 300px;">Discover authentic Indian products and culture. Shop with us for quality, tradition, and a touch of home.</p>
                </div>
                <div class="col-md-2">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled foot-text">
                        <li><a href="#" class="text-dark aos-init aos-animate" data-aos="fade-left" data-aos-duration="1500">Home</a></li>
                        <li><a href="#" class="text-dark aos-init aos-animate" data-aos="fade-left" data-aos-duration="1800">About</a></li>
                        <li><a href="#" class="text-dark aos-init aos-animate" data-aos="fade-left" data-aos-duration="2000">Shop</a></li>
                        <li><a href="#" class="text-dark aos-init aos-animate" data-aos="fade-left" data-aos-duration="2100">Contact</a></li>

                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Useful Links</h6>
                    <ul class="list-unstyled foot-text">
                        <li><a href="#" class="text-dark">Privacy Policy</a></li>
                        <li><a href="#" class="text-dark"> Cookie Policy</a></li>
                        <li><a href="#" class="text-dark">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Contact</h6>
                    <p>theindiantribe.jri@gmail.com</p>
                    <p>919003123003</p>
                    <p>121/7, Bismi Complex Cumbum Road, Periyakulam,Theni District - 625601</p>
                </div>
            </div>

            </hr>
            <div class="row d-flex">
                <div class="col-lg-6 py-3 text-dark">Copyright © 2025 The Indian Tribe, All Rights Reserved.Made with by Brand Mindz.</div>
                <div class="col-lg-6  py-3 text-end">
                    <a href="https://www.facebook.com/" target="_blank" class="text-dark ms-3">
                        <i class="fa fa-facebook"></i>
                    </a>
                    <a href="#" target="_blank" class="text-dark ms-3">
                        <i class="fa fa-youtube-play"></i>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" class="text-dark ms-3">
                        <i class="fa fa-instagram"></i>
                    </a>
                </div>
            </div>


        </div>
    </footer>

    <div class="modal fade" id="offerLoginModal" tabindex="-1" aria-labelledby="offerLoginLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="row g-0">

                    <div class="col-md-6 d-flex flex-column justify-content-center align-items-center text-center p-5" style="background:#d7f7a8;">
                        <p class="text-uppercase small mb-2">Special Offer</p>
                        <h1 class="fw-bold">BLACK FRIDAY</h1>
                        <p class="mt-3">New customers save <span class="text-danger fw-bold">30%</span> with the code</p>
                        <button class="btn btn-light px-4 py-2 my-3">GET20OFF</button>
                        <button class="btn btn-dark px-4 py-2">Copy Coupon Code</button>
                    </div>

                    <div class="col-md-6 p-5">
                        <div class="modal-header border-0 p-0 mb-4">
                            <h5 class="modal-title fw-bold" id="offerLoginLabel">Login</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <form>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input type="email" class="form-control" id="email" placeholder="Enter your email">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" placeholder="Enter your password">
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <input type="checkbox" id="remember">
                                    <label for="remember" class="small">Remember me</label>
                                </div>
                                <a href="#" class="small">Forgot password?</a>
                            </div>

                            <button type="submit" class="btn btn-dark w-100">Login</button>

                            <p class="text-center mt-3 small">
                                Don’t have an account? <a href="#">Sign Up</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>



    @yield('contents')
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            $(".highlight-card").hover(function() {
                $(this).css("box-shadow", "0 4px 15px rgba(0,0,0,0.2)");
            }, function() {
                $(this).css("box-shadow", "none");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var myModal = new bootstrap.Modal(document.getElementById('offerLoginModal'));
            myModal.show();
        });
    </script>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>

</html>