<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Upload form</title>
    <link rel="stylesheet" href="../../../assets/css/upload_form.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
    <script
      defer
      src="https://kit.fontawesome.com/ad3152a4ce.js"
      crossorigin="anonymous"
    ></script>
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
          <p>Pick File Information</p>
        </div>
      </div>
      <div class="dropdown">
        <label for="university">Module</label>
        <input
          type="text"
          id="university"
          placeholder="Select University"
          autocomplete="off"
        />
        <div class="dropdown-list" id="universityList">
          <!-- Sample options -->
          <p>DSA1</p>
          <p>Foundational Mathematics</p>
          <p>Digital systems</p>
        </div>
      </div>

      <div class="dropdown">
        <label for="year">Semester</label>
        <input
          type="text"
          id="year"
          placeholder="Select Year"
          autocomplete="off"
        />
        <div class="dropdown-list" id="yearList">
          <!-- Sample options -->
          <p>1ST</p>
          <p>2ND</p>
          <p>3RD</p>
          <p>4TH</p>
          <p>5TH</p>
        </div>
      </div>
      <div class="button">
        <a href="fill_info3.html" class="next-button">Next</a>
      </div>
    </div>
    <script src="../../javascript/upload_options.js"></script>
  </body>
</html>
