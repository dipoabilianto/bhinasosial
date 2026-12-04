# Keylog — Page Lock/Unlock System

## Flow
- **Super user** (`verification_enabled=true`) melihat tombol 🔒/🔓 di halaman Rombel, Penempatan Siswa, Jadwal.
- Klik tombol → POST `/api/page-override/{key}/toggle` → update `page_overrides.is_unlocked` di DB.
- Sidebar untuk **semua user** otomatis menyesuaikan: jika `is_unlocked=true` → menu tidak terkunci, akses langsung.
- **User biasa**: jika menu terkunci → unlock dialog (approver) → `?view=1` di URL.

## Backend

### Migration
`database/migrations/2026_07_21_230014_create_page_overrides_table.php`
```php
page_key (unique), is_unlocked (bool), unlocked_by (FK users), unlocked_at (timestamp)
```

### Model
`app/Models/PageOverride.php` — fillable: `page_key, is_unlocked, unlocked_by, unlocked_at`

### Controller
`app/Http/Controllers/PageOverrideController.php`
- `toggle(pageKey)` — hanya super user, key must be one of `rombel`, `penempatan_siswa`, `jadwal`

### Route
```php
Route::post('api/page-override/{pageKey}/toggle', [PageOverrideController::class, 'toggle']);
```

### Shared Props (HandleInertiaRequests)
```php
'page_overrides' => PageOverride::where('is_unlocked', true)->pluck('page_key'),
```

## Frontend

### DashboardLayout.vue
- `pageOverrides` dari `page.props.page_overrides`
- Menu items: `locked: !pageOverrides.value?.includes('rombel')` (dan setara untuk penempatan_siswa, jadwal)

### Tiap halaman (pola sama)
```js
const isSuperUser = computed(() => authUser?.verification_enabled === true);
const isGloballyUnlocked = computed(() => pageOverrides.value.includes('rombel'));
const isEffectivelyLocked = computed(() => {
    if (isSuperUser.value) return !isGloballyUnlocked.value;
    return isViewOnlyFromUrl.value; // dari `?view=1`
});

const toggleLock = async () => {
    await fetch('/api/page-override/rombel/toggle', { method: 'POST', ... });
    router.reload({ only: ['page_overrides'] });
};
```

| Halaman | Page key | File |
|---------|----------|------|
| Rombel | `rombel` | `pages/Academic/StudyGroup/Index.vue` |
| Penempatan Siswa | `penempatan_siswa` | `pages/Academic/ClassAssignment/Index.vue` |
| Jadwal | `jadwal` | `pages/Academic/Schedule/Index.vue` |

## Catatan
- UnlockDialog (`POST /api/unlock-menu`, `VerificationController`) tetap ada untuk user biasa.
- Toggle hanya muncul untuk super user (`verification_enabled=true`).
- Efek toggle bersifat global — semua user terpengaruh.
