// Import the main css.
import "@/css/input.css";

import Swup from "swup";
import SwupHeadPlugin from "@swup/head-plugin";
import SwupScriptsPlugin from "@swup/scripts-plugin";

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
    ],
  });

  // Call your custom blocks function on first load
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
