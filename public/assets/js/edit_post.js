function toggleInput(type) {
    const textGroup = document.getElementById('textContentGroup');
    const linkGroup = document.getElementById('linkContentGroup');
    const mediaGroup = document.getElementById('mediaContentGroup');

    const textButton = document.getElementById('textButton');
    const linkButton = document.getElementById('linkButton');
    const mediaButton = document.getElementById('mediaButton');

    textGroup.style.display = 'none';
    linkGroup.style.display = 'none';
    mediaGroup.style.display = 'none';
    textButton.classList.remove('active');
    linkButton.classList.remove('active');
    mediaButton.classList.remove('active');

    if (type === 'text') {
        textGroup.style.display = 'block';
        textButton.classList.add('active');
    } else if (type === 'link') {
        linkGroup.style.display = 'block';
        linkButton.classList.add('active');
    } else if (type === 'media') {
        mediaGroup.style.display = 'block';
        mediaButton.classList.add('active');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    toggleInput('text');
});
