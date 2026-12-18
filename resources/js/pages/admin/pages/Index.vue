<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AdminPage from '@/components/admin/AdminPage.vue';
import { formatDate } from '@/lib/slug';
import { edit, index } from '@/routes/admin/pages';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Pages fixes', href: index() }] },
});

defineProps<{
    pages: {
        id: number;
        title: string;
        url: string;
        updatedAt: string | null;
    }[];
}>();
</script>

<template>
    <AdminPage
        title="Pages fixes"
        description="À propos, Mentions légales, Confidentialité : leur adresse ne change pas, seul le contenu se modifie."
    >
        <ul class="divide-y rounded-xl border">
            <li
                v-if="pages.length === 0"
                class="p-6 text-center text-sm text-muted-foreground"
            >
                Aucune page : lance « php artisan db:seed » pour créer les pages
                de départ.
            </li>
            <li v-for="page in pages" :key="page.id" class="p-4">
                <Link
                    :href="edit(page.id)"
                    class="font-medium hover:underline"
                    >{{ page.title }}</Link
                >
                <p class="text-xs text-muted-foreground">
                    {{ page.url }} · modifiée le
                    {{ formatDate(page.updatedAt) }}
                </p>
            </li>
        </ul>
    </AdminPage>
</template>
