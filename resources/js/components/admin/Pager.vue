<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Paginated } from '@/types/admin';

defineProps<{ page: Paginated<unknown> }>();
</script>

<template>
    <nav
        v-if="page.last_page > 1"
        class="flex items-center justify-between gap-3 text-sm"
        aria-label="Pagination"
    >
        <Link
            v-if="page.prev_page_url"
            :href="page.prev_page_url"
            preserve-scroll
            class="rounded-md border px-3 py-1.5 hover:bg-muted"
            >← Précédent</Link
        >
        <span v-else />
        <span class="text-muted-foreground"
            >Page {{ page.current_page }} sur {{ page.last_page }} ·
            {{ page.total }} au total</span
        >
        <Link
            v-if="page.next_page_url"
            :href="page.next_page_url"
            preserve-scroll
            class="rounded-md border px-3 py-1.5 hover:bg-muted"
            >Suivant →</Link
        >
        <span v-else />
    </nav>
</template>
