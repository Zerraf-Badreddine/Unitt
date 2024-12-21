<?php

include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $uploadTime = date('Y-m-d H:i:s');

    $errors = [];

    if (empty($title)) {
        $errors[] = "Post title is required.";
    }

    if (empty($content) && empty($link) && empty($_FILES['files']['name'][0])) {
        $errors[] = "Post content, link, or media file is required.";
    }

    $uploadedFiles = [];
    if (!empty($_FILES['files']['name'][0])) {
        foreach ($_FILES['files']['tmp_name'] as $key => $tmpName) {
            if ($_FILES['files']['size'][$key] > 2 * 1024 * 1024) {
                $errors[] = "File {$_FILES['files']['name'][$key]} exceeds 2MB size limit.";
            } else {
                $fileContent = file_get_contents($tmpName);

                if ($fileContent === false) {
                    $errors[] = "Failed to read file {$_FILES['files']['name'][$key]}.";
                } else {
                    $uploadedFiles[] = $fileContent;
                }
            }
        }
    }

    if (empty($errors)) {
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare("INSERT INTO POST (Title, TextContent, UploadTime) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $title, $content, $uploadTime);
            $stmt->execute();
            $postId = $stmt->insert_id;

            if (!empty($link)) {
                $stmt = $conn->prepare("INSERT INTO POST_LINK (URL, PostID) VALUES (?, ?)");
                $stmt->bind_param("si", $link, $postId);
                $stmt->execute();
            }

            foreach ($uploadedFiles as $fileContent) {
                $stmt = $conn->prepare("INSERT INTO POST_IMAGE (File, PostID) VALUES (?, ?)");
                $stmt->bind_param("si", $fileContent, $postId);
                $stmt->execute();
            }

            $conn->commit();

            echo "Post uploaded successfully.";
        } catch (Exception $e) {
            $conn->rollback();
            die("Error uploading post: " . $e->getMessage());
        }
    } else {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
}
?>

