<?php
require_once 'partials/_dbconnect.php';
// contact.php
// Make sure $conn is defined and session started
?>

<style>
    body {
        background-color: #fefaf5;
        font-family: 'Roboto', sans-serif;
    }

    /* Dashboard header */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .dashboard-header h2 {
        color: #6f4e37;
    }

    /* Cards */
    .stats-card {
        border-radius: 12px;
        background-color: #fff8f0;
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        padding: 1rem 1.5rem;
        margin-bottom: 1rem;
        text-align: center;
    }

    .stats-card h3 {
        margin: 0;
        color: #a07a5e;
    }

    /* Table */
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(111,78,55,0.05);
    }

    .table thead {
        background-color: #a07a5e;
        color: #fff;
    }

    .table th, .table td {
        border-color: #6f4e37;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background-color: rgba(160,122,94,0.15);
    }

    .text-truncate-ellipsis {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Buttons */
    .btn-danger-gradiant {
        background: linear-gradient(to right, #6f4e37 0%, #a07a5e 100%);
        color: #fff !important;
        border: none;
        border-radius: 8px;
        transition: background 0.3s ease;
    }

    .btn-danger-gradiant:hover {
        background: linear-gradient(to right, #a07a5e 0%, #6f4e37 100%);
    }

    .btn-reply {
        background-color: #6f4e37;
        border-color: #6f4e37;
        color: #fff;
        border-radius: 6px;
        transition: background-color 0.2s;
    }

    .btn-reply:hover {
        background-color: #523a28;
        border-color: #523a28;
        color: #fff;
    }

    /* Modal */
    .modal-content {
        border-radius: 12px;
    }

    .modal-header-theme {
        background-color: #a07a5e;
        color: white;
    }

    .modal-header-history {
        background-color: #c9b19e;
        color: #6f4e37;
    }

    .message-display-box {
        background-color: #fff;
        border: 1px solid #ccc;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-style: italic;
        max-height: 150px;
        overflow-y: auto;
    }

    .alert-info-theme {
        background-color: #f0e6d6;
        border-color: #c9b19e;
        color: #6f4e37;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .table-responsive { overflow-x: auto; }
        .text-truncate-ellipsis { max-width: 120px; }
        .stats-card { margin-bottom: 1rem; }
    }
</style>

<div class="container-fluid mt-4">

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h2>Messages</h2>
        <button type="button" class="btn btn-danger-gradiant py-2 px-3" data-toggle="modal" data-target="#history">
            <span>History <i class="ti-arrow-right"></i></span>
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <?php
            $totalMessages = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM contact"));
            $totalReplies = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM contactreply"));
        ?>
        <div class="col-md-3">
            <div class="stats-card">
                <h3><?php echo $totalMessages; ?></h3>
                <p>Total Messages</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3><?php echo $totalReplies; ?></h3>
                <p>Replies Sent</p>
            </div>
        </div>
    </div>

    <!-- Alert -->
    <div class="alert alert-info alert-dismissible fade show alert-info-theme" role="alert" id='notempty'>
        <strong>Info!</strong> If problem is not related to the order then order id = 0
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>

    <!-- Search -->
    <div class="d-flex justify-content-end mb-3">
        <input type="text" id="searchInput" class="form-control w-25" placeholder="Search messages...">
    </div>

    <!-- Messages Table -->
    <div class="row">
        <div class="card col-12 p-4">
            <div class="table-responsive">
                <table class="table table-striped table-bordered text-center mb-0">
                    <thead>
                        <tr>
                            <th style="width:5%">Id</th>
                            <th>UserId</th>
                            <th>Email</th>
                            <th>Phone No</th>
                            <th>Order Id</th>
                            <th>Message</th>
                            <th>Datetime</th>
                            <th>Reply</th>
                        </tr>
                    </thead>
                    <tbody id="messageTableBody">
                        <?php
                        $sql = "SELECT * FROM contact";    
                        $result = mysqli_query($conn, $sql);
                        $count = 0;
                        $contact_data = [];
                        while($row=mysqli_fetch_assoc($result)) {
                            $contact_data[] = $row;
                            $count++;
                            echo '<tr>
                                    <td>'.$row['contactId'].'</td>
                                    <td>'.$row['userId'].'</td>
                                    <td>'.$row['email'].'</td>
                                    <td>'.$row['phoneNo'].'</td>
                                    <td>'.$row['orderId'].'</td>
                                    <td class="text-truncate-ellipsis" title="'.htmlspecialchars($row['message']).'">'.htmlspecialchars(substr($row['message'],0,50)).(strlen($row['message'])>50?'...':'').'</td>
                                    <td>'.$row['time'].'</td>
                                    <td>
                                        <button class="btn btn-sm btn-reply" data-toggle="modal" data-target="#reply'.$row['contactId'].'">✉️ Reply</button>
                                    </td>
                                  </tr>';
                        }
                        if($count==0){
                            echo '<script>
                                document.getElementById("notempty").innerHTML = 
                                `<div class="alert alert-info alert-dismissible fade show alert-info-theme" role="alert">You have not received any message!</div>`;
                                </script>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Search JS -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('#messageTableBody tr').forEach(row => {
        row.style.display = [...row.cells].some(td => td.textContent.toLowerCase().includes(filter)) ? '' : 'none';
    });
});
</script>

<?php
// Reply Modals
foreach ($contact_data as $contactRow){
    $contactId = $contactRow['contactId'];
    $Id = $contactRow['userId'];
    $email = $contactRow['email'];
    $phoneNo = $contactRow['phoneNo'];
    $orderId = $contactRow['orderId'];
    $message = $contactRow['message'];
?>
<div class="modal fade" id="reply<?php echo $contactId; ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-theme">
                <h5 class="modal-title">Reply (Contact Id: <?php echo $contactId; ?>)</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <b>User's Message (Order ID: <?php echo $orderId; ?>):</b>
                    <div class="message-display-box">
                        <?php echo htmlspecialchars($message); ?><br>
                        <small>From: <?php echo htmlspecialchars($email); ?> (Phone: <?php echo htmlspecialchars($phoneNo); ?>)</small>
                    </div>
                </div>
                <form action="partials/_contactManage.php" method="post">
                    <div class="mb-3">
                        <b><label for="replyMessage">Your Reply:</label></b>
                        <textarea class="form-control" id="replyMessage" name="message" rows="3" required minlength="5" placeholder="Enter your reply message..."></textarea>
                    </div>
                    <input type="hidden" name="contactId" value="<?php echo $contactId; ?>">
                    <input type="hidden" name="userId" value="<?php echo $Id; ?>">
                    <button type="submit" class="btn btn-reply" name="contactReply">Send Reply</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<!-- History Modal -->
<div class="modal fade" id="history" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-history">
                <h5 class="modal-title">Your Sent Replies History</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered text-center mb-0">
                        <thead>
                            <tr>
                                <th>Contact Id</th>
                                <th>Reply Message</th>
                                <th>Datetime</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM contactreply";
                            $result = mysqli_query($conn, $sql);
                            $totalReply = 0;
                            while($row=mysqli_fetch_assoc($result)) {
                                $totalReply++;
                                echo '<tr>
                                        <td>'.$row['contactId'].'</td>
                                        <td class="text-truncate-ellipsis" title="'.htmlspecialchars($row['message']).'">'.htmlspecialchars(substr($row['message'],0,50)).(strlen($row['message'])>50?'...':'').'</td>
                                        <td>'.$row['datetime'].'</td>
                                      </tr>';
                            }
                            if($totalReply==0){
                                echo '<tr><td colspan="3"><div class="alert alert-info alert-info-theme">You have not replied to any message!</div></td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
