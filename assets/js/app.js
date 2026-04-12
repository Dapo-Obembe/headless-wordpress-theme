/* 
  From Author(Dapo Obembe): Feel free to remove Swupjs if too complex for you.
  Check https://swup.js.org for more info and guide or consult me here: https://www.dapoobembe.com/contact

*/

import Swup from "swup";
import SwupHeadPlugin from "@swup/head-plugin";
import SwupScriptsPlugin from "@swup/scripts-plugin";

// Import the scripts you need.
import { updateActiveNavigation } from "./components/update-navigation.js";
import { initMobileNav, closeMobileNav } from "./components/mobile-nav.js";
import { initBlocks } from "./components/initblocks.js";
import { initAnimations } from "./components/animation.js";
import { initLightDarkToggle } from "./components/light-dark-toggle.js";

import htmx from "htmx.org";
window.htmx = htmx; // expose globally so WP-rendered HTML can find it

document.addEventListener("DOMContentLoaded", () => {
  const swup = new Swup({
    containers: ["#swup"],
    plugins: [
      new SwupHeadPlugin({
        awaitAssets: true,
        persistAssets: true,
      }),
      new SwupScriptsPlugin({
        head: true,
        body: true,
        ignore: (script) => {
          const src = script.getAttribute("src") || "";
          return (
            src.includes("wp-includes") ||
            src.includes("api-fetch") ||
            src.includes("preferences") ||
            src.includes("data.min.js")
          );
        },
      }),
    ],
  });

  // Prevent FOUC.
  document.documentElement.classList.add("swup-enabled");
  document.documentElement.style.opacity = "";

  // Navigation set up
  function setupNav() {
    initMobileNav();
    closeMobileNav();
    updateActiveNavigation();

    // Close menu on every page change
    document.body.classList.remove("menu-open");
    const mobileNav = document.querySelector(".mobile-nav");
    const menuToggle = document.querySelector(".menu-toggle");

    if (mobileNav) mobileNav.classList.remove("mobile-nav--open");
    if (menuToggle) {
      menuToggle.classList.remove("menu-toggle--open");
      menuToggle.setAttribute("aria-expanded", "false");
    }
  }

  initBlocks();
  initAnimations();
  initLightDarkToggle();
  setupNav();

  // Call functions again after each Swup page transition
  swup.hooks.on("content:replace", () => {
    window.scrollTo(0, 0);
    setupNav();
    initBlocks();
    initAnimations();
    initLightDarkToggle();

    htmx.process(document.body);
  });

  // Close mobile nav when link is clicked
  swup.hooks.on("link:click", () => {});

  // Update navigation on page change
  swup.hooks.on("page:view", () => {
    setupNav();
    initLightDarkToggle();
  });
});
