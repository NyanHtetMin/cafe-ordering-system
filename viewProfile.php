<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="htmlcss bootstrap profile, user profile, account details" />
    <meta name="description" content="User Profile page with updated design and fields" />

    <title>Profile</title>


    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body {
            background-color: #fcf8f3; /* Light background to match menu.php */
        }
        .profile-container {
            max-width: 900px;
            margin-top: 50px;
            margin-bottom: 50px;
            padding: 20px;
        }
        .profile-card {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            border-radius: 1rem;
            background-color: #ffffff;
            padding: 30px;
        }
        .profile-pic-section {
            text-align: center;
            border-right: 1px solid #e0e0e0; /* Light gray separator */
        }
        .profile-pic-section img {
            border: 5px solid #6f4e37; /* Dark brown border to match theme */
            width: 180px;
            height: 180px;
            object-fit: cover;
        }
        .user-meta-info {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }
        .user-meta-info li {
            margin-bottom: 8px;
            font-size: 1.1rem;
        }
        .user-meta-info .username a {
            font-size: 1.5rem;
            font-weight: bold;
            color: #6f4e37; /* Dark brown text for username */
            text-decoration: none;
        }
        .user-meta-info .user-type {
            background-color: #28a745; /* Success color for type */
            color: white;
            padding: 2px 8px;
            border-radius: 0.5rem;
            font-size: 0.8rem;
            font-weight: normal;
            vertical-align: middle;
        }
        .upload-btn-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }
        button.btn.upload {
            border: 1px solid #ced4da;
            background-color: #e9ecef; /* Light gray background */
            color: #495057;
            border-radius: 0.5rem;
            font-size: 0.5rem;
            padding: 5px 10px;
            font-weight: 500;
        }
        .upload-btn-wrapper input[type=file] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
        }
        /* Style for the 404 page (kept for consistency) */
        #notfound {
            position: relative;
            height: 89vh;
            background-color: aliceblue;
        }
        #notfound .notfound {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            max-width: 410px;
            width: 100%;
            text-align: center;
        }
        .notfound h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 150px;
            margin: 0;
            font-weight: 900;
            color: #6f4e37; /* Dark brown to match theme */
        }
        .notfound h2 {
            font-family: 'Montserrat', sans-serif;
            color: #000;
            font-size: 24px;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 0;
        }
    </style>

</head>
<body>
    <?php 
        include 'partials/_dbconnect.php'; 
    ?>
    <?php require 'partials/_nav.php' ?>

    <?php
        if (isset($loggedin) && $loggedin) {
    ?>
    
    <div class="container profile-container">
        <?php 
            $sql = "SELECT * FROM users WHERE id='$userId'"; 
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            $username = $row['username'];
            $email = $row['email'];
            $phone = $row['phone'];
            $userType = $row['userType'];
            $displayName = $username; 

            $userTypeDisplay = ($userType == 0) ? "User" : "Admin";
        ?>

        <div class="row profile-card mx-auto">
            <div class="col-md-4 profile-pic-section mb-4 mb-md-0">
                <img class="rounded-circle mb-3" 
                     src="img/person-<?php echo $userId; ?>.jpg" 
                     onError="this.src = 'img/profilePic.jpg'" 
                     alt="Profile Picture">

                <ul class="user-meta-info">
                    <li class="username"><a href="viewProfile.php">@<?php echo $username ?></a></li>
                    <li class="name mb-2">
                        <span class="user-type"><?php echo $userTypeDisplay ?></span>
                    </li>
                    <li class="email text-muted small"><?php echo $email ?></li>
                    <li class="my-3">
                        <a href="partials/_logout.php" class="btn btn-danger btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>

                <form action="partials/_manageProfile.php" method="POST" class="d-block mb-2">
                    <button type="submit" class="btn btn-outline-danger btn-sm" name="removeProfilePic" style="font-size: 10px;">Remove Image</button>
                </form>
                
                <form action="partials/_manageProfile.php" method="POST" enctype="multipart/form-data" class="d-block">
                    <div class="upload-btn-wrapper d-inline-block">
                        <button class="btn upload btn-sm">Choose File</button>
                        <input type="file" name="image" id="image" accept="image/*" required>
                    </div>
                    <button type="submit" name="updateProfilePic" class="btn btn-primary btn-sm" style="margin-left: 5px;">Update Pic</button>
                </form>
                <small class="text-muted d-block mt-1">Max file size: 2MB</small>
            </div>
            
            <div class="col-md-8">
                <h3 class="mb-4 text-center text-md-left">Update Profile Details</h3>
                
                <form action="partials/_manageProfile.php" method="post">
                    <div class="form-group">
                        <label for="username"><b>Username:</b></label>
                        <input class="form-control" id="username" name="username" type="text" disabled value="<?php echo $username ?>">
                        <small class="form-text text-muted">Username cannot be changed.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><b>Email:</b></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Your Email" required value="<?php echo $email ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="phone"><b>Phone No:</b></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">+91</span>
                                </div>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter 10 digit Phone Number" required pattern="[0-9]{10}" maxlength="10" value="<?php echo $phone ?>">
                            </div>
                            <small class="form-text text-muted">Enter a 10-digit number.</small>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="password"><b>Password:</b></label>
                            <input class="form-control" id="password" name="password" placeholder="Enter  Password" type="password" minlength="4" maxlength="21" data-toggle="password" required>
                            
                        </div>
                    </div>
                    
                    <div class="text-center text-md-right mt-3">
                        <button type="submit" name="updateProfileDetail" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
        } else {
            echo '<div id="notfound">
                <div class="notfound">
                    <div class="notfound-404">
                        <h1>Oops!</h1>
                    </div>
                    <h2>404 - Page not found</h2>
                    <a href="index.php">Go To Homepage</a>
                </div>
            </div>';
        }
    ?>

    <?php require 'partials/_footer.php' ?>
    
    <script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script> 
    <script src="https://unpkg.com/bootstrap-show-password@1.2.1/dist/bootstrap-show-password.min.js"></script>
    
    <script>
        $('#image').change(function() {
            var fileName = ($(this)[0].files[0].name);
            // Shorten file name for display if too long
            var displayFileName = fileName.length > 15 ? fileName.substring(0, 12) + "..." : fileName;
            
            // Update the button text with the file name
            $(this).prev('button').text(displayFileName);
        });
    </script>
</body>
</html>