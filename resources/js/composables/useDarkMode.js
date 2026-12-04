import { ref, watch, onMounted } from 'vue';

export function useDarkMode() {
    const isDark = ref(false);

    onMounted(() => {
        const stored = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        isDark.value = stored ? stored === 'dark' : prefersDark;
        applyTheme(isDark.value);
    });

    function toggle() {
        isDark.value = !isDark.value;
        applyTheme(isDark.value);
        localStorage.setItem('theme', isDark.value ? 'dark' : 'light');
    }

    function applyTheme(dark) {
        const html = document.documentElement;
        if (dark) {
            html.classList.add('p-dark');
            html.style.colorScheme = 'dark';
        } else {
            html.classList.remove('p-dark');
            html.style.colorScheme = 'light';
        }
    }

    return { isDark, toggle };
}
