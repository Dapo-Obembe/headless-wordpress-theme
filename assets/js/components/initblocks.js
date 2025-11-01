// ACF BLOCKS.
import { initHomePageBlock } from "../../../acf-blocks/homepage/script.js";

export function initBlocks() {
  const blockInitializers = [
    { selector: ".homepage", init: initHomePageBlock },
    // Add more as needed
  ];

  blockInitializers.forEach(({ selector, init }) => {
    if (document.querySelector(selector)) {
      init();
    }
  });
}
