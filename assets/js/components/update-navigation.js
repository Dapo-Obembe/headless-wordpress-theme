export function updateActiveNavigation() {
  const currentPath = window.location.pathname;
  const normalizedCurrentPath = normalizePath(currentPath);

  document.querySelectorAll(".header-navigation li").forEach((item) => {
    item.classList.remove(
      "current-menu-item",
      "current_page_item",
      "current-menu-ancestor",
      "current_page_parent"
    );
  });

  document.querySelectorAll(".header-navigation a").forEach((link) => {
    const li = link.closest("li");
    if (!li) return;

    try {
      const linkUrl = new URL(link.href, window.location.origin);
      if (
        linkUrl.origin === window.location.origin &&
        normalizePath(linkUrl.pathname) === normalizedCurrentPath
      ) {
        li.classList.add("current-menu-item", "current_page_item");
      }
    } catch {
      console.warn("Invalid URL:", link.href);
    }
  });
}

function normalizePath(path) {
  return path.replace(/\/+$/, "") || "/";
}
