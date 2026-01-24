import js from '@eslint/js';
import prettier from 'eslint-config-prettier/flat';

/** @type {import('eslint').Linter.Config[]} */
export default [
    js.configs.recommended,
    {
        languageOptions: {
            globals: {
                console: 'readonly',
                document: 'readonly',
                window: 'readonly',
            },
        },
    },
    {
        ignores: ['vendor', 'node_modules', 'public', 'bootstrap/ssr', 'tailwind.config.js', 'vite.config.js'],
    },
    prettier, // Turn off all rules that might conflict with Prettier
];
