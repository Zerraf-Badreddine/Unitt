<?php
require './db_connection.php';

if (isset($_POST['post_id']) && isset($_POST['user_id'])) {
    $post_id = $_POST['post_id'];
    $user_id = $_POST['user_id'];

    $query = "SELECT Owner FROM POST WHERE ID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $post = $result->fetch_assoc();
        if ($post['Owner'] == $user_id) {
            $delete_query = "DELETE FROM POST WHERE ID = ?";
            $delete_stmt = $conn->prepare($delete_query);
            $delete_stmt->bind_param("i", $post_id);
            if ($delete_stmt->execute()) {
                $delete_images_query = "DELETE FROM POST_IMAGE WHERE PostID = ?";
                $delete_images_stmt = $conn->prepare($delete_images_query);
                $delete_images_stmt->bind_param("i", $post_id);
                $delete_images_stmt->execute();

                $delete_tags_query = "DELETE FROM POST_TAG WHERE PostID = ?";
                $delete_tags_stmt = $conn->prepare($delete_tags_query);
                $delete_tags_stmt->bind_param("i", $post_id);
                $delete_tags_stmt->execute();

                echo "Post deleted successfully.";
            } else {
                echo "Error deleting post.";
            }
        } else {
            echo "Unauthorized user.";
        }
    } else {
        echo "Post not found.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
