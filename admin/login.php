<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">
    <title>Login</title>
    <link rel="icon" href="/OnlineCafeOrdering/img/coffee-icon.png" type="image/x-icon">

    <style>
        body {
            background-image: url('/images/login.jpg'); /* Adjust the path to your image */
            background-size: cover;
            background-position: center;
            font-family: 'Arial', sans-serif;
            height: 100%;
            margin: 0;
        }

        main#main {
            display: flex;
            justify-content: center;
            min-height: 100vh;
            background-color: rgba(255, 255, 255, 0.7); /* Adding a transparent white layer */
        }

        #login-right {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            height: 100%;
            min-height: 100vh;
            width: 100%;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 380px;
            background-color: #fff8f0;
            padding: 30px;
            border: none;
        }

        .card-body {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .form-group label {
            color: #6f4e37;
            font-weight: bold;
        }

        .form-control {
            border-radius: 8px;
            border: 2px solid #6f4e37;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            font-size: 1rem;
            padding: 10px;
        }

        .form-control:focus {
            border-color: #6f4e37;
            box-shadow: 0 0 5px rgba(111, 78, 55, 0.4);
        }

        .btn-primary {
            background-color: #6f4e37;
            border-color: #6f4e37;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            padding: 12px;
            transition: background-color 0.3s, transform 0.3s;
        }

        .btn-primary:hover {
            background-color: #523a28;
            transform: translateY(-2px);
        }

        .alert {
            background-color: #ffebcc;
            color: #6f4e37;
            border: 2px solid #ffcc99;
            border-radius: 8px;
        }

        .alert .close {
            color: #6f4e37;
        }

        .footer-text {
            font-size: 0.8rem;
            color: #6f4e37;
            text-align: center;
            margin-top: 20px;
        }

        @media (max-width: 767px) {
            #login-right {
                padding: 20px;
            }

            .card {
                padding: 20px;
                width: 100%;
                max-width: 100%;
            }

            .form-group label {
                font-size: 0.9rem;
            }

            .form-control {
                font-size: 0.9rem;
            }

            .btn-primary {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <main id="main">
        <div id="login-right">
            <div class="card">
                <div class="card-body">
                    <h4 class="text-center mb-4" style="color: #6f4e37; font-weight: bold;">Login to Your Cafe Account</h4>
                    <form action="partials/_handleLogin.php" method="post">
                        <div class="form-group">
                            <label for="username"><b>Username</b></label>
                            <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
                        </div>

                        <div class="form-group">
                            <label for="password"><b>Password</b></label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Error Message for Invalid Login -->
    <?php
        if (isset($_GET['loginsuccess']) && $_GET['loginsuccess'] == "false") {
            echo '<div class="alert alert-dismissible fade show mt-4" role="alert">
                    <strong>Warning!</strong> Invalid Credentials
                    <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">×</span></button>
                  </div>';
        }
    ?>

    <div class="footer-text">
        <p>&copy; 2025 Online Cafe Ordering. All rights reserved.</p>
    </div>

    <!-- Optional JavaScript -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>
