import { defineConfig } from "vite";
import tailwindcss from "@tailwindcss/vite";
import { resolve } from "path";
import fullReload from "vite-plugin-full-reload";

export default defineConfig({
  base: "./",

  server: {
    host: "localhost",
    port: 5176, // Change to another port if you like.
    strictPort: true,
    cors: true,
  },

  resolve: {
    alias: {
      "@": resolve("./assets/js"),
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
      output: {
        // Split vendor code away from main application logic
        manualChunks(id) {
          if (id.includes("node_modules")) {
            if (id.includes("alpinejs") || id.includes("@alpinejs")) {
              return "vendor-alpine";
            }
            if (id.includes("swiper")) {
              return "vendor-swiper";
            }
            return "vendor";
          }
        },
      },
    },
  },

  plugins: [tailwindcss(), fullReload(["./**/*.php"])],
});
