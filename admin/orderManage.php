<?php
require_once 'partials/_dbconnect.php';
?>
<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-dark" style="color:#6f4e37; font-family:'Poppins', sans-serif;">Order <b style="color:#a07a5e;">Details</b></h2>
    </div>

    <div class="row">
        <?php
        // NOTE: $conn must be defined before this code snippet for it to work.
        $sql = "SELECT * FROM orders ORDER BY orderDate DESC";
        $result = mysqli_query($conn, $sql);
        $counter = 0;

        while ($row = mysqli_fetch_assoc($result)) {
            $userId = htmlspecialchars($row['userId']);
            $orderId = htmlspecialchars($row['orderId']);
            $address = htmlspecialchars($row['address']);
            $phoneNo = htmlspecialchars($row['phoneNo']);
            $amount = htmlspecialchars($row['amount']);
            $orderDate = htmlspecialchars($row['orderDate']);
            $paymentMode = $row['paymentMode'];
            $orderStatus = $row['orderStatus'];

            // FIX: Hardcoding payment mode to Cash on Delivery
            $paymentModeDisplay = "Cash on Delivery";
            
            // --- Status display: exact mapping (0–7 with 0 fallback) ---
            switch ((int)$orderStatus) {
                case 0:
                    $statusDisplay = '<span class="badge badge-warning">Order Placed</span>';
                    break;
                case 1:
                    $statusDisplay = '<span class="badge badge-info">Order Confirmed</span>';
                    break;
                case 2:
                    $statusDisplay = '<span class="badge badge-primary">Preparing</span>';
                    break;
                case 3:
                    $statusDisplay = '<span class="badge badge-success">On the way</span>';
                    break;
                case 4:
                    $statusDisplay = '<span class="badge badge-success">Delivered</span>';
                    break;
                case 5:
                    $statusDisplay = '<span class="badge badge-danger">Denied</span>';
                    break;
                case 6:
                    $statusDisplay = '<span class="badge badge-secondary">Cancelled</span>';
                    break;
               
                    break;
               
            }
            // --- End status display mapping ---
            
            $counter++;
        ?>

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card order-card h-100">
                    <div class="card-header bg-coffee text-white text-center">
                        <h5 class="mb-0">Order #<?php echo $orderId; ?></h5>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <p><strong>User ID:</strong> <?php echo $userId; ?></p>
                        <p><strong>Address:</strong> <?php echo strlen($address) > 50 ? substr($address,0,50).'...' : $address; ?></p>
                        <p><strong>Phone:</strong> <?php echo $phoneNo; ?></p>
                        <p><strong>Amount:</strong> £<?php echo number_format($amount,2); ?></p>
                        <p><strong>Payment:</strong> <?php echo $paymentModeDisplay; ?></p>
                        <p><strong>Date:</strong> <?php echo $orderDate; ?></p>
                        <p><strong>Status:</strong> <?php echo $statusDisplay; ?></p>

                        <div class="mt-auto d-flex justify-content-around">
                            <button class="btn btn-detail" data-toggle="modal" data-target="#orderStatus<?php echo $orderId; ?>">
                                <i class="fas fa-info-circle"></i> View Status
                            </button>
                            <button class="btn btn-detail" data-toggle="modal" data-target="#orderItem<?php echo $orderId; ?>">
                                <i class="fas fa-list-ul"></i> View Items
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        <?php
        }

        if ($counter == 0) {
            echo '<div class="col-12"><div class="alert alert-info text-center" role="alert">No orders available!</div></div>';
        }
        ?>
    </div>
</div>

<?php
include 'partials/_orderItemModal.php';
include 'partials/_orderStatusModal.php';
?>

<style>
:root {
    --coffee-dark: #6f4e37;
    --coffee-light: #fefaf5;
    --coffee-accent: #523a28;
    --text-dark: #5c4033;
    --card-bg: #fff8f0;
}

/* Order Cards */
.order-card {
    background: var(--card-bg);
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(111,78,55,0.08);
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
}
.order-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 24px rgba(111,78,55,0.15);
}

.order-card .card-header.bg-coffee {
    background: var(--coffee-dark);
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    font-weight: 600;
}

.order-card p {
    color: var(--text-dark);
    margin-bottom: 8px;
}

.order-card p strong {
    color: var(--coffee-accent);
}

.btn-detail {
    background-color: var(--coffee-dark);
    color: #fff;
    border-radius: 6px;
    padding: 6px 12px;
    font-size: 0.9rem;
    border: none;
    transition: background 0.3s;
}
.btn-detail:hover {
    background-color: var(--coffee-accent);
    color: #fff;
}

/* Badges */
.badge {
    font-weight: 600;
    padding: 4px 8px;
    border-radius: 6px;
    color: #fff; /* Ensures text is white */
}
.badge-success {
    /* Used for Delivered (Status 4) */
    background-color: #28a745;
}
.badge-info {
    /* NEW: Used for Preparing (Status 2, 3) - Use a new color for clarity */
    background-color: #17a2b8; /* A nice blue/cyan */
}
.badge-warning {
    /* Used for Pending (Status 0, 1) */
    background-color: #ffc107;
}
.badge-danger { 
    /* Used for Denied/Cancelled (Status 5, 6) */
    background-color: #dc3545;
}

/* Responsive spacing */
.row {
    margin-top: 15px;
}
</style>

<script>
$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>