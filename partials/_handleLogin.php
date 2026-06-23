<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '_dbconnect.php';
    
    // Get form data
    $username = $_POST["loginusername"];
    $password = $_POST["loginpassword"];
    
    // Prepare SQL query to fetch user data securely
    $sql = "SELECT id, username, password FROM users WHERE username = ?";
    
    // Initialize the prepared statement
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind the parameter
        mysqli_stmt_bind_param($stmt, "s", $username); // "s" indicates a string parameter
        
        // Execute the prepared statement
        mysqli_stmt_execute($stmt);
        
        // Bind result variables
        mysqli_stmt_bind_result($stmt, $userId, $dbUsername, $dbPassword);
        
        // Check if username exists
        if (mysqli_stmt_fetch($stmt)) {
            // Verify password using password_verify
            if (password_verify($password, $dbPassword)) {
                // Start the session and store session variables
                session_start();
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $dbUsername;
                $_SESSION['userId'] = $userId;

                // Redirect to the menu page
                header("Location: /OnlineCafeOrdering/menu.php?loginsuccess=true");
                exit();
            } else {
                // If password doesn't match
                header("Location: /OnlineCafeOrdering/index.php?loginsuccess=false");
                exit();
            }
        } else {
            // If username not found
            header("Location: /OnlineCafeOrdering/index.php?loginsuccess=false");
            exit();
        }
        
        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        // If SQL query preparation fails
        echo "Error: Could not prepare the SQL query.";
    }
    
    // Close the database connection
    mysqli_close($conn);
}
?>
