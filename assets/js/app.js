/* 
  Main JS File: Scripts Importation

  @author Dapo Obembe <https://www.dapoobembe.com>
  @version 1.0.0
  @since 1.0.0

  ADVICE: Use HTMX for partial page updates, AJAX calls and Alpine.js for interactivity.
          I used htmx for the SPA-like feature. Feel free to remove if you don't want.

  Happy coding!

*/

window.veloceNonce = window.veloceConfig?.nonce ?? null;

import Alpine from "alpinejs";
import collapse from "@alpinejs/collapse";
import "./components/veloce-nonce-refresh.js";

// Import Stores & Components that are global.
import { registerMobileMenuStore } from "./stores/mobileMenuStore.js";
import { registerThemeStore } from "@/stores/themeStore.js";
import { updateActiveNavigation } from "@/components/update-navigation.js";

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

// Reveal animation script.
const initRevealAnimation = async () => {
  if (document.body.classList.contains("editor-styles-wrapper")) return;
  // Nothing to animate on this page? Skip the import entirely.
  if (!document.querySelector('[class*="reveal"]')) return;

  try {
    const { revealAnimation } = await import("./components/reveal.js");
    revealAnimation();
  } catch (err) {
    // Chunk failed to load: show everything instead of leaving it hidden.
    document
      .querySelectorAll('[class*="reveal"]')
      .forEach((el) => el.classList.add("is-visible"));
  }
};

// Dynamic Scripts importation.
const initToc = async () => {
  if (document.body.classList.contains("single-post")) {
    const { initToc } = await import("./components/toc-script.js");
    initToc();
  }
};

// Page-specific script because of the SPA effect.
Alpine.data("heavyPageLogic", () => ({
  isLoading: true,
  async init() {
    try {
      // Vite automatically splits this into a separate chunk in dist/
      const heavyModule = await import("./components/heavy-module.js");
      heavyModule.initChart();
      this.isLoading = false;
    } catch (error) {
      console.error("Failed to load chunk", error);
    }
  },
}));

// Initialize
document.addEventListener("DOMContentLoaded", () => {
  // non-alpine fxns first.
  initRevealAnimation();
  initToc();
  updateActiveNavigation();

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
    initRevealAnimation();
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

document.addEventListener("htmx:beforeHeadMerge", () => {
  document.head
    .querySelectorAll(
      '#velocewp-styles-css, style[data-vite-dev-id*="/assets/css/"]',
    )
    .forEach((style) => style.setAttribute("hx-preserve", "true"));
});

document.addEventListener("htmx:responseError", (evt) => {
  if (evt.detail.xhr && evt.detail.xhr.status === 409) return;
  document.dispatchEvent(new Event("htmx:afterSettle"));
});

document.body.addEventListener("htmx:beforeSwap", function (event) {
  const xhr = event.detail.xhr;

  // Target HTTP client/server errors (400+)
  if (xhr.status >= 400) {
    // Prevent HTMX from injecting WordPress JSON into your HTML container
    event.detail.shouldSwap = false;

    // Tell HTMX the error is "handled" so it doesn't halt the event lifecycle
    event.detail.isError = false;

    // Extract the native WordPress REST API message
    let errorMessage = "Something went wrong. Please try again.";

    if (xhr.status === 429) {
      errorMessage = "You are doing that too fast. Please wait a moment.";
    } else if (xhr.status === 403) {
      errorMessage =
        "Your session expired or is invalid. Please refresh the page.";
    } else {
      try {
        // Parse the WP REST API JSON payload {"code": "...", "message": "..."}
        const response = JSON.parse(xhr.responseText);
        if (response.message) {
          errorMessage = response.message;
        }
      } catch (e) {
        // Failsafe in case WP throws a fatal PHP error (HTML instead of JSON)
        console.error("Failed to parse WP error response:", xhr.responseText);
      }
    }

    // 4. Trigger the Alpine.js toast notification
    window.dispatchEvent(
      new CustomEvent("show-toast", {
        detail: { message: errorMessage, type: "error" },
      }),
    );

    // 5. CRITICAL: Force the global loading bar and button spinners to stop
    // Because we aborted the swap, htmx:afterSettle might not fire properly
    window.dispatchEvent(new CustomEvent("hide-loader"));

    // If you are using Alpine's htmx-indicator class on the submit button,
    // dispatching htmx:afterRequest manually resets the button state
    event.target.dispatchEvent(
      new Event("htmx:afterRequest", { bubbles: true }),
    );
  }
});

// Automatically update WordPress native menu active states on HTMX navigation
document.addEventListener("htmx:pushedIntoHistory", updateActiveNavigation);
document.addEventListener("htmx:historyRestore", updateActiveNavigation);
window.addEventListener("popstate", updateActiveNavigation);
