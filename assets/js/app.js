/* 
  From Author(Dapo Obembe): Feel free to remove Swupjs if too complex for you.
  Check https://swup.js.org for more info and guide or consult me here: https://www.dapoobembe.com/contact

*/

import Swup from "swup";
import SwupHeadPlugin from "@swup/head-plugin";
import SwupScriptsPlugin from "@swup/scripts-plugin";

// Import the scripts you need.
import { updateActiveNavigation } from "./components/update-navigation.js";
import { initBlocks } from "./components/initblocks.js";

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
      }),
    ],
  });

  // Prevent FOUC.
  document.documentElement.classList.add("swup-enabled");
  document.documentElement.style.opacity = "";

  // Init custom blocks function on first load
  initBlocks();

  // Call it again after each Swup page transition
  swup.hooks.on("content:replace", () => {
    initBlocks();
  });

  // Update navigation on page change
  swup.hooks.on("page:view", () => {
    updateActiveNavigation();
  });

  updateActiveNavigation();
});
