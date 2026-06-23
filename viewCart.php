<?php 
include 'partials/_dbconnect.php';
require 'partials/_nav.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// NOTE: It is assumed that $loggedin and $userId are set in partials/_nav.php
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>My Cart - Cafe</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --bg: #fcf8f3; /* soft cream */
            --card: #ffffff;
            --accent: #6f4e37; /* mocha */
            --muted: #8a7b73;
            --success: #2e8b57;
            --shadow: 0 8px 30px rgba(28,22,18,0.06);
        }
        body {
            background: linear-gradient(180deg, #faf7f5 0%, var(--bg) 100%);
            font-family: 'Arial', sans-serif; /* same as menu.php */
            color: #2b2b2b;
        }
        /* *** FIX 1: Reduced top padding for a tighter fit below the navbar *** */
        #cont { 
            min-height: 640px; 
            padding-top: 10px; /* Reduced from 40px */
            padding-bottom: 60px; 
        }

        /* Header */
        .cart-header {
            background-color: transparent; 
            color: var(--accent); 
            /* *** FIX 2: Reduced vertical padding/margin on the header area *** */
            padding: 20px 20px 10px 20px; /* Reduced top/bottom padding from 30px */
            margin-bottom: 10px; /* Reduced from 30px */
            text-align: center;
        }
        .cart-header h2 {
            font-family: 'Arial', sans-serif; /* same as menu.php */
            font-weight: 800;
            font-size: 2.1rem;
            letter-spacing: 1px;
            margin: 0;
        }
        .subtle {
            color: var(--muted);
            font-size: 0.95rem;
        }

        /* Item card */
        .cart-item {
            background: var(--card);
            border: none;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
            display: flex;
            gap: 18px;
            align-items: center;
        }
        .cart-item .thumb {
            width: 88px;
            height: 88px;
            border-radius: 10px;
            overflow: hidden;
            flex: 0 0 88px;
            background: #f0edea;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #eee;
        }
        .cart-item .thumb img { width: 100%; height: 100%; object-fit: cover; }

        .item-details h5 {
            font-size: 1.05rem;
            margin: 0;
            color: var(--accent);
            font-weight: 700;
        }
        .item-details .desc { font-size: 0.9rem; color: var(--muted); margin-top: 6px; }

        .item-actions {
            margin-left: auto;
            text-align: right;
            min-width: 200px;
        }
        .price {
            font-weight: 700;
            color: #bf3b3b;
            font-size: 1.05rem;
        }

        /* Qty input */
        .qty-input {
            width: 72px;
            text-align: center;
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 6px 8px;
            font-weight: 600;
            background: #fafafa;
        }
        .action-btn {
            font-size: 0.85rem;
            padding: 6px 10px;
            border-radius: 8px;
        }

        /* Order summary */
        .order-summary {
            background: linear-gradient(180deg, #ffffff 0%, #fffdfa 100%);
            border: 1px solid rgba(111,78,55,0.07);
            border-radius: 14px;
            padding: 22px;
            box-shadow: var(--shadow);
            position: sticky;
            top: 100px;
        }
        .order-summary h5 {
            color: var(--accent);
            font-weight: 700;
            margin-bottom: 14px;
            letter-spacing: 0.6px;
        }
        .list-group-item { background: transparent !important; border: 0; padding: 10px 0; }
        .list-group-item.total { font-size: 1.18rem; color: #b33a3a; border-top: 1px dashed #eee; padding-top: 14px; margin-top: 8px; }

        /* Buttons */
        .btn-custom {
            background-color: var(--accent);
            color: #fff;
            border-radius: 10px;
            font-weight: 700;
            padding: 12px;
            border: 0;
        }
        .btn-custom:disabled { background: #c7b5aa; }

        /* Free delivery banner */
        .free-banner {
            background: #edf9f0;
            color: var(--success);
            border: 1px solid rgba(46,139,87,0.12);
            padding: 10px 14px;
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 14px;
        }

        /* Empty cart */
        .empty-cart {
            background: transparent;
            border: none;
        }

        /* small responsive tweaks */
        @media (max-width: 991px) {
            .cart-item { flex-direction: row; }
            .item-actions { min-width: 150px; }
            #cont { padding-top: 20px; }
            .order-summary { position: static; margin-top: 20px; }
        }
    </style>
</head>
<body>

<?php if(isset($loggedin) && $loggedin): ?>
    <div class="container mt-3" id="cont"> 

        <div class="cart-header">
            <h2>Your Shopping Bag</h2>
            <p class="subtle mt-2">Handcrafted drinks & bites — made to order. Pay with <strong>Cash on Delivery</strong>.</p>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <?php
                    $sql = "SELECT * FROM `viewcart` WHERE `userId`= $userId";
                    $result = mysqli_query($conn, $sql);
                    $counter = 0;
                    $totalPrice = 0;
                    while($row = mysqli_fetch_assoc($result)) {
                        $cafeId = $row['cafeId'];
                        $Quantity = $row['itemQuantity'];
                        $notes = $row['notes'];

                        $mysql = "SELECT * FROM `cafe` WHERE cafeId = $cafeId";
                        $myresult = mysqli_query($conn, $mysql);
                        $myrow = mysqli_fetch_assoc($myresult);
                        $cafeName = $myrow['cafeName'];
                        $cafePrice = $myrow['cafePrice'];
                        $total = $cafePrice * $Quantity;
                        $counter++;
                        $totalPrice += $total;

                        $imagePath = "/OnlineCafeOrdering/img/cafe-" . $cafeId . ".jpg";
                        $imageUrl = file_exists($_SERVER['DOCUMENT_ROOT'] . $imagePath) ? $imagePath . '?' . filemtime($_SERVER['DOCUMENT_ROOT'] . $imagePath) : 'img/default.jpg';
                ?>
                    <div class="cart-item">
                        <div class="thumb">
                            <img src="<?php echo $imageUrl; ?>" alt="<?php echo htmlspecialchars($cafeName); ?>">
                        </div>

                        <div class="item-details">
                            <h5><?php echo htmlspecialchars($cafeName); ?></h5>
                            <div class="desc">Made fresh — ask for modifications in notes</div>
                            <div class="mt-2 subtle">Unit: £<?php echo number_format($cafePrice, 2); ?></div>
                        </div>

                        <div class="item-actions">
                            <div class="d-flex align-items-center justify-content-end mb-2">
                                <form id="frm<?php echo $cafeId ?>" class="update-form d-inline-block">
                                    <input type="hidden" name="cafeId" value="<?php echo $cafeId ?>">
                                    <input type="number" name="quantity" value="<?php echo $Quantity ?>" class="qty-input mr-2" onchange="updateCart(<?php echo $cafeId ?>)" min="1" aria-label="Quantity for <?php echo htmlspecialchars($cafeName); ?>">
                                </form>
                                <div class="price">£<?php echo number_format($total,2); ?></div>
                            </div>

                            <form action="partials/_manageCart.php" method="POST" class="mb-1">
                                <textarea name="notes" class="form-control form-control-sm notes-area mb-2" placeholder="Notes (less sugar, extra hot...)" rows="1"><?php echo htmlspecialchars($notes); ?></textarea>
                                <input type="hidden" name="itemId" value="<?php echo $cafeId ?>">
                                <button type="submit" name="saveNotes" class="btn btn-sm btn-outline-secondary action-btn w-100 mb-2">Save Notes</button>
                            </form>

                            <form action="partials/_manageCart.php" method="POST">
                                <input type="hidden" name="itemId" value="<?php echo $cafeId ?>">
                                <button type="submit" name="removeItem" class="btn btn-sm btn-outline-danger action-btn w-100">
                                    <i class="fa fa-trash-alt"></i> Remove
                                </button>
                            </form>
                        </div>
                    </div>
                <?php }
                if($counter==0) {
                ?>
                    <div class="empty-cart text-center py-5 mt-4">
                        <img src="https://i.imgur.com/dCdflKN.png" width="140" height="140" class="img-fluid mb-3 mx-auto d-block">
                        <h3 class="font-weight-bold" style="color: var(--accent);">Your basket is empty</h3>
                        <p class="subtle">Discover our seasonal coffees and treats.</p>
                        <a href="menu.php" class="btn btn-custom w-auto mx-auto mt-3 px-4">Browse Menu</a>
                    </div>
                <?php } ?>
                <?php if($counter > 0) { ?>
                    <div class="text-right mt-4">
                        <form action="partials/_manageCart.php" method="POST" class="d-inline">
                            <button name="removeAllItem" class="btn btn-outline-danger"><i class="fa fa-times"></i> Clear All Items</button>
                            <input type="hidden" name="userId" value="<?php echo $userId ?>">
                        </form>
                    </div>
                <?php } ?>
            </div>
        
            <div class="col-lg-4">
                <?php 
                    $deliveryFee = 3.49;
                    $freeDeliveryThreshold = 25.00;
                    if ($totalPrice >= $freeDeliveryThreshold) $deliveryFee = 0.00;
                    $grandTotal = $totalPrice + $deliveryFee;
                ?>

                <div class="order-summary">
                    <h5>CHECKOUT SUMMARY</h5>

                    <?php if ($deliveryFee == 0 && $totalPrice > 0): ?>
                        <div class="free-banner mb-3"><i class="fas fa-gift"></i> You’ve unlocked <strong>FREE delivery</strong> — enjoy!</div>
                    <?php endif; ?>

                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Item subtotal</span>
                            <strong>£<?php echo number_format($totalPrice, 2); ?></strong>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span>Delivery fee</span>
                            <strong>
                                <?php 
                                    if ($deliveryFee == 0) { 
                                        echo "<span style='color:var(--success);'>FREE</span>";
                                    } else { 
                                        echo "£" . number_format($deliveryFee, 2);
                                    } 
                                ?>
                            </strong>
                        </li>

                        <li class="list-group-item d-flex justify-content-between total">
                            <span>Grand total</span>
                            <strong>£<?php echo number_format($grandTotal, 2); ?></strong>
                        </li>
                    </ul>

                    <p class="small font-weight-bold mt-3 mb-2">PAYMENT METHOD</p>
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <div style="width:18px;height:18px;border-radius:4px;background:var(--accent);margin-right:10px;display:inline-block;"></div>
                            <div>
                                <div style="font-weight:700;">Cash on Delivery</div>
                                <div class="subtle" style="font-size:0.9rem;">Pay the courier when your order arrives.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center text-muted">
                            <div style="width:18px;height:18px;border-radius:4px;background:#eee;margin-right:10px;display:inline-block;"></div>
                            <div>
                                <div style="font-weight:700;color:#b3a09a;">Online payment (coming soon)</div>
                                <div class="subtle" style="font-size:0.9rem;">Secure card payments will be available soon.</div>
                            </div>
                        </div>
                    </div>

                    <?php if($counter > 0) { ?>
                        <button type="button" class="btn btn-custom btn-block btn-lg mt-2" data-toggle="modal" data-target="#checkoutModal">
                            <i class="fas fa-truck"></i> Place Order
                        </button>
                    <?php } else { ?>
                        <button type="button" class="btn btn-custom btn-block btn-lg mt-2" disabled>
                            Basket is Empty
                        </button>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="container" style="min-height : 610px;">
        <div class="alert alert-warning my-5 text-center p-4">
            <h3>⚠️ Restricted Access</h3>
            <h5 class="mt-3">Please <a class="alert-link" data-toggle="modal" data-target="#loginModal">Login</a> before viewing or placing your order.</h5>
        </div>
    </div>
<?php endif; ?>

<?php require 'partials/_checkoutModal.php'; ?>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

<script>
    function updateCart(cafeId) {
        let form = document.getElementById('frm' + cafeId);
        let formData = new FormData(form);
        formData.append('updateItem', 'true'); 

        $.ajax({
            type: 'POST',
            url: 'partials/_manageCart.php',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                location.reload();
            },
            error: function() {
                alert('Could not update cart. Please try again.');
            }
        });
    }
</script>

</body>
</html>