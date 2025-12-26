import fs from 'fs';
import { getBaseDir } from './base-dir.js';
const baseDir = getBaseDir(process.argv[2].split(':')[1]);

const dirRemove = process.argv[3].split(':')[1] === 'true' ? true : false; // ビルド先のディレクトリを削除するか否か

baseDir.forEach((dir) => {
  fs.rm(dir.outputPath, {recursive: dirRemove, force: true},
    () => {
      fs.cpSync(dir.inputPath, dir.outputPath, {recursive: true}) 
    }
  );
});

// 参考
// https://qiita.com/sebisawa/items/e21f96ece6e7de1ce8af