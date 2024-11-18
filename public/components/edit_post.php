<div class="create-post">
    <h1>Edit Post</h1>
    <br>
    <div class="add-post-container">
        <form id="postForm" action="/submit-post" method="POST" enctype="multipart/form-data" novalidate>
            <div class="form-group">
                <input type="text" id="postTitle" name="title" placeholder="Post Title" required>
                <small class="error-message" id="titleError"></small>
            </div>
            <br>

            <div class="form-group" id="textContentGroup">
                <textarea id="postText" name="content" placeholder="Post Content" required></textarea>
                <small class="error-message" id="textError"></small>
            </div>
            <div class="form-group" id="linkContentGroup" style="display: none;">
                <input type="url" id="postLink" name="link" placeholder="Add a Link URL">
                <small class="error-message" id="linkError"></small>
            </div>
            <div class="form-group" id="mediaContentGroup" style="display: none;">
                <input type="file" id="postImage" name="media" class="file-input" accept="image/*,video/*">
                <small class="error-message" id="mediaError"></small>
            </div>
            <br>

            <div class="button-group">
                <button type="button" onclick="toggleInput('text')" id="textButton" class="active">Text</button>
                <button type="button" onclick="toggleInput('link')" id="linkButton">Link</button>
                <button type="button" onclick="toggleInput('media')" id="mediaButton">Media</button>
            </div>

            <button type="submit" class="submit-btn">Apply edits</button>
        </form>
    </div>
</div>
