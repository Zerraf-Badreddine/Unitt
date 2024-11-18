document.getElementById("searchBar").addEventListener("input", function() {
    const searchTerm = this.value.toLowerCase();
    const posts = document.querySelectorAll(".post");

    posts.forEach(post => {
        const title = post.querySelector(".post-header h2").innerText.toLowerCase();
        const content = post.querySelector(".post-desc").innerText.toLowerCase();
        const username = post.querySelector(".username").innerText.toLowerCase();
        const tags = Array.from(post.querySelectorAll(".filters .filter")).map(tag => tag.innerText.toLowerCase());

        const matches = title.includes(searchTerm) || username.includes(searchTerm) || content.includes(searchTerm) || tags.some(tag => tag.includes(searchTerm));

        post.style.display = matches ? "block" : "none";
    });
});
