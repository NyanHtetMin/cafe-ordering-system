<?php 
session_start();

// Check if the admin is logged in
if(isset($_SESSION['adminloggedin']) && $_SESSION['adminloggedin'] == true){
    $adminloggedin = true;
    $userId = $_SESSION['adminuserId'];
} else {
    $adminloggedin = false;
    $userId = 0;
}

if($adminloggedin) {
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    <title> Admin Page</title>
    <link rel="icon" href="/OnlineCafeOrdering/img/logo.jpg" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assetsForSideBar/css/styles.css">

    <style>
        /* Light Cream and Brown Theme */
        :root {
            --first-color: #6f4e37; /* Brown color (Main accent) */
            --second-color: #fefaf5; /* Light cream (Original) */
            --background-color: #fdfcf7; /* Slightly darker cream for body background */
            --highlight-color: #523a28; /* Darker brown for accents */
            --text-color: #5c4033; /* Dark brown text */
            --white-color: #ffffff;
        }

        body {
            background-color: var(--background-color); /* Slightly darker cream background */
            font-family: 'Nunito', sans-serif;
            color: var(--text-color);
            padding-top: 0 !important; /* ensure no top space */
            margin-top: 0 !important;
        }
        /* also reset the helper classes that added top padding previously */
        .body-pd { padding-top: 0 !important; }
        #body-pd { padding-top: 0 !important; }

        /* Changes for the Sidebar/Navbar */
        .header {
            display: none !important; /* hide the big top bar */
        }

        .l-navbar {
            background-color: var(--first-color); /* Brown sidebar */
        }

        .nav__logo-name {
            color: var(--second-color); /* Light cream logo text */
            font-weight: 700;
        }

        .nav__link {
            color: var(--second-color); /* Light cream link text */
            transition: 0.3s;
        }

        .nav__link:hover {
            color: var(--highlight-color); /* Darker brown on hover */
            background-color: rgba(255, 255, 255, 0.1); /* Subtle hover background */
        }

        .active {
            background-color: var(--highlight-color); /* Highlight active link */
        }

        .alert {
            background-color: var(--first-color); /* Brown alert background */
            color: var(--white-color);
            font-weight: bold;
            border: none;
        }

        .alert .close {
            color: var(--white-color);
        }

        .card {
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.05); /* Subtle border for definition */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-view {
            background-color: var(--first-color); /* Brown button */
            color: var(--white-color);
            border: 1px solid var(--first-color);
            border-radius: 8px;
            padding: 8px 15px;
            transition: background-color 0.2s, border-color 0.2s;
        }

        .btn-view:hover {
            background-color: var(--highlight-color); /* Darker brown on hover */
            border-color: var(--highlight-color);
            color: var(--white-color); /* Ensure text stays white */
        }

        .header__img {
            display: none; /* Hiding header image */
        }
    </style>
</head>
<body id="body-pd">

<?php
    require 'partials/_dbconnect.php'; 
    require 'partials/_nav.php';  // Includes the navigation bar

    // Show login success message if set
    if(isset($_GET['loginsuccess']) && $_GET['loginsuccess'] == "true"){
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert" style="width:100%">
                <strong>Success!</strong> You are logged in
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button>
              </div>';
    }
?>

<?php 
    // Get the requested page or default to 'home'
    $page = isset($_GET['page']) ? $_GET['page'] : 'home'; 
    include $page . '.php';  // Include the requested page, default to 'home.php'
?>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
<script src="https://unpkg.com/bootstrap-show-password@1.2.1/dist/bootstrap-show-password.min.js"></script>
<script src="assetsForSideBar/js/main.js"></script>

</body>
</html>

<?php
} else {
    // Redirect if not logged in
    header("location: /OnlineCafeOrdering/admin/login.php");  
    exit();
}
?>
