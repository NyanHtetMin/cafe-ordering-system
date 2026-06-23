<?php
include '_dbconnect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve user session
    $userId = $_SESSION['userId'];
    
    // Sanitize and escape user inputs to avoid SQL errors and security issues
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $orderId = mysqli_real_escape_string($conn, $_POST["orderId"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);

    // Insert contact information using prepared statement
    $sql = "INSERT INTO `contact` (`userId`, `email`, `phoneNo`, `orderId`, `message`, `time`) VALUES (?, ?, ?, ?, ?, current_timestamp())";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issss", $userId, $email, $phone, $orderId, $message); // Bind parameters
    
    $result = mysqli_stmt_execute($stmt);
    
    if ($result) {
        // Get the last inserted ID (contact id)
        $contactId = $conn->insert_id;
        echo '<script>alert("Thanks for contacting us. Your contact id is ' . $contactId . '. We will contact you very soon.");
                window.location.href="http://localhost/OnlineCafeOrdering/contact.php";  
                </script>';
        exit();
    } else {
        // If the query failed, show an error message
        echo '<script>alert("There was an issue submitting your contact form. Please try again later.");
                window.history.back(1);
                </script>';
    }
}
?>
