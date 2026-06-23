<?php 
$statusmodalsql = "SELECT * FROM `orders` WHERE `userId`= $userId";
$statusmodalresult = mysqli_query($conn, $statusmodalsql);
while($statusmodalrow = mysqli_fetch_assoc($statusmodalresult)){
    $orderid = $statusmodalrow['orderId'];
    $status = $statusmodalrow['orderStatus'];

    // Status mapping
    $statusTextMap = [
        1 => "Order Placed",
        2 => "Order Confirmed",
        3 => "Preparing Order",
        4 => "On the Way",
        5 => "Order Delivered",
        6 => "Order Denied",
        7 => "Order Cancelled"
    ];
    $tstatus = $statusTextMap[$status] ?? "Unknown Status";

    // Delivery details
    $deliveryBoyName = $deliveryBoyPhoneNo = $deliveryTime = $trackId = '';
    if($status >= 2 && $status <= 5){
        $deliveryDetailSql = "SELECT * FROM `deliverydetails` WHERE `orderId`= $orderid";
        $deliveryDetailResult = mysqli_query($conn, $deliveryDetailSql);
        $deliveryDetailRow = mysqli_fetch_assoc($deliveryDetailResult);
        $trackId = $deliveryDetailRow['id'] ?? 'N/A';
        $deliveryBoyName = $deliveryDetailRow['deliveryBoyName'] ?? 'N/A';
        $deliveryBoyPhoneNo = $deliveryDetailRow['deliveryBoyPhoneNo'] ?? 'N/A';
        $deliveryTime = $deliveryDetailRow['deliveryTime'] ?? 'N/A';
        if($status == 5) $deliveryTime = 'Delivered';
    }
?>
<div class="modal fade" id="orderStatus<?php echo $orderid; ?>" tabindex="-1" aria-labelledby="orderStatus<?php echo $orderid; ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded shadow-sm">
            <div class="modal-header bg-coffee text-white">
                <h5 class="modal-title">Order Status</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body bg-cream p-4">
                <div class="container-fluid">
                    <div class="card card-earthy p-3 mb-3">
                        <h6><strong>Order ID:</strong> #<?php echo $orderid; ?></h6>
                        <div class="row mb-3 text-dark">
                            <div class="col-md-3"><strong>Delivery Time:</strong><br><?php echo $deliveryTime; ?></div>
                            <div class="col-md-4"><strong>Shipping By:</strong><br><?php echo $deliveryBoyName; ?><br><i class="fa fa-phone"></i> <?php echo $deliveryBoyPhoneNo; ?></div>
                            <div class="col-md-3"><strong>Status:</strong><br><?php echo $tstatus; ?></div>
                            <div class="col-md-2"><strong>Tracking #:</strong><br><?php echo $trackId ?: 'N/A'; ?></div>
                        </div>

                        <!-- Horizontal Progress Tracker -->
                        <div class="progress-tracker d-flex justify-content-between mb-3">
                            <?php
                            $steps = [
                                ['text'=>'Placed','status'=>1,'icon'=>'fa-check'],
                                ['text'=>'Confirmed','status'=>2,'icon'=>'fa-check'],
                                ['text'=>'Preparing','status'=>3,'icon'=>'fa-cogs'],
                                ['text'=>'On the Way','status'=>4,'icon'=>'fa-truck'],
                                ['text'=>'Delivered','status'=>5,'icon'=>'fa-box'],
                            ];
                            foreach($steps as $step){
                                $stepClass = ($status == $step['status']) ? 'active' : 'pending';
                                echo '<div class="step '.$stepClass.'">
                                        <div class="icon"><i class="fa '.$step['icon'].'"></i></div>
                                        <div class="text">'.$step['text'].'</div>
                                      </div>';
                            }
                            if($status == 6) echo '<div class="step cancelled"><div class="icon"><i class="fa fa-times"></i></div><div class="text">Denied</div></div>';
                            if($status == 7) echo '<div class="step cancelled"><div class="icon"><i class="fa fa-times"></i></div><div class="text">Cancelled</div></div>';
                            ?>
                        </div>

                        <a href="contact.php" class="btn btn-earthy-submit w-100">Need Help? <i class="fa fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<style>
:root {
    --coffee-dark: #6f4e37;
    --coffee-light: #fefaf5;
    --coffee-accent: #a07a5e;
    --text-dark: #5c4033;
}

/* Modal Header & Body */
.modal-header.bg-coffee { background-color: var(--coffee-dark); color: white; }
.modal-body.bg-cream { background-color: var(--coffee-light); }

/* Card */
.card-earthy {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    background-color: #fff8f0;
}

/* Progress Tracker */
.progress-tracker {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 20px;
}
.step {
    text-align: center;
    flex: 1;
    position: relative;
}
.step:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 18px;
    left: 50%;
    width: 100%;
    height: 4px;
    background: #ddd;
    z-index: -1;
}
.step.active:not(:last-child)::after { background: var(--coffee-dark); }
.step.cancelled:not(:last-child)::after { background: #ff4c4c; }

.step .icon {
    width: 35px; height: 35px; line-height: 35px;
    margin: auto; border-radius: 50%;
    background-color: #ddd; color: white;
    display: flex; align-items: center; justify-content: center;
}
.step.active .icon { background-color: var(--coffee-dark); }
.step.pending .icon { background-color: #ccc; }
.step.cancelled .icon { background-color: #ff4c4c; }

.step .text { margin-top: 5px; font-size: 0.85rem; color: var(--text-dark); }

/* Button */
.btn-earthy-submit {
    background-color: var(--coffee-accent);
    color: white; border: none; border-radius: 8px; padding: 10px 0; font-weight: 600;
}
.btn-earthy-submit:hover { background-color: var(--coffee-dark); }
</style>
