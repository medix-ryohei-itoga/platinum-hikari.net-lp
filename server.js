// 使用するときは
// package.json を "start": "node ./server.js" にする。
import browserSync from 'browser-sync';

browserSync({
  // proxy: process.argv[2], // localhost:80 // package.json に記述
  server:'./public_html/',// パスの始まり
  startPath: './', // 最初に表示させるページ
  files: [
    './public_html/**/*.css',
    './public_html/**/*.js',
    './public_html/**/*.html',
  ],
});