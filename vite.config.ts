import inertia from '@inertiajs/vite';
import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import { defineConfig, lazyPlugins } from 'vite-plus';

// Sous Vitest, les plugins Laravel (serveur de dev refusé quand CI=true) et
// Wayfinder (appel à artisan) ne servent à rien : les tests de calcul sont du TypeScript pur.
const runsInVitest = process.env.VITEST !== undefined;

export default defineConfig({
    plugins: lazyPlugins(() => [
        ...(runsInVitest
            ? []
            : [
                  laravel({
                      input: [
                          'resources/css/app.css',
                          'resources/js/app.ts',
                          'resources/css/site.css',
                          'resources/js/tools/escalier/main.ts',
                          'resources/js/tools/defis/main.ts',
                          'resources/js/tools/partage/suggestion-page.ts',
                      ],
                      refresh: true,
                      fonts: [
                          // Police de l'admin (Inertia) : @fonts('instrument-sans').
                          bunny('Instrument Sans', {
                              weights: [400, 500, 600],
                          }),
                          // Police des titres du site public : @fonts('figtree').
                          bunny('Figtree', {
                              weights: [600],
                              subsets: ['latin'],
                          }),
                      ],
                  }),
                  inertia(),
              ]),
        tailwindcss(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        ...(runsInVitest
            ? []
            : [
                  wayfinder({
                      formVariants: true,
                  }),
              ]),
    ]),
    server: {
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/vendor/**',
            ],
        },
    },
    lint: {
        ignorePatterns: [
            'vendor/**',
            'node_modules/**',
            'public/**',
            'bootstrap/ssr/**',
            'tailwind.config.js',
            'resources/js/actions/**',
            'resources/js/components/ui/*',
            'resources/js/routes/**',
            'resources/js/wayfinder/**',
        ],
        options: {
            denyWarnings: true,
            typeAware: true,
        },
    },
    fmt: {
        printWidth: 80,
        tabWidth: 4,
        singleQuote: true,
        semi: true,
        singleAttributePerLine: false,
        htmlWhitespaceSensitivity: 'css',
        ignorePatterns: [
            '.github/**',
            // Documentation, skills et réglages d'agents : rédigés à la main, hors du format du code.
            '.agents/**',
            '.ai/**',
            '.claude/**',
            'documentation/**',
            'docs/**',
            '*.md',
            '.mcp.json',
            'boost.json',
            'composer.json',
            'resources/js/components/ui/*',
            'resources/views/mail/*',
        ],
        sortTailwindcss: {
            functions: ['clsx', 'cn', 'cva'],
            stylesheet: 'resources/css/app.css',
        },
    },
});
