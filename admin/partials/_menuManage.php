<?php
include '_dbconnect.php';  // Ensure the DB connection is correct
/** @var mysqli $conn */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ================= CREATE ITEM =================
    if (isset($_POST['createItem'])) {
        $name = mysqli_real_escape_string($conn, $_POST["name"]);
        $description = mysqli_real_escape_string($conn, $_POST["description"]);
        $categoryId = (int)$_POST["categoryId"];
        $price = (float)$_POST["price"];  // allow decimals

        // Validate price
        if ($price <= 0) {
            echo "<script>alert('Price must be greater than 0.'); window.location=document.referrer;</script>";
            exit();
        }

        // Insert into the database
        $sql = "INSERT INTO `cafe` (`cafeName`, `cafePrice`, `cafeDesc`, `cafeCategorieId`, `cafePubDate`) 
                VALUES ('$name', '$price', '$description', '$categoryId', current_timestamp())";
        $result = mysqli_query($conn, $sql);
        $cafeId = $conn->insert_id;  // Get the ID of the newly inserted item

        if ($result) {
            // Handle Image Upload only if the file is uploaded
            if ($_FILES['image']['error'] == 0) {
                $check = getimagesize($_FILES["image"]["tmp_name"]);
                if ($check !== false) {
                    $newfilename = "cafe-" . $cafeId . ".jpg";
                    $uploaddir = $_SERVER['DOCUMENT_ROOT'] . '/OnlineCafeOrdering/img/';
                    $uploadfile = $uploaddir . $newfilename;

                    // Move the uploaded file
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadfile)) {
                        echo "<script>alert('Item created successfully.'); window.location=document.referrer;</script>";
                    } else {
                        echo "<script>alert('Image upload failed.'); window.location=document.referrer;</script>";
                    }
                } else {
                    echo "<script>alert('Please upload a valid image.'); window.location=document.referrer;</script>";
                }
            } else {
                echo "<script>alert('Item created without image.'); window.location=document.referrer;</script>";
            }
        } else {
            echo "<script>alert('Failed to create item.'); window.location=document.referrer;</script>";
        }
    }

    // ================= REMOVE ITEM =================
    if (isset($_POST['removeItem'])) {
        $cafeId = (int)$_POST["cafeId"];

        // Delete item from the database
        $sql = "DELETE FROM `cafe` WHERE `cafeId`='$cafeId'";
        $result = mysqli_query($conn, $sql);
        $filename = $_SERVER['DOCUMENT_ROOT'] . "/OnlineCafeOrdering/img/cafe-" . $cafeId . ".jpg";

        if ($result) {
            // Delete associated image if exists
            if (file_exists($filename)) unlink($filename);
            echo "<script>alert('Item removed.'); window.location=document.referrer;</script>";
        } else {
            echo "<script>alert('Failed to remove item.'); window.location=document.referrer;</script>";
        }
    }

    // ================= UPDATE ITEM =================
    if (isset($_POST['updateItem'])) {
        $cafeId = (int)$_POST["cafeId"];
        $cafeName = mysqli_real_escape_string($conn, $_POST["name"]);
        $cafeDesc = mysqli_real_escape_string($conn, $_POST["desc"]);
        $cafePrice = (float)$_POST["price"];  // allow decimals
        $cafeCategorieId = (int)$_POST["catId"];

        // Validate price
        if ($cafePrice <= 0) {
            echo "<script>alert('Price must be greater than 0.'); window.location=document.referrer;</script>";
            exit();
        }

        // Update the item in the database
        $sql = "UPDATE `cafe` 
                SET `cafeName`='$cafeName', `cafePrice`='$cafePrice', `cafeDesc`='$cafeDesc', `cafeCategorieId`='$cafeCategorieId' 
                WHERE `cafeId`='$cafeId'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>alert('Item updated successfully.'); window.location=document.referrer;</script>";
        } else {
            echo "<script>alert('Failed to update item.'); window.location=document.referrer;</script>";
        }
    }

    // ================= UPDATE ITEM PHOTO =================
    if (isset($_POST['updateItemPhoto'])) {
        $cafeId = (int)$_POST["cafeId"];
        $check = getimagesize($_FILES["itemimage"]["tmp_name"]);

        if ($check !== false) {
            $newfilename = "cafe-" . $cafeId . ".jpg";
            $uploaddir = $_SERVER['DOCUMENT_ROOT'] . '/OnlineCafeOrdering/img/';
            $uploadfile = $uploaddir . $newfilename;

            // Move the uploaded file
            if (move_uploaded_file($_FILES['itemimage']['tmp_name'], $uploadfile)) {
                echo "<script>alert('Image updated successfully.'); window.location=document.referrer;</script>";
            } else {
                echo "<script>alert('Failed to upload image.'); window.location=document.referrer;</script>";
            }
        } else {
            echo "<script>alert('Please upload a valid image.'); window.location=document.referrer;</script>";
        }
    }
}
?>
