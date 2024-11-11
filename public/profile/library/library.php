<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="../../assets/css/generalStyle.css" />
  <link rel="stylesheet" href="../../assets/css/library.css" />
  <link rel="stylesheet" href="../../assets/css/navbar.css">
  <title>Library</title>
</head>

<body>
<header>
  <?php include '../../components/navbar.php'?>
  </header>
  <div class="desc-section">
    <div>
      <div class="desc-title">Customize your library</div>
      <p class="desc">
        You can upload, organize, and share course materials or exercises
        within it.
      </p>
      <div class="add button-style">
        <i class="fa-solid fa-plus"></i>
        <div class="add-module-title">Add module</div>
      </div>
      <div class="add-module">
        <div>
          <input type="text" id="moduleName" placeholder="" required />
          <label> module name</label>
          <i class="fa-solid fa-xmark"></i>
        </div>
        <div class="done button-style">Done</div>
      </div>
    </div>
  </div>

  <div class="moduleSection">
    <div class="module-title">
      <span class="line-left"></span>
      <span>matimatical logic <i class="fa-solid fa-angle-down"></i></span>
      <span class="line-right"></span>
    </div>
    <div class="module-content">
      <div class="course">Course</div>
      <div class="course-content">
        <ul class="ul-style">
          <li class="add-content for-course"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
      <div class="worksheets">Worksheets</div>
      <div class="worksheets-content">
        <ul class="ul-style">
          <li>
            <div class="preview" style="background-image: url('../../assets/img/logic_exercises.png');"><i
                class="fa-brands fa-google-drive"></i></div>
            <p>informal natural deduction</p>
          </li>
          <li class="add-content for-worksheets"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
      <div class="books">Books</div>
      <div class="books-content">
        <ul class="ul-style">
          <li>
            <div class="preview" style="background-image: url('../../assets/img/logic_book.png');"><i
                class="fa-brands fa-google-drive"></i></div>
            <p>oxford logic</p>
          </li>
          <li class="add-content for-books"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
      <div class="resources">Resources</div>
      <div class="resources-content">
        <ul class="ul-style">
          <li class="add-content for-resources"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
    </div>
    <div class="module-title">
      <span class="line-left"></span>
      <span>database <i class="fa-solid fa-angle-down"></i></span>
      <span class="line-right"></span>
    </div>
    <div class="module-content">
      <div class="course">Course</div>
      <div class="course-content">
        <ul class="ul-style">
          <li>
            <div class="preview" style="background-image: url('../../assets/img/database_course.png');"><i
                class="fa-brands fa-google-drive"></i></div>
            <p>database system</p>
          </li>
          <li class="add-content for-course"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
      <div class="worksheets">Worksheets</div>
      <div class="worksheets-content">
        <ul class="ul-style">
          <li>
            <div class="preview" style="background-image: url('../../assets/img/database_exercises.png');"><i
                class="fa-brands fa-google-drive"></i></div>
            <p>DBMS administration</p>
          </li>
          <li class="add-content for-worksheets"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
      <div class="books">Books</div>
      <div class="books-content">
        <ul class="ul-style">
          <li class="add-content for-books"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
      <div class="resources">Resources</div>
      <div class="resources-content">
        <ul class="ul-style">
          <li class="add-content for-resources"><i class="fa-solid fa-plus"></i>Add</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="add-content-section">
    <div>
      <div>
        <input type="text" id="contentName" placeholder="" required />
        <label> content name</label>
        <i class="fa-solid fa-xmark"></i>
      </div>
      <div>
        <input type="text" id="contentUrl" placeholder="" required />
        <label>content url</label>
      </div>
    </div>
    <div class="done">Done</div>
  </div>
  <script src="https://kit.fontawesome.com/9d55e2c040.js" crossorigin="anonymous"></script>
</body>

</html>
