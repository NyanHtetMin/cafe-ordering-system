<?php 
$itemModalSql = "SELECT * FROM `orders`";
$itemModalResult = mysqli_query($conn, $itemModalSql);
while($itemModalRow = mysqli_fetch_assoc($itemModalResult)){
    $orderid = $itemModalRow['orderId'];
    $userid = $itemModalRow['userId'];
    $orderStatus = $itemModalRow['orderStatus'];

    $deliveryDetailSql = "SELECT * FROM `deliverydetails` WHERE `orderId`= $orderid";
    $deliveryDetailResult = mysqli_query($conn, $deliveryDetailSql);
    $deliveryDetailRow = mysqli_fetch_assoc($deliveryDetailResult);

    $trackId = $deliveryDetailRow['id'] ?? '';
    $deliveryBoyName = $deliveryDetailRow['deliveryBoyName'] ?? '';
    $deliveryBoyPhoneNo = $deliveryDetailRow['deliveryBoyPhoneNo'] ?? '';
    $deliveryTime = $deliveryDetailRow['deliveryTime'] ?? '';
?>

<div class="modal fade" id="orderStatus<?php echo $orderid; ?>" tabindex="-1" aria-labelledby="orderStatus<?php echo $orderid; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-sm">
      <div class="modal-header bg-coffee text-white rounded-top">
        <h5 class="modal-title">Order Status & Delivery Details</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body bg-cream p-4">
        <form action="partials/_orderManage.php" method="post">

          <!-- Order Status -->
          <div class="form-group">
            <label for="status<?php echo $orderid; ?>"><b>Order Status</b></label>
            <input type="number" class="form-control form-control-textured mb-2" id="status<?php echo $orderid; ?>" name="status" min="1" max="7" value="<?php echo $orderStatus; ?>" required>

            <!-- Status Help - Always Visible -->
            <div class="status-help p-3 rounded">
              <strong>Status Codes:</strong>
              <div class="d-flex flex-wrap mt-1">
                <span class="status-badge badge-placed">1 = Order Placed</span>
                <span class="status-badge badge-confirmed">2 = Order Confirmed</span>
                <span class="status-badge badge-preparing">3 = Preparing</span>
                <span class="status-badge badge-ontheway">4 = On the way</span>
                <span class="status-badge badge-delivered">5 = Delivered</span>
                <span class="status-badge badge-denied">6 = Denied</span>
                <span class="status-badge badge-cancelled">7 = Cancelled</span>
              </div>
            </div>
          </div>

          <!-- Delivery Details -->
          <div class="form-group">
            <label for="deliveryBoyName<?php echo $orderid; ?>"><b>Delivery Boy Name</b></label>
            <input type="text" class="form-control form-control-textured" id="deliveryBoyName<?php echo $orderid; ?>" name="deliveryBoyName" value="<?php echo htmlspecialchars($deliveryBoyName); ?>" required>
          </div>

          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="deliveryBoyPhone<?php echo $orderid; ?>">Phone Number</label>
              <input type="tel" class="form-control form-control-textured" id="deliveryBoyPhone<?php echo $orderid; ?>" name="deliveryBoyPhone" value="<?php echo htmlspecialchars($deliveryBoyPhoneNo); ?>" pattern="[0-9]{10}" required>
            </div>
            <div class="form-group col-md-6">
              <label for="deliveryTime<?php echo $orderid; ?>">Estimated Time (minutes)</label>
              <input type="number" class="form-control form-control-textured" id="deliveryTime<?php echo $orderid; ?>" name="deliveryTime" min="1" value="<?php echo htmlspecialchars($deliveryTime); ?>" required>
            </div>
          </div>

          <input type="hidden" name="orderId" value="<?php echo $orderid; ?>">
          <input type="hidden" name="trackId" value="<?php echo $trackId; ?>">

          <div class="text-center mt-3">
            <button type="submit" class="btn btn-earthy-submit" name="updateOrderAndDelivery">
              <i class="fas fa-save"></i> Update
            </button>
          </div>
        </form>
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
  --status-bg: #fff3e0;
}

/* Modal Header */
.modal-header.bg-coffee {
  background-color: var(--coffee-dark);
  color: white;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
}

/* Modal Body */
.modal-body.bg-cream {
  background-color: var(--coffee-light);
}

/* Inputs */
.form-control-textured {
  border: 2px solid var(--coffee-accent);
  border-radius: 6px;
  padding: 10px 12px;
  background-color: #fff;
  color: var(--text-dark);
  transition: 0.3s;
}
.form-control-textured:focus {
  border-color: var(--coffee-dark);
  box-shadow: 0 0 0 4px rgba(160,122,94,0.2);
}

/* Buttons */
.btn-earthy-submit {
  background-color: var(--coffee-accent);
  border: none;
  color: #fff;
  border-radius: 8px;
  padding: 10px 25px;
  font-weight: 600;
  transition: 0.3s;
}
.btn-earthy-submit:hover {
  background-color: var(--coffee-dark);
}

/* Status Help Box */
.status-help {
  background-color: var(--status-bg);
  border: 1px solid var(--coffee-accent);
}

/* Status Badges */
.status-badge {
  border-radius: 5px;
  padding: 5px 8px;
  color: #fff;
  font-size: 0.85rem;
  margin-right: 5px;
  margin-bottom: 5px;
}
.badge-placed { background-color: #ffb74d; }
.badge-confirmed { background-color: #4fc3f7; }
.badge-preparing { background-color: #64b5f6; }
.badge-ontheway { background-color: #6d4c41; }
.badge-delivered { background-color: #81c784; }
.badge-denied { background-color: #e57373; }
.badge-cancelled { background-color: #b0bec5; }
</style>
