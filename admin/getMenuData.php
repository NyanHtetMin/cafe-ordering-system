<?php
// Include the database connection file
require_once 'partials/_dbconnect.php';

// Start the output buffering to handle large data sets
ob_start();

// Fetch categories and items
$sql = "
SELECT cafe.*, categories.categorieName 
FROM cafe 
JOIN categories ON cafe.cafeCategorieId = categories.categorieId
ORDER BY categories.categorieName, cafe.cafeName
";

$result = mysqli_query($conn, $sql);
if ($result) {
    // Fetch and display data for each category and items
    $currentCategory = '';
    while($row = mysqli_fetch_assoc($result)) {
        $cafeId = $row['cafeId'];
        $cafeName = $row['cafeName'];
        $cafeDesc = $row['cafeDesc'];
        $cafePrice = $row['cafePrice'];
        $categoryName = $row['categorieName'];

        // Display the category once
        if ($currentCategory != $categoryName) {
            if ($currentCategory != '') {
                echo '</div></div></div>'; // Close the previous category card
            }
            echo "
            <div class='col-lg-12 mb-4'>
                <div class='card custom-card shadow-lg'>
                    <div class='card-header text-center' style='background-color: #6f4f28; color: white;'>
                        <h4 class='font-weight-bold'>{$categoryName} Items</h4>
                    </div>
                    <div class='card-body'>
                        <div class='row'>
            ";
            $currentCategory = $categoryName;
        }

        // Item card
        echo "
        <div class='col-lg-4 col-md-6 mb-4'>
            <div class='card custom-card shadow-sm' style='height: 100%; border: 1px solid #6f4f28;'>
                <div class='card-header text-center' style='background-color: #6f4f28; color: white;'>
                    <h5 class='card-title'>{$cafeName}</h5>
                </div>
                <div class='card-body d-flex flex-column'>
                    <div class='text-center mb-3'>
                        <img src='/OnlineCafeOrdering/img/cafe-{$cafeId}.jpg' alt='Item Image' width='150' height='150' class='rounded-circle border border-light shadow-sm lazyload' loading='lazy'>
                    </div>
                    <p><strong>Description:</strong> {$cafeDesc}</p>
                    <p><strong>Price:</strong> £" . number_format($cafePrice, 2) . "</p>
                    <div class='mt-auto d-flex justify-content-between'>
                        <button class='btn btn-warning btn-sm' data-toggle='modal' data-target='#updateItem{$cafeId}' title='Edit Item'>
                            <i class='fas fa-edit'></i> Edit
                        </button>
                        <form action='partials/_menuManage.php' method='POST'>
                            <button name='removeItem' class='btn btn-danger btn-sm' title='Delete Item'>
                                <i class='fas fa-trash-alt'></i> Delete
                            </button>
                            <input type='hidden' name='cafeId' value='{$cafeId}'>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        ";
    }
    echo '</div></div></div>'; // Close the last category card
}

// End the output buffer
ob_end_flush();
?>
