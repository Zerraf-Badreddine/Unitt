function deleteUser(userId) {
  if (!confirm("Are you sure you want to delete this user?")) {
    return;
  }

  fetch(`users.php?delete_id=${userId}`, {
    method: "GET",
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        alert(data.message);
        window.location.reload();
      } else {
        alert(data.message);
      }
    })
    .catch((error) => {
      alert("Failed to delete user: " + error.message);
    });
}

function banUser(userId) {
  const note = prompt(
    "Enter a reason for banning this user (max 100 characters):"
  );
  if (note === null) return;

  if (note.length > 100) {
    alert("Ban note cannot exceed 100 characters.");
    return;
  }

  const duration = prompt(
    "Enter ban duration in hours (e.g., '24' for 1 day): Leave blank for permanent:"
  );
  if (duration === null) return;

  if (duration && (!/^\d+$/.test(duration) || parseInt(duration) <= 0)) {
    alert("Invalid duration. Please enter a positive number in hours.");
    return;
  }

  fetch("users.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({ action: "ban", userId, note, duration }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        alert(data.message);
        window.location.reload();
      } else {
        alert("Failed to ban user: " + data.message);
      }
    })
    .catch((error) => {
      alert("Failed to ban user: " + error.message);
    });
}

function unbanUser(userId) {
  if (!confirm("Are you sure you want to unban this user?")) {
    return;
  }

  fetch("users.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({ action: "unban", userId }),
  })
    .then((response) => response.text()) // Fetch raw text for debugging
    .then((text) => {
      const data = JSON.parse(text); // Attempt to parse JSON
      if (data.success) {
        alert(data.message);
        window.location.reload();
      } else {
        alert("Failed to unban user: " + data.message);
      }
    })
    .catch((error) => {
      alert("Failed to unban user: " + error.message);
    });
}

function setAdmin(userId) {
  if (!confirm("Are you sure you want to promote this user to admin?")) return;

  fetch("users.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({ action: "setAdmin", userId }),
  })
    .then((response) => response.json())
    .then((data) => {
      alert(data.message);
      if (data.success) window.location.reload();
    })
    .catch((error) => {
      alert("Failed to promote user to admin: " + error.message);
    });
}

function removeAdmin(userId) {
  if (!confirm("Are you sure you want to demote this admin to a normal user?"))
    return;

  fetch("users.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({ action: "removeAdmin", userId }),
  })
    .then((response) => response.json())
    .then((data) => {
      alert(data.message);
      if (data.success) window.location.reload();
    })
    .catch((error) => {
      alert("Failed to demote admin: " + error.message);
    });
}
