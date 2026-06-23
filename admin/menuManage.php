<?php
require_once 'partials/_dbconnect.php';
// Assume $conn is defined and connected.

// --- 1. OPTIMIZED DATA FETCHING ---

// Fetch ALL Categories ONCE and store them in an array for quick lookups
$categoryQuery = "SELECT categorieId, categorieName FROM `categories`";
$categoryResult = mysqli_query($conn, $categoryQuery);
$allCategories = [];
while ($catRow = mysqli_fetch_assoc($categoryResult)) {
    $allCategories[$catRow['categorieId']] = $catRow['categorieName'];
}
mysqli_data_seek($categoryResult, 0); // Reset result pointer for use in the 'Create New Item' dropdown

// Fetch ALL Menu Items ONCE and group them by category
$query = "
    SELECT 
        cafe.cafeId, cafe.cafeName, cafe.cafePrice, cafe.cafeDesc, cafe.cafeCategorieId, categories.categorieName 
    FROM cafe
    JOIN categories ON cafe.cafeCategorieId = categories.categorieId
    ORDER BY categories.categorieName, cafe.cafeName
";
$result = mysqli_query($conn, $query);
$categoryItems = [];
$allItemsData = []; // Store all item data for quick access when generating modals

while ($row = mysqli_fetch_assoc($result)) {
    $categoryItems[$row['categorieName']][] = $row;
    $allItemsData[] = $row; // Cache all item data for modals
}

// --- END OPTIMIZED DATA FETCHING ---
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Manage</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <link href="path/to/your/custom/styles.css" rel="stylesheet">

    <style>
        /* ADDED THEME STYLES FROM PREVIOUS CONTEXT */
        body {
            background-color: #fefaf5; /* Light cream background */
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            background-color: #fff8f0; /* Off-white card background */
            border: 1px solid #c9b19e;
        }
        .card-header-theme {
            background-color: #6f4e37 !important; /* Dark coffee header */
            color: white;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
            font-weight: bold;
        }
        .form-control-theme {
            border: 1px solid #c9b19e;
            border-radius: 8px;
            background-color: #fefaf5;
        }
        .btn-theme {
            background-color: #6f4e37 !important; 
            color: white !important;
            border: none;
            border-radius: 8px;
            transition: background-color 0.2s;
        }
        .btn-theme:hover {
            background-color: #523a28 !important;
        }

        /* Existing and cleanup styles */
        * {
            font-family: Arial, sans-serif;
            transition: none !important;
            animation: none !important;
        }
        .custom-card .card-header { /* Targeting the existing headers */
             background-color: #6f4e37 !important; 
             color: white;
        }
        /* Custom style for item cards */
        .item-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .item-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.25) !important;
        }
    </style>
</head>
<body style="background-color: #fefaf5;">

<div class="container-fluid" style="margin-top: 98px;">
    <div class="row justify-content-center">

        <div class="col-lg-8 col-md-10 mb-5">
            <div class="card custom-card shadow-lg">
                <div class="card-header text-center card-header-theme">
                    <i class="fas fa-plus-circle"></i> <b>Create New Item</b>
                </div>
                <div class="card-body">
                    <form action="partials/_menuManage.php" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="name" class="text-dark">Name:</label>
                            <input type="text" class="form-control form-control-theme" name="name" required placeholder="Item Name">
                        </div>

                        <div class="form-group">
                            <label for="description" class="text-dark">Description:</label>
                            <textarea cols="30" rows="3" class="form-control form-control-theme" name="description" required placeholder="Brief description"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="price" class="text-dark">Price (£)</label>
                            <input type="number" class="form-control form-control-theme" name="price" required min="0.01" step="0.01" placeholder="Item Price">
                        </div>

                        <div class="form-group">
                            <label for="categoryId" class="text-dark">Category:</label>
                            <select name="categoryId" id="categoryId" class="form-control form-control-theme" required>
                                <option hidden disabled selected value>None</option>
                                <?php
                                    // Use the cached category list from the start
                                    mysqli_data_seek($categoryResult, 0); // Ensure the pointer is at the start
                                    while($row = mysqli_fetch_assoc($categoryResult)){
                                        $catId = $row['categorieId'];
                                        $catName = $row['categorieName'];
                                        echo '<option value="' . $catId . '">' . htmlspecialchars($catName) . '</option>';
                                    }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="image" class="text-dark">Image</label>
                            <input type="file" name="image" id="image" accept=".jpg" class="form-control" required>
                            <small class="form-text text-muted">Please upload a .jpg file. Image will be saved as `cafe-{cafeId}.jpg`.</small>
                        </div>

                        <button type="submit" name="createItem" class="btn btn-lg btn-theme" style="width: 100%;">Create Item</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-10 col-md-12 mb-5">
            <div class="row">
                <?php
                    // Display items by category using the pre-grouped data
                    if (empty($categoryItems)) {
                        echo '<div class="col-12 text-center"><p class="alert alert-info">No menu items found. Please create a new item.</p></div>';
                    } else {
                        foreach ($categoryItems as $categoryName => $items) {
                ?>
                <div class="col-lg-12 mb-4">
                    <div class="card custom-card shadow-lg">
                        <div class="card-header text-center card-header-theme">
                            <h4 class="font-weight-bold" style="margin-bottom: 0;"><?php echo htmlspecialchars($categoryName); ?> Items</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php
                                    foreach ($items as $item) {
                                        $cafeId = $item['cafeId'];
                                        $cafeName = $item['cafeName'];
                                        $cafePrice = $item['cafePrice'];
                                        $cafeDesc = $item['cafeDesc'];
                                ?>
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card item-card shadow-sm" style="height: 100%; border: 1px solid #c9b19e;">
                                        <div class="card-header text-center card-header-theme">
                                            <h5 class="card-title" style="margin-bottom: 0;"><?php echo htmlspecialchars($cafeName); ?></h5>
                                        </div>
                                        <div class="card-body d-flex flex-column">
                                            <div class="text-center mb-3">
                                                <img src="/OnlineCafeOrdering/img/cafe-<?php echo $cafeId; ?>.jpg" onerror="this.onerror=null; this.src='../img/default.jpg';" alt="Item Image" width="150" height="150" class="rounded-circle border border-light shadow-sm">
                                            </div>
                                            <p><strong>Description:</strong> <?php echo htmlspecialchars(substr($cafeDesc, 0, 75)) . (strlen($cafeDesc) > 75 ? '...' : ''); ?></p>
                                            <p><strong>Price:</strong>£ <?php echo number_format($cafePrice, 0); ?> </p>
                                            <div class="mt-auto d-flex justify-content-between">
                                                <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#updateItem<?php echo $cafeId; ?>" title="Edit Item">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <form action="partials/_menuManage.php" method="POST" onsubmit="return confirm('Are you sure you want to delete <?php echo htmlspecialchars($cafeName); ?>?');">
                                                    <button name="removeItem" class="btn btn-danger btn-sm" title="Delete Item">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </button>
                                                    <input type="hidden" name="cafeId" value="<?php echo $cafeId; ?>">
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                        } 
                    }
                ?>
            </div>
        </div>
    </div>
</div>

<?php
    // Iterate over the cached item data (only ONE loop, NO extra queries)
    foreach ($allItemsData as $row) {
        $cafeId = $row['cafeId'];
        $cafeName = $row['cafeName'];
        $cafeDesc = $row['cafeDesc'];
        $cafePrice = $row['cafePrice'];
        $categoryId = $row['cafeCategorieId'];
?>
<div class="modal fade" id="updateItem<?php echo $cafeId; ?>" tabindex="-1" role="dialog" aria-labelledby="updateItemLabel<?php echo $cafeId; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header card-header-theme">
                <h5 class="modal-title" id="updateItemLabel<?php echo $cafeId; ?>">Edit Item: <?php echo htmlspecialchars($cafeName); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="partials/_menuManage.php" method="POST">
                    <input type="hidden" name="cafeId" value="<?php echo $cafeId; ?>">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control form-control-theme" name="name" value="<?php echo htmlspecialchars($cafeName); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="desc" class="form-control form-control-theme" rows="3" required><?php echo htmlspecialchars($cafeDesc); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="price">Price (£)</label>
                        <input type="number" class="form-control form-control-theme" name="price" value="<?php echo htmlspecialchars($cafePrice); ?>" min="0.01" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="categoryId">Category</label>
                        <select name="catId" class="form-control form-control-theme" required>
                            <option value="">Select Category</option>
                            <?php
                                // Use the cached category list (NO extra query here)
                                foreach ($allCategories as $id => $name) {
                                    $selected = ($id == $categoryId) ? 'selected' : '';
                                    echo "<option value='{$id}' $selected>" . htmlspecialchars($name) . "</option>";
                                }
                            ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-theme btn-block" name="updateItem">Update Item</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js" defer></script>

</body>
</html>