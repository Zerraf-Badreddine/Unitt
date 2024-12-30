<?php
require 'db_connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['USERID'])) {
        echo "You must be logged in to create a post.";
        exit;
    }

    $userId = $_SESSION['USERID'];
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $tags = isset($_POST['tags']) ? explode(',', $_POST['tags']) : [];
    $tags = array_map('trim', $tags);
    $uploadTime = date('Y-m-d H:i:s');

    $tags = array_filter($tags, fn($tag) => !empty(trim($tag)));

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
            $stmt = $conn->prepare("INSERT INTO POST (Title, TextContent, UploadTime, Owner) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $title, $content, $uploadTime, $userId);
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

            if (is_array($tags) && !empty($tags)) {
                foreach ($tags as $tagName) {
                    $stmt = $conn->prepare("SELECT ID FROM TAG WHERE Name = ?");
                    $stmt->bind_param("s", $tagName);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows === 0) {
                        $stmt = $conn->prepare("INSERT INTO TAG (Name) VALUES (?)");
                        $stmt->bind_param("s", $tagName);
                        $stmt->execute();
                        $tagId = $stmt->insert_id;
                    } else {
                        $row = $result->fetch_assoc();
                        $tagId = $row['ID'];
                    }

                    $stmt = $conn->prepare("INSERT INTO POST_TAG (PostID, TagID) VALUES (?, ?)");
                    $stmt->bind_param("ii", $postId, $tagId);
                    $stmt->execute();
                }
            }

            $conn->commit();

            header("Location: ../public/homepage/homepage.php");
            exit;
            ;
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

