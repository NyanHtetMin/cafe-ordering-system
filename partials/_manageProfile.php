<?php
include '_dbconnect.php';
session_start();
$userId = $_SESSION['userId'];

if(isset($_POST["updateProfilePic"])) {
    // Check if a file has been uploaded
    if(isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $fileTmpPath = $_FILES["image"]["tmp_name"];
        
        // Ensure the uploaded file is an image
        $check = getimagesize($fileTmpPath);
        if($check !== false) {
            $newfilename = "person-" . $userId . ".jpg";
            $uploaddir = $_SERVER['DOCUMENT_ROOT'] . '/OnlineCafeOrdering/img/';
            $uploadfile = $uploaddir . $newfilename;

            // Move the uploaded file to the destination folder
            if (move_uploaded_file($fileTmpPath, $uploadfile)) {
                echo "<script>alert('Profile picture updated successfully.');
                        window.location=document.referrer;
                      </script>";
            } else {
                echo "<script>alert('Image upload failed, please try again.');
                        window.location=document.referrer;
                      </script>";
            }
        } else {
            echo '<script>alert("Please select a valid image file to upload.");
                window.history.back(1);
            </script>';
        }
    } else {
        echo '<script>alert("No file uploaded or there was an error with the file.");
                window.history.back(1);
            </script>';
    }
}

if(isset($_POST["updateProfileDetail"])) {
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = $_POST["password"];

    $passSql = "SELECT * FROM users WHERE id='$userId'"; 
    $passResult = mysqli_query($conn, $passSql);
    $passRow = mysqli_fetch_assoc($passResult);
    
    if (password_verify($password, $passRow['password'])) { 
        $sql = "UPDATE users SET firstName='$firstName', lastName='$lastName', email='$email', phone='$phone' WHERE id='$userId'";   
        $result = mysqli_query($conn, $sql);
        if ($result) {
            echo '<script>alert("Profile updated successfully.");
                    window.history.back(1);
                </script>';
        } else {
            echo '<script>alert("Profile update failed, please try again.");
                    window.history.back(1);
                </script>';
        } 
    } else {
        echo '<script>alert("Incorrect password.");
                window.history.back(1);
            </script>';
    }
}

if (isset($_POST["removeProfilePic"])) {
    $filename = $_SERVER['DOCUMENT_ROOT'] . "/OnlineCafeOrdering/img/person-" . $userId . ".jpg";
    if (file_exists($filename)) {
        unlink($filename);
        echo "<script>alert('Profile picture removed successfully.');
                window.location=document.referrer;
            </script>";
    } else {
        echo "<script>alert('No profile picture to remove.');
                window.location=document.referrer;
            </script>";
    }
}
?>
