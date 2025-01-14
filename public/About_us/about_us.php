<?php 
include '../../private/db_connection.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>About Us</title>
    <link rel="stylesheet" href="../assets/css/about_us.css" />
    <link rel="stylesheet" href="../assets/css/footer.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <link rel="icon" href="../assets/img/unitt_logo_white.png" type="image/png">

    <link rel="stylesheet" href="../assets/css/generalStyle.css" />
  </head>
  <body>
  <?php include '../components/navbar.php'; ?>
    <main>
      <div class="container-frame">
        <div class="wrapper">
          <div class="left">
            <div class="title">
              <p>About Us</p>
            </div>
            <div class="description">
              <p>
                Unitt is a student-driven platform designed to make it easier
                for university students and staff to share and access academic
                resources. From books to notes, we bring your university
                community closer by providing a hub for knowledge and
                collaboration.
              </p>
            </div>
            <div class="seemore-button">
              <a href="https://example.com" class="button">Start Here</a>
            </div>
          </div>
          <div class="logo">
            <p id="logo-p">UNItt</p>
          </div>
        </div>
        <div class="scroll-down-container">
          <a
            class="scroll-down"
            role="button"
            aria-label="Scroll down to frame2"
            onclick="scrollToFrame()"
          >
            <img src="../assets/img/cursordown.png" alt="Scroll down" />
          </a>
        </div>
      </div>
      <div id="standfor-id" class="standfor">
        <p>What we stand for</p>
      </div>
      <div id="frame-2" class="frame2">
        <div id="mission-container-id" class="mission-container">
          <div class="left1">
            <div class="mission-title titles">
              <p>Our Mission</p>
            </div>
            <div class="mission-text">
              <p>
                Our mission is to empower students and academic staff by
                providing a centralized platform for sharing knowledge,
                resources, and study materials specific to their universities.
                We believe in fostering collaboration and making academic
                resources more accessible to everyone.
              </p>
            </div>
          </div>
          <div class="right1">
            <img
              src="../assets/img/undraw_teaching_re_g7e3 1.png"
              alt=""
              class="mission-image"
            />
          </div>
        </div>

        <div class="vision-container">
          <div class="right2">
            <img
              src="../assets/img/undraw_online_articles_re_yrkj 1.png"
              alt=""
              class="mission-image"
            />
          </div>
          <div class="left2">
            <div class="vision-title titles">
              <p>Our Vision</p>
            </div>
            <div class="vision-text">
              <p>
                Our mission is to empower students and academic staff by
                providing a centralized platform for sharing knowledge,
                resources, and study materials specific to their universities.
                We believe in fostering collaboration and making academic
                resources more accessible to everyone.
              </p>
            </div>
          </div>
        </div>

        <div class="offer-container">
          <div class="left3">
            <div class="offer-title titles">
              <p>What we offer</p>
            </div>
            <div class="offer-text">
              <ul class="offer-list">
                <li>Access course materials and resources</li>
                <li>Share and download notes</li>
                <li>Collaborate with classmates on projects</li>
                <li>Explore study guides tailored to your university</li>
              </ul>
            </div>
          </div>
          <div class="right3">
            <img
              src="../assets/img/undraw_goals_re_lu76 1.png"
              alt=""
              class="mission-image"
            />
          </div>
        </div>
      </div>


      <div class="wrapper-gallery">

        <div class="standfor">
            <p>Our Team</p>
        </div>

        <div class="card_Container">

            <div class="card">

                <div class="imbBx">
                    <img src="../assets/img/badro.jpg" alt="">
                </div>

                <div class="content">
                    <div class="contentBx">
                        <h3>Zerraf Badreddine<br><span>UI/UX Designer</span></h3>
                    </div>
                    <ul class="sci">
                        <li style="--i: 1">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </li>
                        <li style="--i: 2">
                            <a href="#"><i class="fa-brands fa-github"></i></a>
                        </li>
                        <li style="--i: 3">
                            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="card">

                <div class="imbBx">
                    <img src="../assets/img/yacine.jpg" alt="">
                </div>

                <div class="content">
                    <div class="contentBx">
                      <h3>Kerai Yassine<br><span>Web developper</span></h3>
                    </div>
                    <ul class="sci">
                        <li style="--i: 1">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </li>
                        <li style="--i: 2">
                            <a href="#"><i class="fa-brands fa-github"></i></a>
                        </li>
                        <li style="--i: 3">
                            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="card">

                <div class="imbBx">
                    <img src="../assets/img/ibrahim.jpeg" alt="">
                </div>

                <div class="content">
                    <div class="contentBx">
                      <h3>Blaha Ibrahim<br><span>Web developper</span></h3>
                    </div>
                    <ul class="sci">
                        <li style="--i: 1">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </li>
                        <li style="--i: 2">
                            <a href="#"><i class="fa-brands fa-github"></i></a>
                        </li>
                        <li style="--i: 3">
                            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="card">

                <div class="imbBx">
                    <img src="../assets/img/akram.jpg" alt="">
                </div>

                <div class="content">
                    <div class="contentBx">
                      <h3>Akram Khaled Belbakhouche<br><span>UI/UX Designer</span></h3>
                    </div>
                    <ul class="sci">
                        <li style="--i: 1">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        </li>
                        <li style="--i: 2">
                            <a href="#"><i class="fa-brands fa-github"></i></a>
                        </li>
                        <li style="--i: 3">
                            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

    </div>
      

    </main>

    <?php include '../components/footer.php'; ?> <!-- Include the footer component -->

    
    <script defer src="https://unpkg.com/scrollreveal"></script>
    <script src="/Unitt/public/assets/js/about_us.js"></script>
    <script src="/Unitt/public/assets/js/about_us_animations.js"></script>
  </body>
</html>
