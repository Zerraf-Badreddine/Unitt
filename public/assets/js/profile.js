document.addEventListener("DOMContentLoaded", () => {

//copy the url of the page
const copyUrl = document.querySelector(".share-profile");

// Add a click event listener to the div
copyUrl.addEventListener("click", function () {
    // Get the current page URL
    const pageUrl = window.location.href;

    // Copy the URL to the clipboard
    navigator.clipboard.writeText(pageUrl)
        .then(() => {
            alert("URL copied to clipboard: " + pageUrl);
        })
        .catch(err => {
            console.error("Failed to copy URL: ", err);
        });
});


//report user
const reportModal = document.getElementById("reportModalUser");
const modalContentForm = document.querySelector(".modal-content form");
const reportUser = document.querySelector(".report-user");
reportUser.addEventListener('click' , ()=>{
    reportModal.style.display = "flex";
    modalContentForm.setAttribute("action" , "");
    modalContentForm.querySelector("input[type='hidden']").setAttribute("name" , "userReport");
})

});
