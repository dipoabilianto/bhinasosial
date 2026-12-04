<script setup>
import { ref, computed, onMounted } from 'vue';
import { useScrollReveal } from '@/composables/useScrollReveal';

const props = defineProps({
    teachers: { type: Array, default: () => [] },
});

const { revealStagger } = useScrollReveal();
const sectionRef = ref(null);
const cardsRef = ref([]);
const search = ref('');

const filteredTeachers = computed(() => {
    if (!search.value) return props.teachers;
    const q = search.value.toLowerCase();
    return props.teachers.filter(t =>
        t.nama_lengkap?.toLowerCase().includes(q)
    );
});

onMounted(() => {
    if (sectionRef.value) {
        revealStagger(cardsRef.value);
    }
});
</script>

<template>
    <section v-if="teachers?.length" ref="sectionRef"
        class="py-20 sm:py-28 bg-white dark:bg-gray-900" aria-label="Guru">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium mb-4 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                    Tenaga Pendidik
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight mb-3">
                    Guru & Tenaga Pendidik
                </h2>
                <p class="text-gray-500 dark:text-gray-400">
                    Tenaga pengajar profesional dan berpengalaman di bidangnya
                </p>
            </div>

            <!-- Search -->
            <div class="max-w-md mx-auto mb-10">
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input v-model="search"
                        type="text"
                        placeholder="Cari guru..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300 dark:focus:ring-gray-600 transition-shadow"
                        aria-label="Cari guru" />
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                <div v-for="(teacher, i) in filteredTeachers" :key="teacher.id"
                    :ref="el => cardsRef[i] = el"
                    class="group text-center p-4 sm:p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200/50 dark:border-gray-800/50 hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                    <div class="w-16 sm:w-20 h-16 sm:h-20 rounded-full mx-auto mb-4 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 flex items-center justify-center overflow-hidden">
                        <div v-if="teacher.foto" class="w-full h-full bg-cover bg-center"
                            :style="{ backgroundImage: 'url(' + (teacher.foto.startsWith('http') ? teacher.foto : '/storage/' + teacher.foto) + ')' }" />
                        <svg v-else class="w-8 h-8 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-sm sm:text-base text-gray-900 dark:text-white mb-0.5">
                        {{ teacher.gelar_depan ? teacher.gelar_depan + ' ' : '' }}{{ teacher.nama_lengkap }}{{ teacher.gelar_belakang ? ', ' + teacher.gelar_belakang : '' }}
                    </h3>
                    <p class="text-xs text-gray-400 dark:text-gray-500">Guru</p>
                </div>
            </div>
        </div>
    </section>
</template>
