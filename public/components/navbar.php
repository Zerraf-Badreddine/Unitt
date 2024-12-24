<header class="header">
    <nav class="navbar">
        <a href="../homepage/homepage.php" class="nav-logo">UNITT</a>
        <ul class="nav-menu">
            <li class="nav-item active">
                <a href="../homepage/homepage.php" class="nav-link">Feeds</a>
            </li>
            <li class="nav-item">
                <a href="../UniHub/unihub.php" class="nav-link">UniHub</a>
            </li>
            <li class="nav-item">
                <a href="../Contact_Us/contact.php" class="nav-link">Contact US</a>
            </li>
            <li class="nav-item">
                <a href="../About_us/about_us.php" class="nav-link">About Us</a>
            </li>
            <li class="nav-item">
                <a
                    href="../profile/Profile.php<?php echo isset($_SESSION["USERID"]) ? "?userid=" . $_SESSION["USERID"] : "" ?>"><img
                        src="https://placehold.co/50x50" alt=""></a>
            </li>
        </ul>
        <div class="bars">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
    </nav>
</header>