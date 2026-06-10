import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { definePreset } from '@primeuix/themes';
import Aura from '@primeuix/themes/aura';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import 'primeicons/primeicons.css';
import PrimeVue from 'primevue/config';
import ConfirmationService from 'primevue/confirmationservice';
import ConfirmDialog from 'primevue/confirmdialog';
import Toast from 'primevue/toast';
import ToastService from 'primevue/toastservice';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { ZiggyVue } from 'ziggy-js';
import { initializeTheme } from './composables/useAppearance';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

const primaryColor = {
    '50': '#edfcf0',
    '100': '#d4f7da',
    '200': '#aceebb',
    '300': '#75e092',
    '400': '#3ec969',
    '500': '#1aaf4d',
    '600': '#0e8d3d',
    '700': '#0b7133',
    '800': '#0c592b',
    '900': '#0a4a24',
    '950': '#021209',
};
const surfaceColor = {
    '50': '#f6f7f6',
    '100': '#e4e5e2',
    '200': '#c8cac5',
    '300': '#93978e',
    '400': '#81857c',
    '500': '#666a62',
    '600': '#51544d',
    '700': '#424540',
    '800': '#383a35',
    '900': '#30322f',
    '950': '#191b18',
};
const MyPreset = definePreset(Aura, {
    semantic: {
        primary: primaryColor,
        colorScheme: {
            light: {
                surface: surfaceColor,
            },
            dark: {
                surface: surfaceColor,
            },
        },
    },
});

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) => resolvePageComponent(`./pages/${name}.vue`, import.meta.glob<DefineComponent>('./pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(PrimeVue, {
                theme: {
                    preset: MyPreset,
                    options: {
                        prefix: 'p',
                        darkModeSelector: '.dark',
                        cssLayer: {
                            name: 'primevue',
                            order: 'base,utilities,primevue',
                        },
                    },
                },
            })
            .use(ToastService)
            .use(ConfirmationService)
            .component('Toast', Toast)
            .component('ConfirmDialog', ConfirmDialog)
            .mount(el);
    },
    progress: {
        color: '#217F46',
        showSpinner: true,
    },
});

// This will set light / dark mode on page load...
initializeTheme();
