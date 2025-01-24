<?php
include "../../private/db_connection.php";
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contribute - Unitt</title>
  <link rel="stylesheet" href="../assets/css/contribute.css">
  <link rel="stylesheet" href="../assets/css/about_us.css" />
  <link rel="icon" href="../assets/img/unitt_logo_white.png" type="image/png">
  <link rel="stylesheet" href="../assets/css/footer.css" />
  <link rel="stylesheet" href="../assets/css/navbar.css" />
  <link rel="stylesheet" href="../assets/css/generalStyle.css" />
</head>

<body>
  <?php include '../components/navbar.php'; ?>
  <main>
    <div class="container-frame-contribution">
      <div class="wrapper">
        <div class="left">
          <div class="title">
            <p>Contribute</p>
          </div>
          <div class="description">
            <p>
              Share your knowledge with the university community. Upload lecture notes,
              past exams, study materials, and more to help fellow students succeed.
              Your contributions make our platform valuable for everyone. </p>
            <br>
            <p style="font-style: italic; color: #555; padding-left: 10px; margin-left: 0;">
              "Your knowledge matters—contribute today!"
          </div>
        </div>
      </div>
      <div class="scroll-down-container">
        <a
          class="scroll-down"
          role="button"
          aria-label="Scroll down to frame2"
          onclick="scrollToFrame()">
          <img src="../assets/img/cursordown.png" alt="Scroll down" />
        </a>
      </div>
    </div>

    <div id="frame-2" class="frame2">
      <div id="mission-container-id" class="mission-container">
        <div class="left1">
          <div class="mission-title titles">
            <p>Upload Process</p>
          </div>
          <div class="mission-text">
            <ul class="offer-list">
              <li>Select university and department</li>
              <li>Choose course and material type (Lecture notes, Exams, Study guides)</li>
              <li>Add title and description</li>
              <li>Upload files (Only PDF supported currently)</li>
            </ul>
          </div>
        </div>
        <div class="vision-container">
          <div class="left2">
            <div class="vision-text">
              <?php
              // Include the database connection file
              include('../../private/db_connection.php');

              // Query to fetch university names securely using prepared statements
              $sql = "SELECT UNIVERSITY_NAME FROM UNIVERSITY";
              $stmt = $conn->prepare($sql);  // Prepare the query
              $stmt->execute();  // Execute the query
              $result = $stmt->get_result();  // Get the result of the query

              // Start the HTML form
              ?>
              <form novalidate method="post" enctype="multipart/form-data" class="upload-form">
                <select class="decorated" name="university" id="university" required>
                  <option value="">Select university</option>
                  <?php
                  // Check if there are any universities
                  if ($result->num_rows > 0) {
                    // Output data for each university
                    while ($row = $result->fetch_assoc()) {
                      // Escape output to prevent XSS (Cross-site Scripting) attacks
                      $university_name = htmlspecialchars($row['UNIVERSITY_NAME'], ENT_QUOTES, 'UTF-8');
                      echo "<option value='" . $university_name . "'>" . $university_name . "</option>";
                    }
                  } else {
                    echo "<option value=''>No universities available</option>";
                  }
                  ?>
                </select>

                <select class="decorated" name="year" id="year" required>
                  <option value="">Select Year</option>
                </select>

                <select class="decorated" name="module" id="module" required>
                  <option value="">Select Module</option>

                </select>

                <select class="decorated" name="type" id="type" required>
                  <option value="">Select Type</option>
                  <option value="lecture">Lecture</option>
                  <option value="exam">Exam</option>
                  <option value="assignment">Test</option>
                  <option value="study">Midterm</option>
                  <option value="worksheet">Worksheet</option>
                </select>

                <input type="text" name="title" id="title" placeholder="Title" required>
                <textarea name="description" id="description" placeholder="Brief description" maxlength="80" rows="1" style="resize: none;"></textarea>
                <div class="file-input-container">
                  <input type="file" id="file-input" name="file" required />
                  <label for="file-input" class="custom-file-label">Choose File</label>
                  <span class="file-name">No file chosen</span>
                </div>

                <button type="submit" id="uploadButton">Upload</button>
                <div class="spinner-container">
                  <i class="fa-solid fa-spinner" id="uploadSpinner" style="display: none;"></i>
                </div>
              </form>
              <div id="uploadStatus" style="display:none; color:#ff0060;"></div>

              <?php
              // Close the statement and the connection
              $stmt->close();
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <p class="helper-text">If you have a zip file or you can't find your university? <a href="../Contact_Us/contact.php" class="contact-link">Contact us</a> to add it.</p>
    <div id="background-blur-container" class="background-blur"></div>
    <div class="upload-succeed">
      <div class="exit-container">
        <i class="close-popup fa-solid fa-xmark"></i>
      </div>
      <div class="upload-container">
        <i class="upload-check-icon fa-solid fa-envelope-circle-check"></i>
        <p id="upload-black-text">Your file was sent to us</p>
        <p id="upload-white-text">We will review it and email you if it was accepted.</p>
      </div>
    </div>
    <div class="upload-fails">
      <div class="exit-container">
        <i class="close-fail-popup fa-solid fa-xmark"></i>
      </div>
      <div class="upload-container">
        <i class="triangle fa-solid fa-triangle-exclamation"></i>
        <p id="upload-black-text">upload failed</p>
        <p id="upload-white-text">Please try again, if the issue persists make sure to <a href="../Contact_Us/contact.php">contact us.</a></p>
      </div>
    </div>
  </main>

  <?php include '../components/footer.php'; ?>

  <script defer src="https://unpkg.com/scrollreveal"></script>
  <script src="../assets/js/contribute.js"></script>
  <script src="../assets/js/about_us_animations.js"></script>

</body>

</html>