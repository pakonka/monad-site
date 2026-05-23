function initDropdown() {
  const dropdowns = document.querySelectorAll(".has-dropdown");

  dropdowns.forEach((dropdown) => {
    const submenu = dropdown.querySelector(".sub-menu");

    dropdown.addEventListener("mouseenter", () => {
      submenu.classList.remove("show-top", "show-bottom");

      const rect = dropdown.getBoundingClientRect();
      const submenuHeight = submenu.offsetHeight;

      const spaceAbove = rect.top;

      if (spaceAbove > submenuHeight + 30) {
        submenu.classList.add("show-top");
      } else {
        submenu.classList.add("show-bottom");
      }
    });
  });
}
