<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Upload form</title>
  <link rel="stylesheet" href="/Unitt/public/assets/css/upload_form.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet" />
  <script defer src="https://kit.fontawesome.com/ad3152a4ce.js" crossorigin="anonymous"></script>
</head>

<body>
  <div class="form-container">
    <div class="header">
      <div class="header-title-holder">
        <p>Upload a File</p>
      </div>
      <div class="exit-button">
        <i class="exit fa-solid fa-xmark"></i>
      </div>
    </div>
    <div class="section-spotter-container">
      <div class="section-spotter">
        <div class="file-info">
          <div class="file-info-paragraph">
            <p>File Information</p>
          </div>
          <div class="file-info-line"></div>
        </div>
        <div class="upload">
          <div class="upload-paragraph">
            <p>Upload</p>
          </div>
          <div class="upload-line"></div>
        </div>
      </div>
    </div>

    <div class="form-main">
      <div class="form-main-text-container">
        <p>Choose Options</p>
      </div>
    </div>
    <div class="dropdown">
      <label for="university">University</label>
      <input type="text" id="university" placeholder="Select University" autocomplete="off" />
      <div class="dropdown-list" id="universityList">
        <!-- Sample options -->
        <p>ENSIA</p>
        <p>MIT</p>
        <p>Harvard</p>
        <p>Stanford</p>
      </div>
    </div>

    <div class="dropdown">
      <label for="year">Year</label>
      <input type="text" id="year" placeholder="Select Year" autocomplete="off" />
      <div class="dropdown-list" id="yearList">
        <!-- Sample options -->
        <p>1CP</p>
        <p>2CP</p>
        <p>3CP</p>
        <p>4CP</p>
        <p>5CP</p>
      </div>
    </div>
    <div class="dropdown">
      <label for="university">Module</label>
      <input type="text" id="module" placeholder="Select Module" autocomplete="off" />
      <div class="dropdown-list" id="moduleList">
        <!-- Sample options -->
        <p>DSA1</p>
        <p>Foundational Mathematics</p>
        <p>Digital systems</p>
      </div>
    </div>

    <div class="dropdown">
      <label for="university">Type</label>
      <input type="text" id="type" placeholder="Select Type" autocomplete="off" />
      <div class="dropdown-list" id="typeList">
        <!-- Sample options -->
        <p>Lecture</p>
        <p>Exam</p>
        <p>Test</p>
        <p>Worksheet</p>
      </div>
    </div>

    
    <div class="button">
      <a class="next-button">Next</a>
    </div>
    <div class="button laststep-button">
      <a id="laststep" class="next-button">Next</a>
      <!-- href="/Unitt/public/UniHub/upload_form/upload_file_section/upload_file.php" -->
    </div>
  </div>
  <script src="/Unitt/public/assets/js/upload_options.js"></script>
</body>

</html>


