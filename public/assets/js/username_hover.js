const usernameDiv = document.querySelector(".username");
const userCard = document.getElementById("user-card");

usernameDiv.addEventListener("mouseenter", (event) => {
    showCard(event);
});

usernameDiv.addEventListener("mouseleave", hideCard);
userCard.addEventListener("mouseleave", hideCard);

let hideTimeout;

function showCard(event) {
    clearTimeout(hideTimeout);
    userCard.classList.add("visible");
    userCard.style.left = event.pageX + 3 + "px";
    userCard.style.top = event.pageY + 3 + "px";
}

function hideCard() {
    hideTimeout = setTimeout(() => {
        userCard.classList.remove("visible");
    }, 250);
}

