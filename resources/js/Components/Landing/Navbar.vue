<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import { useDarkMode } from '@/composables/useDarkMode';

const page = usePage();
const school = page.props.school;
const menus = page.props.menus || [];
const auth = page.props.auth;

const { isDark, toggle: toggleDark } = useDarkMode();

const scrolled = ref(false);
const menuOpen = ref(false);
const prevScroll = ref(0);
const visible = ref(true);

function onScroll() {
    const current = window.scrollY;
    scrolled.value = current > 40;
    visible.value = current < 80 || current < prevScroll.value;
    prevScroll.value = current;
}

onMounted(() => {
    window.addEventListener('scroll', onScroll, { passive: true });
});
onUnmounted(() => {
    window.removeEventListener('scroll', onScroll);
});

const mobileMenus = ref(false);
</script>

<template>
    <header
        :class="[
            'fixed top-0.5 left-0 right-0 z-50 transition-all duration-300',
            scrolled
                ? 'bg-white/80 dark:bg-gray-950/80 backdrop-blur-xl border-b border-gray-200/50 dark:border-gray-800/50 shadow-sm'
                : 'bg-transparent',
            visible ? 'translate-y-0' : '-translate-y-full',
        ]"
    >
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between" aria-label="Navigasi Utama">
            <a href="/" class="flex items-center gap-3 shrink-0" aria-label="Beranda">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-sm transition-colors"
                    :style="{ background: scrolled ? 'var(--website-primary, #2563eb)' : 'rgba(255,255,255,0.15)', backdropFilter: scrolled ? 'none' : 'blur(4px)' }">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                    </svg>
                </div>
                <span class="font-semibold text-base sm:text-lg tracking-tight"
                    :class="scrolled ? 'text-gray-900 dark:text-white' : 'text-white'">
                    {{ school?.nama_sekolah || 'Bhina Sosial' }}
                </span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center gap-1">
                <a v-for="menu in menus" :key="menu.id"
                    :href="menu.url || '#'"
                    :target="menu.target"
                    class="px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200"
                    :class="scrolled
                        ? 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800'
                        : 'text-white/80 hover:text-white hover:bg-white/10'">
                    {{ menu.nama }}
                </a>
            </div>

            <div class="flex items-center gap-2">
                <!-- Dark Mode Toggle -->
                <button @click="toggleDark"
                    class="p-2 rounded-lg transition-colors duration-200"
                    :class="scrolled
                        ? 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800'
                        : 'text-white/80 hover:text-white hover:bg-white/10'"
                    :aria-label="isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'">
                    <svg v-if="!isDark" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </button>

                <!-- Login / Dashboard -->
                <a v-if="!auth?.user"
                    :href="scrolled ? '/login' : '/login'"
                    class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium rounded-xl transition-all duration-200 shadow-sm hover:shadow-md"
                    :class="scrolled
                        ? 'bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100'
                        : 'bg-white/15 text-white backdrop-blur-sm hover:bg-white/25 border border-white/20'">
                    Masuk
                </a>
                <a v-else href="/dashboard"
                    class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium rounded-xl transition-all duration-200 shadow-sm hover:shadow-md"
                    :class="scrolled
                        ? 'bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100'
                        : 'bg-white/15 text-white backdrop-blur-sm hover:bg-white/25 border border-white/20'">
                    Dashboard
                </a>

                <!-- Mobile Menu Toggle -->
                <button @click="mobileMenus = !mobileMenus"
                    class="lg:hidden p-2 rounded-lg transition-colors"
                    :class="scrolled
                        ? 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800'
                        : 'text-white/80 hover:text-white hover:bg-white/10'"
                    aria-label="Buka menu navigasi">
                    <svg v-if="!mobileMenus" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg v-else class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu -->
        <div v-if="mobileMenus"
            class="lg:hidden border-t border-gray-200/50 dark:border-gray-800/50 bg-white/95 dark:bg-gray-950/95 backdrop-blur-xl">
            <div class="max-w-7xl mx-auto px-4 py-4 space-y-1">
                <a v-for="menu in menus" :key="menu.id"
                    :href="menu.url || '#'"
                    :target="menu.target"
                    class="block px-3 py-2.5 text-sm font-medium rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-800 transition-colors"
                    @click="mobileMenus = false">
                    {{ menu.nama }}
                </a>
                <a v-if="!auth?.user" href="/login"
                    class="block px-3 py-2.5 text-sm font-medium rounded-lg bg-gray-900 text-white dark:bg-white dark:text-gray-900 text-center mt-2">
                    Masuk
                </a>
                <a v-else href="/dashboard"
                    class="block px-3 py-2.5 text-sm font-medium rounded-lg bg-gray-900 text-white dark:bg-white dark:text-gray-900 text-center mt-2">
                    Dashboard
                </a>
            </div>
        </div>
    </header>
</template>
