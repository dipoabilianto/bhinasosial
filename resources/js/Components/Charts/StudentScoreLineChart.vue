<script setup>
import { computed } from 'vue';
import { Line } from 'vue-chartjs';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    Filler,
    Tooltip,
    Legend,
} from 'chart.js';

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Filler, Tooltip, Legend);

const props = defineProps({
    subjects: { type: Array, required: true },
    kkm: { type: Number, default: 75 },
});

const chartData = computed(() => ({
    labels: props.subjects.map(s => s.nama),
    datasets: [
        {
            label: 'Nilai Akhir',
            data: props.subjects.map(s => s.nilai_akhir),
            borderColor: '#3b82f6',
            backgroundColor: (ctx) => {
                if (!ctx.chart.chartArea) return 'transparent';
                const { top, bottom } = ctx.chart.chartArea;
                const chartTop = ctx.chart.scales.y.getPixelForValue(100);
                const chartBottom = ctx.chart.scales.y.getPixelForValue(0);
                const gradient = ctx.chart.ctx.createLinearGradient(0, chartTop, 0, chartBottom);
                gradient.addColorStop(0, 'rgba(59, 130, 246, 0.35)');
                gradient.addColorStop(0.5, 'rgba(59, 130, 246, 0.12)');
                gradient.addColorStop(1, 'rgba(59, 130, 246, 0.02)');
                return gradient;
            },
            fill: true,
            tension: 0.35,
            pointBackgroundColor: props.subjects.map(s =>
                s.nilai_akhir >= s.kkm ? '#22c55e' : '#ef4444'
            ),
            pointBorderColor: props.subjects.map(s =>
                s.nilai_akhir >= s.kkm ? '#22c55e' : '#ef4444'
            ),
            pointRadius: 5,
            pointHoverRadius: 7,
            pointBorderWidth: 2,
            pointHoverBorderWidth: 3,
            borderWidth: 2.5,
        },
    ],
}));

const chartOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    animation: {
        duration: 1200,
        easing: 'easeInOutQuart',
        delay: (ctx) => ctx.dataIndex * 100,
    },
    interaction: {
        intersect: false,
        mode: 'index',
    },
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: 'var(--p-surface-card)',
            titleColor: 'var(--p-text-color)',
            bodyColor: 'var(--p-text-muted-color)',
            borderColor: 'var(--p-content-border-color)',
            borderWidth: 1,
            padding: 12,
            cornerRadius: 8,
            callbacks: {
                label: (ctx) => {
                    const subject = props.subjects[ctx.dataIndex];
                    return [
                        `Nilai: ${subject.nilai_akhir}`,
                        `Predikat: ${subject.predikat}`,
                        `KKM: ${subject.kkm}`,
                        subject.tuntas ? '✅ Tuntas' : '❌ Belum Tuntas',
                    ];
                },
            },
        },
    },
    scales: {
        y: {
            min: 0,
            max: 100,
            ticks: {
                stepSize: 20,
                color: 'var(--p-text-muted-color)',
                font: { size: 11 },
                callback: (v) => `${v}`,
            },
            grid: {
                color: 'var(--p-content-border-color)',
                drawOnChartArea: true,
            },
            title: {
                display: true,
                text: 'Nilai',
                color: 'var(--p-text-muted-color)',
                font: { size: 12 },
            },
        },
        x: {
            ticks: {
                color: 'var(--p-text-color)',
                font: { size: 11, weight: '500' },
                maxRotation: 30,
            },
            grid: { display: false },
        },
    },
}));

const kkmPlugin = computed(() => ({
    id: 'kkmLine',
    beforeDraw: (chart) => {
        const yScale = chart.scales.y;
        const yPixel = yScale.getPixelForValue(props.kkm);
        if (!yPixel || yPixel < 0) return;

        const ctx = chart.ctx;
        ctx.save();
        ctx.setLineDash([6, 4]);
        ctx.strokeStyle = '#f59e0b';
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(chart.chartArea.left, yPixel);
        ctx.lineTo(chart.chartArea.right, yPixel);
        ctx.stroke();

        ctx.setLineDash([]);
        ctx.fillStyle = '#f59e0b';
        ctx.font = '11px sans-serif';
        ctx.textAlign = 'right';
        ctx.fillText(`KKM ${props.kkm}`, chart.chartArea.right - 6, yPixel - 4);
        ctx.restore();
    },
}));
</script>

<template>
    <div class="relative w-full h-full">
        <Line
            v-if="subjects.length"
            :data="chartData"
            :options="chartOptions"
            :plugins="[kkmPlugin]"
        />
        <div v-else class="flex items-center justify-center h-full text-muted-color text-sm">
            Belum ada data nilai
        </div>
    </div>
</template>
