<script setup>
defineProps({
    title: String,
    value: [String, Number],
    icon: String,
    color: { type: String, default: 'blue' },
});

const colorMap = {
    blue: 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400',
    green: 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400',
    purple: 'bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400',
    orange: 'bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400',
};
</script>

<template>
    <div class="bg-surface-card rounded-xl border border-border p-5 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-text-secondary">{{ title }}</p>
                <p class="text-2xl font-bold mt-1">{{ value ?? 0 }}</p>
            </div>
            <div :class="['w-12 h-12 rounded-lg flex items-center justify-center', colorMap[color]]">
                <i :class="['pi text-xl', icon]"></i>
            </div>
        </div>
    </div>
</template>
