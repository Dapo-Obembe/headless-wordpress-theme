/**
 * Mobile nav JS
 */

export function initMobileNav() {
  const menuToggle = document.querySelector(".menu-toggle, .menu-toggle-light");
  const mobileNavContainer = document.querySelector(".mobile-nav");

  // Return if either of the elements isn't present.
  if (!menuToggle || !mobileNavContainer) return;

  menuToggle.addEventListener("click", () => {
    const expanded =
      menuToggle.getAttribute("aria-expanded") === "true" || false;

    // Toggle body class for menu state
    document.body.classList.toggle("menu-open");

    // Toggle aria-expanded attribute
    menuToggle.setAttribute("aria-expanded", !expanded);

    // Toggle mobile nav visibility and sliding animation
    mobileNavContainer.hidden = !mobileNavContainer.hidden;
    mobileNavContainer.classList.toggle("mobile-nav--open");

    // Toggle menu toggle icon state
    menuToggle.classList.toggle("menu-toggle--open");
  });
}

// Export function to close mobile nav
export function closeMobileNav() {
  const menuToggle = document.querySelector(".menu-toggle");
  const mobileNavContainer = document.querySelector(".mobile-nav");

  if (!menuToggle || !mobileNavContainer) return;

  // Remove all open states
  document.body.classList.remove("menu-open");
  mobileNavContainer.classList.remove("mobile-nav--open");
  menuToggle.classList.remove("menu-toggle--open");
  menuToggle.setAttribute("aria-expanded", "false");
}
