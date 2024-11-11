const sidebar = document.getElementById("sidebar");
const content = document.querySelector(".content");

function toggleSidebar() {
  sidebar.classList.toggle("minimized");

  if (sidebar.classList.contains("minimized")) {
    content.style.marginLeft = "80px";
  } else {
    content.style.marginLeft = "250px";
  }
}
