document.addEventListener("DOMContentLoaded", () => {
    const dotsButtons = document.querySelectorAll(".three-dots-btn");

    dotsButtons.forEach((button) => {
        button.addEventListener("click", (e) => {
            e.stopPropagation();
            const menuPopup = button.nextElementSibling;
            menuPopup.style.display = menuPopup.style.display === "block" ? "none" : "block";
        });
    });

    document.addEventListener("click", () => {
        const openMenus = document.querySelectorAll(".menu-popup");
        openMenus.forEach((menu) => {
            menu.style.display = "none";
        });
    });
});
