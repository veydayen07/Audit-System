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
// function setActiveSidebar(moduleName) {
//   document.querySelectorAll(".sidebar-link").forEach((link) => {
//     const isActive = link.dataset.module === moduleName;
//     link.classList.toggle("text-primary", isActive);
//     link.classList.toggle("font-bold", isActive);
//     link.classList.toggle("border-r-4", isActive);
//     link.classList.toggle("border-primary", isActive);
//     link.classList.toggle("text-secondary", !isActive);
//     if (isActive) {
//       link.classList.remove("opacity-80");
//     } else {
//       link.classList.add("opacity-80");
//     }
//   });
// }

// function renderMainContent(html) {
//   const container = document.getElementById("main-content");
//   container.innerHTML = html;
// }

// async function loadModule(moduleName) {
//   renderMainContent(
//     '<div class="flex-1 overflow-y-auto mt-16 p-margin-mobile md:p-margin-desktop bg-surface-bright flex items-center justify-center text-on-surface-variant">Loading...</div>',
//   );
//   try {
//     const response = await fetch(`${moduleName}.php`, {
//       cache: "no-store",
//     });
//     if (!response.ok) {
//       throw new Error(`HTTP ${response.status}`);
//     }
//     const html = await response.text();
//     renderMainContent(html);
//     if (moduleName === "dashboard") {
//       initDashboardChart();
//     }

//     if (moduleName === "itemClass") {
//       const tryInitItemClass = () => {
//         if (
//           typeof window.initItemClass === "function" &&
//           window.simpleDatatables
//         ) {
//           window.initItemClass();
//         } else {
//           setTimeout(tryInitItemClass, 50);
//         }
//       };
//       tryInitItemClass();
//     }
//   } catch (error) {
//     renderMainContent(
//       `<div class="flex-1 overflow-y-auto mt-16 p-margin-mobile md:p-margin-desktop bg-surface-bright flex items-center justify-center text-error">Tidak bisa memuat halaman. ${error.message}</div>`,
//     );
//   }
// }

// function getCurrentModule() {
//   return window.location.hash.replace("#", "") || "dashboard";
// }

// function loadCurrentRoute() {
//   const moduleName = getCurrentModule();
//   setActiveSidebar(moduleName);
//   loadModule(moduleName);
// }

// document.addEventListener("DOMContentLoaded", function () {
//   document.querySelectorAll(".sidebar-link").forEach((link) => {
//     link.addEventListener("click", function (event) {
//       event.preventDefault();
//       const moduleName = this.dataset.module;
//       if (!moduleName) return;
//       if (getCurrentModule() === moduleName) return;
//       window.location.hash = moduleName;
//     });
//   });

//   window.addEventListener("hashchange", loadCurrentRoute);
//   loadCurrentRoute();
// });
