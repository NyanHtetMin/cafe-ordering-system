<?php
require_once 'partials/_dbconnect.php';
?><div class="container-fluid" style="margin-top: 98px; background: var(--second-color);">
    <div class="row justify-content-center">

        <!-- Left Panel: Create New Category -->
        <div class="col-lg-8 col-md-10 mb-5">
            <div class="card custom-card shadow-lg">
                <div class="card-header text-center" style="background-color: var(--first-color); color: white;">
                    <i class="fas fa-plus-circle"></i> <b>Create a New Category</b>
                </div>
                <div class="card-body">
                    <form action="partials/_categoryManage.php" method="post" enctype="multipart/form-data">
                        <!-- Category Name -->
                        <div class="form-group">
                            <label for="name" style="color: var(--text-color);">Category Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Category name" required>
                        </div>
                        
                        <!-- Category Description -->
                        <div class="form-group">
                            <label for="desc" style="color: var(--text-color);">Category Description</label>
                            <input type="text" class="form-control" name="desc" placeholder="Brief description" required>
                        </div>

                        <!-- Category Image -->
                        <div class="form-group">
                            <label for="image" style="color: var(--text-color);">Category Image</label>
                            <input type="file" name="image" id="image" accept=".jpg" class="form-control" required>
                            <small id="Info" class="form-text text-muted" style="color: var(--text-color);">Upload a .jpg file</small>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" name="createCategory" class="btn btn-lg btn-primary btn-block">
                            <i class="fas fa-check-circle"></i> Create Category
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Panel: Category Details in Cards -->
        <div class="col-lg-10 col-md-12 mb-5"> <!-- Increased column size for more space -->
            <div class="row">
                <?php 
                    $sql = "SELECT * FROM `categories`"; 
                    $result = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($result)){
                        $catId = $row['categorieId'];
                        $catName = $row['categorieName'];
                        $catDesc = $row['categorieDesc'];
                ?>
                <!-- Category Card -->
                <div class="col-lg-4 col-md-6 mb-4"> <!-- Increased spacing between cards -->
                    <div class="card custom-card shadow-lg">
                        <div class="card-header text-center" style="background-color: var(--first-color); color: white;">
                            <h5 class="card-title"><?php echo $catName; ?></h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <img src="/OnlineCafeOrdering/img/card-<?php echo $catId; ?>.jpg?<?php echo time(); ?>" alt="Category Image" width="100" height="100" class="rounded-circle">
                            </div>
                            <p><strong>Description:</strong> <?php echo $catDesc; ?></p>
                            <div class="d-flex justify-content-center">
                                <button class="btn btn-sm btn-edit" data-toggle="modal" data-target="#updateCat<?php echo $catId; ?>" title="Edit Category">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form action="partials/_categoryManage.php" method="POST" class="d-inline-block ml-2">
                                    <button name="removeCategory" class="btn btn-sm btn-delete" title="Delete Category">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </button>
                                    <input type="hidden" name="catId" value="<?php echo $catId; ?>">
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

<!-- Modal for Updating Category -->
<?php 
    $catsql = "SELECT * FROM `categories`";
    $catResult = mysqli_query($conn, $catsql);
    while($catRow = mysqli_fetch_assoc($catResult)){
        $catId = $catRow['categorieId'];
        $catName = $catRow['categorieName'];
        $catDesc = $catRow['categorieDesc'];
?>

<div class="modal fade" id="updateCat<?php echo $catId; ?>" tabindex="-1" role="dialog" aria-labelledby="updateCat<?php echo $catId; ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color: var(--first-color); color: white;">
        <h5 class="modal-title">Update Category: <b><?php echo $catId; ?></b></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Update Image Form -->
        <form action="partials/_categoryManage.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="catimage" style="color: var(--text-color);"><i class="fas fa-image"></i> Update Image</label>
                <input type="file" name="catimage" id="catimage" accept=".jpg" class="form-control" onchange="document.getElementById('itemPhoto<?php echo $catId; ?>').src = window.URL.createObjectURL(this.files[0])">
                <input type="hidden" name="catId" value="<?php echo $catId; ?>">
                <button type="submit" class="btn btn-success my-2" name="updateCatPhoto" style="background: var(--first-color); border: none; color: white;">
                    <i class="fas fa-sync"></i> Update Image
                </button>
            </div>
            <div class="form-group">
                <img src="/OnlineCafeOrdering/img/card-<?php echo $catId; ?>.jpg?<?php echo time(); ?>" id="itemPhoto<?php echo $catId; ?>" alt="Category image" width="100" height="100" class="rounded">
            </div>
        </form>

        <!-- Update Info Form -->
        <form action="partials/_categoryManage.php" method="post">
            <div class="form-group">
                <label for="name" style="color: var(--text-color);"><i class="fas fa-pencil-alt"></i> Category Name</label>
                <input class="form-control" id="name" name="name" value="<?php echo $catName; ?>" type="text" required>
            </div>
            <div class="form-group">
                <label for="desc" style="color: var(--text-color);"><i class="fas fa-info-circle"></i> Description</label>
                <textarea class="form-control" id="desc" name="desc" rows="2" required><?php echo $catDesc; ?></textarea>
            </div>
            <input type="hidden" name="catId" value="<?php echo $catId; ?>">
            <button type="submit" class="btn btn-success" name="updateCategory" style="background: var(--first-color); border: none; color: white;">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php } ?>

<!-- Custom Styles -->
<style>
    /* Card Styles */
    .custom-card {
        background: var(--card-bg);
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease;
    }

    .custom-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    /* Full-width Buttons */
    .btn-primary, .btn-success {
        background: var(--first-color);
        color: white;
        border-radius: 25px;
        font-weight: 600;
        padding: 12px 30px;
        width: 100%;
        transition: background 0.3s ease-in-out;
    }

    .btn-primary:hover, .btn-success:hover {
        background: var(--highlight-color);
    }

    /* Card Layout for Category Details */
    .card-title {
        font-size: 18px;
        font-weight: bold;
    }

    .card-body p {
        font-size: 14px;
        color: var(--text-color);
    }

    .card-body img {
        border-radius: 50%;
        margin-bottom: 15px;
    }

    .btn-edit, .btn-delete {
        background-color: var(--first-color);
        color: white;
        border-radius: 50%;
        padding: 8px 15px;
        margin: 5px;
    }

    .btn-edit:hover, .btn-delete:hover {
        background-color: var(--highlight-color);
    }
</style>
