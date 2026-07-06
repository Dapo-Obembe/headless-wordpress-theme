export function initToc() {
  const tocContainer = document.querySelector(".native-toc");
  const tocLinks = document.querySelectorAll(".toc-link");
  const headings = document.querySelectorAll("h2[id], h3[id], h4[id]");

  if (tocLinks.length === 0 || headings.length === 0) return;

  // Intersection Observer configuration
  const observerOptions = {
    root: null,
    rootMargin: "0px 0px -80% 0px", // Triggers when heading is in the top 20% of screen
    threshold: 0,
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        // Remove active class from all links
        tocLinks.forEach((link) => link.classList.remove("active"));

        // Add active class to the currently visible section
        const activeId = entry.target.getAttribute("id");
        const activeLink = document.querySelector(
          `.toc-link[href="#${activeId}"]`,
        );
        if (activeLink) {
          activeLink.classList.add("active");
        }
      }
    });
  }, observerOptions);

  // Observe all H2s
  headings.forEach((heading) => observer.observe(heading));

  // Close the ToC on link click, then let the native anchor scroll happen
  tocLinks.forEach((link) => {
    link.addEventListener("click", () => {
      if (tocContainer) {
        tocContainer.open = false;
      }
    });
  });
}
