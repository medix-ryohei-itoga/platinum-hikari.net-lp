import * as sass from 'sass';
import postcss from 'postcss';
import autoprefixer from 'autoprefixer';
import cssnano from 'cssnano';
import tailwindcss from 'tailwindcss';
import minmax from 'postcss-media-minmax';
import fse from 'fs-extra';
import fs from 'fs';
import { fileURLToPath } from 'url';
import { dirname } from 'path';
import { pathToFileURL } from 'url';
const __filename = fileURLToPath(import.meta.url);
const __dirname = dirname(__filename);
import { getBaseDir } from './base-dir.js';
const baseDir = getBaseDir('css',__dirname);
const pathArray = [];
baseDir.forEach((value) => {
  pathArray.push(value);
});
let map;
if ('map:true' === process.argv[2]) {
  map = true;
} else {
  map = false;
}

function createDirectory(outputPath) {
  return outputPath
    .split('/')
    .filter((value, index) => {
      if (outputPath.split('/').length !== index + 1) {
        return value;
      }
    }).join('/');
}

const output = (outputPath, write) => {
  const processAll = (obj) => {
    return new Promise((resolve) => {
        if (obj.type === 'processA') {
          fse.ensureDirSync(createDirectory(outputPath));
          fs.writeFile(outputPath, write, (err) => {
            if (err) {
              console.log(err);
            }
            resolve();
          });
        }

        if (obj.type === 'processB') {
          fs.readFile(outputPath, (err, css) => {
            postcss(obj.postCss)
              // processOptions https://postcss.org/api/#processoptions
              .process(css, { from: outputPath, to: outputPath, map: obj.map })
              // ResultOptions https://postcss.org/api/#resultoptions
              .then((result) => {
                fs.writeFile(outputPath, result.css, () => true);
                resolve();
              });
          });
        }
    });
  };

  if (map) {
    const buildCss = async function () {
      await processAll({type:'processA'});
      await processAll({
        type:'processB',
        postCss:[
          tailwindcss(),
        ],
        map:true
      });
    };
    buildCss();
  } else {
    const buildCss = async function () {
      await processAll({type:'processA'});
      await processAll(
        {
          type:'processB',
          postCss:[
              tailwindcss(),
              autoprefixer({
                grid: 'autoplace',
              }),
              cssnano({
                preset: 'default',
              }),
              minmax(),
          ],
          map:false
        }
        );
    };
    buildCss();
  }
}

pathArray.forEach((path) => {
  const data = sass.compile(path.inputPath);
  //console.log(pathToFileURL('src'));
  output(path.outputPath, data.css);
  // tailwind をいれたことでdevでもpostcssを動かすようにしたのでコメントアウトした
  // if (map) {
  //   output(path.outputPath + '.map', data.map);
  // }
});

//参考
// https://github.com/sass/dart-sass
// option は node-sass を参照
// https://github.com/sass/node-sass#user-content-examples
// postcss
// https://www.npmjs.com/package/postcss
// https://postcss.org/api/
// async awit
// https://qiita.com/_takeshi_24/items/1403727efb3fd86f0bcd

//使っていた postcss.config.js の記述
//
// const autoprefixer = require('autoprefixer');
// const cssnano = require('cssnano');
// module.exports = {
//     plugins: [
//         autoprefixer({
//             grid: 'autoplace'
//         }),
//         cssnano({
//             autoprefixer: false
//         })
//     ]
// };

// package.json の以前の記述
// "autoprefixer": "postcss -c postcss.config.js dist/hebel-rooms/feature/kanosakaemachidori/assets/css/ -b dist/hebel-rooms/feature/kanosakaemachidori/assets/css/ -d dist/hebel-rooms/feature/kanosakaemachidori/assets/css/",
// "change-css": "yarn build-css:nomap && yarn autoprefixer",
