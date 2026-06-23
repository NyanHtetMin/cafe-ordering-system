<?php
require_once 'partials/_dbconnect.php';
?>
<h1 class="mb-4" style="color:#6f4e37; font-family:'Poppins', sans-serif;">
    Welcome back, <b style="color:#a07a5e;"><?php echo htmlspecialchars($_SESSION['adminusername']); ?></b>
</h1>

<?php
// Fetch site details
$sql = "SELECT * FROM `sitedetail`";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$systemName = $row['systemName'];
$address = "Yangon, Yankin township"; // Static for now
$email = "maythethtarzaw161@gmail.com"; // Static
$contact1 = $row['contact1'];
?>

<style>
body {
    background-color: #fcf8f3;
    font-family: 'Poppins', sans-serif;
}

/* Card */
.card-earthy {
    background: #ffffff;
    border: 1px solid #e0d5c8;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(111,78,55,0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card-earthy:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(111,78,55,0.12);
}

/* Card header */
.card-header-coffee {
    background: #7a5c48;
    color: #fff;
    padding: 20px 25px;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    text-align: center;
}
.card-header-coffee h3 {
    margin:0;
    font-size:1.4rem;
    font-weight:600;
}

/* Form inputs */
.form-control-earthy {
    border: 2px solid #e0d5c8;
    border-radius: 8px;
    padding: 12px 14px;
    background-color: #fefefe;
    color: #3e2723;
    font-family: inherit;
    transition: border-color 0.3s, box-shadow 0.3s;
}
.form-control-earthy:focus {
    border-color: #a07a5e;
    box-shadow: 0 0 0 4px rgba(160,122,94,0.2);
    background-color: #ffffff;
}
.form-control-earthy::placeholder {
    color: #bfae9e;
}

/* Labels */
label {
    font-weight:600;
    margin-bottom:6px;
    color:#6f4e37;
}

/* Button */
.btn-earthy-submit {
    background-color: #a07a5e;
    color:#fff;
    border:none;
    border-radius:8px;
    padding:12px 30px;
    text-transform:uppercase;
    font-weight:700;
    letter-spacing:1px;
    width:100%;
    transition: background-color 0.2s, transform 0.1s, box-shadow 0.2s;
}
.btn-earthy-submit:hover {
    background-color: #6f4e37;
    transform: translateY(-1px);
    box-shadow:0 6px 15px rgba(0,0,0,0.2);
    color:#fff;
}

/* Container */
.site-manage-container {
    max-width:600px;
    margin:auto;
    margin-top:40px;
    margin-bottom:60px;
}
</style>

<div class="site-manage-container">
    <div class="card card-earthy">
        <div class="card-header-coffee">
            <h3>📝 Website Details Management</h3>
        </div>
        <div class="card-body p-5">
            <form action="partials/_siteManage.php" method="post">
                <div class="form-group mb-4">
                    <label for="name">Brand Name / System Title</label>
                    <input type="text" class="form-control form-control-earthy" id="name" name="name" placeholder="E.g., The Cozy Coffee Shop" value="<?php echo htmlspecialchars($systemName); ?>" required>
                </div>

                <div class="form-group mb-4">
                    <label for="email">Public Contact Email</label>
                    <input type="email" class="form-control form-control-earthy" id="email" name="email" placeholder="E.g., info@brand.com" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <div class="form-group mb-4">
                    <label for="contact1">Primary Phone Number</label>
                    <input type="tel" class="form-control form-control-earthy" id="contact1" name="contact1" placeholder="E.g., +95 9XXXXXXXXX" value="<?php echo htmlspecialchars($contact1); ?>" required>
                </div>

                <div class="form-group mb-5">
                    <label for="address">Location Address</label>
                    <input type="text" class="form-control form-control-earthy" id="address" name="address" placeholder="Street, City, Country" value="<?php echo htmlspecialchars($address); ?>" required>
                </div>

                <button type="submit" name="updateDetail" class="btn btn-earthy-submit">Apply Configuration Changes</button>
            </form>
        </div>
    </div>
</div>
