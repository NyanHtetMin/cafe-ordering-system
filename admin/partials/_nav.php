<header class="header" id="header">
    <!-- Removed hamburger menu toggle icon -->
    <!-- Removed the profile image section -->
</header>

<div class="l-navbar" id="nav-bar">
    <nav class="nav">
        <div>
            <a href="index.php" class="nav__logo">
                <i class='bx bx-cup nav__logo-icon'></i>
                <span class="nav__logo-name">Mei Cafe</span>
            </a>

            <div class="nav__list">
                <a href="index.php" class="nav__link nav-home">
                    <i class='bx bx-home-circle nav__icon'></i>
                    <span class="nav__name">Dashboard</span>
                </a>
                <a href="index.php?page=orderManage" class="nav-orderManage nav__link">
                    <i class='bx bx-package nav__icon'></i>
                    <span class="nav__name">Manage Orders</span>
                </a>
                <a href="index.php?page=categoryManage" class="nav__link nav-categoryManage">
                    <i class='bx bx-box nav__icon'></i>
                    <span class="nav__name">Food Categories</span>
                </a>
                <a href="index.php?page=menuManage" class="nav__link nav-menuManage">
                    <i class='bx bx-food-menu nav__icon'></i>
                    <span class="nav__name">Menu Items</span>
                </a>
                <a href="index.php?page=contactManage" class="nav__link nav-contactManage">
                    <i class="bx bx-phone nav__icon"></i>
                    <span class="nav__name">Customer Support</span>
                </a>
                <a href="index.php?page=userManage" class="nav__link nav-userManage">
                    <i class='bx bx-user-circle nav__icon'></i>
                    <span class="nav__name">User Management</span>
                </a>
                
            </div>
        </div>
        <a href="partials/_logout.php" class="nav__link">
            <i class='bx bx-log-out nav__icon'></i>
            <span class="nav__name">Sign Out</span>
        </a>
    </nav>
</div>

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        // Ensure the current page's link gets an active class
        <?php $page = isset($_GET['page']) ? $_GET['page'] : 'home'; ?>
        $('.nav-<?php echo $page; ?>').addClass('active');

        // Add 'body-pd' class dynamically to shift the body content
        $('body').addClass('body-pd');

        // Ensure the sidebar is always visible, remove the 'collapsed' class
        $('#nav-bar').removeClass('collapsed'); 

        // Remove the sidebar toggle functionality as it's no longer needed
        // $('#header-toggle').on('click', function() {
        //     $('#nav-bar').toggleClass('collapsed');
        // });
    });
</script>
