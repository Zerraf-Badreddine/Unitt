<?php
require_once "../../private/db_connection.php";
session_start();
  //get the user data if he remember his login in period of 30days
if (!isset($_SESSION['USERID']) && isset($_COOKIE['rememberMe'])) {
  $cookieData = json_decode(base64_decode($_COOKIE['rememberMe']), true);
  if (isset($cookieData['USERID'], $cookieData['REGISTER_EMAIL'])) {
      $stmt = $conn->prepare("SELECT * FROM USER WHERE USERID = ? AND REGISTER_EMAIL = ?");
      $stmt->bind_param("is", $cookieData['USERID'], $cookieData['REGISTER_EMAIL']);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows === 1) {
          $user = $result->fetch_assoc();
          $_SESSION['USERID'] = $user['USERID'];
          $_SESSION['FNAME'] = $user['FNAME'];
          $_SESSION['LNAME'] = $user['LNAME'];
          $_SESSION['REGISTER_EMAIL'] = $user['REGISTER_EMAIL'];
          $_SESSION['USER_ROLE'] = $user['USER_ROLE'];
      }
  }
}
 ?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Unihub</title>
  <link rel="stylesheet" href="../assets/css/unihub_sidebar.css" />
  <link rel="stylesheet" href="../assets/css/unihub.css" />
  <link rel="stylesheet" href="../assets/css/generalStyle.css" />
  <!-- <link rel="stylesheet" href="../assets/css/upload_file.css" /> -->
  <link rel="stylesheet" href="../assets/css/schools.css">
  <link rel="icon" href="../assets/img/unitt_logo_white.png" type="image/png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=check" />
  <!-- <script type="text/javascript" src="../assets/js/upload_options.js" defer></script> -->
  <script defer type="module" src="https://kit.fontawesome.com/ad3152a4ce.js" crossorigin="anonymous"></script>




</head>

<body>

  <?php include './components/unihub_sidebar.php'; ?>
  <main>
    <p id="first-warning">Please select a university, year and module to start </p>
    <?php include './universities_list_popup/schools.php'; ?>
    <div class="content-wrapper">
      <section id="lectures-section-id" class="lectures-section">
        <h2>Lectures</h2>
        <div class="scroll-container">
          <!-- <div class="card">
            <img class="Foundational_Math lecture" src="../assets/img/foundational_math_lecture.png" alt="Foundational_Math_lecture_example.png" />
            <div class="text-holder">
              <p>Lecture 1: Introduction to Mathematics</p>
            </div>
          </div> -->
        </div>
      </section>
      <section id="exams-section-id" class="exams-section">
        <h2>Exams</h2>
        <div class="scroll-container">
          <!-- <div class="card">
            <img class="Linear_Algebra exam" src="../assets/img/linear_algebra_exam.png" alt="Linear_Algebra_exam_example.png" />
            <div class="text-holder">
              <p>Exam 1: Linear Algebra Concepts</p>
            </div>
          </div> -->
        </div>
      </section>
      <section id="midterms-section-id" class="midterms-section">
        <h2>Midterms</h2>
        <div class="scroll-container">
          <!-- <div class="card">
            <img class="Statistics_Probability midterm" src="../assets/img/statistics_probability_midterm.png" alt="Statistics_Probability_midterm_example.png" />
            <div class="text-holder">
              <p>Midterm 1: Statistics and Probability</p>
            </div>
          </div> -->
        </div>
      </section>

      <section id="tests-section-id" class="tests-section">
        <h2>Tests</h2>
        <div class="scroll-container">
          <!-- <div class="card">
            <img class="CPSCT test" src="../assets/img/cpsct_test.png" alt="CPSCT_test_example.png" />
            <div class="text-holder">
              <p>Test 1: Computer Science Programming Concepts</p>
            </div>
          </div> -->
        </div>
      </section>
      <section id="worksheets-section-id" class="Worksheets-section">
        <h2>Worksheets</h2>

        <div class="scroll-container">
          <!-- <div class="card">
          <img class="Intro_to_AI worksheet" src="../assets/img/intro_to_ai_worksheet.png" alt="Intro_to_AI_worksheet_example.png" />
          <div class="text-holder">
            <p>Worksheet 1: Introduction to Artificial Intelligence</p>
          </div>
        </div> -->
        </div>
      </section>

      <!-- Repeat the structure for worksheets, exams, and tests -->
    </div>
    <div id="background-blur-container" class="background-blur"></div>
    <div class="pin-fails">
        <div class="exit-container">
            <i class="close-fail-popup fa-solid fa-xmark"></i>
        </div>
        <div class="pin-container">
            <i class="triangle fa-solid fa-triangle-exclamation"></i>
            <p id="pin-black-text">Pin failed</p>
            <p id="pin-white-text">You must be logged in to pin a university. <a href="../auth/SignInUp.php">Login In.</a></p>
        </div>
    </div>
    <div class="spinner-container" id="loadingSpinner">
  <div class="spinner"></div>
</div>


  </main>
  <script type="text/javascript" src="../assets/js/unihub_dashboard_sidebar.js" defer></script>
  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.js"></script> -->
<script type="module" src="../../private/pdf_js/build/pdf.mjs"></script>
<script type="module" src="../../private/pdf_js/web/viewer.mjs"></script>
<script type="module" src="../../private/pdf_js/web/debugger.mjs"></script>



</body>

</html>