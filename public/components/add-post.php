<h1 style="color: white; text-align: center;">Create Post</h1>
<div class="create-post">
    <div class="add-post-container">
        <form id="postForm" action="../../private/submit-post.php" method="POST" enctype="multipart/form-data"
            novalidate>

            <div class="button-group">
                <button type="button" onclick="toggleInput('text')" id="textButton" class="active">Text</button>
                <button type="button" onclick="toggleInput('link')" id="linkButton">Link</button>
                <button type="button" onclick="toggleInput('media')" id="mediaButton">Media</button>
            </div>

            <div class="form-group">
                <label for="postTitle">Post Title</label>
                <input type="text" id="postTitle" name="title" placeholder="Enter your post title">
                <small class="error-message" id="titleError"></small>
            </div>

            <div class="form-group">
                <div class="tags-container">
                    <input type="text" id="tagSearch" placeholder="Search tags..." oninput="filterTags()">
                    <div id="suggestionsContainer"></div>
                    <input type="hidden" id="tagsInput" name="tags">
                </div>
            </div>

            <div class="form-group" id="textContentGroup">
                <label for="postText">Post Content</label>
                <textarea id="postText" name="content" placeholder="Ask away!" required></textarea>
                <small class="error-message" id="textError"></small>
            </div>

            <div class="form-group" id="linkContentGroup" style="display: none;">
                <label for="postLink">Link URL</label>
                <input type="url" id="postLink" name="link" placeholder="Enter a link URL">
                <small class="error-message" id="linkError"></small>
            </div>

            <div class="form-group" id="mediaContentGroup" style="display: none;">
                <label for="file">Upload Media</label>
                <input type="file" id="file" name="files[]" accept="image/*,video/*" hidden multiple>
                <small class="error-message" id="mediaError"></small>
                <div class="img-area" data-img="">
                    <h1><i class="fa-solid fa-upload"></i></h1>
                    <h2>Click to Upload Media</h2>
                    <p>Files must be less than 2MB each</p>
                </div>
            </div>

            <button type="submit" class="submit-btn">Post</button>
        </form>
    </div>
</div>
