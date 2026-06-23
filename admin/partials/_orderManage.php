<?php
    include '_dbconnect.php';
    /** @var mysqli $conn */

if($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Handle combined update of order status and delivery details
    if(isset($_POST['updateOrderAndDelivery'])) {
        $orderId = $_POST['orderId'];
        $status = $_POST['status'];
        $deliveryBoyName = $_POST['deliveryBoyName'];
        $deliveryBoyPhone = $_POST['deliveryBoyPhone'];
        $deliveryTime = $_POST['deliveryTime'];
        $trackId = $_POST['trackId'];
        
        // Start transaction
        mysqli_begin_transaction($conn);
        $success = true;
        
        try {
            // Update order status
            $sql = "UPDATE `orders` SET `orderStatus`=? WHERE `orderId`=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ii", $status, $orderId);
            $success = $success && mysqli_stmt_execute($stmt);
            
            // Update or insert delivery details
            if(empty($trackId)) {
                $sql = "INSERT INTO `deliverydetails` (`orderId`, `deliveryBoyName`, `deliveryBoyPhoneNo`, `deliveryTime`, `dateTime`) 
                         VALUES (?, ?, ?, ?, current_timestamp())";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "issi", $orderId, $deliveryBoyName, $deliveryBoyPhone, $deliveryTime);
            } else {
                $sql = "UPDATE `deliverydetails` 
                         SET `deliveryBoyName`=?, `deliveryBoyPhoneNo`=?, `deliveryTime`=?, `dateTime`=current_timestamp() 
                         WHERE `id`=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ssii", $deliveryBoyName, $deliveryBoyPhone, $deliveryTime, $trackId);
            }
            $success = $success && mysqli_stmt_execute($stmt);
            
            if($success) {
                mysqli_commit($conn);
                echo "<script>
                    alert('Order and delivery details updated successfully');
                    window.location.href = document.referrer;
                </script>";
            } else {
                throw new Exception("Database update failed");
            }
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo "<script>
                alert('Failed to update: " . addslashes($e->getMessage()) . "');
                window.location.href = document.referrer;
            </script>";
        }
        exit();
    }
    
    // Keep the old handlers for backward compatibility
    if(isset($_POST['updateStatus'])) {
        $orderId = $_POST['orderId'];
        $status = $_POST['status'];

        $sql = "UPDATE `orders` SET `orderStatus`='$status' WHERE `orderId`='$orderId'";   
        $result = mysqli_query($conn, $sql);
        if ($result){
            echo "<script>alert('Status updated successfully');
                window.location=document.referrer;
                </script>";
        }
        else {
            echo "<script>alert('Failed to update status');
                window.location=document.referrer;
                </script>";
        }
    }
    
    if(isset($_POST['updateDeliveryDetails'])) {
        $trackId = $_POST['trackId'];
        $orderId = $_POST['orderId'];
        $name = $_POST['name'];
        $time = $_POST['time'];
        $phone = $_POST['phone'];
        
        if($trackId == NULL) {
            $sql = "INSERT INTO `deliverydetails` (`orderId`, `deliveryBoyName`, `deliveryBoyPhoneNo`, `deliveryTime`, `dateTime`) 
                     VALUES ('$orderId', '$name', '$phone', '$time', current_timestamp())";   
            $result = mysqli_query($conn, $sql);
            $trackId = $conn->insert_id;
            if ($result){
                echo "<script>alert('Delivery details added successfully');
                    window.location=document.referrer;
                    </script>";
            }
            else {
                echo "<script>alert('Failed to add delivery details');
                    window.location=document.referrer;
                    </script>";
            }
        }
        else {
            $sql = "UPDATE `deliverydetails` 
                     SET `deliveryBoyName`='$name', `deliveryBoyPhoneNo`='$phone', `deliveryTime`='$time', `dateTime`=current_timestamp() 
                     WHERE `id`='$trackId'";   
            $result = mysqli_query($conn, $sql);
            if ($result){
                echo "<script>alert('Delivery details updated successfully');
                    window.location=document.referrer;
                    </script>";
            }
            else {
                echo "<script>alert('Failed to update delivery details');
                    window.location=document.referrer;
                    </script>";
            }
        }
    }
}