const usernameDivs = document.querySelectorAll(".username");
const userCard = document.getElementById("user-card");

usernameDivs.forEach((usernameDiv) => {
  usernameDiv.addEventListener("mouseenter", (event) => {
    showCard(event, usernameDiv);
  });

  usernameDiv.addEventListener("mouseleave", hideCard);
});
userCard.addEventListener("mouseleave", hideCard);

let hideTimeout;

function showCard(event, usernameDiv) {
  clearTimeout(hideTimeout);
  userCard.classList.add("visible");
  userCard.style.left = event.pageX + 3 + "px";
  userCard.style.top = event.pageY + 3 + "px";

  const userName = usernameDiv.getAttribute("data-user-name");
  fetchUserDetails(userName);
}

function hideCard() {
  hideTimeout = setTimeout(() => {
    userCard.classList.remove("visible");
  }, 250);
}

function fetchUserDetails(userName) {
  const [firstName, lastName] = userName.split(" ");
  fetch(`../../../private/fetch-user-details.php?fname=${firstName}&lname=${lastName}`)
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        document.getElementById("user-name_hover").textContent = data.name;
        document.getElementById("user-school").textContent = data.university;
        document.getElementById("user-bio").textContent = data.bio;

        const profilePicture = document.getElementById("profile-picture");
        profilePicture.src = data.profile_picture
          ? data.profile_picture
          : "../assets/img/default_user.jpg";
      } else {
        console.error("User not found");
      }
    })
    .catch((error) => {
      console.error("Error fetching user details:", error);
    });
}
