<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Welcome | Mei Cafe</title>


    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
      body {
        background-color: #3e2723 !important; /* Dark brown background */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-x: hidden;
      }

      /* Button Style */
      .btn-theme {
        background-color: #bf7b37; /* Warm brownish beige for button */
        color: #fff !important; /* White text */
        font-weight: bold;
        border-radius: 50px;
        padding: 12px 35px;
        text-transform: uppercase;
        font-size: 16px;
        display: inline-flex;
        align-items: center;
        border: 2px solid #a67b51; /* Same color for the border */
        transition: transform 0.3s ease, background-color 0.3s ease;
      }
      .btn-theme:hover {
        background-color: #8c6239; /* Slightly darker brown on hover */
        transform: translateY(-3px);
        color: #fff !important;
      }
      .btn-theme i {
        margin-left: 10px; /* Space between text and arrow */
      }

      /* Hero Section */
      .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-image: url('img/cafe-shop.jpg'); /* Background image */
        background-size: cover;
        background-position: center;
        color: #fff;
        padding: 60px 20px;
      }

      .hero-text {
        max-width: 600px;
        animation: slideInLeft 1.5s ease;
      }

      .hero h1 {
        font-size: 3.2rem;
        font-weight: bold;
        margin-bottom: 20px;
        line-height: 1.3;
        color: #f0efe1; /* Dark text for title */
      }

      .hero p {
        font-size: 1.2rem;
        margin-bottom: 30px;
        color: #ffecb3;
      }

      /* Animations */
      @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-60px); }
        to { opacity: 1; transform: translateX(0); }
      }

      @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(60px); }
        to { opacity: 1; transform: translateX(0); }
      }

      /* Index navbar theming */
      .site-navbar {
        background: rgba(62, 39, 35, 0.55) !important; /* lighter coffee, more transparent */
        backdrop-filter: saturate(140%) blur(10px);
        border-bottom: 1px solid rgba(255, 202, 40, 0.25);
        box-shadow: 0 4px 14px rgba(0,0,0,0.25);
      }
      .site-navbar .navbar-brand {
        color: #ffffff !important; /* white */
        font-weight: 800;
        letter-spacing: 1px;
      }
      .navbar-light .navbar-nav .nav-link {
        color: #ffffff !important; /* white */
        transition: color 0.2s ease;
      }
      .navbar-light .navbar-nav .nav-link:hover,
      .navbar-light .navbar-nav .nav-link:focus {
        color: #ffffff !important; /* keep white on hover */
        opacity: 0.9; /* slight visual feedback */
      }
      .navbar-light .navbar-nav .active > .nav-link,
      .navbar-light .navbar-nav .nav-link.active {
        color: #ffffff !important;
      }
      /* Toggler on dark background */
      .navbar-light .navbar-toggler {
        border-color: rgba(255, 255, 255, 0.45);
      }
      .navbar-light .navbar-toggler-icon {
        filter: invert(1) brightness(1.6);
      }
    </style>
  </head>
  <body>

<?php
 if(isset($_SESSION['loginAlert'])) {
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert" style="margin-bottom:0; border-radius:0;">
                ' . $_SESSION['loginAlert'] . '
                <button type="button" class="close" data-dismiss="alert">&times;</button>
              </div>';
        unset($_SESSION['loginAlert']);
    }
  ?>
  <?php include 'partials/_dbconnect.php';?>
  <?php require 'partials/_nav2.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
      <div class="container">
        <div class="row align-items-center">
          <!-- Left Text -->
          <div class="col-md-6 hero-text">
            <h5 style="color:#ffca28; font-weight:bold;">Welcome to Mei Cafe</h5>
            <h1>Brewed with Passion, Served with Love</h1>
            <p>Start your day with the rich aroma of freshly brewed coffee and the cozy warmth of Mei Cafe. Every cup is crafted to make your moments special.</p>
            <!-- "Shop Now" button with arrow icon -->
            <a href="menu.php" class="btn btn-theme mr-3">
              Shop Now <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  </body>
</html>
