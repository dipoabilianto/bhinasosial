import '../css/app.css';
import 'primeicons/primeicons.css';

import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import PrimeVue from 'primevue/config';
import Aura from '@primeuix/themes/aura';
import ConfirmationService from 'primevue/confirmationservice';
import ToastService from 'primevue/toastservice';
import Tooltip from 'primevue/tooltip';
import { useAppearance } from '@/composables/useAppearance';

createInertiaApp({
    resolve: (name) => {
        const pages = import.meta.glob('./pages/**/*.vue');
        return pages[`./pages/${name}.vue`]();
    },
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });

        const initialProps = props.initialPage?.props || {};
        const { init } = useAppearance();
        init(
            initialProps.appearance?.primary_palette,
            initialProps.appearance?.custom_colors,
        );

        app.use(plugin);
        app.use(PrimeVue, {
            license: initialProps.primeui_license_key || undefined,
            theme: {
                preset: Aura,
                options: {
                    darkModeSelector: '.p-dark',
                },
            },
        });
        app.use(ConfirmationService);
        app.use(ToastService);
        app.directive('tooltip', Tooltip);

        app.mount(el);
    },
    progress: {
        color: '#7c3aed',
        showSpinner: false,
    },
});

router.on('navigate', () => {
    window.scrollTo(0, 0);
});
