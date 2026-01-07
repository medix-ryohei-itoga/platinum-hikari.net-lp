export function getBaseDir(type,__dirname) {
  let baseDir;
  if(type === 'include' ){
    baseDir = [
    ]
  } else if(type === 'pdf'){
    baseDir = [
    ]
  } else if(type === 'font'){
    baseDir = [
      {
        inputPath: `./src/fonts/`,
        outputPath: `./public_html/assets/font/`,
      },
    ]
  } else if(type === 'img'){
    baseDir = [
      {
        inputPath: `./src/images/`,
        outputPath: `./public_html/assets/img/`,
      },
    ];
  } else if(type === 'css'){
    baseDir = [
      {
        inputPath: `${__dirname}/src/styles/pages/common/index.scss`,
        outputPath: `${__dirname}/public_html/assets/css/common/index.css`,
      },
      {
        inputPath: `${__dirname}/src/styles/pages/top/style.scss`,
        outputPath: `${__dirname}/public_html/assets/css/top/index.css`,
      },
      {
        inputPath: `${__dirname}/src/styles/pages/articles/style.scss`,
        outputPath: `${__dirname}/public_html/assets/css/articles/index.css`,
      },
      {
        inputPath: `${__dirname}/src/styles/pages/other/style.scss`,
        outputPath: `${__dirname}/public_html/assets/css/other/index.css`,
      },
      {
        inputPath: `${__dirname}/src/styles/pages/lp/style.scss`,
        outputPath: `${__dirname}/public_html/assets/css/lp/index.css`,
      }
    ];
  } else if(type === 'js'){
    baseDir = [
    ]
  }
  return baseDir;
}