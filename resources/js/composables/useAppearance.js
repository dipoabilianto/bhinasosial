import { updatePrimaryPalette, palette } from '@primeuix/themes';

const PALETTE_KEY = 'appearance_primary_palette';
const STORAGE_KEY = 'theme';
const CUSTOM_KEY = 'app_custom_colors';

const presets = {
    blue: {
        name: 'Biru', palette: 'blue',
        primary: '#3b82f6', sidebar: '#1e3a5f', sidebarText: '#ffffff', accent: '#60a5fa',
    },
    indigo: {
        name: 'Indigo', palette: 'indigo',
        primary: '#6366f1', sidebar: '#312e81', sidebarText: '#ffffff', accent: '#818cf8',
    },
    violet: {
        name: 'Violet', palette: 'violet',
        primary: '#8b5cf6', sidebar: '#4c1d95', sidebarText: '#ffffff', accent: '#a78bfa',
    },
    emerald: {
        name: 'Emerald', palette: 'emerald',
        primary: '#10b981', sidebar: '#064e3b', sidebarText: '#ffffff', accent: '#34d399',
    },
    teal: {
        name: 'Teal', palette: 'teal',
        primary: '#14b8a6', sidebar: '#134e4a', sidebarText: '#ffffff', accent: '#2dd4bf',
    },
    amber: {
        name: 'Amber', palette: 'amber',
        primary: '#f59e0b', sidebar: '#78350f', sidebarText: '#ffffff', accent: '#fbbf24',
    },
    rose: {
        name: 'Rose', palette: 'rose',
        primary: '#f43f5e', sidebar: '#4c0519', sidebarText: '#ffffff', accent: '#fb7185',
    },
    slate: {
        name: 'Slate', palette: 'slate',
        primary: '#64748b', sidebar: '#1e293b', sidebarText: '#ffffff', accent: '#94a3b8',
    },
    zinc: {
        name: 'Monokrom', palette: 'zinc',
        primary: '#71717a', sidebar: '#27272a', sidebarText: '#ffffff', accent: '#a1a1aa',
    },
    neutral: {
        name: 'Netral', palette: 'neutral',
        primary: '#737373', sidebar: '#262626', sidebarText: '#ffffff', accent: '#a3a3a3',
    },
    ocean: {
        name: 'Ocean', palette: 'sky',
        primary: '#0284c7', sidebar: '#0c4a6e', sidebarText: '#ffffff', accent: '#38bdf8',
    },
    forest: {
        name: 'Forest', palette: 'green',
        primary: '#15803d', sidebar: '#14532d', sidebarText: '#ffffff', accent: '#4ade80',
    },
    wine: {
        name: 'Wine', palette: 'pink',
        primary: '#9d174d', sidebar: '#4a0e2e', sidebarText: '#ffffff', accent: '#f472b6',
    },
};

function getInitialTheme() {
    const stored = localStorage.getItem(STORAGE_KEY);
    if (stored === 'dark' || stored === 'light') return stored;
    return 'light';
}

function applyTheme(theme) {
    const html = document.documentElement;
    if (theme === 'dark') {
        html.classList.add('p-dark');
        html.style.colorScheme = 'dark';
    } else {
        html.classList.remove('p-dark');
        html.style.colorScheme = 'light';
    }
}

function applyCssVars(sidebar, sidebarText, accent) {
    const root = document.documentElement;
    root.style.setProperty('--app-sidebar-bg', sidebar);
    root.style.setProperty('--app-sidebar-text', sidebarText);
    root.style.setProperty('--app-accent', accent);
}

function initPalette(presetKey) {
    const preset = presets[presetKey];
    if (!preset) return;
    updatePrimaryPalette(palette(`{${preset.palette}}`));
    applyCssVars(preset.sidebar, preset.sidebarText, preset.accent);
    localStorage.setItem(PALETTE_KEY, presetKey);
    localStorage.removeItem(CUSTOM_KEY);
}

function initCustom(colors) {
    updatePrimaryPalette(palette(colors.primary));
    applyCssVars(colors.sidebar, colors.sidebarText, colors.accent);
    localStorage.setItem(PALETTE_KEY, '__custom__');
    localStorage.setItem(CUSTOM_KEY, JSON.stringify(colors));
}

export function useAppearance() {
    function init(propsPreset, customColors = null) {
        const theme = getInitialTheme();
        applyTheme(theme);

        const storedPalette = propsPreset || localStorage.getItem(PALETTE_KEY) || 'blue';
        if (storedPalette === '__custom__') {
            const colors = customColors || (() => {
                try { return JSON.parse(localStorage.getItem(CUSTOM_KEY)); } catch (_) { return null; }
            })();
            if (colors) {
                initCustom(colors);
                return;
            }
        }
        initPalette(storedPalette);
    }

    function applyPreset(presetKey) {
        initPalette(presetKey);
    }

    function applyCustomColors(colors) {
        initCustom(colors);
    }

    function getActiveColors(presetKey) {
        if (presetKey === '__custom__') {
            const stored = localStorage.getItem(CUSTOM_KEY);
            if (stored) {
                try { return JSON.parse(stored); } catch (_) {}
            }
        }
        const preset = presets[presetKey];
        if (preset) {
            return {
                primary: preset.primary,
                sidebar: preset.sidebar,
                sidebarText: preset.sidebarText,
                accent: preset.accent,
            };
        }
        return null;
    }

    return {
        init,
        applyPreset,
        applyCustomColors,
        getActiveColors,
        presets,
    };
}
