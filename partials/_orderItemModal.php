<?php 
// Ensure user is logged in
if (isset($_SESSION['userId'])) {
    $userId = $_SESSION['userId'];
} else {
    // Redirect to login if not logged in
return;
}

// Fetch orders for the logged-in user
$stmt = $conn->prepare("SELECT * FROM `orders` WHERE `userId`= ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$itemModalResult = $stmt->get_result();

// Loop through all orders
while ($itemModalRow = mysqli_fetch_assoc($itemModalResult)) {
    $orderid = $itemModalRow['orderId'];
?>

<!-- Modal -->
<div class="modal fade" id="orderItem<?php echo $orderid; ?>" tabindex="-1" role="dialog" aria-labelledby="orderItem<?php echo $orderid; ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #6f4e37; color: white;">
                <h5 class="modal-title" id="orderItem<?php echo $orderid; ?>">Your Order Summary</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="background-color: #fefaf5;">
                <div class="container">
                    <div class="row">
                        <!-- Shopping cart table -->
                        <div class="table-responsive">
                            <table class="table text">
                                <thead style="background-color: #f8f0e1;">
                                    <tr>
                                        <th scope="col" class="border-0 bg-light text-center" style="color: #6f4e37; width: 50%;">Product</th>
                                        <th scope="col" class="border-0 bg-light text-center" style="color: #6f4e37; width: 25%;">Quantity</th>
                                        <th scope="col" class="border-0 bg-light text-center" style="color: #6f4e37; width: 25%;">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Fetch order items for each order
                                    $stmt_items = $conn->prepare("SELECT * FROM `orderitems` WHERE orderId = ?");
                                    $stmt_items->bind_param("i", $orderid);
                                    $stmt_items->execute();
                                    $myresult = $stmt_items->get_result();

                                    // Loop through each item in the order
                                    while ($myrow = mysqli_fetch_assoc($myresult)) {
                                        $cafeId = $myrow['cafeId'];
                                        $itemQuantity = $myrow['itemQuantity'];

                                        // Fetch details of the item from cafe table
                                        $stmt_item = $conn->prepare("SELECT * FROM `cafe` WHERE cafeId = ?");
                                        $stmt_item->bind_param("i", $cafeId);
                                        $stmt_item->execute();
                                        $itemresult = $stmt_item->get_result();
                                        $itemrow = mysqli_fetch_assoc($itemresult);
                                        $cafeName = $itemrow['cafeName'];
                                        $cafePrice = $itemrow['cafePrice'];
                                        $cafeDesc = $itemrow['cafeDesc'];

                                        // Display the item with cache-busting image URL and fallback
                                        $imagePath = "img/cafe-" . $cafeId . ".jpg";
                                        $fallbackImagePath = "img/pizza-" . $cafeId . ".jpg";
                                        $imageUrl = file_exists($imagePath) ? 
                                            $imagePath . '?v=' . filemtime($imagePath) : 
                                            ($fallbackImagePath . '?v=' . (file_exists($fallbackImagePath) ? filemtime($fallbackImagePath) : time()));

                                        // Display each item in the order
                                        echo '<tr style="background-color: #f9f6f1;">
                                                <td class="align-middle">
                                                    <div class="d-flex align-items-center">
                                                        <img src="' . $imageUrl . '" alt="' . $cafeName . '" width="70" class="img-fluid rounded shadow-sm">
                                                        <div class="ml-3">
                                                            <h5 class="mb-0">' . $cafeName . '</h5>
                                                            <span class="text-muted font-weight-normal font-italic d-block">£' . number_format($cafePrice, 2) . '</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle text-center"><strong>' . $itemQuantity . '</strong></td>
                                                <td class="align-middle text-center"><strong>£' . number_format($cafePrice * $itemQuantity, 2) . '</strong></td>
                                            </tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="background-color: #6f4e37;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px;">Close</button>
                <a href="contact.php" class="btn btn-warning" style="border-radius: 8px;">Need Assistance? Contact Support <i class="fa fa-chevron-right"></i></a>
            </div>
        </div>
    </div>
</div>

<?php } ?>