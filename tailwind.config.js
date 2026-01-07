/** @type {import('tailwindcss').Config} */
import plugin from 'tailwindcss/plugin';
import { addGridColumns } from './tailwind_plugins/add-grid-columns';

export default {
  content: [
    './src/**/*.{html,js,ts,ejs,json}',
    './public_html/mdx-cms/wp-content/themes/mdx2025/**/*.php',
  ],
  prefix: 'tw-', // 実際使うときは tw- というプレフィックスをつける
  theme: {
    fontSize:({theme}) => ({
      ...theme('spacing')
    }),
    borderRadius:({theme}) => ({
      'full':'9999px',
      ...theme('spacing')
    }),
    maxWidth:({theme}) => ({
      'none':'none',
      'fit':'fit-content',
      'full':'100%',
      ...theme('spacing')
    }),
    minWidth:({theme}) => ({
      'none':'none',
      'fit':'fit-content',
      'full':'100%',
      ...theme('spacing')
    }),
    maxHeight:({theme}) => ({
      'none':'none',
      'fit':'fit-content',
      'full':'100%',
      ...theme('spacing')
    }),
    minHeight:({theme}) => ({
      'none':'none',
      'fit':'fit-content',
      'full':'100%',
      ...theme('spacing')
    }),
    extend: {
      screens: { hd: '1920px' },
      spacing: { // px/16 = rem
        '2px':'2px',
        '0.75':'0.1875rem', // 3px
        '1.25':'0.3125rem', // 5px
        '1.75':'0.4375rem', // 7px
        '2.75': '0.6875rem', // 11px
        '3.25': '0.8125rem', // 13px
        '3.75': '0.9375rem', // 15px
        '4.5':'1.125rem', // 18px
        '6.5':'1.625rem', // 26px
        '5.25':'1.3125rem', // 21px
        '5.5':'1.375rem', // 22px
        '7.5':'1.875rem', // 30px
        '8.5': '2.125rem', // 34px
        '10.5':'2.625rem', // 42px
        '13.5':'3.375rem', // 54px
        '15':'3.75rem', // 60px
        '18':'4.5rem', // 72px
        '22':'5.5rem', // 88px
        '23': '5.75rem', // 92px
        '25':'6.25rem', // 100px
        '26':'6.5rem', // 104px
        '30':'7.5rem', // 120px
        '31':'7.75rem', // 124px
        '34':'8.5rem', // 136px 
        '38':'9.5rem', // 152px
        '45':'11.25rem', // 180px
        '46':'11.5rem', // 184px
        '50':'12.5rem', // 200px
        '100':'25rem', // 400px
        '170' : '42.5rem', // 680px    
        '192':'48rem', // 768px 
        '200':'50rem', // 800px
        '225':'56.25rem', // 900px
        '250': '62.5rem', // 1000px
      },
    },
  },
  plugins: [addGridColumns(plugin)]
};
