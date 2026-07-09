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

import htmx from "htmx.org";
import "htmx-ext-preload";
import Alpine from "alpinejs";
import "./components/veloce-nonce-refresh.js";

// Import Stores & Components
import { registerMobileMenuStore } from "./stores/mobileMenuStore.js";
import { registerThemeStore } from "./stores/themeStore.js";
// import { initBlocks } from "./components/initblocks.js";
import { initAnimations } from "./components/animation.js";
import { initToc } from "./components/toc-script.js";

// Global Exposure
window.htmx = htmx;
window.Alpine = Alpine;

// Register Alpine Stores:
// This ensures that even if the page is slow, Alpine knows what the stores are.
registerMobileMenuStore(Alpine);
registerThemeStore(Alpine);

// Initialize
document.addEventListener("DOMContentLoaded", () => {
  // non-alpine fxns first.
  // initBlocks();
  initAnimations();
  initToc();

  // Start Alpine LAST
  Alpine.start();
});

// Enable View Transitions for HTMX content swaps  globally.
htmx.config.globalViewTransitions = false;

// Re-run animations after HTMX content load. BECAUSE HTMX Boost is used.
// If you choose not to use HTMX boost, you can remove this listener and the related HTMX attributes in header.php.
document.addEventListener("htmx:afterOnLoad", () => {
  requestAnimationFrame(() => {
    initAnimations();
    if (document.body.classList.contains("single-post")) {
      initToc();
    }
  });
});

htmx.config.responseHandling = [
  { code: "204", swap: false },
  { code: "409", swap: false, error: true }, // let veloce-nonce-refresh.js handle this
  { code: "[23]..", swap: true },
  { code: "[45]..", swap: true, error: false },
  { code: "...", swap: true },
];

// Ensure there is redirection to 404 page.
document.addEventListener("htmx:responseError", (evt) => {
  if (evt.detail.xhr && evt.detail.xhr.status === 409) return;
  document.dispatchEvent(new Event("htmx:afterSettle"));
});
