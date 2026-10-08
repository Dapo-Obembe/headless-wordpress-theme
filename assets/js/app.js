/* 
  Main JS File: Scripts Importation

  @author Dapo Obembe <https://www.dapoobembe.com>
  @version 1.0.0
  @since 1.0.0

  ADVICE: Use HTMX for partial page updates, AJAX calls and Alpine.js for interactivity.
          If you only need HTMX for some certain pages, you will need to import on those pages
          for performance enhancement. 

          You can ask me how or use AI.

  Happy coding!

*/

window.veloceNonce = window.veloceConfig?.nonce ?? null;

import Alpine from "alpinejs";
import collapse from "@alpinejs/collapse";
import "./components/veloce-nonce-refresh.js";

// Import Stores & Components that are global.
import { registerMobileMenuStore } from "./stores/mobileMenuStore.js";
import { registerThemeStore } from "@/stores/themeStore.js";
import { initAnimations } from "@/components/animation.js";

//import { observeInViewport } from "./utils/observeInViewport.js";
/**
 * HOW TO USE THE observeInViewport()
 * Assuming you have a section with .project-swiper class:
 * 
 * observeInViewport(
    ".projects-swiper",
    async () => {
      const { initProjectSwipper } = await import("./components/projectSlider.js");
      initProjectSwipper();
    },
    { rootMargin: "200px" } // start loading slightly before it's fully in view
  );

  You can also still go further by conditionally using it on pages
 */
// Global Exposure
window.Alpine = Alpine;

// Register Alpine Stores:
// This ensures that even if the page is slow, Alpine knows what the stores are.
registerMobileMenuStore(Alpine);
registerThemeStore(Alpine);

Alpine.plugin(collapse);

// Dynamic Scripts importation.
const initToc = async () => {
  if (document.body.classList.contains("single-post")) {
    const { initToc } = await import("./components/toc-script.js");
    initToc();
  }
};

// Initialize
document.addEventListener("DOMContentLoaded", () => {
  // non-alpine fxns first.
  initAnimations();
  initToc();

  // Start Alpine LAST
  Alpine.start();
});

// Enable View Transitions for HTMX content swaps  globally.
if (window.htmx) {
  window.htmx.config.globalViewTransitions = false;
  window.htmx.config.responseHandling = [
    { code: "204", swap: false },
    { code: "409", swap: false, error: true }, // let veloce-nonce-refresh.js handle this
    { code: "[23]..", swap: true },
    { code: "[45]..", swap: true, error: false },
    { code: "...", swap: true },
  ];
}

// Re-run animations after HTMX content load. BECAUSE HTMX Boost is used.
// If you choose not to use HTMX boost, you can remove this listener and the related HTMX attributes in header.php.
document.addEventListener("htmx:afterOnLoad", () => {
  requestAnimationFrame(() => {
    initAnimations();
    initToc();
  });
});

// Show Loader
document.addEventListener("htmx:beforeRequest", (event) => {
  const path = event.detail.requestConfig?.path || "";
  if (!path) {
    window.dispatchEvent(new CustomEvent("show-loader"));
  }
});

document.addEventListener("htmx:afterSettle", () => {
  window.dispatchEvent(new CustomEvent("hide-loader"));
});

// Page transition with indicator
document.addEventListener("click", (event) => {
  const link = event.target.closest("a");

  if (!link || !link.href) return;

  if (
    link.target === "_blank" ||
    link.host !== window.location.host ||
    link.href.startsWith("mailto:")
  )
    return;

  window.dispatchEvent(new CustomEvent("show-loader"));
});

// BFCache handling
window.addEventListener("pageshow", (event) => {
  if (event.persisted) {
    window.dispatchEvent(new CustomEvent("hide-loader"));
  }
});

document.addEventListener("htmx:responseError", (evt) => {
  if (evt.detail.xhr && evt.detail.xhr.status === 409) return;
  document.dispatchEvent(new Event("htmx:afterSettle"));
});
