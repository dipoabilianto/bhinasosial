<script setup>
import { computed } from 'vue';
import { router, usePage, useRemember } from '@inertiajs/vue3';

const props = defineProps({
    items: { type: Array, default: () => [] },
    collapsed: { type: Boolean, default: false },
});

const emit = defineEmits(['locked']);

const page = usePage();
const currentUrl = computed(() => page.url || window.location.pathname);

const openGroups = useRemember({}, 'sidebar-open-groups');

function isActive(path) {
    if (!path) return false;
    const url = currentUrl.value.split('?')[0];
    return url === path || url.startsWith(path + '/');
}

function anyChildActive(item) {
    if (!item.items) return isActive(item.path);
    return item.items.some(i => anyChildActive(i));
}

function toggleGroup(item) {
    const wasOpen = openGroups.value[item.label] !== undefined
        ? openGroups.value[item.label]
        : anyChildActive(item);

    props.items.forEach(i => {
        if (i.items) {
            openGroups.value[i.label] = false;
        }
    });

    if (!wasOpen) {
        openGroups.value[item.label] = true;
    }
}

function isGroupOpen(item) {
    if (openGroups.value[item.label] !== undefined) return openGroups.value[item.label];
    return anyChildActive(item);
}

function navigateTo(path) {
    if (path) router.visit(path);
}

function getItemIcon(item) {
    if (!item.icon) return 'pi pi-circle';
    return item.icon;
}
</script>

<template>
    <nav class="sidebar-menu" :class="{ 'is-collapsed': collapsed }">
        <div v-for="(item, i) in items" :key="i" class="sidebar-group">
            <div v-if="!item.items" class="sidebar-item gpu" :class="{ active: isActive(item.path) }"
                @click="item.locked ? emit('locked', item) : navigateTo(item.path)">
                <div class="sidebar-item-indicator gpu" :class="{ show: isActive(item.path) }"></div>
                <i :class="['sidebar-item-icon', getItemIcon(item)]"></i>
                <span v-if="!collapsed" class="sidebar-item-label">{{ item.label }}</span>
                <i v-if="item.locked && !collapsed" class="pi pi-lock sidebar-lock-icon"></i>
                <div v-if="collapsed" class="sidebar-tooltip">{{ item.label }}</div>
            </div>

            <div v-else>
                <div class="sidebar-group-header gpu" :class="{ active: isGroupOpen(item) }"
                    @click="toggleGroup(item)">
                    <div class="sidebar-item-indicator gpu" :class="{ show: isGroupOpen(item) }"></div>
                    <i :class="['sidebar-group-icon', getItemIcon(item)]"></i>
                    <span v-if="!collapsed" class="sidebar-group-label">{{ item.label }}</span>
                    <i v-if="!collapsed" class="pi pi-chevron-down sidebar-chevron gpu"
                        :class="{ rotated: isGroupOpen(item) }"></i>
                    <div v-if="collapsed" class="sidebar-tooltip">{{ item.label }}</div>
                </div>

                <div v-if="!collapsed" class="sidebar-submenu-wrapper" :class="{ open: isGroupOpen(item) }">
                    <div class="sidebar-submenu">
                        <div v-for="(sub, j) in item.items" :key="j" class="sidebar-subitem gpu"
                            :class="{ active: isActive(sub.path) }"
                            @click="sub.locked ? emit('locked', sub) : navigateTo(sub.path)">
                            <i :class="['sidebar-subitem-icon', getItemIcon(sub)]"></i>
                            <span class="sidebar-subitem-label">{{ sub.label }}</span>
                            <i v-if="sub.locked" class="pi pi-lock sidebar-lock-icon sub-lock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

<style scoped>
.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding: 0.5rem 0.5rem;
}

.sidebar-group {
    display: flex;
    flex-direction: column;
}

.sidebar-item,
.sidebar-group-header {
    position: relative;
    display: flex;
    align-items: center;
    gap: 0.625rem;
    padding: 0.625rem 0.75rem;
    border-radius: 0.5rem;
    cursor: pointer;
    user-select: none;
    transition: color 0.15s ease, background-color 0.15s ease;
    color: var(--app-sidebar-text, var(--p-text-color));
    overflow: hidden;
}

.sidebar-item:hover,
.sidebar-group-header:hover {
    background: color-mix(in srgb, var(--p-primary-color) 8%, transparent);
}

.sidebar-item.active,
.sidebar-group-header.active {
    background: color-mix(in srgb, var(--p-primary-color) 12%, transparent);
    color: var(--p-primary-color);
}

.sidebar-item-indicator {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%) scaleY(0);
    width: 3px;
    height: 60%;
    border-radius: 0 3px 3px 0;
    background: var(--p-primary-color);
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.sidebar-item-indicator.show {
    transform: translateY(-50%) scaleY(1);
}

.sidebar-item-icon,
.sidebar-group-icon {
    font-size: 1.15rem;
    width: 1.25rem;
    text-align: center;
    flex-shrink: 0;
    color: var(--p-text-muted-color);
    transition: color 0.15s ease;
}

.sidebar-item.active .sidebar-item-icon,
.sidebar-group-header.active .sidebar-group-icon {
    color: var(--p-primary-color);
}

.sidebar-item:hover .sidebar-item-icon,
.sidebar-group-header:hover .sidebar-group-icon {
    color: var(--p-primary-color);
}

.sidebar-item-label,
.sidebar-group-label {
    font-size: 0.875rem;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar-chevron {
    margin-left: auto;
    font-size: 0.75rem;
    color: var(--p-text-muted-color);
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), color 0.15s ease;
    flex-shrink: 0;
}

.sidebar-chevron.rotated {
    transform: rotate(180deg);
}

.sidebar-group-header:hover .sidebar-chevron {
    color: var(--p-primary-color);
}

.sidebar-submenu-wrapper {
    display: grid;
    grid-template-rows: 0fr;
    opacity: 0;
    transition: grid-template-rows 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.2s ease;
}

.sidebar-submenu-wrapper.open {
    grid-template-rows: 1fr;
    opacity: 1;
}

.sidebar-submenu {
    overflow: hidden;
    display: flex;
    flex-direction: column;
    gap: 1px;
    padding-left: 0.75rem;
    margin-top: 2px;
}

.sidebar-subitem {
    position: relative;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.75rem;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: color 0.15s ease, background-color 0.15s ease, border-color 0.15s ease;
    color: var(--app-sidebar-text, var(--p-text-muted-color));
    border-left: 2px solid transparent;
}

.sidebar-subitem:hover {
    background: color-mix(in srgb, var(--p-primary-color) 6%, transparent);
    color: var(--p-text-color);
}

.sidebar-subitem.active {
    background: color-mix(in srgb, var(--p-primary-color) 12%, transparent);
    color: var(--p-primary-color);
    border-left-color: var(--p-primary-color);
}

.sidebar-subitem-icon {
    font-size: 0.7rem;
    width: 1rem;
    text-align: center;
    flex-shrink: 0;
    opacity: 0.6;
}

.sidebar-subitem.active .sidebar-subitem-icon {
    opacity: 1;
}

.sidebar-subitem-label {
    font-size: 0.8125rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar-lock-icon {
    margin-left: auto;
    font-size: 0.7rem;
    color: var(--p-text-muted-color);
    opacity: 0.6;
    flex-shrink: 0;
}
.sidebar-lock-icon.sub-lock {
    margin-left: 0.25rem;
}

.sidebar-tooltip {
    position: absolute;
    left: calc(100% + 12px);
    top: 50%;
    transform: translateY(-50%);
    background: var(--p-content-background);
    color: var(--p-text-color);
    padding: 0.375rem 0.75rem;
    border-radius: 0.375rem;
    font-size: 0.8125rem;
    font-weight: 500;
    white-space: nowrap;
    border: 1px solid var(--p-content-border-color);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.15s ease;
    z-index: 50;
}

.sidebar-item:hover .sidebar-tooltip,
.sidebar-group-header:hover .sidebar-tooltip {
    opacity: 1;
}

.sidebar-menu.is-collapsed .sidebar-item,
.sidebar-menu.is-collapsed .sidebar-group-header {
    justify-content: center;
    padding-left: 0;
    padding-right: 0;
}
</style>
