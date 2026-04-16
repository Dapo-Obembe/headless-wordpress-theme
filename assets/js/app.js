/* 
  Main JS File: Scripts Importation

  @author Dapo Obembe <https://www.dapoobembe.com>
  @version 1.0.0
  @since 1.0.0

  ADVICE: Use HTMX for partial page updates and Alpine.js for interactivity.
  Happy coding!

*/

import htmx from "htmx.org";
import Alpine from "alpinejs";

// Import Stores & Components
import { registerMobileMenuStore } from "./stores/mobileMenuStore.js";
import { registerThemeStore } from "./stores/themeStore.js";
import { initBlocks } from "./components/initblocks.js";
import { initAnimations } from "./components/animation.js";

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
  initBlocks();
  initAnimations();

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
  });
});
