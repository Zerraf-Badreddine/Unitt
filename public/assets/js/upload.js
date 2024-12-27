const choose = document.querySelector("#choose-file");
const file = document.querySelector("#file");
choose.addEventListener('click', () => {
    file.click();
});

file.addEventListener('change', () => {
    choose.parentElement.innerHTML = file.files[0].name;
})