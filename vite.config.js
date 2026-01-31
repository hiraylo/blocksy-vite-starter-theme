import { defineConfig } from 'vite';
import { svgSpritemap } from 'vite-plugin-svg-spritemap';
import postcss from 'rollup-plugin-postcss';
import { resolve } from 'path';

export default defineConfig({
  root: '.',
  base: './',

  build: {
    outDir: 'dist',
    emptyDirBeforeBuild: true,
    manifest: true,
    sourcemap: true,
    cssCodeSplit: false,
    cssMinify: false,
    rollupOptions: {
      input: {
        main: resolve(__dirname, 'src/js/main.js'),
      },
      output: {
        entryFileNames: 'js/[name]-[hash].js',
        chunkFileNames: 'js/[name]-[hash].js',
        assetFileNames: (assetInfo) => {
          const ext = assetInfo.name.split('.').pop();
          if (/svg|png|jpe?g|gif|webp|avif|ico/i.test(ext)) {
            return 'images/[name]-[hash].[ext]';
          }
          if (/woff2?|eot|ttf|otf/i.test(ext)) {
            return 'fonts/[name]-[hash].[ext]';
          }
          return 'assets/[name]-[hash].[ext]';
        },
      },
    },
  },

  plugins: [
    // Use rollup-plugin-postcss to handle CSS with source maps
    {
      ...postcss({
        extract: resolve(__dirname, 'dist/css/main.css'),
        sourceMap: true,
        minimize: false,
      }),
      enforce: 'pre',
    },
    svgSpritemap({
      pattern: 'src/svg/**/*.svg',
      prefix: 'icon-',
      filename: 'spritemap.svg',
      svgo: true,
    }),
  ],

  server: {
    host: 'localhost',
    port: 5173,
    strictPort: true,
    cors: true,
  },
});
