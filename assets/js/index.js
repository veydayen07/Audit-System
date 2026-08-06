function toggleDropdown(id, button) {
  const content = document.getElementById(id);
  const icon = button.querySelector('[data-icon="expand_more"]');

  // Close other dropdowns
  const allDropdowns = document.querySelectorAll(".dropdown-content");
  allDropdowns.forEach((dropdown) => {
    if (dropdown.id !== id) {
      dropdown.classList.remove("show");
      const btn = dropdown.previousElementSibling;
      if (btn && btn.querySelector('[data-icon="expand_more"]')) {
        btn
          .querySelector('[data-icon="expand_more"]')
          .classList.remove("rotate-180");
      }
    }
  });

  // Toggle current dropdown
  const isShown = content.classList.toggle("show");
  if (icon) {
    icon.classList.toggle("rotate-180", isShown);
  }
}

function setActiveSidebar(moduleName) {
  document.querySelectorAll(".sidebar-link").forEach((link) => {
    const isActive = link.dataset.module === moduleName;
    link.classList.toggle("text-primary", isActive);
    link.classList.toggle("font-bold", isActive);
    link.classList.toggle("border-r-4", isActive);
    link.classList.toggle("border-primary", isActive);
    link.classList.toggle("text-secondary", !isActive);
    if (isActive) {
      link.classList.remove("opacity-80");
      // Auto expand parent dropdown if inside masterDataDropdown
      const parentDropdown = link.closest(".dropdown-content");
      if (parentDropdown) {
        parentDropdown.classList.add("show");
        const btn = parentDropdown.previousElementSibling;
        if (btn && btn.querySelector('[data-icon="expand_more"]')) {
          btn.querySelector('[data-icon="expand_more"]').classList.add("rotate-180");
        }
      }
    } else {
      link.classList.add("opacity-80");
    }
  });
}

function setActiveHeader(moduleName) {
  document.querySelectorAll(".header-link").forEach((link) => {
    const isActive = link.dataset.headerLink === moduleName;
    if (isActive) {
      link.classList.add("text-primary", "font-bold");
      link.classList.remove("text-on-surface-variant");
      link.style.borderBottom = "2px solid var(--color-primary, #00288e)";
      link.style.paddingBottom = "2px";
    } else {
      link.classList.remove("text-primary", "font-bold");
      link.classList.add("text-on-surface-variant");
      link.style.borderBottom = "";
      link.style.paddingBottom = "";
    }
  });
}

document.addEventListener("DOMContentLoaded", function () {
  const urlParams = new URLSearchParams(window.location.search);
  const page = urlParams.get("page") || "dashboard";
  setActiveSidebar(page);
  setActiveHeader(page);
});
