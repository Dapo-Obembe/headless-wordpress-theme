import { defineConfig } from "vite";
import tailwindcss from "@tailwindcss/vite";
import { resolve } from "path";

export default defineConfig({
  base: "./",

  server: {
    host: "localhost",
    port: 5175,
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
      },
    },
  },

  plugins: [tailwindcss()],
});
