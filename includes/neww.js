function addNote() {
  const noteInput = document.getElementById("noteInput");
  const notesContainer = document.getElementById("notesContainer");

  if (noteInput.value.trim() === "") {
    alert("Please write something!");
    return;
  }

  const noteDiv = document.createElement("div");
  noteDiv.className = "note";
  noteDiv.innerHTML = `
    <span>${noteInput.value}</span>
    <button onclick="deleteNote(this)">Delete</button>
  `;

  notesContainer.appendChild(noteDiv);
  noteInput.value = "";
}

function deleteNote(button) {
  button.parentElement.remove();
}
