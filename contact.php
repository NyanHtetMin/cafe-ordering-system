<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
    $_SESSION['loginAlert'] = 'Please login to access the contact page.';
    header("location: menu.php#loginModal");
    exit;
}

// Include the database connection
include 'partials/_dbconnect.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <title>Contact Us</title>


    <style>
        /* Custom styles */
        body {
            background-color: #fefaf5;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            overflow-x: hidden;
            margin-bottom: 80px;
        }

        @keyframes bgAnimation {
            0% {
                background-color: #fefaf5;
            }

            50% {
                background-color: #f5e6d6;
            }

            100% {
                background-color: #fefaf5;
            }
        }

        body {
            animation: bgAnimation 5s ease-in-out infinite;
        }

        .contact-container {
            padding: 80px 40px;
            background-color: #fff8f0;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            margin-top: 50px;
            margin-bottom: 50px;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            max-width: 800px;
        }

        .contact-container:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
        }

        .contact-container h4 {
            font-size: 2.5rem;
            color: #6f4e37;
            font-weight: 600;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0d9d0;
            padding-bottom: 15px;
        }

        .contact-container .form-group {
            margin-bottom: 25px;
        }

        .contact-container .form-control {
            border-radius: 10px;
            padding: 14px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .contact-container .form-control:focus {
            box-shadow: inset 0 1px 3px rgba(111, 78, 55, 0.3), 0 0 0 0.2rem rgba(111, 78, 55, 0.25);
            border-color: #a38b7e;
        }

        .contact-container .btn-custom {
            background-color: #6f4e37;
            color: #fff;
            border-radius: 10px;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 1px;
            transition: background-color 0.3s, transform 0.3s, box-shadow 0.3s;
            border: none;
        }

        .contact-container .btn-custom:hover {
            background-color: #523a28;
            transform: scale(1.03);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .footer {
            background-color: #6f4e37;
            color: white;
            padding: 15px 10px;
            position: fixed;
            width: 100%;
            bottom: 0;
            text-align: center;
        }

        .footer a {
            color: #ffead0;
            text-decoration: none;
        }

        /* Admin reply modal styles */
        .modal-header {
            background-color: #6f4e37;
            color: white;
        }

        .modal-body {
            background-color: #f5e6d6;
            border-radius: 10px;
        }

        .modal-footer {
            background-color: #f5e6d6;
        }

        .icon-badge-icon {
            font-size: 2.5rem;
            color: #6f4e37;
            transition: color 0.3s, transform 0.3s;
            cursor: pointer;
        }

        .icon-badge-icon:hover {
            color: #e76f51;
            transform: scale(1.1);
        }

        /* Updated table design inside the modal */
        table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }

        table th,
        table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
            font-size: 1rem;
        }

        table th {
            background-color: #6f4e37;
            color: white;
        }

        table tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>

<body>

    <?php include 'partials/_nav.php'; ?>

    <div class="container d-flex justify-content-center">
        <div class="contact-container">
            <h4>Contact Us 📧</h4>

            <?php
            // Ensure userId exists and is valid
            if (isset($_SESSION['userId'])) {
                $userId = $_SESSION['userId'];
            } else {
                $userId = 0;
            }

            // Fetch user data only if a valid userId is available
            $email = '';
            $phone = '';
            if ($userId != 0 && isset($conn)) {
                $stmt = $conn->prepare("SELECT email, phone FROM users WHERE id = ?");
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result && $row = $result->fetch_assoc()) {
                    $email = $row['email'];
                    $phone = $row['phone'];
                }
            }
            ?>

            <form action="partials/_manageContactUs.php" method="POST">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="email"><i class="fas fa-envelope icon"></i><b>Email:</b></label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter Your Email" required value="<?php echo htmlspecialchars($email); ?>">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="phone"><i class="fas fa-phone-alt icon"></i><b>Phone No:</b></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" style="border-radius: 10px 0 0 10px;">+91</span>
                                </div>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter Your Phone Number" required pattern="[0-9]{10}" value="<?php echo htmlspecialchars($phone); ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="message"><i class="fas fa-comment-alt icon"></i><b>Message:</b></label>
                            <textarea class="form-control" id="message" name="message" rows="5" required minlength="6" placeholder="How can we assist you? Please describe your issue or inquiry in detail."></textarea>
                        </div>
                    </div>

                    <?php $loggedin = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true; ?>
                    <div class="col-lg-12 d-flex align-items-center mt-3">
                        <?php if ($loggedin) { ?>
                            <button type="submit" class="btn btn-custom">Submit Now <i class="fas fa-paper-plane ml-1"></i></button>
                            <div class="icon-badge-container ml-3">
                                <a href="#" role="button" data-toggle="modal" data-target="#adminReply"><i class="far fa-envelope icon-badge-icon"></i></a>
                                <div class="icon-badge"><b><span id="totalMessage">0</span></b></div>
                            </div>
                        <?php } else { ?>
                            <button type="button" class="btn btn-custom" disabled>Submit Now <i class="fas fa-paper-plane ml-1"></i></button>
                            <small class="form-text text-muted ml-3">Please log in to contact us.</small>
                        <?php } ?>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 MEI | All Rights Reserved</p>
        <div>
            <a href="mailto:maythettharzaw161@gmail.com"><i class="fas fa-envelope"></i> Contact Email</a>
        </div>
    </div>

    <!-- Admin Reply Modal -->
    <div class="modal fade" id="adminReply" tabindex="-1" role="dialog" aria-labelledby="adminReply" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminReply">Admin Reply</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="messagebd">
                    <table>
                        <thead>
                            <tr>
                                <th>Contact Id</th>
                                <th>Reply Message</th>
                                <th>Datetime</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($userId != 0 && isset($conn)) {
                                $stmt = $conn->prepare("SELECT contactId, message, datetime FROM contactreply WHERE userId = ? ORDER BY datetime DESC");
                                $stmt->bind_param("i", $userId);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                $count = 0;
                                while ($row = $result->fetch_assoc()) {
                                    echo '<tr>
                                            <td>' . htmlspecialchars($row['contactId']) . '</td>
                                            <td>' . htmlspecialchars($row['message']) . '</td>
                                            <td>' . htmlspecialchars($row['datetime']) . '</td>
                                        </tr>';
                                    $count++;
                                }
                                echo '<script>document.getElementById("totalMessage").innerHTML = "' . $count . '";</script>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>

</html>
