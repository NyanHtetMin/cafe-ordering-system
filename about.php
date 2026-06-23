<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'partials/_dbconnect.php';
require 'partials/_nav.php';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>About Us - Mei Cafe</title>
    <style>
        body { background-color: #fcf8f3; font-family: 'Arial', sans-serif; }
        #cont { min-height: 600px; padding: 60px 0; }
        .about-header { text-align: center; margin-bottom: 40px; }
        .about-header h2 {
            font-weight: 800;
            font-size: 2.8rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: linear-gradient(90deg, #ffca28, #bf7b37 45%, #6f4e37 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 2px 0 rgba(0,0,0,0.15), 0 6px 18px rgba(0,0,0,0.25);
        }
        .about-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 30px;
            margin-bottom: 30px;
        }
        .about-card h3 { color: #6f4e37; font-weight: 700; margin-bottom: 20px; }
        .about-card p { color: #555; line-height: 1.7; }
        .team-member {
            text-align: center;
            padding: 20px;
        }
        .team-member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #6f4e37;
            margin-bottom: 15px;
        }
        .team-member h5 { color: #6f4e37; font-weight: 700; }
    </style>
</head>
<body>

<div class="container" id="cont">
    <div class="about-header">
        <h2>About Us</h2>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="about-card">
                <h3><i class="fas fa-coffee"></i> Our Story</h3>
                <p>Welcome to Mei Cafe! We are passionate about serving delicious coffee, refreshing drinks, and tasty treats. Founded with love, our cafe aims to create a warm and inviting space where you can relax, socialize, and enjoy great food.</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="about-card">
                <h3><i class="fas fa-heart"></i> Our Mission</h3>
                <p>Our mission is to provide high-quality products made with fresh ingredients, excellent customer service, and a cozy atmosphere that makes you feel at home.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="about-card">
                <h3><i class="fas fa-star"></i> Why Choose Us</h3>
                <p>• Fresh ingredients<br>• Friendly staff<br>• Cozy ambiance<br>• Quick service<br>• Online ordering available</p>
            </div>
        </div>
    </div>

    <div class="about-card">
        <h3 class="text-center"><i class="fas fa-users"></i> Our Team</h3>
        <div class="row">
            <div class="col-md-4 team-member">
                <img src="img/team/team-1.jpg" alt="Team Member">
                <h5>Jane Doe</h5>
                <p>Founder & Barista</p>
            </div>
            <div class="col-md-4 team-member">
                <img src="img/team/team-2.jpg" alt="Team Member">
                <h5>John Smith</h5>
                <p>Head Chef</p>
            </div>
            <div class="col-md-4 team-member">
                <img src="img/team/team-3.jpg" alt="Team Member">
                <h5>Emily Johnson</h5>
                <p>Manager</p>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>
</html>
