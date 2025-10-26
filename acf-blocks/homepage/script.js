// acf-blocks/example/script.js

export function initHomePageBlock() {
  console.log("Hello world from home page block");
  alert("Hello from homepage block");
}

// ACF editor support
if (window.acf) {
  window.acf.addAction("render_block_preview/type=homepage", initHomePageBlock);
}
