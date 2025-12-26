import fs from 'fs';
import glob from 'glob';

glob("./public_html/**/*", (err, files) => {
  files.forEach((fileName) => {
    if (fileName.match(/\.html/)) {
      // changeExtention(fileName);
      const newFileName = fileName.replace(".html", ".php");
      fs.rename(fileName, newFileName, (err) => {
        if (err) throw err;
        console.log(fileName + "-->" + "newFileName");
      });
    }
  });
});
