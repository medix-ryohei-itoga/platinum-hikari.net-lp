import imagemin from 'imagemin-keep-folder';
import imageminWebp from 'imagemin-webp';
import { getBaseDir } from './base-dir.js';
const baseDir = getBaseDir('img');
const imgQuality = 80;

baseDir.forEach((dir) => {
  (async () => {
    await imagemin([`${dir.inputPath}/**/*.{jpg,png}`], {
      use: [imageminWebp({ quality: imgQuality })],
      replaceOutputDir: (output) => {
        if (dir.inputPath === './src/images/') {
          const resultPath = output.split('/').slice(3).join('/');
          return dir.outputPath + resultPath
        } else {
          const resultPath = output.split('/').slice(4).join('/');
          return dir.outputPath + resultPath
        }
      },
    });
  })();
});