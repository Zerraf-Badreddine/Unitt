<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feeds</title>
    <link rel="stylesheet" href="../assets/css/main/feeds.css">
    <link rel="stylesheet" href="../assets/css/main/main.css">
    <link rel="stylesheet" href="../assets/css/components/sidebar.css">
    <link rel="stylesheet" href="../../assets/css/post-styles.css">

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
            <?php include("../../public/components/posts-link-home.php"); ?>
            <?php include("../../public/components/posts-img-home.php"); ?>
            <?php include("../../public/components/posts-text-home.php"); ?>
            </section>
        </main>
    </div>

</body>

</html>