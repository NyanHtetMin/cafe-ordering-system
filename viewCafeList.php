<?php 
include 'partials/_dbconnect.php';
require 'partials/_nav.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title id="title">Category</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background-color: #fefaf5; }
        #cont { min-height: 570px; }

        /* Menu Title Section Style (Updated to match menu.php) */
        .menu-header {
            background: none; 
            padding: 0;
            margin-top: 60px; /* Added space between navbar and title */
            margin-bottom: 30px; /* Space below the title */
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
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.25); }
        .card-img-top { height: 180px; object-fit: cover; border-bottom: 3px solid #6f4e37; }
        .card-body { display: flex; flex-direction: column; justify-content: space-between; }
        .card-title { color: #6f4e37; font-weight: 600; font-size: 1rem; margin-bottom: 5px; display: flex; justify-content: space-between; align-items: center; }
        .price { font-size: 0.95rem; font-weight: bold; color: #d9534f; margin-bottom: 8px; }
        .rating { display: flex; align-items: center; font-size: 0.85rem; color: #555; margin-bottom: 10px; }
        .rating i { margin-right: 4px; color: gold; } /* Gold color for the stars */
        .btn-custom {
            background-color: #6f4e37;
            color: #fff;
            border-radius: 8px;
            transition: background-color 0.2s;
            font-size: 0.7rem;
            padding: 8px 12px;  /* Added padding to make the buttons compact */
        }
        .btn-custom:hover { background-color: #523a28; color: #fff; }
        .btn-group-center { 
            display: flex; 
            justify-content: center; /* Align buttons in the center */
            gap: 12px; /* Set space between buttons */
            margin-top: 15px;
        }
        .favorite { cursor: pointer; color: #ccc; font-size: 1.2rem; transition: color 0.3s; }
        .favorite.active { color: red; }
    </style>
</head>
<body>

<div class="container my-3" id="cont">
    <!-- Menu Title Section (Updated to match menu.php) -->
    <div class="col-12 text-center mx-auto menu-header">
        <?php
        // Get the category name dynamically from the URL
        $catname = '';
        $catId = $_GET['catid'];
        $sqlCat = "SELECT categorieName FROM `categories` WHERE categorieId = $catId";
        $resCat = mysqli_query($conn, $sqlCat);
        if($rowCat = mysqli_fetch_assoc($resCat)){
            $catname = $rowCat['categorieName'];
        }
        ?>
        <div class="menu-title">
            <h2><span class="highlight"><?php echo $catname; ?></span> Menu</h2> <!-- Dynamic Category Title -->
            <div class="accent"></div>
        </div>
    </div>

    <div class="row">
    <?php
        // Fetch items from the selected category
        $sql = "SELECT * FROM `cafe` WHERE cafeCategorieId = $catId";
        $result = mysqli_query($conn, $sql);
        $noResult = true;
        while($row = mysqli_fetch_assoc($result)){
            $noResult = false;
            $cafeId = $row['cafeId'];
            $cafeName = $row['cafeName'];
            $cafePrice = $row['cafePrice'];
            $cafeDesc = $row['cafeDesc'];

            // Dynamically construct the image path based on the cafeId
            $imagePath = "/OnlineCafeOrdering/img/cafe-" . $cafeId . ".jpg";
            $imageUrl = file_exists($_SERVER['DOCUMENT_ROOT'] . $imagePath) ? $imagePath . '?' . filemtime($_SERVER['DOCUMENT_ROOT'] . $imagePath) : 'img/default.jpg';

            echo '<div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
                    <div class="card w-100">
                        <img src="' . $imageUrl . '" class="card-img-top" alt="image for this cafe">
                        <div class="card-body">
                            <h5 class="card-title">
                                '.$cafeName.' 
                                <i class="fas fa-heart favorite" data-id="'.$cafeId.'"></i>
                            </h5>
                            <h6 class="price"> £'.number_format($cafePrice, 2).'  </h6>
                             <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <div class="btn-group-center mt-auto">';

            if(isset($loggedin) && $loggedin){
                $quaSql = "SELECT itemQuantity FROM viewcart WHERE cafeId = '$cafeId' AND userId='$userId'";
                $quaresult = mysqli_query($conn, $quaSql);
                if(mysqli_num_rows($quaresult) == 0){
                    echo '<form action="partials/_manageCart.php" method="POST" style="margin:0; flex:1;">
                            <input type="hidden" name="itemId" value="'.$cafeId.'">
                            <button type="submit" name="addToCart" class="btn btn-custom"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                          </form>';
                } else {
                    echo '<a href="viewCart.php" class="btn btn-custom"><i class="fas fa-shopping-cart"></i> Go to Cart</a>';
                }
            } else {
                echo '<button class="btn btn-custom" data-toggle="modal" data-target="#loginModal"><i class="fas fa-shopping-cart"></i> Add to Cart</button>';
            }

            echo '<a href="viewCafe.php?cafeid='.$cafeId.'" class="btn btn-custom"><i class="fas fa-eye"></i> Quick View</a>
                        </div>
                    </div>
                  </div>
                </div>';
        }

        if($noResult){
            echo '<div class="jumbotron jumbotron-fluid w-100">
                    <div class="container">
                        <p class="display-4">Sorry, no items available in this category.</p>
                        <p class="lead">We will update soon.</p>
                    </div>
                  </div>';
        }
    ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

<script>
    // Toggle favorite heart
    $(document).on("click", ".favorite", function() {
        $(this).toggleClass("active");
    });
</script>

</body>
</html>
