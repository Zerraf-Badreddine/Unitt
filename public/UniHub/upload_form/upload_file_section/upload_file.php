<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Upload form</title>
    <link rel="stylesheet" href="../../../assets/css/upload_file.css" />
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
        <div class="file-uploader-container">
          <div class="logo-fileselectioner">
            <i class="fa-solid fa-upload"></i>
            <div class="upload-text">
              <p>
                <span id="choose-file">choose a file</span> to
                upload
              </p>
            </div>
          </div>
        </div>

        <div class="uploading-files">
          <div class="uploading-files-row-container">
            <div class="uploading-files-row">
              <i class="attachement fa-solid fa-paperclip"></i>
              <div class="filename-progress">
                <div class="filename-remove">
                  <div class="filename">
                    <p>File_name.pdf</p>
                  </div>
                  <i class="remove fa-solid fa-trash-can"></i>
                </div>
                <div class="empty-progress">
                  <div class="current-progress"></div>
                </div>
              </div>
            </div>
          </div>

          
          <div class="uploading-files-row-container">
            <div class="uploading-files-row">
              <i class="right fa-solid fa-check"></i>
              <div class="filename-progress">
                <div class="filename-remove">
                  <div class="filename">
                    <p>File_name.pdf</p>
                  </div>
                  <i class="remove fa-solid fa-trash-can"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="button">
        <a href="#" class="next-button">Done</a>
      </div>
    </div>
    <script src="upload_form.js"></script>
  </body>
</html>
