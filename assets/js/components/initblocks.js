// ACF BLOCKS.
import { initHomePageBlock } from "../../../acf-blocks/homepage/script.js";

export function initBlocks() {
  // Check if blocks exist on the page before initializing
  if (document.querySelector(".homepage")) {
    initHomePageBlock();
  }

  // Add other block initializations here
  // if (document.querySelector('[data-block="another-block"]')) {
  //   initAnotherBlock();
  // }
}
