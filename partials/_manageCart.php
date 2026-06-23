<?php
include '_dbconnect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ensure user is logged in
    if (!isset($_SESSION['userId'])) {
        echo "<script>alert('Please login to continue.'); window.location.href='login.php';</script>";
        exit();
    }

    $userId = $_SESSION['userId'];

    // ADD TO CART
    if (isset($_POST['addToCart']) && isset($_POST["itemId"])) {
        $itemId = $_POST["itemId"];

        // Check whether this item already exists in the cart
        $existSql = "SELECT * FROM `viewcart` WHERE cafeId = ? AND userId = ?";
        $stmt = $conn->prepare($existSql);
        $stmt->bind_param("ii", $itemId, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $numExistRows = $result->num_rows;

        if ($numExistRows > 0) {
            echo "<script>alert('Item Already Added.'); window.location.href=document.referrer;</script>";
            exit();
        } else {
            // Add to cart if it doesn't exist
            $sql = "INSERT INTO `viewcart` (`cafeId`, `itemQuantity`, `userId`, `addedDate`) VALUES (?, 1, ?, current_timestamp())";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $itemId, $userId);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                header("Location:" . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }
    }

    // REMOVE SINGLE ITEM
    if (isset($_POST['removeItem']) && isset($_POST["itemId"])) {
        $itemId = $_POST["itemId"];
        $sql = "DELETE FROM `viewcart` WHERE cafeId = ? AND userId = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $itemId, $userId);
        $stmt->execute();
        header("Location:" . $_SERVER['HTTP_REFERER']);
        exit();
    }

    // REMOVE ALL ITEMS
    if (isset($_POST['removeAllItem'])) {
        $sql = "DELETE FROM `viewcart` WHERE userId = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        header("Location:" . $_SERVER['HTTP_REFERER']);
        exit();
    }

    // CHECKOUT
    if (isset($_POST['checkout'])) {
        // Recompute amount server-side from cart to avoid mismatch or tampering
        // Calculate subtotal from cart
        $subtotal = 0.0;
        $sumSql = "SELECT vc.itemQuantity, c.cafePrice FROM viewcart vc JOIN cafe c ON c.cafeId = vc.cafeId WHERE vc.userId = ?";
        $stmtSum = $conn->prepare($sumSql);
        $stmtSum->bind_param("i", $userId);
        $stmtSum->execute();
        $sumRes = $stmtSum->get_result();
        while ($r = $sumRes->fetch_assoc()) {
            $subtotal += ((float)$r['cafePrice']) * ((int)$r['itemQuantity']);
        }
        $subtotal = round($subtotal, 2);

        // Delivery fee to match UI logic in viewCart.php
        $deliveryFee = 3.49;
        if ($subtotal >= 25.00 || $subtotal <= 0) {
            $deliveryFee = 0.00;
        }

        // Grand total = subtotal + deliveryFee
        $amount = round($subtotal + $deliveryFee, 2);
        $address1 = $_POST["address"];
        $address2 = $_POST["address1"];
        $phone = $_POST["phone"];
        $password = $_POST["password"];
        $address = $address1 . ", " . $address2; // Combine both address fields

        // Validate password
        $passSql = "SELECT * FROM users WHERE id = ?";
        $stmt = $conn->prepare($passSql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $passRow = $result->fetch_assoc();

        if (password_verify($password, $passRow['password'])) {
            // Insert order (added paymentMode parameter to bind)
            $paymentMode = '1'; // 0 = Cash On Delivery per DB enum('0','1')
            $sql = "INSERT INTO `orders` (`userId`, `address`, `phoneNo`, `amount`, `paymentMode`, `orderStatus`, `orderDate`) 
                    VALUES (?, ?, ?, ?, ?, 1, current_timestamp())";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issds", $userId, $address, $phone, $amount, $paymentMode);
            $stmt->execute();
            $orderId = $stmt->insert_id;

            // Insert order items
            $addSql = "SELECT * FROM `viewcart` WHERE userId = ?";
            $stmt = $conn->prepare($addSql);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();

            while ($addrow = $result->fetch_assoc()) {
                $cafeId = $addrow['cafeId'];
                $itemQuantity = $addrow['itemQuantity'];
                $itemSql = "INSERT INTO `orderitems` (`orderId`, `cafeId`, `itemQuantity`) VALUES (?, ?, ?)";
                $stmtItem = $conn->prepare($itemSql);
                $stmtItem->bind_param("iii", $orderId, $cafeId, $itemQuantity);
                $stmtItem->execute();
            }

            // Clear cart after successful order
            $deletesql = "DELETE FROM `viewcart` WHERE userId = ?";
            $stmt = $conn->prepare($deletesql);
            $stmt->bind_param("i", $userId);
            $stmt->execute();

            echo '<script>alert("Thanks for ordering with us. Your order ID is ' . $orderId . '."); 
                  window.location.href="http://' . $_SERVER['HTTP_HOST'] . '/OnlineCafeOrdering/menu.php";</script>';
            exit();
        } else {
            echo '<script>alert("Incorrect Password! Please enter correct Password."); 
                  window.location.href=document.referrer;</script>';
            exit();
        }
    }

    // UPDATE CART (AJAX quantity change)
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        if (isset($_POST['cafeId']) && isset($_POST['quantity'])) {
            $cafeId = $_POST['cafeId'];
            $qty = $_POST['quantity'];
            $updatesql = "UPDATE `viewcart` SET itemQuantity = ? WHERE cafeId = ? AND userId = ?";
            $stmt = $conn->prepare($updatesql);
            $stmt->bind_param("iii", $qty, $cafeId, $userId);
            $stmt->execute();
        }
        exit();
    }

    // UPDATE CART (Save Notes)
    if (isset($_POST['saveNotes']) && isset($_POST['itemId'])) {
        $itemId = $_POST['itemId'];
        $notes = $_POST['notes'];
        
        $sql = "UPDATE `viewcart` SET notes = ? WHERE cafeId = ? AND userId = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $notes, $itemId, $userId);
        $stmt->execute();
        header("Location:" . $_SERVER['HTTP_REFERER']);
        exit();
    }
}
?>
