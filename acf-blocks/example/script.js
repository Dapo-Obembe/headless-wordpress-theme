export function initExampleBlock() {
  console.log("Hello world from example block");
}

if (window.acf) {
  window.acf.addAction("render_block_preview/type=example", initExampleBlock);
}
