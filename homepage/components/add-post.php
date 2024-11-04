<div class="create-post">
    <h1>Create Post</h1>
    <div class="add-post-container">
        <form action="/submit-post" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="postTitle">Post Title</label>
                <input type="text" id="postTitle" name="title" placeholder="Enter post title" required>
            </div>
            <div class="choose-filter">
                <div class="filters">
                    <p class="filter">add tag<i class="fa-solid fa-plus"></i></p>
                </div>
            </div>
            <div class="form-group">
                <label for="postText">Post Content</label>
                <textarea id="postText" name="content" placeholder="What's on your mind?" required></textarea>
            </div>
            <!-- this part of the project requires javascript to work -->
            <div class="form-group">
                <label for="postImage" class="custom-file-upload">add media</label>
                <input type="file" id="postImage" class="file-input">
            </div>

            <!--
            <div class="form-group">
                <label for="videoLink">Link an external recource:</label>
                <input type="text" id="videoLink" name="video_link" placeholder="Enter video URL">
            </div>
            -->
            <button type="submit" class="submit-btn">Post</button>
        </form>
    </div>
</div>
