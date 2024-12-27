<?php
require "../../assets/db_cofiguration.php";
session_start();

if(!isset($_GET["userid"])){
    header("Location: ../../index.php");
    exit;
}
else{
    $isOwner = false;
    if(isset($_SESSION["USERID"])){
        if($_SESSION["USERID"] == $_GET["userid"]){
            $isOwner = true;    
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //add module
    if(isset($_POST["moduleName"])){
        $stmtInsertModule = $conn->prepare("INSERT INTO MODULE (USER_ID, MODULE_NAME) VALUES (?, ?)");
        $stmtInsertModule->bind_param("is", $_SESSION["USERID"], $_POST["moduleName"]);
        $stmtInsertModule->execute();
        // Redirect to the same page to prevent resubmission
        header("Location: " . $_SERVER["PHP_SELF"] . "?userid=" . $_GET["userid"]);
        exit;
    }//add module content
    elseif(isset($_POST["contentName"]) && isset($_FILES['file']) && isset($_POST['moduleId']) && isset($_POST['contentType'])){
        $contentName = $_POST["contentName"];
        $moduleId = $_POST["moduleId"];
        $contentType = $_POST["contentType"];
    
        // Get the uploaded file
        $file = $_FILES['file'];
        $fileTmpName = $file['tmp_name'];
        $fileError = $file['error'];
        $fileType = $file['type'];
    
        // Check if the file is a PDF
        $allowed = ['application/pdf'];
        if (in_array($fileType, $allowed)) {
            if ($fileError === 0) {
                // Read the file content
                $fileContent = file_get_contents($fileTmpName);
    
                // Prepare SQL statement to insert into the database
                $stmt = $conn->prepare("INSERT INTO MODULE_CONTENT (MODULE_ID, CONTENT_TYPE, MODULE_CONTENT_NAME, CONTENT_PDF) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isss", $moduleId, $contentType, $contentName, $fileContent);
    
                // Execute the statement
                if ($stmt->execute()) {
                    echo "PDF uploaded successfully!";
                } else {
                    echo "Error: " . $stmt->error;
                }
    
                $stmt->close();
                        // Redirect to the same page to prevent resubmission
                header("Location: " . $_SERVER["PHP_SELF"] . "?userid=" . $_GET["userid"]);
                exit;
            } else {
                echo "There was an error uploading the file.";
            }
        } else {
            echo "Only PDF files are allowed.";
        }    
    }
}

?>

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
            <form class="add-module" action="" method="POST">
                <div>
                    <input type="text" id="moduleName" placeholder="" name="moduleName" required />
                    <label> module name</label>
                    <i class="fa-solid fa-xmark"></i>
                </div>
                <input class="done button-style" value="Done" type="submit">
            </form>
        </div>
    </div>

    <div class="moduleSection">
        <div class="edit"> <i class="fa-solid fa-pen-to-square hide"></i> <i class="fa-solid fa-trash hide"></i> <i
                class="fa-regular fa-square-check" id="select"></i> </div>
        <?php        
        $userId = $_GET['userid'];
        $stmt = $conn->prepare("SELECT * FROM MODULE WHERE USER_ID = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($module = $result->fetch_assoc()) {
            echo <<<"moduleTitle"
            <div class='module-title'>
                <span class="line-left"></span>
                <span class="module-title-edit"> <input type="checkbox" class="hide exclu">
                    <span class="title-text">{$module['MODULE_NAME']}</span>
                    <i class="fa-solid fa-angle-down"></i></span> 
                <span class="line-right"></span>
            </div>
            <div class="module-content" data-module-id='{$module['MODULE_ID']}'>
            moduleTitle;

            $moduleId = $module['MODULE_ID'];
            $contentType = "course";
            $stmtCourse = $conn->prepare("SELECT * FROM MODULE_CONTENT WHERE MODULE_ID = ? and CONTENT_TYPE = ?");
            $stmtCourse->bind_param("is", $moduleId , $contentType);
            $stmtCourse->execute();
            $contentsCourse = $stmtCourse->get_result();
        
            echo <<< "content"
                <div class="course">Course</div>
                <div class="course-content">
                    <ul class="ul-style">
            content;
            //display course cards
            while ($content = $contentsCourse->fetch_assoc()) {
                echo '<li data-pdf-url="data:application/pdf;base64,' . base64_encode($content['CONTENT_PDF']) . '">';
                echo <<< "file"
                        <div class="preview"><i class="fa-brands fa-google-drive"></i></div>
                        <p><input type="checkbox" class="hide exclu"> 
                        <span class="title-text">{$content['MODULE_CONTENT_NAME']} </span>
                        </p>
                    </li>
                file;
            }
            echo<<< "continueContent"
            <li class="add-content for-course"><i class="fa-solid fa-plus"></i>Add</li>
            </ul>
            </div>
            continueContent;

            $moduleId = $module['MODULE_ID'];
            $contentType = "worksheet";
            $stmtWorksheets = $conn->prepare("SELECT * FROM MODULE_CONTENT WHERE MODULE_ID = ? and CONTENT_TYPE = ?");
            $stmtWorksheets->bind_param("is", $moduleId , $contentType);
            $stmtWorksheets->execute();
            $contentsWorksheets = $stmtWorksheets->get_result();
        
            echo <<< "content"
                <div class="worksheets">Worksheets</div>
                <div class="worksheets-content">
                    <ul class="ul-style">
            content;
            //display worksheets cards
            while ($content = $contentsWorksheets->fetch_assoc()) {
                echo '<li data-pdf-url="data:application/pdf;base64,' . base64_encode($content['CONTENT_PDF']) . '">';
                echo <<< "file"
                        <div class="preview"><i class="fa-brands fa-google-drive"></i></div>
                        <p><input type="checkbox" class="hide exclu"> 
                        <span class="title-text">{$content['MODULE_CONTENT_NAME']} </span>
                        </p>
                    </li>
                file;
            }
            echo<<< "continueContent"
            <li class="add-content for-worksheets"><i class="fa-solid fa-plus"></i>Add</li>
            </ul>
            </div>
            continueContent;

            $moduleId = $module['MODULE_ID'];
            $contentType = "book";
            $stmtBooks = $conn->prepare("SELECT * FROM MODULE_CONTENT WHERE MODULE_ID = ? and CONTENT_TYPE = ?");
            $stmtBooks->bind_param("is", $moduleId , $contentType);
            $stmtBooks->execute();
            $contentsBook = $stmtBooks->get_result();
        
            echo <<< "content"
                <div class="books">Books</div>
                <div class="books-content">
                    <ul class="ul-style">
            content;
            //display books cards
            while ($content = $contentsBook->fetch_assoc()) {
                echo '<li data-pdf-url="data:application/pdf;base64,' . base64_encode($content['CONTENT_PDF']) . '">';
                echo <<< "file"
                        <div class="preview"><i class="fa-brands fa-google-drive"></i></div>
                        <p><input type="checkbox" class="hide exclu"> 
                        <span class="title-text">{$content['MODULE_CONTENT_NAME']} </span>
                        </p>
                    </li>
                file;
            }
            echo<<< "continueContent"
            <li class="add-content for-books"><i class="fa-solid fa-plus"></i>Add</li>
            </ul>
            </div>
            continueContent;

            $moduleId = $module['MODULE_ID'];
            $contentType = "resources";
            $stmtResources = $conn->prepare("SELECT * FROM MODULE_CONTENT WHERE MODULE_ID = ? and CONTENT_TYPE = ?");
            $stmtResources->bind_param("is", $moduleId , $contentType);
            $stmtResources->execute();
            $contentsResources = $stmtResources->get_result();
        
            echo <<< "content"
                <div class="resources">Resources</div>
                <div class="resources-content">
                    <ul class="ul-style">
            content;
            //display resources cards
            while ($content = $contentsResources->fetch_assoc()) {
                echo '<li data-pdf-url="data:application/pdf;base64,' . base64_encode($content['CONTENT_PDF']) . '">';
                echo <<< "file"
                        <div class="preview"><i class="fa-brands fa-google-drive"></i></div>
                        <p><input type="checkbox" class="hide exclu"> 
                        <span class="title-text">{$content['MODULE_CONTENT_NAME']} </span>
                        </p>
                    </li>
                file;
            }
            echo<<< "continueContent"
            <li class="add-content for-resources"><i class="fa-solid fa-plus"></i>Add</li>
            </ul>
            </div>
            </div>
            continueContent;
        }
        ?>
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