<?php
include '_dbconnect.php';
/** @var mysqli $conn */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // CREATE CATEGORY
    if (isset($_POST['createCategory'])) {
        $name = $_POST["name"];
        $desc = $_POST["desc"];

        $stmt = $conn->prepare("INSERT INTO `categories` (`categorieName`, `categorieDesc`, `categorieCreateDate`) VALUES (?, ?, current_timestamp())");
        $stmt->bind_param("ss", $name, $desc);

        if ($stmt->execute()) {
            $catId = $conn->insert_id;

            // Handle image upload
            if (!empty($_FILES["image"]["tmp_name"])) {
                $check = getimagesize($_FILES["image"]["tmp_name"]);
                if ($check !== false) {
                    $newfilename = "card-" . $catId . ".jpg";
                    $uploaddir = $_SERVER['DOCUMENT_ROOT'] . '/OnlineCafeOrdering/img/';
                    $uploadfile = $uploaddir . $newfilename;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadfile)) {
                        $stmt->close();
                        echo "<script>alert('Category created successfully');
                                window.location=document.referrer;
                            </script>";
                    } else {
                        $stmt->close();
                        echo "<script>alert('Failed to upload image');
                                window.location=document.referrer;
                            </script>";
                    }
                } else {
                    $stmt->close();
                    echo '<script>alert("Please select a valid image file to upload.");window.location=document.referrer;</script>';
                }
            } else {
                $stmt->close();
                echo "<script>alert('Category created successfully');
                        window.location=document.referrer;
                    </script>";
            }
        } else {
            $error = $conn->error;
            $stmt->close();
            echo "<script>alert('Failed to create category: " . $error . "');
                    window.location=document.referrer;
                </script>";
        }
    }

    // REMOVE CATEGORY
    if (isset($_POST['removeCategory'])) {
        $catId = $_POST["catId"];

        $stmt = $conn->prepare("DELETE FROM `categories` WHERE `categorieId`=?");
        $stmt->bind_param("i", $catId);

        if ($stmt->execute()) {
            $stmt->close();
            $filename = $_SERVER['DOCUMENT_ROOT'] . "/OnlineCafeOrdering/img/card-" . $catId . ".jpg";
            if (file_exists($filename)) {
                unlink($filename);
            }
            echo "<script>alert('Category removed');
                window.location=document.referrer;
                </script>";
        } else {
            $stmt->close();
            echo "<script>alert('Failed to remove category');
                window.location=document.referrer;
                </script>";
        }
    }

    // UPDATE CATEGORY INFO
    if (isset($_POST['updateCategory'])) {
        $catId = $_POST["catId"];
        $catName = $_POST["name"];
        $catDesc = $_POST["desc"];

        $stmt = $conn->prepare("UPDATE `categories` SET `categorieName`=?, `categorieDesc`=? WHERE `categorieId`=?");
        $stmt->bind_param("ssi", $catName, $catDesc, $catId);

        if ($stmt->execute()) {
            $stmt->close();
            echo "<script>alert('Category updated');
                window.location=document.referrer;
                </script>";
        } else {
            $stmt->close();
            echo "<script>alert('Failed to update category');
                window.location=document.referrer;
                </script>";
        }
    }

    // UPDATE CATEGORY PHOTO
    if (isset($_POST['updateCatPhoto'])) {
        $catId = $_POST["catId"];

        if (!empty($_FILES["catimage"]["tmp_name"])) {
            $check = getimagesize($_FILES["catimage"]["tmp_name"]);
            if ($check !== false) {
                $newfilename = "card-" . $catId . ".jpg";
                $uploaddir = $_SERVER['DOCUMENT_ROOT'] . '/OnlineCafeOrdering/img/';
                $uploadfile = $uploaddir . $newfilename;

                // Delete old file before saving new one
                if (file_exists($uploadfile)) {
                    unlink($uploadfile);
                }

                if (move_uploaded_file($_FILES['catimage']['tmp_name'], $uploadfile)) {
                    echo "<script>alert('Image updated successfully');
                            window.location=document.referrer;
                        </script>";
                } else {
                    echo "<script>alert('Failed to upload new image');
                            window.location=document.referrer;
                        </script>";
                }
            } else {
                echo '<script>alert("Please select a valid image file to upload.");
                window.location=document.referrer;
                    </script>';
            }
        }
    }
}
?>
