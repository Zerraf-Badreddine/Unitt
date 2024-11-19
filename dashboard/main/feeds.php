<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feeds</title>
    <link rel="stylesheet" href="../assets/css/main/feeds.css">
    <link rel="stylesheet" href="../assets/css/main/main.css">
    <link rel="stylesheet" href="../assets/css/components/sidebar.css">
    <link rel="stylesheet" href="../../public/assets/css/post-styles.css">
    <!-- <link rel="stylesheet" href="../assets/css/generalStyle.css"> -->

    <link rel="stylesheet" href="../../public/assets/css/general-homepage.css">
    <link rel="stylesheet" href="../../public/assets/css/username_hover.css">
    <link rel="stylesheet" href="../../public/assets/css/post-styles.css">
    <link rel="stylesheet" href="../../public/assets/css/user_post.css">


</head>

<body>
    <div class="container">
        <?php include("../components/sidebar.php"); ?>
        <main class="content">
            <header>
                <h1 class="txt title">
                    <i class="fa-solid fa-rss"></i>
                    <span>Feeds</span>
                </h1>
            </header>
            <section class="feed-container">
                <div class="posts-section">
                    <div class="feed-container">
                        <?php include '../../public/components/post-text-home.php'; ?>
                        <?php include '../../public/components/post-pic-home.php'; ?>
                        <?php include '../../public/components/post-link-home.php'; ?>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="../../public/assets/js/username_hover.js"></script>
    <script src="../../public/assets/js/voting.js"></script>
    <script src="../assets/js/sidebar.js"></script>
    <script src="../../public/assets/js/user_post.js"></script>
</body>

</html>
