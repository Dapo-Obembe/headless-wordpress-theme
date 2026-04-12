/**
 * Mobile nav JS
 */

export const registerMobileMenuStore = (Alpine) => {
  Alpine.store("mobileMenu", {
    open: false,

    toggle() {
      this.open = !this.open;
      document.body.style.overflow = this.open ? "hidden" : "";

      // Optional: Dispatch a custom event for other tools (like HTMX or Swup to listen to) if you'll use them.
      if (this.open) {
        document.dispatchEvent(new CustomEvent("menu-opened"));
      }
    },

    close() {
      this.open = false;
      document.body.style.overflow = "";
    },
  });

  // Close the menu on HTMX navigation (if using HTMX for partial page updates)
  document.addEventListener("htmx:afterRequest", () => {
    Alpine.store("mobileMenu").close();
  });
};
