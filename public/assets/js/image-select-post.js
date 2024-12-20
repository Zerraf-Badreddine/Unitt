const inputFile = document.querySelector("#file");
const imgArea = document.querySelector(".img-area");

imgArea.addEventListener("click", function () {
  inputFile.click();
});

inputFile.addEventListener("change", function () {
  handleMultipleFiles(this.files);
});

imgArea.addEventListener("dragover", (event) => {
  event.preventDefault();
  imgArea.classList.add("active");
  imgArea.dataset.img = "Drop to upload";
});

imgArea.addEventListener("dragleave", () => {
  imgArea.classList.remove("active");
  imgArea.dataset.img = "";
});

imgArea.addEventListener("drop", (event) => {
  event.preventDefault();
  imgArea.classList.remove("active");
  handleMultipleFiles(event.dataTransfer.files);
});

function handleMultipleFiles(files) {
  const fileArray = Array.from(files);
  const mediaError = document.getElementById("mediaError");
  const imgArea = document.querySelector(".img-area");
  const validFiles = [];
  let errorMessage = "";

  fileArray.forEach((file) => {
    if (file.size > 2000000) {
      errorMessage += `${file.name} exceeds the 2MB size limit. `;
    } else if (
      ![
        "image/png",
        "image/jpeg",
        "image/gif",
        "video/mp4",
        "video/webm",
      ].includes(file.type)
    ) {
      errorMessage += `${file.name} is not a supported format. `;
    } else {
      validFiles.push(file);
    }
  });

  if (errorMessage) {
    setError(imgArea, mediaError, errorMessage.trim());
  } else {
    clearError(imgArea, mediaError);
  }

  if (validFiles.length > 0) {
    displayFirstFile(validFiles[0], validFiles.length - 1);
  }
}

function displayFirstFile(file, otherFilesCount) {
  const imgArea = document.querySelector(".img-area");
  const reader = new FileReader();

  reader.onload = () => {
    imgArea.querySelectorAll("img").forEach((img) => img.remove());

    const img = document.createElement("img");
    img.src = reader.result;
    imgArea.appendChild(img);

    const label =
      otherFilesCount > 0
        ? `${file.name} + ${otherFilesCount} file${
            otherFilesCount > 1 ? "s" : ""
          }`
        : file.name;

    imgArea.classList.add("active");
    imgArea.dataset.img = label;
  };

  reader.readAsDataURL(file);
}

function setError(input, errorElement, message) {
  input.classList.add("invalid");
  input.classList.remove("valid");
  errorElement.textContent = message;
  errorElement.style.display = "block";
}

function clearError(input, errorElement) {
  input.classList.remove("invalid");
  input.classList.add("valid");
  errorElement.textContent = "";
  errorElement.style.display = "none";
}
