import { defineConfig } from 'astro/config';
import starlight from '@astrojs/starlight';

// https://astro.build/config
export default defineConfig({
    site: 'https://czernika.github.io',
    base: 'orchid-image-components',
    integrations: [
        starlight({
            defaultLocale: 'root',
            locales: {
                root: { label: 'En', lang: 'en' },
                ru: { label: 'Ru' },
            },
            title: 'Orchid Images v3',
            description: 'Package that adds new image-based components to your Orchid app',
            social: [
                {
                    icon: 'github',
                    label: 'GitHub',
                    href: 'https://github.com/czernika/orchid-image-components',
                },
            ],
            sidebar: [
                {
                    label: 'Introduction',
                    translations: {
                        ru: 'Введение',
                    },
                    link: '/',
                },
                {
                    label: 'Getting Started',
                    translations: {
                        ru: 'Начало работы',
                    },
                    items: [{ autogenerate: { directory: 'introduction' } }],
                },
                {
                    label: 'Usage',
                    translations: {
                        ru: 'Использование',
                    },
                    items: [{ autogenerate: { directory: 'usage' } }],
                },
            ],
        }),
    ],
});
