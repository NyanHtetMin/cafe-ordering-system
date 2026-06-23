<?php
include 'partials/_dbconnect.php';
require 'partials/_nav.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sanitize and process the search query
$searchQuery = isset($_GET['search']) ? trim(mysqli_real_escape_string($conn, $_GET['search'])) : '';

// If the search query is empty, display a message
if (empty($searchQuery)) {
    echo '<div class="alert alert-warning">Please enter a search term.</div>';
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Search Results</title>

    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background-color: #f9f7f1; /* Light beige */
            font-family: 'Arial', sans-serif;
        }

        #cont {
            min-height: 515px;
        }

        /* Header */
        .search-result-header {
            color: #6F4E37; /* Earthy brown */
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .card-img-top {
            height: 200px; /* Fixed height for uniformity */
            object-fit: cover;
            border-bottom: 4px solid #6F4E37;
            border-radius: 12px 12px 0 0;
        }

        .card-body {
            background-color: #fff;
            padding: 15px;
            border-radius: 0 0 12px 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-grow: 1;
        }

        .card-title {
            color: #6F4E37;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .card-text {
            color: #777;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .btn-view {
            background-color: #6F4E37;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-align: center;
            transition: background-color 0.2s;
        }

        .btn-view:hover {
            background-color: #523a28;
            color: white;
        }

        /* Grid Layout */
        .card-columns {
            column-count: 1;
            column-gap: 30px;
        }

        @media (min-width: 576px) {
            .card-columns {
                column-count: 2;
            }
        }

        @media (min-width: 768px) {
            .card-columns {
                column-count: 3;
            }
        }

        @media (min-width: 992px) {
            .card-columns {
                column-count: 4;
            }
        }

        /* Additional styling */
        .alert-warning {
            background-color: #fff3cd;
            border-color: #ffeeba;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        /* Adjust spacing for mobile */
        @media (max-width: 576px) {
            .card {
                margin-bottom: 15px;
            }

            .search-result-header {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <h2 class="search-result-header">Search Result for <em>"<?php echo htmlspecialchars($searchQuery); ?>"</em> :</h2>
        <div class="row">
            <?php 
                $noResult = true;

                // First try using the MATCH query (only works with FULLTEXT indexing)
                $sql = "SELECT * FROM `categories` 
                        WHERE MATCH(categorieName, categorieDesc) AGAINST('$searchQuery' IN NATURAL LANGUAGE MODE)";
                $result = mysqli_query($conn, $sql);

                // If no results found or FULLTEXT is not available, fallback to LIKE query
                if (mysqli_num_rows($result) == 0) {
                    $sql = "SELECT * FROM `categories` 
                            WHERE categorieName LIKE '%$searchQuery%' OR categorieDesc LIKE '%$searchQuery%'";
                    $result = mysqli_query($conn, $sql);
                }

                if (!$result) {
                    echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
                }

                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<script> document.getElementById("cat").innerHTML = "Categories: ";</script>';
                    $noResult = false;
                    $catId = $row['categorieId'];
                    $catname = htmlspecialchars($row['categorieName']);
                    $catdesc = htmlspecialchars($row['categorieDesc']);
                    
                    // Display category cards
                    echo '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                        <div class="card">
                            <img src="img/card-' . $catId . '.jpg" class="card-img-top" alt="image for this category">
                            <div class="card-body">
                                <h5 class="card-title"><a href="viewCafeList.php?catid=' . $catId . '">' . $catname . '</a></h5>
                                <p class="card-text">' . substr($catdesc, 0, 29) . '...</p>
                                <a href="viewCafeList.php?catid=' . $catId . '" class="btn-view">View All</a>
                            </div>
                        </div>
                    </div>';
                }

                // If no results found, show a message
                if ($noResult) {
                    echo '<div class="alert alert-warning">
                        <h4>Your search - <em>"' . htmlspecialchars($searchQuery) . '"</em> - No Result Found.</h4>
                        <ul>
                            <li>Make sure that all words are spelled correctly.</li>
                            <li>Try different keywords.</li>
                            <li>Try more general keywords.</li>
                        </ul>
                    </div>';
                }
            ?>
        </div>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>

</html>
