<?php
include '../private/db_connection.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Unitt</title>
  <link rel="stylesheet" href="./assets/css/generalStyle.css">
  <link rel="stylesheet" href="./assets/css/navbar.css">
  <link rel="icon" href="./assets/img/unitt_logo_white.png" type="image/png">
  <link rel="stylesheet" href="./assets/css/footer.css">
  <link rel="stylesheet" href="./assets/css/index.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <?php include "./components/navbar.php" ?>

  <main>
    <div class="container-frame">
      <div class="wrapper">
        <div class="left">
          <div class="title">
            <p class="normal-text">UNITT</p>
            <p class="animated-text">Unify Your Learning!</p>
          </div>
          <a href="./auth/SignInUp.php" class="button">Step In</a>
        </div>
        <div class="logo">
          <div class="hero-container">
            <img src="./assets/img/heros/indexhero.svg" alt="hero-img" draggable="false"/>
          </div>
        </div>
      </div>
    </div>

    <section class="content-section university-partners">
      <h2>Trusted by Leading Universities' Students</h2>
      <div class="partners-grid">
        <img src="./assets/img/ensia-logo.png" alt="ENSIA">
        <img src="./assets/img/esi-logo.png" alt="ESI">
        <img src="./assets/img/estin-logo.png" alt="ESTIN">
      </div>
    </section>

    <section class="content-section testimonials">
      <h2>What Our Users Say</h2>
      <div class="testimonial-grid">
        <div class="testimonial-card">
          <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
          <p>"Unitt transformed how we share resources. It's become essential for our study group!"</p>
          <div class="user-info">
            <img src="./assets/img/badro.jpg" alt="Badreddine Zerraf">
            <h4>Badreddine Zerraf<br><span>Computer Science Student</span></h4>
          </div>
        </div>
        <div class="testimonial-card">
          <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
          <p>"Finally a platform that understands university students' needs. Highly recommended!"</p>
          <div class="user-info">
            <img src="./assets/img/ibrahim.jpeg" alt="Ibrahim Blaha">
            <h4>Ibrahim Blaha<br><span>Coputer Science Student</span></h4>
          </div>
        </div>
      </div>
    </section>


    <section class="content-section faq">
      <h2>Frequently Asked Questions</h2>
      <div class="faq-grid">
        <div class="faq-item">
          <div class="faq-question">
            <h3>How do I join my university's community? <i class="fas fa-chevron-down"></i></h3>
          </div>
          <div class="faq-answer">
            <p>Simply sign up with your university email address to automatically join your institution's community.</p>
          </div>
        </div>
        <div class="faq-item">
          <div class="faq-question">
            <h3>Is there a mobile app available? <i class="fas fa-chevron-down"></i></h3>
          </div>
          <div class="faq-answer">
            <p>Our mobile app is currently in development and will be available on both iOS and Android platforms soon.
            </p>
          </div>
        </div>
      </div>
    </section>

  </main>

  <?php include "./components/footer.php" ?>

  <script>
    // FAQ Accordion functionality
    document.querySelectorAll('.faq-question').forEach(item => {
      item.addEventListener('click', () => {
        const answer = item.nextElementSibling;
        answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
        item.querySelector('i').classList.toggle('fa-chevron-up');
      });
    });
    
  </script>
</body>

</html>