const usernameDivs = document.querySelectorAll(".username");

usernameDivs.forEach((usernameDiv) => {
  usernameDiv.addEventListener("mouseenter", (event) => {
    showCard(event, usernameDiv);
  });

  usernameDiv.addEventListener("mouseleave", hideCard);
});

let hideTimeout;

function showCard(event, usernameDiv) {
  clearTimeout(hideTimeout);

  const userId = usernameDiv.getAttribute("data-user-id");
  const userCard = document.getElementById("user-card-" + userId);

  if (userCard) {
    userCard.classList.add("visible");
    userCard.style.left = event.pageX + 3 + "px"; 
    userCard.style.top = event.pageY + 3 + "px"; 

    fetchUserDetails(userId, userCard);
  }
}

function hideCard() {
  hideTimeout = setTimeout(() => {
    const userCards = document.querySelectorAll(".user-card");
    userCards.forEach((card) => card.classList.remove("visible"));
  }, 250);
}

function fetchUserDetails(userId, userCard) {
  fetch(`../../../private/fetch-user-details.php?userid=${userId}`)
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        const userNameHover = userCard.querySelector(".user-name_hover");
        const userSchool = userCard.querySelector(".user-school");
        const userBio = userCard.querySelector(".user-bio");
        const profilePicture = userCard.querySelector(".profile-picture");

        userNameHover.textContent = data.name;
        userSchool.textContent = data.university;
        userBio.textContent = data.bio;
        profilePicture.src = data.profile_picture || "../assets/img/default_user.jpg";
      } else {
        console.error("User not found");
      }
    })
    .catch((error) => {
      console.error("Error fetching user details:", error);
    });
}
