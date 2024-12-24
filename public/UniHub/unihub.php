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
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=check" />
  <!-- <script type="text/javascript" src="../assets/js/upload_options.js" defer></script> -->
  <script defer src="https://kit.fontawesome.com/ad3152a4ce.js" crossorigin="anonymous"></script>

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
          <div class="card">
            <img class="Foundational_Math lecture" src="../assets/img/foundational_math_lecture.png" alt="Foundational_Math_lecture_example.png" />
            <div class="text-holder">
              <p>Lecture 1: Introduction to Mathematics</p>
            </div>
          </div>

          <div class="card">
            <img class="DSA1 lecture" src="../assets/img/dsa1_lecture.png" alt="DSA1_lecture_example.png" />
            <div class="text-holder">
              <p>Lecture 2: Data Structures Basics</p>
            </div>
          </div>

          <div class="card">
            <img class="Digital_Systems lecture" src="../assets/img/digital_systems_lecture.png" alt="Digital_Systems_lecture_example.png" />
            <div class="text-holder">
              <p>Lecture 3: Digital Systems Introduction</p>
            </div>
          </div>
        </div>
      </section>
      <section id="exams-section-id" class="exams-section">
        <h2>Exams</h2>
        <div class="scroll-container">
          <div class="card">
            <img class="Linear_Algebra exam" src="../assets/img/linear_algebra_exam.png" alt="Linear_Algebra_exam_example.png" />
            <div class="text-holder">
              <p>Exam 1: Linear Algebra Concepts</p>
            </div>
          </div>

          <div class="card">
            <img class="Operating_Systems exam" src="../assets/img/operating_systems_exam.png" alt="Operating_Systems_exam_example.png" />
            <div class="text-holder">
              <p>Exam 2: Operating Systems Foundations</p>
            </div>
          </div>

          <div class="card">
            <img class="Machine_Learning exam" src="../assets/img/machine_learning_exam.png" alt="Machine_Learning_exam_example.png" />
            <div class="text-holder">
              <p>Exam 3: Machine Learning Basics</p>
            </div>
          </div>
        </div>
      </section>
      <section id="midterms-section-id" class="midterms-section">
        <h2>Midterms</h2>
        <div class="scroll-container">
          <div class="card">
            <img class="Statistics_Probability midterm" src="../assets/img/statistics_probability_midterm.png" alt="Statistics_Probability_midterm_example.png" />
            <div class="text-holder">
              <p>Midterm 1: Statistics and Probability</p>
            </div>
          </div>

          <div class="card">
            <img class="Analysis_I midterm" src="../assets/img/analysis_i_midterm.png" alt="Analysis_I_midterm_example.png" />
            <div class="text-holder">
              <p>Midterm 2: Mathematical Analysis I</p>
            </div>
          </div>

          <div class="card">
            <img class="Databases midterm" src="../assets/img/databases_midterm.png" alt="Databases_midterm_example.png" />
            <div class="text-holder">
              <p>Midterm 3: Databases Introduction</p>
            </div>
          </div>
      </section>
      <section id="tests-section-id" class="tests-section">
        <h2>Tests</h2>
        <div class="scroll-container">
          <div class="card">
            <img class="CPSCT test" src="../assets/img/cpsct_test.png" alt="CPSCT_test_example.png" />
            <div class="text-holder">
              <p>Test 1: Computer Science Programming Concepts</p>
            </div>
          </div>

          <div class="card">
            <img class="Web_Development test" src="../assets/img/web_development_test.png" alt="Web_Development_test_example.png" />
            <div class="text-holder">
              <p>Test 2: Web Development Basics</p>
            </div>
          </div>

          <div class="card">
            <img class="OOP test" src="../assets/img/oop_test.png" alt="OOP_test_example.png" />
            <div class="text-holder">
              <p>Test 3: Object-Oriented Programming</p>
            </div>
          </div>
        </div>
      </section>
      <section id="worksheets-section-id" class="Worksheets-section">
      <h2>Worksheets</h2>

      <div class="scroll-container">
        <div class="card">
          <img class="Intro_to_AI worksheet" src="../assets/img/intro_to_ai_worksheet.png" alt="Intro_to_AI_worksheet_example.png" />
          <div class="text-holder">
            <p>Worksheet 1: Introduction to Artificial Intelligence</p>
          </div>
        </div>

        <div class="card">
          <img class="Analysis_II worksheet" src="../assets/img/analysis_ii_worksheet.png" alt="Analysis_II_worksheet_example.png" />
          <div class="text-holder">
            <p>Worksheet 2: Mathematical Analysis II</p>
          </div>
        </div>

        <div class="card">
          <img class="Reinforcement_Learning worksheet" src="../assets/img/reinforcement_learning_worksheet.png" alt="Reinforcement_Learning_worksheet_example.png" />
          <div class="text-holder">
            <p>Worksheet 3: Reinforcement Learning</p>
          </div>
        </div>
    </div>
    </section>

    <!-- Repeat the structure for worksheets, exams, and tests -->
    </div>
    <div id="background-blur-container" class="background-blur"></div>
  </main>
  <script type="text/javascript" src="../assets/js/unihub_dashboard_sidebar.js" defer></script>

</body>

</html>