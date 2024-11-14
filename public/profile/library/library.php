<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../../assets/css/generalStyle.css" />
    <link rel="stylesheet" href="../../assets/css/library.css" />
    <link rel="stylesheet" href="../../assets/css/upload.css" />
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
        <div class="edit"> <i class="fa-solid fa-pen-to-square hide"></i> <i class="fa-solid fa-trash hide"></i> <i
                class="fa-regular fa-square-check" id="select"></i> </div>
        <div class="module-title">
            <span class="line-left"></span>
            <span class="module-title-edit"> <input type="checkbox" class="hide exclu">
                <span class="title-text">mathematical logic</span>
                <i class="fa-solid fa-angle-down"></i></span>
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
                    <li data-pdf-url="../../assets/files/Logic_W1 2024.pdf">
                        <div class="preview"><i class="fa-brands fa-google-drive"></i></div>
                        <p><input type="checkbox" class="hide exclu"> <span class="title-text">informal natural
                                deduction </span>
                        </p>
                    </li>
                    <li class="add-content for-worksheets"><i class="fa-solid fa-plus"></i>Add</li>
                </ul>
            </div>
            <div class="books">Books</div>
            <div class="books-content">
                <ul class="ul-style">
                    <li data-pdf-url="../../assets/files/Mathematical-Logic-ChiswellHodges.pdf">
                        <div class="preview"><i class="fa-brands fa-google-drive"></i></div>
                        <p><input type="checkbox" class="hide exclu"> <span class="title-text">oxford logic</span></p>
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
            <span class="module-title-edit"> <input type="checkbox" class="hide exclu"><span
                    class="title-text">database</span> <i class="fa-solid fa-angle-down"></i></span>
            <span class="line-right"></span>
        </div>
        <div class="module-content">
            <div class="course">Course</div>
            <div class="course-content">
                <ul class="ul-style">
                    <li data-pdf-url="../../assets/files/Chapter 1 Database Systems.pdf">
                        <div class="preview"><i class="fa-brands fa-google-drive"></i></div>
                        <p><input type="checkbox" class="hide exclu"> <span class="title-text">database system</span>
                        </p>
                    </li>
                    <li class="add-content for-course"><i class="fa-solid fa-plus"></i>Add</li>
                </ul>
            </div>
            <div class="worksheets">Worksheets</div>
            <div class="worksheets-content">
                <ul class="ul-style">
                    <li data-pdf-url="../../assets/files/DBTuto.pdf">
                        <div class="preview"><i class="fa-brands fa-google-drive"></i></div>
                        <p><input type="checkbox" class="hide exclu"><span class="title-text"> DBMS
                                administration</span></p>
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

    <!-- Modal for PDF -->
    <div id="pdfModal" class="modal">
        <div class="modal-content">
            <span class="close"><i class="fa-solid fa-xmark"></i></span>
            <iframe id="pdfFrame" src="" frameborder="0"></iframe>
        </div>
    </div>

    <div class="upload hide">
        <?php include '../../components/upload.php'?>
    </div>

    <div class="rename-container">
        <div>
            <input type="text" placeholder="" required />
            <i class="fa-solid fa-xmark"></i>
        </div>
        <div class="done button-style">Done</div>
    </div>
    <div class="no-click-container"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
    <script src="https://kit.fontawesome.com/9d55e2c040.js" crossorigin="anonymous"></script>
    <script src="../../assets/js/library.js" crossorigin="anonymous"></script>
    <script src="../../assets/js/upload.js" crossorigin="anonymous"></script>

</body>

</html>