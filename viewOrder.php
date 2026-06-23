<?php 
// Ensure includes are at the very top before any HTML output
require 'partials/_dbconnect.php'; 
require 'partials/_nav.php';  // Ensure the same nav is used in both files
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Your Order</title>

    <!-- Link to Bootstrap & Icons -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        /* Modern Cafe Theme Updates */
        :root {
            --primary-brown: #5D4037; /* Darker, richer brown */
            --accent-gold: #FFC107; /* Brighter gold/yellow accent */
            --background-light: #fefcfb; /* Almost white, very light cream */
            --shadow-subtle: rgba(0, 0, 0, 0.05);
            --header-dark: #3E2723;
            --text-color: #333;
        }

        body {
            background-color: var(--background-light); 
            font-family: 'Roboto', sans-serif;
            color: var(--text-color);
            padding-bottom: 70px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: var(--primary-brown);
            padding: 12px 0;
            text-align: center;
            color: #fff;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.15);
        }

        .table-wrapper {
            background: #fff;
            padding: 40px; 
            margin: 100px auto 40px auto;
            border-radius: 12px;
            box-shadow: 0 10px 30px var(--shadow-subtle);
            max-width: 1100px; 
            border: 1px solid #e0e0e0; 
        }

        .table-title {
            background: linear-gradient(90deg, var(--primary-brown) 0%, var(--header-dark) 100%);
            color: #fff;
            padding: 25px; 
            border-radius: 8px; 
            margin: -80px auto 30px auto;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
            max-width: 90%;
        }

        .table-title h2 {
            font-size: 34px; 
            font-weight: 900;
            letter-spacing: 1.5px;
        }

        table.table th, table.table td {
            padding: 15px 10px; 
            text-align: center;
            vertical-align: middle;
            font-size: 0.95rem;
        }

        table.table thead th {
            background-color: #f8f8f8;
            color: var(--primary-brown); 
            text-transform: uppercase;
            font-weight: 700;
            border-bottom: 3px solid var(--accent-gold);
        }

        table.table-striped tbody tr:nth-of-type(odd) {
            background-color: #fcfcfc;
        }

        table.table-striped tbody tr:hover {
            background-color: #f5f5f5;
        }

        /* --- NEW ICON & LINK STYLE --- */
        table.table td a.view {
            color: var(--primary-brown);
            font-size: 1.6rem; 
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%; /* Circular button base */
            transition: all 0.2s ease-in-out;
            text-decoration: none;
        }

        table.table td a.view:hover {
            background-color: var(--accent-gold); 
            color: var(--header-dark); /* Dark text on gold hover */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transform: scale(1.05);
        }
        /* --- END NEW ICON & LINK STYLE --- */

        .alert-info {
            background-color: var(--primary-brown); 
            color: #fff;
            border-radius: 8px;
            padding: 30px; 
            font-size: 20px;
            margin-top: 150px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .alert-info .alert-link {
            color: var(--accent-gold); 
            font-weight: bold;
            text-decoration: none;
            border-bottom: 2px dotted var(--accent-gold);
        }
        
        .empty-cart-cls {
            padding: 50px 0;
        }

        .empty-cart-cls img {
            max-width: 180px;
            margin-bottom: 30px;
        }

        .empty-cart-cls h3 {
            font-size: 30px;
            color: var(--primary-brown);
        }

        .cart-btn-transform {
            background-color: var(--accent-gold);
            color: var(--text-dark);
            padding: 12px 30px;
            border-radius: 50px; 
            font-weight: 700;
        }

        .cart-btn-transform:hover {
            background-color: #ffd740;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    
    <?php if ($loggedin): ?>
    <div class="container">
        <div class="table-wrapper" id="empty">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-12">
                        <h2>Order <b>Details</b></h2>
                    </div>
                </div>
            </div>
            
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Order Id</th>
                        <th>Address</th>
                        <th>Phone No</th>
                        <th>Amount</th>
                        <th>Payment Mode</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Items</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT * FROM `orders` WHERE `userId` = $userId";
                        $result = mysqli_query($conn, $sql);
                        $counter = 0;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $orderId = $row['orderId'];
                            $address = $row['address'];
                            $phoneNo = $row['phoneNo'];
                            $amount = $row['amount'];
                            $orderDate = $row['orderDate'];
                            $paymentMode = "COD";
                            $orderStatus = $row['orderStatus'];

                            $counter++;
                            echo '<tr>
                                        <td>' . $orderId . '</td>
                                        <td>' . substr($address, 0, 20) . '...</td>
                                        <td>' . $phoneNo . '</td>
                                        <td>' . $amount . '</td>
                                        <td>' . $paymentMode . '</td>
                                        <td>' . $orderDate . '</td>
                                        <td><a href="#" data-toggle="modal" data-target="#orderStatus' . $orderId . '" class="view" title="View Status"><i class="material-icons">&#xE8B8;</i></a></td>
                                        <td><a href="#" data-toggle="modal" data-target="#orderItem' . $orderId . '" class="view" title="View Details"><i class="material-icons">&#xE890;</i></a></td>
                                    </tr>';
                        }
                        if ($counter == 0) {
                            echo '<script> document.getElementById("empty").innerHTML = \'<div class="col-md-12 my-5"><div class="card"><div class="card-body cart"><div class="col-sm-12 empty-cart-cls text-center"> <img src="https://i.imgur.com/dCdflKN.png" width="180" class="img-fluid mb-4"><h3><strong>You have not ordered any items.</strong></h3><h4>Please order to make me happy :)</h4> <a href="index.php" class="btn cart-btn-transform m-3">Continue Shopping</a> </div></div></div></div>\';</script>';
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
        <div class="container" style="min-height : 610px;">
            <div class="col-lg-8 mx-auto">
                <div class="alert alert-info my-3">
                    <font style="font-size:22px"><center>Check your Order. You need to <strong><a class="alert-link" data-toggle="modal" data-target="#loginModal">Login</a></strong></center></font>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php 
    include 'partials/_orderItemModal.php';
    include 'partials/_orderStatusModal.php';
    ?>

    <div class="footer">
        <div class="container">
            &copy; <?php echo date("Y"); ?> Mei Cafe. All rights reserved.
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/bootstrap-show-password@1.2.1/dist/bootstrap-show-password.min.js"></script>
</body>

</html>
