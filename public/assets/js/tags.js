function filterTags() {
  const tagSearch = document.getElementById("tagSearch").value.trim();

  if (!tagSearch) {
    clearSuggestions();
    return;
  }

  fetchTagsFromDatabase(tagSearch).then((tags) => {
    displayTagSuggestions(tags, tagSearch);
  });
}

function fetchTagsFromDatabase(tag) {
  const url = `http://localhost/Unitt/private/fetch-tags.php?tag=${encodeURIComponent(
    tag
  )}`;

  return fetch(url)
    .then((response) => {
      if (!response.ok) {
        throw new Error("Error fetching tags from the database.");
      }
      return response.json();
    })
    .catch((error) => {
      console.error("Error:", error);
      throw error;
    });
}

function displayTagSuggestions(tags, searchTerm) {
  const suggestionsContainer = document.getElementById("suggestionsContainer");
  suggestionsContainer.innerHTML = "";

  tags.forEach((tag) => {
    const tagElement = document.createElement("div");
    tagElement.classList.add("tag-suggestion");
    tagElement.textContent = tag;

    tagElement.addEventListener("click", () => {
      addTag(tag);
    });

    suggestionsContainer.appendChild(tagElement);
  });

  if (tags.length === 0) {
    const noResultMessage = document.createElement("div");
    noResultMessage.textContent = `Press "Enter" to add '${searchTerm}' as a new tag.`;
    suggestionsContainer.appendChild(noResultMessage);
  }
}

function addTag(tag) {
  const tagsInput = document.getElementById("tagsInput");
  const existingTags = tagsInput.value
    .split(",")
    .map((t) => t.trim())
    .filter(Boolean);

  if (!existingTags.includes(tag)) {
    existingTags.push(tag);
    tagsInput.value = existingTags.join(",");
    renderTagElements(existingTags);
  }
  clearSuggestions();
}

function removeTag(tag) {
  const tagsInput = document.getElementById("tagsInput");
  let existingTags = tagsInput.value
    .split(",")
    .map((t) => t.trim())
    .filter(Boolean);

  existingTags = existingTags.filter((t) => t !== tag);

  tagsInput.value = existingTags.join(",");
  renderTagElements(existingTags);
}

function clearSuggestions() {
  const suggestionsContainer = document.getElementById("suggestionsContainer");
  suggestionsContainer.innerHTML = "";
}

function renderTagElements(tags) {
  const tagSearchContainer = document.querySelector(".tags-container");
  const tagElements = tagSearchContainer.querySelectorAll(".tag-element");
  tagElements.forEach((el) => el.remove());

  tags.forEach((tag) => {
    const newTagElement = document.createElement("div");
    newTagElement.classList.add("tag-element");
    newTagElement.textContent = tag;

    newTagElement.addEventListener("click", () => {
      removeTag(tag);
    });

    tagSearchContainer.appendChild(newTagElement);
  });
}

document.getElementById("tagSearch").addEventListener("keydown", (event) => {
  if (event.key === "Enter") {
    event.preventDefault();
    const searchTerm = document.getElementById("tagSearch").value.trim();

    if (searchTerm) {
      addTag(searchTerm);
    }
  }
});

function toggleInput(type) {
  const textGroup = document.getElementById("textContentGroup");
  const linkGroup = document.getElementById("linkContentGroup");
  const mediaGroup = document.getElementById("mediaContentGroup");

  textGroup.style.display = type === "text" ? "block" : "none";
  linkGroup.style.display = type === "link" ? "block" : "none";
  mediaGroup.style.display = type === "media" ? "block" : "none";

  document
    .getElementById("textButton")
    .classList.toggle("active", type === "text");
  document
    .getElementById("linkButton")
    .classList.toggle("active", type === "link");
  document
    .getElementById("mediaButton")
    .classList.toggle("active", type === "media");
}
