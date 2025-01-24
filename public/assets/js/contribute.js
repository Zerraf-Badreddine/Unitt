function scrollToFrame() {
    const frame2 = document.querySelector('#frame-2');
    const frame2Rect = frame2.getBoundingClientRect();
    const offset = 50;
    const frame2ScrollPosition = frame2Rect.top + window.scrollY - (window.innerHeight / 2) + (frame2Rect.height / 2) + 0;
    
    window.scrollTo({
        top: frame2ScrollPosition,
        behavior: 'smooth'
    });
}

const fileInput = document.getElementById('file-input');
const fileName = document.querySelector('.file-name');

fileInput.addEventListener('change', function () {
  fileName.textContent = fileInput.files.length > 0
    ? fileInput.files[0].name
    : 'No file chosen';
});



document.addEventListener('DOMContentLoaded', function() {
    const universitySelect = document.getElementById('university');
    
    const yearSelect = document.getElementById('year');
    const moduleSelect = document.getElementById('module'); // New module dropdown

    universitySelect.addEventListener('change', function() {
        const selectedUniversity = this.value;

        // Reset year and module dropdowns
        yearSelect.innerHTML = '<option value="">Select Year</option>';
        moduleSelect.innerHTML = '<option value="">Select Module</option>';

        if (selectedUniversity) {
            const formData = new FormData();
            formData.append('university', selectedUniversity);
            fetch('./get_years.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(years => {
                // Populate year dropdown with received data
                years.forEach(year => {
                    const option = document.createElement('option');
                    option.value = year;
                    option.textContent = year;
                    yearSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error fetching years:', error);
                yearSelect.innerHTML = '<option value="">Error loading years</option>';
            });
        }
    });

    yearSelect.addEventListener('change', function() {
        const selectedYear = this.value;

        // Reset module dropdown
        moduleSelect.innerHTML = '<option value="">Select Module</option>';

        if (selectedYear) {
            // Create form data for the request
            const formData = new FormData();
            formData.append('year', selectedYear);

            // Make AJAX request to get modules
            fetch('./get_modules.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(modules => {
                // Populate module dropdown with received data
                modules.forEach(module => {
                    const option = document.createElement('option');
                    option.value = module;
                    option.textContent = module;
                    moduleSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error fetching modules:', error);
                moduleSelect.innerHTML = '<option value="">Error loading modules</option>';
            });
        }
    });
});

// Function to show the popup and add background blur
function showPopup() {
    const popup = document.querySelector(".upload-succeed");
    const blurBackground = document.querySelector(".background-blur");
    popup.classList.add("upload-popup-show");
    blurBackground.classList.add("background-blur-show");
    document.body.style.overflow = 'hidden';

  }
  
  function showPopupFail() {
    const popup = document.querySelector(".upload-fails");
    const blurBackground = document.querySelector(".background-blur");
    popup.classList.add("upload-popup-show");
    blurBackground.classList.add("background-blur-show");
    document.body.style.overflow = 'hidden';
  }
  
  function closePopup() {
    const popup = document.querySelector(".upload-succeed");
    const blurBackground = document.querySelector(".background-blur");
    const form = document.querySelector(".upload-form");
    popup.classList.remove("upload-popup-show");
    blurBackground.classList.remove("background-blur-show");
    console.log("Popup closed");
    document.body.style.overflow = '';
    form.reset();
    const uploadStatus = document.getElementById('uploadStatus');
    uploadStatus.textContent = '';

  }
  
  function closePopupFail() {
    const popup = document.querySelector(".upload-fails");
    const blurBackground = document.querySelector(".background-blur");
    const form = document.querySelector(".upload-form");
    popup.classList.remove("upload-popup-show");
    blurBackground.classList.remove("background-blur-show");
    document.body.style.overflow = '';
    console.log("Popup closed");
    form.reset();
    const uploadStatus = document.getElementById('uploadStatus');
    uploadStatus.textContent = '';
  }
  
  document.querySelector(".close-popup").addEventListener("click", () => {
    closePopup();
  });
  
  document.querySelector(".close-fail-popup").addEventListener("click", () => {
    closePopupFail();
  });




  document.querySelector('.upload-form').addEventListener('submit', function(e) {
    e.preventDefault();

    // Reset previous error states
    this.querySelectorAll('.error-highlight').forEach(el => {
        el.classList.remove('error-highlight');
    });

    // Validation
    const requiredFields = this.querySelectorAll('[required]');
    let isValid = true;

    requiredFields.forEach(field => {
        const isSelect = field.tagName === 'SELECT';
        if (!field.value || field.value.trim() === '' || (isSelect && field.value === '')) {
            field.classList.add('error-highlight');
            isValid = false;
        }
    });
    

    // File input special validation
    const fileInput = document.getElementById('file-input');
    if (!fileInput.files.length) {
        fileInput.classList.add('error-highlight');
        isValid = false;
    }

    // Stop if invalid
    if (!isValid) {
        return;
    }

    // Proceed with form submission logic...
    const formData = new FormData(this);
    const uploadSpinner = document.getElementById('uploadSpinner');
    const uploadStatus = document.getElementById('uploadStatus');

    uploadSpinner.style.display = 'inline-block';
    uploadStatus.style.display = 'none';

    fetch('./contribute_submission.php', {
        method: 'POST',
        body: formData,
    })
    .then(response => response.json())
    .then(data => {
        uploadSpinner.style.display = 'none';
        uploadStatus.style.display = 'block';
        
        if (data.success) {
            uploadStatus.textContent = 'Upload successful!';
            showPopup();
        } else {
            uploadStatus.textContent = 'Error: ' + data.error;
            showPopupFail();
        }
    })
    .catch(error => {
        uploadSpinner.style.display = 'none';
        uploadStatus.style.display = 'block';
        uploadStatus.textContent = 'An error occurred: ' + error.message;
    });
});

// Add CSS to highlight errors
const style = document.createElement('style');
style.textContent = `
    .error-highlight {
        border: 2px solid red !important;
    }
`;
document.head.appendChild(style);

// Remove error highlight when user interacts
document.querySelector('.upload-form').addEventListener('input', function(e) {
    if (e.target.classList.contains('error-highlight')) {
        e.target.classList.remove('error-highlight');
    }
});