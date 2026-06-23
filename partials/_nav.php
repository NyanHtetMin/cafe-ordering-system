<?php 
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) { 
    $loggedin = true; 
    $userId = $_SESSION['userId']; 
    $username = $_SESSION['username']; 
} else { 
    $loggedin = false; 
    $userId = 0; 
} 

// NOTE: $conn must be defined and included before this file runs for the following SQL queries to work.
$sql = "SELECT * FROM sitedetail"; 
$result = mysqli_query($conn, $sql); 
$row = mysqli_fetch_assoc($result); 
$systemName = $row['systemName'];

echo '<style>
    /* Updated button style with gradient effect */
    .login-btn, .signup-btn {
        background-color: #e0e0e0; /* Initial light gray background */
        color: #6f4e37; /* Brown text color */
        font-weight: bold;
        font-size: 0.9rem;
        padding: 10px 20px;
        border-radius: 50px;
        text-decoration: none;
        border: 1px solid transparent;
        transition: all 0.3s ease;
    }

    /* Gradient on hover */
    .login-btn:hover, .signup-btn:hover {
        background: linear-gradient(135deg, #6f4e37, #b38867); /* Brown gradient */
        color: white;
        transform: scale(1.05); /* Slight zoom effect on hover */
    }

    /* Focus effect for better accessibility */
    .login-btn:focus, .signup-btn:focus {
        outline: none;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
    }

    /* Icon spacing */
    .login-btn i, .signup-btn i {
        margin-right: 8px;
    }

    /* Optional: Add some margin between the buttons */
    .login-btn, .signup-btn {
        margin-right: 8px;
    }
</style>';

echo '<nav class="navbar navbar-expand-lg navbar-light site-navbar">
    <a class="navbar-brand font-weight-bold" href="index.php">'.$systemName.'</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item active">
                <a class="nav-link" href="menu.php">Menu</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Popular Choices</a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">';

// Dropdown menu items
$sql = "SELECT categorieName, categorieId FROM categories"; 
$result = mysqli_query($conn, $sql); 
while($row = mysqli_fetch_assoc($result)) { 
    echo '<a class="dropdown-item" href="viewCafeList.php?catid=' . $row['categorieId'] . '">' . $row['categorieName'] . '</a>'; 
}

echo '</div>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="viewOrder.php">My Orders</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="about.php">About Us</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="contact.php">Contact Us</a>
            </li>
        </ul>';

// Search Form + Cart + Auth wrapped to keep one line
echo '<div class="ml-auto d-flex align-items-center flex-nowrap">';
echo '<form method="get" action="search.php" class="form-inline my-2 my-lg-0 mx-2" style="min-width:0;">
        <input class="form-control mr-sm-2" type="search" name="search" id="search" placeholder="Search" aria-label="Search" required>
        <button class="btn btn-outline-dark my-2 my-sm-0" type="submit">Search</button>
      </form>';

$countsql = "SELECT SUM(itemQuantity) FROM viewcart WHERE userId=$userId"; 
$countresult = mysqli_query($conn, $countsql); 
$countrow = mysqli_fetch_assoc($countresult); 
$count = $countrow['SUM(itemQuantity)']; 

if(!$count) { 
    $count = 0; 
}

echo '<a href="viewCart.php" class="position-relative mx-1" title="My Cart"> 
        <img src="img/shopping-cart.png" alt="Cart" style="width:32px; height:32px;"> 
        <span class="badge" style="background-color:#e53935; color:#fff; position:absolute; top:0; right:0;">' . $count . '</span> 
      </a>';

if($loggedin) {
    echo '<ul class="navbar-nav mr-2"> 
            <li class="nav-item dropdown"> 
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"> 
                    Welcome ' . $username . ' 
                </a> 
                <div class="dropdown-menu" aria-labelledby="navbarDropdown"> 
                    <a class="dropdown-item" href="partials/_logout.php">Logout</a> 
                </div> 
            </li> 
          </ul> 
          <div class="text-center image-size-small position-relative"> 
              <a href="viewProfile.php"><img src="img/person-' . $userId . '.jpg" class="rounded-circle" onError="this.src = \'img/profilePic.jpg\'" style="width:40px; height:40px"></a> 
          </div>';
} else {
    echo ' <a href="#" class="mx-1 text-decoration-none px-3 py-1 rounded-pill shadow-sm login-btn" style="background-color: #e0e0e0; color: #6f4e37; font-weight: bold; font-size: 0.9rem;" data-toggle="modal" data-target="#loginModal"> 
                <i class="fas fa-sign-in-alt"></i> Login 
          </a> 
          <a href="#" class="mx-1 text-decoration-none px-3 py-1 rounded-pill shadow-sm signup-btn" style="background-color: #ffffff; color: #6f4e37; font-weight: bold; border: 1px solid #6f4e37; font-size: 0.9rem;" data-toggle="modal" data-target="#signupModal"> 
                <i class="fas fa-user-plus"></i> Sign Up 
          </a>';
}

echo '</div>';
echo '</div>
</nav>';

include 'partials/_loginModal.php'; 
include 'partials/_signupModal.php'; 

// Display success and error messages
if(isset($_GET['signupsuccess']) && $_GET['signupsuccess'] == "true") { 
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert"> 
            <strong>Success!</strong> You can now login. 
            <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button> 
          </div>'; 
}

if(isset($_GET['error']) && $_GET['signupsuccess'] == "false") { 
    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert"> 
            <strong>Warning!</strong> ' . $_GET['error'] . ' 
            <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button> 
          </div>'; 
}

if(isset($_GET['loginsuccess']) && $_GET['loginsuccess'] == "true") { 
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert"> 
            <strong>Success!</strong> You are logged in 
            <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button> 
          </div>'; 
}

if(isset($_GET['loginsuccess']) && $_GET['loginsuccess'] == "false") { 
    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert"> 
            <strong>Warning!</strong> Invalid Credentials 
            <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button> 
          </div>'; 
}
?>
