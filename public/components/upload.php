<form action="" method="POST" enctype="multipart/form-data" class="form-container">
    <input type="hidden" name="moduleId" id="moduleId">
    <input type="hidden" name="contentType" id="contentType">
    <div class="upload-header">
        <div class="header-title-holder">
            <p>Upload a File</p>
        </div>
        <div class="exit-button">
            <i class="exit fa-solid fa-xmark"></i>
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
                    <input type="file" id="file" name="file" accept="application/pdf">
                </div>
            </div>
        </div>
        <div class="uploading-files">
            <div class="input-field">
                <input type="text" id="moduleName" placeholder="" required name="contentName" />
                <label> file name</label>
            </div>
        </div>
    </div>
    <input type="submit" name="save" value="Done" id="done" />
</form>