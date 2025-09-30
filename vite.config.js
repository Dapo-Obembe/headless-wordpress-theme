import { defineConfig } from "vite";
import tailwindcss from "@tailwindcss/vite";
import fs from "fs";
import path from "path";

const pageDir = "./assets/css/pages";
const pageEntries = fs.readdirSync(pageDir).reduce((entries, file) => {
  if (file.endsWith(".css")) {
    const name = path.parse(file).name;
    entries[`pages/${name}`] = path.resolve(pageDir, file);
  }
  return entries;
}, {});

export default defineConfig({
  plugins: [tailwindcss()],
  build: {
    outDir: "dist",
    emptyOutDir: true,
    rollupOptions: {
      input: {
        style: "./assets/css/input.css",
        app: "./assets/js/main.js",
        ...pageEntries,
      },
      output: {
        entryFileNames: "[name].js",
        assetFileNames: (assetInfo) => {
          // keep css grouped by folder
          if (assetInfo.name && assetInfo.name.endsWith(".css")) {
            return "[name][extname]";
          }
          return "[name][extname]";
        },
      },
    },
  },
});
