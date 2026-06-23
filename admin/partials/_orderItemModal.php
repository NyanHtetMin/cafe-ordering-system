<?php 
    $itemModalSql = "SELECT * FROM `orders`";
    $itemModalResult = mysqli_query($conn, $itemModalSql);
    while($itemModalRow = mysqli_fetch_assoc($itemModalResult)){
        $orderid = $itemModalRow['orderId'];
        $userid = $itemModalRow['userId'];
?>

<!-- Modal -->
<div class="modal fade" id="orderItem<?php echo $orderid; ?>" tabindex="-1" role="dialog" aria-labelledby="orderItem<?php echo $orderid; ?>" aria-hidden="true" style="width: -webkit-fill-available;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--first-color); color: white;">
                <h5 class="modal-title" id="orderItem<?php echo $orderid; ?>">Order Items (<b>Order Id: <?php echo $orderid; ?></b>)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="background-color: var(--second-color);">
            
                <div class="container">
                    <div class="row">
                        <!-- Shopping cart table -->
                        <div class="table-responsive">
                            <table class="table text">
                            <thead>
                                <tr>
                                <th scope="col" class="border-0 bg-light" style="color: var(--text-color);">
                                    <div class="px-3">Item</div>
                                </th>
                                <th scope="col" class="border-0 bg-light text-center" style="color: var(--text-color);">
                                    <div>Quantity</div>
                                </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $mysql = "SELECT * FROM `orderitems` WHERE orderId = $orderid";
                                    $myresult = mysqli_query($conn, $mysql);
                                    while($myrow = mysqli_fetch_assoc($myresult)){
                                        $cafeId = $myrow['cafeId'];
                                        $itemQuantity = $myrow['itemQuantity'];
                                        
                                        $itemsql = "SELECT * FROM `cafe` WHERE cafeId = $cafeId";
                                        $itemresult = mysqli_query($conn, $itemsql);
                                        $itemrow = mysqli_fetch_assoc($itemresult);
                                        $cafeName = $itemrow['cafeName'];
                                        $cafePrice = $itemrow['cafePrice'];
                                        $cafeDesc = $itemrow['cafeDesc'];
                                        $cafeCategorieId = $itemrow['cafeCategorieId'];

                                        // Get image with fallback logic - matching client panel
                                        $imagePath = $_SERVER['DOCUMENT_ROOT'] . '/OnlineCafeOrdering/img/cafe-' . $cafeId . '.jpg';
                                        $fallbackPath = $_SERVER['DOCUMENT_ROOT'] . '/OnlineCafeOrdering/img/pizza-' . $cafeId . '.jpg';
                                        $imageUrl = file_exists($imagePath) 
                                            ? '/OnlineCafeOrdering/img/cafe-' . $cafeId . '.jpg' 
                                            : '/OnlineCafeOrdering/img/pizza-' . $cafeId . '.jpg';

                                        echo '<tr>
                                                <th scope="row" class="d-flex align-items-center">
                                                    <div class="p-2">
                                                    <img src="' . $imageUrl . '" alt="' . $cafeName . '" width="70" class="img-fluid rounded shadow-sm">
                                                    <div class="ml-3 d-inline-block align-middle">
                                                        <h5 class="mb-0" style="color: var(--text-color);">' . $cafeName . '</h5>
                                                        <span class="text-muted font-weight-normal font-italic d-block">£' . number_format($cafePrice, 2) . '</span>
                                                    </div>
                                                    </div>
                                                </th>
                                                <td class="align-middle text-center" style="color: var(--text-color);"><strong>' . $itemQuantity . '</strong></td>
                                            </tr>';
                                    }
                                ?>
                            </tbody>
                            </table>
                        </div>
                        <!-- End -->
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php
    }
?>

<script>
$(document).ready(function(){
    // Initialize popovers if necessary
    $('[data-toggle="popover"]').popover({
        trigger: 'hover',
        placement: 'top'
    });
});
</script>

<style>
    /* Modal Customizations */
    .modal-content {
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Modal Header */
    .modal-header {
        background-color: var(--first-color);
        color: white;
    }

    /* Modal Body */
    .modal-body {
        background-color: var(--second-color);
    }

    /* Table Customizations */
    .table {
        margin-bottom: 0;
        color: var(--text-color);
    }

    .table th, .table td {
        padding: 10px;
        vertical-align: middle;
        text-align: center;
    }

    .table thead {
        background-color: var(--highlight-color);
        color: white;
    }

    .table img {
        max-width: 70px;
        border-radius: 5px;
    }

    .table .d-flex {
        display: flex;
        align-items: center;
    }

    .table .ml-3 {
        margin-left: 15px;
    }

    /* Button Customizations */
    .btn-outline-dark {
        border-color: var(--first-color);
        color: var(--first-color);
    }

    .btn-outline-dark:hover {
        background-color: var(--first-color);
        color: white;
    }
</style>
