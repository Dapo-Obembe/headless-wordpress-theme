import fs from "fs";
import archiver from "archiver";

console.log("Starting theme packaging process...");

// Define the name of the output zip file and theme folder
const themeName = "theme-slug";
const outputFileName = `${themeName}.zip`;
const output = fs.createWriteStream(outputFileName);
const archive = archiver("zip", { zlib: { level: 9 } });

// This should be a complete list of what WordPress needs.
const filesToInclude = [
  "style.css",
  "index.php",
  "front-page.php",
  "header.php",
  "footer.php",
  "functions.php",
  "single.php",
  "page.php",
  "archive.php",
  "category.php",
  "search.php",
  "sidebar.php",
  "404.php",
  "comments.php",
  "screenshot.png",
  "readme.txt",
  "assets/fonts/",
  "assets/images/",
  "assets/icons/",
  "dist/",
  "inc/",
  "templates/",
  "template-parts/",
  "acf-blocks/",
  "acf-json/",
  "languages/",
];

output.on("close", () => {
  console.log(`✅ Success! ${outputFileName} created.`);
  console.log(`Total size: ${(archive.pointer() / 1024 / 1024).toFixed(2)} MB`);
});

archive.on("error", (err) => {
  throw err;
});

archive.pipe(output);

// Add files and folders to a directory inside the zip
filesToInclude.forEach((item) => {
  if (fs.existsSync(item)) {
    if (fs.statSync(item).isDirectory()) {
      archive.directory(item, `${themeName}/${item}`);
    } else {
      archive.file(item, { name: `${themeName}/${item}` });
    }
  }
});

archive.finalize();
