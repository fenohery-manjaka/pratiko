<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import { Button } from '@/components/ui/button';
import { create, destroy, edit, index } from '@/routes/admin/categories';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Catégories', href: index() }] },
});

defineProps<{
    categories: {
        id: number;
        name: string;
        slug: string;
        position: number;
        postsCount: number;
        url: string;
    }[];
}>();

function remove(id: number): void {
    if (window.confirm('Supprimer cette catégorie ?')) {
        router.delete(destroy(id).url, { preserveScroll: true });
    }
}
</script>

<template>
    <AdminPage
        title="Catégories"
        description="Chaque catégorie a sa page /blog/{adresse}, avec son introduction et son outil lié."
    >
        <template #actions>
            <Button as-child
                ><Link :href="create()"
                    ><Plus /> Nouvelle catégorie</Link
                ></Button
            >
        </template>

        <ul class="divide-y rounded-xl border">
            <li
                v-if="categories.length === 0"
                class="p-6 text-center text-sm text-muted-foreground"
            >
                Aucune catégorie. Crée la première, par exemple « Escaliers ».
            </li>
            <li
                v-for="category in categories"
                :key="category.id"
                class="flex flex-wrap items-center justify-between gap-2 p-4"
            >
                <div>
                    <Link
                        :href="edit(category.id)"
                        class="font-medium hover:underline"
                        >{{ category.name }}</Link
                    >
                    <p class="text-xs text-muted-foreground">
                        /blog/{{ category.slug }} ·
                        {{ category.postsCount }} article(s) · ordre
                        {{ category.position }}
                    </p>
                </div>
                <Button
                    v-if="category.postsCount === 0"
                    variant="ghost"
                    size="sm"
                    class="text-red-600"
                    @click="remove(category.id)"
                    >Supprimer</Button
                >
            </li>
        </ul>
    </AdminPage>
</template>
