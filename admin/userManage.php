<?php
require_once 'partials/_dbconnect.php';
// usermanage.php
// Make sure $conn is defined and session started
?>

<style>
    body {
        background-color: #fefaf5;
        font-family: 'Roboto', sans-serif;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .dashboard-header h2 {
        color: #6f4e37;
    }

    /* Stats Cards (optional if you want total users/admins) */
    .stats-card {
        border-radius: 12px;
        background-color: #fff8f0;
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        padding: 1rem 1.5rem;
        margin-bottom: 1rem;
        text-align: center;
    }

    .stats-card h3 {
        margin: 0;
        color: #a07a5e;
    }

    /* Table */
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(111,78,55,0.05);
    }

    .table thead {
        background-color: #6f4e37;
        color: white;
    }

    .table th, .table td {
        border-color: #6f4e37;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background-color: rgba(160,122,94,0.15);
    }

    .text-truncate-ellipsis {
        max-width: 180px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Buttons */
    .btn-create {
        background: linear-gradient(to right, #6f4e37 0%, #a07a5e 100%);
        color: #fff;
        border-radius: 8px;
        border: none;
        transition: background 0.3s;
    }

    .btn-create:hover {
        background: linear-gradient(to right, #a07a5e 0%, #6f4e37 100%);
    }

    .btn-edit {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #fff;
        border-radius: 6px;
    }

    .btn-edit:hover {
        background-color: #e0a800;
        border-color: #e0a800;
        color: #fff;
    }

    .btn-delete {
        background-color: #dc3545;
        border-color: #dc3545;
        color: #fff;
        border-radius: 6px;
    }

    .btn-delete:hover {
        background-color: #c82333;
        border-color: #c82333;
        color: #fff;
    }

    .modal-content {
        border-radius: 12px;
    }

    .modal-header-theme {
        background-color: #6f4e37;
        color: white;
    }

    .img-profile {
        width: 80px;
        border-radius: 50%;
    }

    @media (max-width:768px) {
        .table-responsive { overflow-x: auto; }
        .text-truncate-ellipsis { max-width: 120px; }
    }
</style>

<div class="container-fluid mt-4">

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h2>Users Management</h2>
        <button class="btn btn-create btn-lg" data-toggle="modal" data-target="#newUser">
            <i class="fa fa-user-plus"></i> Create New User
        </button>
    </div>

    <!-- Search -->
    <div class="d-flex justify-content-end mb-3">
        <input type="text" id="searchInput" class="form-control w-25" placeholder="Search users...">
    </div>

    <!-- Users Table -->
    <div class="row">
        <div class="card col-12 p-4">
            <div class="table-responsive">
                <table class="table table-striped table-hover text-center mb-0">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th style="width:10%;">Photo</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone No.</th>
                            <th>User Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody">
                        <?php
                        $sql = "SELECT * FROM users"; 
                        $result = mysqli_query($conn, $sql);
                        while($row=mysqli_fetch_assoc($result)) {
                            $Id = $row['id'];
                            $username = $row['username'];
                            $email = $row['email'];
                            $phone = $row['phone'];
                            $userType = $row['userType'] == 1 ? "Admin" : "User";
                            $userImage = "/OnlineCafeOrdering/img/person-" . $Id . ".jpg";
                            echo '<tr>
                                    <td>'.$Id.'</td>
                                    <td><img src="'.$userImage.'" class="img-profile" onError="this.src=\'/OnlineCafeOrdering/img/profilePic.jpg\'"></td>
                                    <td class="text-truncate-ellipsis" title="'.$username.'">'.$username.'</td>
                                    <td class="text-truncate-ellipsis" title="'.$email.'">'.$email.'</td>
                                    <td>'.$phone.'</td>
                                    <td>'.$userType.'</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-edit btn-sm" data-toggle="modal" data-target="#editUser'.$Id.'">
                                                <i class="fa fa-pencil-alt"></i> Edit
                                            </button>';
                                            if($Id != 1){
                                                echo '<form action="partials/_userManage.php" method="POST" class="d-inline-block ml-2">
                                                        <input type="hidden" name="Id" value="'.$Id.'">
                                                        <button type="submit" class="btn btn-delete btn-sm" name="removeUser">
                                                            <i class="fa fa-trash-alt"></i> Delete
                                                        </button>
                                                      </form>';
                                            } else {
                                                echo '<button class="btn btn-secondary btn-sm ml-2" disabled>
                                                        <i class="fa fa-ban"></i> Cannot Delete
                                                      </button>';
                                            }
                            echo        '</div>
                                    </td>
                                  </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Search JS -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('#userTableBody tr').forEach(row => {
        row.style.display = [...row.cells].some(td => td.textContent.toLowerCase().includes(filter)) ? '' : 'none';
    });
});
</script>

<!-- Modal: Create New User -->
<div class="modal fade" id="newUser" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-theme">
                <h5 class="modal-title">Create New User</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="partials/_userManage.php" method="post">
                    <div class="form-group">
                        <label>Username <span class="text-muted">(3-11 chars)</span></label>
                        <input type="text" name="username" class="form-control" required minlength="3" maxlength="11" placeholder="Username">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="Email">
                    </div>
                    <div class="form-group">
                        <label>Phone No. (+91)</label>
                        <input type="tel" name="phone" class="form-control" required pattern="[0-9]{10}" maxlength="10" placeholder="Phone No.">
                    </div>
                    <div class="form-group">
                        <label>User Type</label>
                        <select name="userType" class="form-control" required>
                            <option value="0">User</option>
                            <option value="1">Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required minlength="4" maxlength="21" placeholder="Password">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="cpassword" class="form-control" required minlength="4" maxlength="21" placeholder="Confirm Password">
                    </div>
                    <button type="submit" name="createUser" class="btn btn-success btn-block">
                        <i class="fa fa-user-plus"></i> Create User
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Edit User Modals
$usersql = "SELECT * FROM `users`";
$userResult = mysqli_query($conn, $usersql);
while($userRow = mysqli_fetch_assoc($userResult)){
    $Id = $userRow['id'];
    $username = $userRow['username'];
    $email = $userRow['email'];
    $phone = $userRow['phone'];
    $userType = $userRow['userType'];
?>
<div class="modal fade" id="editUser<?php echo $Id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-theme">
                <h5 class="modal-title">Edit User: <?php echo $username; ?></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="partials/_userManage.php" method="post">
                    <input type="hidden" name="Id" value="<?php echo $Id; ?>">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $email; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone No. (+91)</label>
                        <input type="tel" name="phone" class="form-control" value="<?php echo $phone; ?>" required pattern="[0-9]{10}" maxlength="10">
                    </div>
                    <div class="form-group">
                        <label>User Type</label>
                        <select name="userType" class="form-control" required>
                            <option value="0" <?php if($userType==0) echo "selected"; ?>>User</option>
                            <option value="1" <?php if($userType==1) echo "selected"; ?>>Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Password (leave blank to keep)</label>
                        <input type="password" name="password" class="form-control" placeholder="Password">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="cpassword" class="form-control" placeholder="Confirm Password">
                    </div>
                    <button type="submit" name="updateUser" class="btn btn-success btn-block">
                        <i class="fa fa-save"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php } ?>
