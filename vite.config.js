import { defineConfig } from "vite";
import tailwindcss from "@tailwindcss/vite";
import { resolve } from "path";
import fullReload from "vite-plugin-full-reload";

export default defineConfig({
  base: "./",

  server: {
    host: "localhost",
    port: 5173, // Change to another port if you like.
    strictPort: true,
    cors: true,
  },

  resolve: {
    alias: {
      "@": resolve("./assets"),
    },
  },

  build: {
    outDir: resolve("./dist"),
    manifest: true,
    rollupOptions: {
      input: {
        app: resolve("./assets/js/app.js"),
        style: resolve("./assets/css/input.css"),
      },
    },
  },

  plugins: [tailwindcss(), fullReload(["./**/*.php"])],
});
