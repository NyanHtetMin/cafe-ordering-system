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
    <title>Home - Online Cafe Ordering</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
      /* General & Body */
      body {
        background-color: #fcf8f3; /* Light background */
        font-family: 'Arial', sans-serif;
      }

      /* Menu Title Section Style (Cool Design) */
      .menu-header {
        background: none;
        padding: 0;
        margin: -10px 0 0 0;
        text-align: center;
      }
      .menu-title { display: inline-block; }
      
      .menu-title h2 {
        margin: 0;
        font-weight: 800;
        font-size: 2.8rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        background: linear-gradient(90deg, #ffca28, #bf7b37 45%, #6f4e37 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 0 2px 0 rgba(0,0,0,0.15), 0 6px 18px rgba(0,0,0,0.25);
        white-space: nowrap;
      }
      .menu-title h2 .highlight {
        padding: 0 6px;
        border-radius: 6px;
        background: linear-gradient(90deg, rgba(255,202,40,0.18), rgba(191,123,55,0.18));
        -webkit-text-fill-color: transparent;
        -webkit-background-clip: text;
        background-clip: text;
      }
      .menu-title .accent {
        height: 5px;
        width: 140px;
        margin: 0 auto;
        background: linear-gradient(90deg, #ffca28, #bf7b37);
        border-radius: 999px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.15);
      }

      /* Card Styling */
      .card {
        border: 1px solid #e0e0e0; 
        border-radius: 15px; 
        background: #ffffff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08); 
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        overflow: hidden;
      }
      .card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.2); 
      }
      .card-img-top {
        height: 200px; 
        object-fit: cover;
        border-bottom: 4px solid #6f4e37; 
      }
      .card-body {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 20px;
      }
      .card-title {
        margin-bottom: 20px; /* Added margin bottom to compensate for removed description */
      }
      .card-title a {
        color: #6f4e37;
        text-decoration: none;
        font-weight: 700; 
        font-size: 1.4rem;
      }
      .card-title a:hover {
        color: #523a28;
        text-decoration: none;
      }

      /* View Button */
      .btn-view {
        background-color: #6f4e37; 
        color: #fff;
        border-radius: 8px;
        transition: background-color 0.2s, transform 0.1s;
        font-weight: 600;
        padding: 10px 15px;
        border: none;
      }
      .btn-view:hover {
        background-color: #523a28;
        color: #fff;
        transform: translateY(-1px);
      }
    </style>
  </head>
  <body>
    <?php 
      if (isset($_SESSION['loginAlert'])) {
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert" style="margin-bottom:0; border-radius:0;">
                <strong>Heads Up!</strong> ' . $_SESSION['loginAlert'] . '
                <button type="button" class="close" data-dismiss="alert">&times;</button>
              </div>';
        unset($_SESSION['loginAlert']);
      }
    ?>

    <?php include 'partials/_dbconnect.php';?>
    <?php require 'partials/_nav.php'; ?>

    <div class="container my-5">
      <div class="col-12 text-center mx-auto menu-header">
        <div class="menu-title">
         
          <h2><span class="highlight">Cafe</span> Menu</h2>
          <div class="accent"></div>
        </div>
      </div>

      <div class="row justify-content-center pt-3">
        <?php 
          $sql = "SELECT * FROM `categories`"; 
          $result = mysqli_query($conn, $sql);
          while ($row = mysqli_fetch_assoc($result)) {
              $id = $row['categorieId'];
              $cat = $row['categorieName'];

              // Check if image exists
              $imgPath = "img/card-{$id}.jpg";
              if (!file_exists($imgPath)) {
                  $imgPath = "img/default.jpg"; // Use a default image if the category image does not exist
              }

              // Display the category card
              echo '<div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-5 d-flex">
                      <div class="card w-100">
                        <img src="' . $imgPath . '?' . time() . '" class="card-img-top" alt="' . htmlspecialchars($cat) . ' category image">
                        <div class="card-body">
                          <h5 class="card-title"><a href="viewCafeList.php?catid=' . $id . '">' . htmlspecialchars($cat) . '</a></h5>
                          <a href="viewCafeList.php?catid=' . $id . '" class="btn btn-view btn-block mt-auto">
                            View All
                          </a>
                        </div>
                      </div>
                    </div>';
          }
        ?>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  </body>
</html>
