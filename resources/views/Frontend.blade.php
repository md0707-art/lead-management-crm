<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your E-commerce Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        /* Add your custom styles here if needed */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1500x500?text=Shop+Now+Background') no-repeat center center/cover;
            color: white;
            padding: 100px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .product-card-img {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">YourStore</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Sell</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href=""><i class="fas fa-user"></i> Login/Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-shopping-cart"></i> Cart <span class="badge bg-primary rounded-pill">0</span></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center d-flex align-items-center" style="margin-top: 56px;">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3">Discover Amazing Products</h1>
            <p class="lead mb-4">Find exactly what you need or list your own items for sale!</p>
            <a href="#" class="btn btn-primary btn-lg me-3">Shop Now</a>
            <a href="#" class="btn btn-outline-light btn-lg">Start Selling</a>
        </div>
    </header>

    <section class="container my-5">
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="https://via.placeholder.com/400x200?text=Product+Image+1" class="card-img-top product-card-img" alt="Product Name 1">
                    <div class="card-body">
                        <h5 class="card-title">Stylish Watch</h5>
                        <p class="card-text text-success fw-bold">$49.99</p>
                        <p class="card-text"><small class="text-muted">High-quality timepiece with modern design.</small></p>
                        <a href="#" class="btn btn-primary btn-sm">View Product</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="https://via.placeholder.com/400x200?text=Product+Image+2" class="card-img-top product-card-img" alt="Product Name 2">
                    <div class="card-body">
                        <h5 class="card-title">Wireless Headphones</h5>
                        <p class="card-text text-success fw-bold">$79.99</p>
                        <p class="card-text"><small class="text-muted">Immersive sound experience with long battery life.</small></p>
                        <a href="#" class="btn btn-primary btn-sm">View Product</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="https://via.placeholder.com/400x200?text=Product+Image+3" class="card-img-top product-card-img" alt="Product Name 3">
                    <div class="card-body">
                        <h5 class="card-title">Smart Home Speaker</h5>
                        <p class="card-text text-success fw-bold">$129.99</p>
                        <p class="card-text"><small class="text-muted">Control your home with voice commands.</small></p>
                        <a href="#" class="btn btn-primary btn-sm">View Product</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="https://via.placeholder.com/400x200?text=Product+Image+4" class="card-img-top product-card-img" alt="Product Name 4">
                    <div class="card-body">
                        <h5 class="card-title">Ergonomic Office Chair</h5>
                        <p class="card-text text-success fw-bold">$199.99</p>
                        <p class="card-text"><small class="text-muted">Comfort and support for long working hours.</small></p>
                        <a href="#" class="btn btn-primary btn-sm">View Product</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="#" class="btn btn-outline-primary btn-lg">View All Products</a>
        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container text-center">
            <h2 class="mb-3">Ready to Sell Your Products?</h2>
            <p class="lead mb-4">Join our growing community and list your items for free!</p>
            <a href="#" class="btn btn-success btn-lg">List Your Product Now</a>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>YourStore</h5>
                    <p>Your one-stop shop for amazing finds and seamless selling.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">Shop</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Sell</a></li>
                        <li><a href="#" class="text-white text-decoration-none">My Account</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Cart</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Connect With Us</h5>
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                </div>
            </div>
            <hr class="my-3 border-secondary">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 YourStore. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>