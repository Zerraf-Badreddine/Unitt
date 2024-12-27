function deletePost(post_id) {
    if (confirm("Are you sure you want to delete this post?")) {
        const postData = new FormData();
        postData.append('post_id', post_id);
        postData.append('user_id', <?php echo $logged_in_user_id; ?>); 

        fetch('delete_post.php', {
            method: 'POST',
            body: postData
        })
        .then(response => response.text())
        .then(data => {
            alert(data);
            if (data === "Post deleted successfully.") {
                // Optionally, you can remove the post from the DOM without reloading the page
                document.getElementById('post-' + post_id).remove();
            }
        })
        .catch(error => {
            alert('Error deleting post: ' + error);
        });
    }
}
