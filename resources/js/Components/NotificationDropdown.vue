<script setup>
import { ref, computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import Popover from 'primevue/popover';
import Badge from 'primevue/badge';

const page = usePage();
const op = ref(null);

const unreadCount = computed(() => page.props.unread_notifications_count ?? 0);
const notifications = computed(() => page.props.recent_notifications ?? []);

const toggle = (event) => {
    op.value.toggle(event);
};

const markAsRead = (id) => {
    router.post(`/notifications/${id}/read`, {}, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            page.props.unread_notifications_count--;
        },
    });
};

const markAllAsRead = () => {
    router.post('/notifications/read-all', {}, {
        preserveState: true,
        preserveScroll: true,
    });
};

const viewAll = () => {
    op.value.hide();
    router.visit('/notifications');
};
</script>

<template>
    <div class="relative">
        <button
            class="relative p-2 rounded-lg hover:bg-surface-hover transition-colors"
            @click="toggle"
        >
            <i class="pi pi-bell text-lg"></i>
            <Badge
                v-if="unreadCount > 0"
                :value="unreadCount > 99 ? '99+' : unreadCount"
                class="absolute -top-1 -right-1"
                severity="danger"
                size="small"
            />
        </button>

        <Popover ref="op" :style="{ width: '360px' }">
            <div class="flex items-center justify-between px-3 py-2 border-b border-border">
                <span class="font-semibold text-sm">Notifikasi</span>
                <button
                    v-if="unreadCount > 0"
                    class="text-xs text-primary hover:underline"
                    @click="markAllAsRead"
                >
                    Tandai semua dibaca
                </button>
            </div>

            <div class="max-h-80 overflow-y-auto">
                <div v-if="notifications.length === 0" class="p-6 text-center text-sm text-muted-color">
                    <i class="pi pi-inbox text-2xl block mb-2"></i>
                    Belum ada notifikasi
                </div>

                <div
                    v-for="n in notifications"
                    :key="n.id"
                    :class="[
                        'flex items-start gap-3 px-3 py-3 cursor-pointer transition-colors border-b border-border/50 last:border-b-0',
                        n.read_at ? 'hover:bg-surface-hover' : 'bg-primary/5 hover:bg-primary/10',
                    ]"
                    @click="markAsRead(n.id)"
                >
                    <div
                        :class="[
                            'w-8 h-8 rounded-full flex items-center justify-center shrink-0',
                            n.read_at ? 'bg-surface-hover' : 'bg-primary/20',
                        ]"
                    >
                        <i
                            :class="[
                                'pi text-sm',
                                n.read_at ? 'pi-bell text-muted-color' : 'pi-bell-fill text-primary',
                            ]"
                        ></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm leading-snug" :class="n.read_at ? 'text-color' : 'font-medium'">
                            {{ n.data.message }}
                        </p>
                        <span class="text-xs text-muted-color">{{ n.created_at }}</span>
                    </div>
                    <div v-if="!n.read_at" class="w-2 h-2 rounded-full bg-primary shrink-0 mt-1.5"></div>
                </div>
            </div>

            <div
                v-if="notifications.length > 0"
                class="border-t border-border text-center py-2"
            >
                <button class="text-xs text-primary hover:underline" @click="viewAll">
                    Lihat Semua
                </button>
            </div>
        </Popover>
    </div>
</template>
