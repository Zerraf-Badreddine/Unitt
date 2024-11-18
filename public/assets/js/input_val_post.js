document.getElementById('postForm').addEventListener('submit', function (event) {
    event.preventDefault();
    let isValid = true;

    const title = document.getElementById('postTitle');
    const titleError = document.getElementById('titleError');
    if (title.value.trim() === '') {
        setError(title, titleError, 'Post title is required.');
        isValid = false;
    } else {
        clearError(title, titleError);
    }

    const textContentGroup = document.getElementById('textContentGroup');
    const linkContentGroup = document.getElementById('linkContentGroup');
    const mediaContentGroup = document.getElementById('mediaContentGroup');

    if (textContentGroup.style.display === 'block') {
        const textContent = document.getElementById('postText');
        const textError = document.getElementById('textError');
        if (textContent.value.trim() === '') {
            setError(textContent, textError, 'Text content is required.');
            isValid = false;
        } else {
            clearError(textContent, textError);
        }
    }

    if (linkContentGroup.style.display === 'block') {
        const linkContent = document.getElementById('postLink');
        const linkError = document.getElementById('linkError');
        if (linkContent.value.trim() === '') {
            setError(linkContent, linkError, 'A valid URL is required.');
            isValid = false;
        } else if (!isValidURL(linkContent.value)) {
            setError(linkContent, linkError, 'The provided URL is not valid.');
            isValid = false;
        } else {
            clearError(linkContent, linkError);
        }
    }

    if (mediaContentGroup.style.display === 'block') {
        const mediaContent = document.getElementById('postImage');
        const mediaError = document.getElementById('mediaError');
        if (mediaContent.files.length === 0) {
            setError(mediaContent, mediaError, 'Please upload an image or video.');
            isValid = false;
        } else {
            clearError(mediaContent, mediaError);
        }
    }

    if (isValid) {
        this.submit();
    }
});

function toggleInput(type) {
    document.getElementById('textContentGroup').style.display = 'none';
    document.getElementById('linkContentGroup').style.display = 'none';
    document.getElementById('mediaContentGroup').style.display = 'none';
    document.getElementById('textButton').classList.remove('active');
    document.getElementById('linkButton').classList.remove('active');
    document.getElementById('mediaButton').classList.remove('active');

    if (type === 'text') {
        document.getElementById('textContentGroup').style.display = 'block';
        document.getElementById('textButton').classList.add('active');
    } else if (type === 'link') {
        document.getElementById('linkContentGroup').style.display = 'block';
        document.getElementById('linkButton').classList.add('active');
    } else if (type === 'media') {
        document.getElementById('mediaContentGroup').style.display = 'block';
        document.getElementById('mediaButton').classList.add('active');
    }
}

function setError(input, errorElement, message) {
    input.classList.add('invalid');
    input.classList.remove('valid');
    errorElement.textContent = message;
    errorElement.style.display = 'block';
}

function clearError(input, errorElement) {
    input.classList.remove('invalid');
    input.classList.add('valid');
    errorElement.textContent = '';
    errorElement.style.display = 'none';
}

function isValidURL(string) {
    try {
        new URL(string);
        return true;
    } catch (_) {
        return false;
    }
}
