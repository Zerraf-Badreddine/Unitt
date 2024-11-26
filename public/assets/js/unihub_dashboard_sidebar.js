const toggleButton = document.getElementById('toggle-btn')
const sidebar = document.getElementById('sidebar')

function toggleSidebar(){
  sidebar.classList.toggle('close')
  toggleButton.classList.toggle('rotate')

  closeAllSubMenus()
}

function toggleSubMenu(button){

  if(!button.nextElementSibling.classList.contains('show')){
    closeAllSubMenus()
  }

  button.nextElementSibling.classList.toggle('show')
  button.classList.toggle('rotate')

  if(sidebar.classList.contains('close')){
    sidebar.classList.toggle('close')
    toggleButton.classList.toggle('rotate')
  }
}

function closeAllSubMenus(){
  Array.from(sidebar.getElementsByClassName('show')).forEach(ul => {
    ul.classList.remove('show')
    ul.previousElementSibling.classList.remove('rotate')
  })
}


function openPopup() {
  const modal = document.getElementById('university-popup');
  modal.style.display = 'block';
  modal.querySelector('.close-button').focus(); // Focus on close button
}

document.addEventListener('keydown', function(event) {
  if (event.key === 'Escape') {
    closePopup();
  }
});


function closePopup() {
  document.getElementById('university-popup').style.display = 'none';
}

function selectUniversity(universityName) {
  document.querySelector('main div h2').textContent = `Selected: ${universityName}`;
  closePopup();
}


document.querySelector('.my-button').addEventListener('click', function () {
  const form_popup = document.querySelector('.form-container');
  const file_popup = document.querySelector('.file-form-container');
  const blur = document.querySelector('.background-blur');
  form_popup.classList.toggle('show-upload-form-popup');
  file_popup.classList.toggle('show-inline-block');
  blur.classList.toggle('background-blur-show');
;})