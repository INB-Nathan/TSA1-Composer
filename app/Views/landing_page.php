<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bakery Ni Nathan - Artisanal Freshness Daily</title>
    <meta name="description" content="Fresh artisanal bread, pastries, and cakes baked daily with love and tradition">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- BOOTSTRAP VIA CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- CSS in page style because i dont know where to put the css files in CI4 -->
    <style>
        :root {
            --bakery-primary: #8B4513;
            --bakery-secondary: #D2691E;
            --bakery-accent: #F4A460;
            --bakery-cream: #FFF8DC;
        }

        .navbar-brand {
            font-family: 'Georgia', serif;
            font-weight: bold;
            color: var(--bakery-primary) !important;
        }

        .hero-section {
            background: linear-gradient(rgba(139, 69, 19, 0.7), rgba(139, 69, 19, 0.7)), url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><rect fill="%23F4A460" width="1200" height="800"/></svg>');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
        }

        .section-padding {
            padding: 80px 0;
        }

        .card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card:hover:not(#contact .card) {
            transform: translateY(-5px);
        }

        .btn-bakery {
            background-color: var(--bakery-primary);
            border-color: var(--bakery-primary);
            color: white;
        }

        .btn-bakery:hover {
            background-color: var(--bakery-secondary);
            border-color: var(--bakery-secondary);
            color: white;
        }

        .bg-bakery-light {
            background-color: var(--bakery-cream);
        }

        .text-bakery {
            color: var(--bakery-primary);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--bakery-secondary);
        }

        footer {
            background-color: var(--bakery-primary);
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .nav-pills .nav-link {
            background-color: transparent;
            color: var(--bakery-primary);
            border: 2px solid var(--bakery-primary);
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        .nav-pills .nav-link:hover {
            background-color: var(--bakery-secondary);
            color: white;
            border-color: var(--bakery-secondary);
        }

        .nav-pills .nav-link.active {
            background-color: var(--bakery-primary);
            color: white;
            border-color: var(--bakery-primary);
        }
    </style>
</head>

<body>
    <!-- Navigation na kuha kay bootstrap v5.0 -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-shop"></i> Bakery Ni Nathan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                <button class="btn btn-bakery">
                    <i class="bi bi-cart"></i> Order Now
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        Fresh Artisanal Bread, Baked Daily
                    </h1>
                    <p class="lead mb-4">
                        Experience the rainbows of authentic baking with our telipathicaly created breads, pastries, and cakes made fresh every morning using time-honored recipes.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <button class="btn btn-light btn-lg">
                            <i class="bi bi-eye"></i> View Menu
                        </button>
                        <button class="btn btn-outline-light btn-lg">
                            <i class="bi bi-telephone"></i> Call to Order
                        </button>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="overnight-sourdough-bread-featured-image.jpg" alt="Fresh Artisanal Bread" class="img-fluid rounded shadow" style="max-height: 400px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section-padding bg-bakery-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold text-bakery">Why Choose Our Bakery?</h2>
                    <p class="lead text-muted">Discover what makes our artisanal baking special</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-clock-history feature-icon mb-3"></i>
                            <h5 class="card-title text-bakery">Fresh Daily</h5>
                            <p class="card-text">All our products are baked fresh every morning before dawn, ensuring you get the best quality and taste.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-heart feature-icon mb-3"></i>
                            <h5 class="card-title text-bakery">Made with Love</h5>
                            <p class="card-text">Every recipe is crafted with passion using traditional methods passed down through generations.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-award feature-icon mb-3"></i>
                            <h5 class="card-title text-bakery">Premium Ingredients</h5>
                            <p class="card-text">We source only the finest organic flour, fresh eggs, and natural ingredients for exceptional quality.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold text-bakery">Our Signature Items</h2>
                    <p class="lead text-muted">Handcrafted daily with love and tradition</p>
                </div>
            </div>

            <!-- Menu Categories -->
            <ul class="nav nav-pills justify-content-center mb-4" id="menu-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="bread-tab" data-bs-toggle="pill" data-bs-target="#bread" type="button" role="tab">
                        <i class="bi bi-bread-slice"></i> Breads
                    </button>
                </li>
            </ul>

            <!-- Menu Content -->
            <div class="tab-content" id="menu-content">
                <div class="tab-pane fade show active" id="bread" role="tabpanel">
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title text-bakery">Sourdough</h5>
                                    <p class="card-text">Traditional sourdough with crispy crust and soft interior.</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-secondary">₱180</span>
                                        <button class="btn btn-sm btn-bakery">Add to Cart</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title text-bakery">Whole Wheat</h5>
                                    <p class="card-text">Nutritious whole wheat bread perfect for daily consumption.</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-secondary">₱150</span>
                                        <button class="btn btn-sm btn-bakery">Add to Cart</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title text-bakery">French Baguette</h5>
                                    <p class="card-text">Authentic French baguette with golden crust.</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-secondary">$120 (yes, dollars. indi to typo)</span>
                                        <button class="btn btn-sm btn-bakery">Add to Cart</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding bg-bakery-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                    <h2 class="display-5 fw-bold text-bakery mb-4">Our Story</h2>
                    <p class="lead mb-4">
                        Founded just now, Bakery Ni Nathan started as a sourdough bakery, then continued to become the best kitchen in the whole milky way. What began in a humble kitchen has grown into a beloved universal bakery serving fresh, artisanal baked goods to our community.
                    </p>
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-bakery fw-bold">5000+</h3>
                                <small class="text-muted">Disgruntled Customers</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-bakery fw-bold">0</h3>
                                <small class="text-muted">Years of Excellence</small>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-bakery">
                        <i class="bi bi-info-circle"></i> Learn More
                    </button>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="bi bi-people feature-icon mb-2"></i>
                                    <h6 class="text-bakery">Me and my Wife Owned</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="bi bi-flower1 feature-icon mb-2"></i>
                                    <h6 class="text-bakery">Organic Ingredients</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="bi bi-clock feature-icon mb-2"></i>
                                    <h6 class="text-bakery">Late Morning</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="bi bi-truck feature-icon mb-2"></i>
                                    <h6 class="text-bakery">Pick Up</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold text-bakery">Visit Our Bakery</h2>
                    <p class="lead text-muted">We'd love to serve you fresh baked goods!</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <i class="bi bi-geo-alt feature-icon mb-3"></i>
                            <h5 class="text-bakery">Quezon City Branch</h5>
                            <p class="card-text">123 Commonwealth Ave.<br>Quezon City, Philippines</p>
                            <small class="text-muted">Open: 5:00 AM - 9:00 PM</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <i class="bi bi-geo-alt feature-icon mb-3"></i>
                            <h5 class="text-bakery">Manila Branch</h5>
                            <p class="card-text">456 Rizal Street<br>Manila, Philippines</p>
                            <small class="text-muted">Open: 6:00 AM - 8:00 PM</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <i class="bi bi-geo-alt feature-icon mb-3"></i>
                            <h5 class="text-bakery">Mindanao Branch</h5>
                            <p class="card-text">789 Davao Avenue<br>Davao City, Philippines</p>
                            <small class="text-muted">Open: 5:30 AM - 8:30 PM</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="card">
                        <div class="card-header bg-bakery-light">
                            <h5 class="text-bakery mb-0">
                                <i class="bi bi-envelope"></i> Send us a Message
                            </h5>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="subject" class="form-label">Subject</label>
                                        <select class="form-select" id="subject">
                                            <option>General Inquiry</option>
                                            <option>Custom Orders</option>
                                            <option>Catering Services</option>
                                            <option>Feedback</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea class="form-control" id="message" rows="4" required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-bakery">
                                            <i class="bi bi-send"></i> Send Message
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-shop"></i> Bakery Ni Nathan
                    </h5>
                    <p class="text-light">
                        Freshly baked goods made with love and tradition. Serving Quezon City with artisanal quality since now.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="#menu" class="text-light text-decoration-none">Menu</a></li>
                        <li><a href="#about" class="text-light text-decoration-none">About</a></li>
                        <li><a href="#contact" class="text-light text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3">Our Products</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Fresh Breads</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Pastries</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Custom Cakes</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Catering</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-3">Contact Info</h6>
                    <ul class="list-unstyled">
                        <li class="text-light">
                            <i class="bi bi-telephone"></i> +63 967 500 5009
                        </li>
                        <li class="text-light">
                            <i class="bi bi-envelope"></i> nathancabrales10@gmail.com
                        </li>
                        <li class="text-light">
                            <i class="bi bi-clock"></i> Daily: 5:00 AM - 9:00 PM
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2025 Bakery Ni Nathan. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">Made with <i class="bi bi-heart-fill text-danger"></i> and flour</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('a[href^="#"]:not([data-bs-toggle])').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

        });
    </script>

</body>

</html>