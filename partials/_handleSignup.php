<?php
$showAlert = false;
$showError = false;

// The database connection file is expected to be present and to set $conn
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '_dbconnect.php'; 
    
    // Get form data - Removed firstName and lastName
    $username = $_POST["username"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];
    
    // Check whether this username already exists using a prepared statement
    $existSql = "SELECT * FROM `users` WHERE username = ?";
    if ($stmt = mysqli_prepare($conn, $existSql)) {
      
        mysqli_stmt_bind_param($stmt, "s", $username);
        
        mysqli_stmt_execute($stmt);
        
        // Get the result
        $result = mysqli_stmt_get_result($stmt);
        $numExistRows = mysqli_num_rows($result);
        
        // Close the statement early as it's no longer needed
        mysqli_stmt_close($stmt); 
        
        // Check if username already exists
        if ($numExistRows > 0) {
            $showError = "Username Already Exists";
            header("Location: /OnlineCafeOrdering/index.php?signupsuccess=false&error=" . urlencode($showError));
            exit();
        } else {
            // If passwords match, proceed to insert the user data
            if ($password == $cpassword) {
                // Hash the password using PASSWORD_DEFAULT
                $hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert user data into the database using prepared statement
                // UPDATED: Removed firstName and lastName columns
                $sql = "INSERT INTO `users` (`username`, `email`, `phone`, `password`, `joinDate`) 
                        VALUES (?, ?, ?, ?, current_timestamp())";
                
                if ($stmt = mysqli_prepare($conn, $sql)) {
                    // Bind the parameters: 4 's' for username, email, phone, and hash
                    mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $phone, $hash);
                    
                    // Execute the prepared statement
                    if (mysqli_stmt_execute($stmt)) {
                        // If successful, show alert and redirect
                        $showAlert = true;
                        header("Location: /OnlineCafeOrdering/index.php?signupsuccess=true");
                        exit();
                    } else {
                        // Handle insert failure
                        $showError = "Error in registration, please try again.";
                        header("Location: /OnlineCafeOrdering/index.php?signupsuccess=false&error=" . urlencode($showError));
                        exit();
                    }
                    mysqli_stmt_close($stmt); // Close the statement after execution
                } else {
                    // Handle error with prepared statement for insert
                    $showError = "Error preparing the insert statement.";
                    header("Location: /OnlineCafeOrdering/index.php?signupsuccess=false&error=" . urlencode($showError));
                    exit();
                }
            } else {
                // If passwords do not match
                $showError = "Passwords do not match";
                header("Location: /OnlineCafeOrdering/index.php?signupsuccess=false&error=" . urlencode($showError));
                exit();
            }
        }
    } else {
        // Handle error with prepared statement for username check
        $showError = "Error preparing the SQL query.";
        header("Location: /OnlineCafeOrdering/index.php?signupsuccess=false&error=" . urlencode($showError));
        exit();
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
