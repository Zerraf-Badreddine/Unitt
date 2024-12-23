<h1 style="color: white">Create Post</h1>
<div class="create-post">
    <div class="add-post-container">
        <form id="postForm" action="../../private/submit-post.php" method="POST" enctype="multipart/form-data"
            novalidate>
            <div class="form-group">
                <input type="text" id="postTitle" name="title" placeholder="Post Title">
                <small class="error-message" id="titleError"></small>
            </div>
            <div class="form-group" id="textContentGroup">
                <textarea id="postText" name="content" placeholder="Post Content" required></textarea>
                <small class="error-message" id="textError"></small>
            </div>
            <div class="form-group" id="linkContentGroup" style="display: none;">
                <input type="url" id="postLink" name="link" placeholder="Add a Link URL">
                <small class="error-message" id="linkError"></small>
            </div>
            <div class="form-group" id="mediaContentGroup" style="display: none;">
                <input type="file" id="file" name="files[]" accept="image/*,video/*" hidden multiple>
                <small class="error-message" id="mediaError"></small>
                <div class="img-area" data-img="">
                    <h2>Upload Media
                        <i class="fa-solid fa-upload"></i>
                    </h2>
                    <p>Must be less than 2MB per file</p>
                </div>
            </div>

            <div class="form-group">
                <div class="tags-container">
                    <input type="text" id="tagSearch" placeholder="Search tags..." oninput="filterTags()">
                    <div id="suggestionsContainer"></div>
                    <input type="hidden" id="tagsInput" name="tags">
                </div>
            </div>
    </div>

    <div class="button-group">
        <button type="button" onclick="toggleInput('text')" id="textButton" class="active">Text</button>
        <button type="button" onclick="toggleInput('link')" id="linkButton">Link</button>
        <button type="button" onclick="toggleInput('media')" id="mediaButton">Media</button>
    </div>

    <button type="submit" class="submit-btn">Post</button>
    </form>
</div>
