// Modal Selectors
const editModal = document.getElementById("editModal");
const deleteModal = document.getElementById("deleteModal");
const closeButtons = document.querySelectorAll(".close-modal");

// Edit Modal Fields
const editNameInput = document.getElementById("edit_class_name");
const editPrioritySelect = document.getElementById("edit_priority");

// Delete Modal Fields
const deleteClassNameDisplay = document.getElementById("deleteClassName");

// Utility: Show/Hide Modal
function toggleModal(modal, show = true) {
  if (show) {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.body.style.overflow = "hidden";
  } else {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
    document.body.style.overflow = "";
  }
}

// Event Delegation for Table Actions
document.querySelector("tbody").addEventListener("click", (e) => {
  const editBtn = e.target.closest(".edit-btn");
  const deleteBtn = e.target.closest(".delete-btn");
  const row = e.target.closest("tr");

  if (editBtn && row) {
    const name = row.getAttribute("data-name");
    const priority = row.getAttribute("data-priority");
    editNameInput.value = name;
    editPrioritySelect.value = priority;
    toggleModal(editModal, true);
  }

  if (deleteBtn && row) {
    const name = row.getAttribute("data-name");
    deleteClassNameDisplay.textContent = name;
    toggleModal(deleteModal, true);
  }
});

// Close buttons logic
closeButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    toggleModal(editModal, false);
    toggleModal(deleteModal, false);
  });
});

// Close on backdrop click
window.addEventListener("click", (e) => {
  if (e.target === editModal) toggleModal(editModal, false);
  if (e.target === deleteModal) toggleModal(deleteModal, false);
});

// Micro-interactions for form focus (Main Form & Modal)
const inputs = document.querySelectorAll("input, select");
inputs.forEach((input) => {
  input.addEventListener("focus", () => {
    const label = input.parentElement.querySelector("label");
    if (label) label.classList.add("text-primary");
  });
  input.addEventListener("blur", () => {
    const label = input.parentElement.querySelector("label");
    if (label) label.classList.remove("text-primary");
  });
});

// Button feedback
const actionBtns = document.querySelectorAll(
  'button[type="submit"], .bg-error',
);
actionBtns.forEach((btn) => {
  btn.addEventListener("mousedown", () => {
    btn.style.transform = "scale(0.98)";
  });
  btn.addEventListener("mouseup", () => {
    btn.style.transform = "scale(1)";
  });
});
