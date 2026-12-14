import path from 'path';
import tailwindcss from '@tailwindcss/vite';
import viteCompression from 'vite-plugin-compression';
import kirby from 'vite-plugin-kirby';

const devPort = 5173;
const ddevUrl = process.env.DDEV_PRIMARY_URL;
const devOrigin = ddevUrl ? `https://${new URL(ddevUrl).hostname}:${devPort}` : undefined;

// https://vitejs.dev/config/
/**
 * @type {import('vite').UserConfig}
 */
export default ({mode}) => {
  return {
    plugins: [
      tailwindcss(),
      kirby({
        // Reload the page when templates or content change. Paths are relative to Vite's root.
        watch: [
          'resources/views/**/*.{php,vue}',
          'site/{templates,snippets,controllers,models,layouts,plugins}/**/*.php',
          'data/content/**/*',
        ],

        // Where the automatically generated `vite.config.php` file should be
        // placed. This has to match Kirby's config folder!
        kirbyConfigDir: 'config',
      }),
      viteCompression({
        filter: /\.(js|mjs|json|css|map)$/i,
      })
    ],
    base: mode === 'development' ? '/' : '/dist/',
    build: {
      // Create manifest.json file
      // will be created in the outDir directory/.vite
      // the 'manifestPath' setting in the config/vite.php file must be set to the same path
      manifest: true,

      // Don't rely on 'assets' as the default value for 'assetsDir' like this:
      // outDir: path.resolve(import.meta.dirname, 'web/dist/'),
      // because it will delete other directories in the 'outDir' directory on vite build, like image transforms.

      outDir: 'public/dist',
      copyPublicDir: false,
      assetsDir: 'assets',

      // The root js file
      rollupOptions: {
        input: {
          app: path.resolve(import.meta.dirname, 'resources/js/app.js'),
        },
      }
    },

    // Enable use of @css alias in JS and CSS files
    resolve: {
      alias: {
        '@css': path.resolve(import.meta.dirname, 'resources/css'),
      },
    },

    // Vite dev server options, without any restrictions
    server: {
      host: true,
      port: devPort,
      origin: devOrigin,
      strictPort: true,
      allowedHosts: true,
      cors: true,
    },
  };
};
