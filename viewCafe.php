<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title id="title">Cafe</title>


    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body { background-color: #fdf7f2; font-family: 'Segoe UI', sans-serif; }
        .cafe-card { border-radius: 15px; padding: 20px; background: #fff; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); margin-top: 30px; animation: fadeIn 0.8s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .cafe-img { border-radius: 50%; width: 240px; height: 240px; object-fit: cover; border: 5px solid #6f4e37; box-shadow: 0px 4px 12px rgba(0,0,0,0.3); transition: transform 0.3s ease-in-out; }
        .cafe-img:hover { transform: scale(1.08); }
        .cafe-title { font-size: 1.8rem; font-weight: bold; color: #6f4e37; }
        .cafe-price { font-size: 1.2rem; color: #e63946; font-weight: bold; }
        .cafe-desc { color: #555; font-size: 0.95rem; }
        .btn-custom { background-color: #6f4e37; color: #fff; border-radius: 8px; font-weight: 500; transition: transform 0.2s ease-in-out; }
        .btn-custom:hover { background-color: #523a28; transform: scale(1.05); color: #fff; }
        .btn-success { transition: transform 0.2s ease-in-out; }
        .btn-success:hover { transform: scale(1.05); }
        .link-box { margin-top: 15px; }
        .link-box a { text-decoration: none; color: #6f4e37; font-weight: 500; transition: color 0.2s; }
        .link-box a:hover { color: #e76f51; }
        .icon-text { margin-right: 6px; color: #6f4e37; }
    </style>
</head>
<body>
    <?php include 'partials/_dbconnect.php'; ?>
    <?php require 'partials/_nav.php'; ?>

    <div class="container" id="cont">
        <div class="row justify-content-center">
            <div class="col-md-10 cafe-card">
                <?php
                    $cafeId = $_GET['cafeid'];
                    $sql = "SELECT * FROM cafe WHERE cafeId = $cafeId";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_assoc($result);

                    $cafeName = $row['cafeName'];
                    $cafePrice = $row['cafePrice'];
                    $cafeDesc = $row['cafeDesc'];
                    $cafeCategorieId = $row['cafeCategorieId'];
                ?>
                <script> document.getElementById("title").innerHTML = "<?php echo $cafeName; ?>"; </script>

                <div class="row text-center">
                    <!-- Cafe Image -->
                    <div class="col-md-5 d-flex justify-content-center align-items-center">
                        <img src="img/cafe-<?php echo $cafeId; ?>.jpg" class="cafe-img" alt="Cafe Image">
                    </div>

                    <!-- Cafe Info -->
                    <div class="col-md-7 d-flex flex-column justify-content-center">
                        <h3 class="cafe-title"><i class="fas fa-coffee icon-text"></i><?php echo $cafeName; ?></h3>
                        <p class="cafe-price"><i class="fas fa-tag icon-text"></i> £<?php echo number_format($cafePrice, 2); ?></p>
                        <p class="cafe-desc"><i class="fas fa-info-circle icon-text"></i><?php echo $cafeDesc; ?></p>

                        <!-- Cart Actions -->
                        <div class="mt-3">
                            <?php
                                if(isset($loggedin) && $loggedin){
                                    $quaSql = "SELECT itemQuantity FROM viewcart WHERE cafeId = '$cafeId' AND userId='$userId'";
                                    $quaresult = mysqli_query($conn, $quaSql);
                                    $quaExistRows = mysqli_num_rows($quaresult);

                                    if($quaExistRows == 0) {
                                        echo '<form action="partials/_manageCart.php" method="POST">
                                                <input type="hidden" name="itemId" value="'.$cafeId.'">
                                                <button type="submit" name="addToCart" class="btn btn-custom mt-2">
                                                    <i class="fas fa-cart-plus"></i> Add Cafe
                                                </button>
                                              </form>';
                                    } else {
                                        echo '<a href="viewCart.php" class="btn btn-success mt-2">
                                                <i class="fas fa-shopping-basket"></i> Go to Cart
                                              </a>';
                                    }
                                } else {
                                    echo '<button class="btn btn-custom mt-2" data-toggle="modal" data-target="#loginModal">
                                            <i class="fas fa-sign-in-alt"></i> Login to Order
                                          </button>';
                                }
                            ?>
                        </div>

                        <!-- Navigation Links -->
                        <div class="d-flex justify-content-center link-box mt-3">
                            <div class="mr-4">
                                <a href="viewCafeList.php?catid=<?php echo $cafeCategorieId; ?>">
                                    <i class="fas fa-coffee"></i> More from this Category
                                </a>
                            </div>
                            <div>
                                <a href="index.php">
                                    <i class="fas fa-th-large"></i> Browse All Categories
                                </a>
                            </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>
</html>
