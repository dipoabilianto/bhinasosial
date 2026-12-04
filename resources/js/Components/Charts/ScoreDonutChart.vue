<script setup>
import { computed } from 'vue';
import { Doughnut } from 'vue-chartjs';
import {
    Chart as ChartJS,
    ArcElement,
    Tooltip,
} from 'chart.js';

ChartJS.register(ArcElement, Tooltip);

const props = defineProps({
    subjects: { type: Array, required: true },
    rataRata: { type: Number, default: 0 },
});

const colors = [
    '#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6',
    '#14b8a6', '#f97316', '#6366f1', '#ec4899', '#06b6d4',
];

const chartData = computed(() => ({
    labels: props.subjects.map(s => s.nama),
    datasets: [
        {
            data: props.subjects.map(s => s.nilai_akhir || 0.1),
            backgroundColor: props.subjects.map((s, i) => {
                const base = colors[i % colors.length];
                return s.nilai_akhir >= s.kkm ? base : `${base}99`;
            }),
            borderColor: 'var(--p-content-background)',
            borderWidth: 2,
            hoverOffset: 6,
        },
    ],
}));

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '70%',
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: 'var(--p-surface-card)',
            titleColor: 'var(--p-text-color)',
            bodyColor: 'var(--p-text-muted-color)',
            borderColor: 'var(--p-content-border-color)',
            borderWidth: 1,
            padding: 10,
            cornerRadius: 8,
            callbacks: {
                label: (ctx) => {
                    const subject = props.subjects[ctx.dataIndex];
                    return ` ${subject.nama}: ${subject.nilai_akhir} (${subject.predikat})`;
                },
            },
        },
    },
};
</script>

<template>
    <div class="relative w-full h-full flex items-center justify-center">
        <Doughnut
            v-if="subjects.length"
            :data="chartData"
            :options="chartOptions"
        />
        <div v-else class="text-muted-color text-sm">Belum ada data</div>

        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
            <span class="text-2xl font-bold text-color">{{ rataRata }}</span>
            <span class="text-[10px] text-muted-color uppercase tracking-wider">Rata-rata</span>
        </div>
    </div>
</template>
