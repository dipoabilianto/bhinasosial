import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

export function useAuth() {
    const page = usePage();
    const auth = page.props.auth || {};

    const user = computed(() => auth.user || null);
    const permissions = computed(() => auth.permissions || []);
    const roles = computed(() => auth.roles || []);

    function can(permission) {
        return permissions.value.includes(permission);
    }

    function hasRole(role) {
        return roles.value.includes(role);
    }

    return {
        user,
        permissions,
        roles,
        can,
        hasRole,
    };
}
