export function updateActiveNavigation() {
  const currentPath = window.location.pathname;

  // Remove trailing slash for comparison
  const normalizedCurrentPath = currentPath.replace(/\/$/, "") || "/";

  // Remove all current-menu-item classes
  document.querySelectorAll(".header-navigation li").forEach((item) => {
    item.classList.remove(
      "current-menu-item",
      "current_page_item",
      "current-menu-ancestor"
    );
  });

  // Add current-menu-item to matching nav item
  document.querySelectorAll(".header-navigation a").forEach((link) => {
    const li = link.closest("li");
    if (!li) return;

    try {
      const linkUrl = new URL(link.href);
      let linkPath = linkUrl.pathname.replace(/\/$/, "") || "/";

      // Exact match
      if (linkPath === normalizedCurrentPath) {
        li.classList.add("current-menu-item");
      }
    } catch (e) {
      console.warn("Invalid URL:", link.href);
    }
  });
}
