<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Unihub</title>
  <link rel="stylesheet" href="../assets/css/unihub_sidebar.css" />
  <link rel="stylesheet" href="../assets/css/unihub.css" />
  <link rel="stylesheet" href="../assets/css/generalStyle.css"/>
  <link rel="stylesheet" href="../assets/css/upload_file.css" />
  <link rel="stylesheet" href="./universities_list_popup/schools.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=check" />
  <script type="text/javascript" src="../assets/js/unihub_dashboard_sidebar.js" defer></script>
  <script type="text/javascript" src="../assets/js/upload_options.js" defer></script>
  <script defer src="https://kit.fontawesome.com/ad3152a4ce.js" crossorigin="anonymous"></script>
</head>

<body>
  <?php include './components/unihub_sidebar.php'; ?>
  <main>
  <p id="first-warning">Please select a university to start </p>
    <?php include './universities_list_popup/schools.php'; ?>
    <div class="content-wrapper">
      <section id="lectures-section-id" class="lectures-section">
        <h2>Lectures</h2>
        <div class="scroll-container">
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Lecture 1</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Lecture 2</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Lecture 3</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Lecture 4</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Lecture 5</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Lecture 6</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Lecture 7</p>
            </div>
          </div>
          <!-- Additional lecture cards here -->
        </div>
      </section>
      <section id="exams-section-id" class="exams-section">
        <h2>Exams</h2>
        <div class="scroll-container">
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>S01-Exam</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>S02-Exam</p>
            </div>
          </div>
          <!-- Additional lecture cards here -->
        </div>
      </section>
      <section id="midterms-section-id" class="midterms-section">
        <h2>Midterms</h2>
        <div class="scroll-container">
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>S01-Midterm</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>S02-Midterm</p>
            </div>
          </div>
          <!-- Additional lecture cards here -->
        </div>
      </section>
      <section id="tests-section-id" class="tests-section">
        <h2>Tests</h2>
        <div class="scroll-container">
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Test 1</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Test 2</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Test 3</p>
            </div>
          </div>
          <!-- Additional lecture cards here -->
        </div>
      </section>
      <section id="worksheets-section-id" class="Worksheets-section">
        <h2>Worksheets</h2>
        <div class="scroll-container">
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Worksheet 1</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Worksheet 2</p>
            </div>
          </div>
          <div class="card">
            <img src="module2.jpg" alt="Module 2" />
            <div class="text-holder">
              <p>Worksheet 3</p>
            </div>
          </div>
          <!-- Additional lecture cards here -->
        </div>
      </section>

      <!-- Repeat the structure for worksheets, exams, and tests -->
    </div>
    <div id="background-blur-container" class="background-blur"></div>
  </main>
</body>
</html>