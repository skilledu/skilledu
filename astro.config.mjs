import { defineConfig } from 'astro/config';

export default defineConfig({
  build: {
    format: 'preserve',
  },
  compressHTML: false,
  vite: {
    server: {
      proxy: {
        '^/.*\\.php$': {
          target: 'http://127.0.0.1:8089',
          changeOrigin: true,
        },
      },
    },
    plugins: [
      {
        name: 'html-extension-dev-rewrite',
        configureServer(server) {
          server.middlewares.use((req, _res, next) => {
            if (req.url) {
              const [pathname, query] = req.url.split('?');
              if (
                pathname.endsWith('.html') &&
                !pathname.startsWith('/assets/') &&
                !pathname.startsWith('/@')
              ) {
                let rewritten = pathname.slice(0, -5);
                if (rewritten.endsWith('/index')) {
                  rewritten = rewritten.slice(0, -6) || '/';
                } else if (rewritten === '') {
                  rewritten = '/';
                }
                req.url = query ? `${rewritten}?${query}` : rewritten;
              }
            }
            next();
          });
        },
      },
    ],
  },
});
