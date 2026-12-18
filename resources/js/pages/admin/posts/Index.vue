<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ExternalLink, Plus } from '@lucide/vue';
import { reactive, watch } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import NativeSelect from '@/components/admin/NativeSelect.vue';
import Pager from '@/components/admin/Pager.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatDate } from '@/lib/slug';
import { create, edit, index } from '@/routes/admin/posts';
import type { Option, Paginated } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Articles', href: index() }] },
});

type Row = {
    id: number;
    title: string;
    status: string;
    statusLabel: string;
    category: string;
    author: string;
    publishedAt: string | null;
    updatedAt: string | null;
    url: string | null;
    canEdit: boolean;
};

const props = defineProps<{
    posts: Paginated<Row>;
    filters: {
        status?: string | null;
        category?: number | null;
        search?: string | null;
    };
    categories: Option<number>[];
}>();

const filters = reactive({
    status: props.filters.status ?? null,
    category: props.filters.category ? Number(props.filters.category) : null,
    search: props.filters.search ?? '',
});

let timer: ReturnType<typeof setTimeout> | undefined;
watch(filters, () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(
            index().url,
            {
                status: filters.status || undefined,
                category: filters.category || undefined,
                search: filters.search || undefined,
            },
            { preserveState: true, replace: true },
        );
    }, 300);
});
</script>

<template>
    <AdminPage
        title="Articles"
        description="Brouillons et articles publiés. Seul l'état « Publié » apparaît sur le site et dans le sitemap."
    >
        <template #actions>
            <Button as-child
                ><Link :href="create()"><Plus /> Nouvel article</Link></Button
            >
        </template>

        <div class="grid gap-3 sm:grid-cols-3">
            <Input
                v-model="filters.search"
                type="search"
                placeholder="Rechercher un titre"
                aria-label="Rechercher un titre"
            />
            <NativeSelect
                v-model="filters.status"
                :options="[
                    { value: 'draft', label: 'Brouillons' },
                    { value: 'published', label: 'Publiés' },
                ]"
                placeholder="Tous les états"
                aria-label="État"
            />
            <NativeSelect
                v-model="filters.category"
                :options="categories"
                placeholder="Toutes les catégories"
                aria-label="Catégorie"
            />
        </div>

        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full min-w-[40rem] text-sm">
                <thead
                    class="bg-muted/50 text-left text-xs text-muted-foreground"
                >
                    <tr>
                        <th class="p-3 font-medium">Titre</th>
                        <th class="p-3 font-medium">Catégorie</th>
                        <th class="p-3 font-medium">État</th>
                        <th class="p-3 font-medium">Modifié</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-if="posts.data.length === 0">
                        <td
                            colspan="4"
                            class="p-6 text-center text-muted-foreground"
                        >
                            Aucun article ne correspond.
                        </td>
                    </tr>
                    <tr v-for="post in posts.data" :key="post.id">
                        <td class="p-3">
                            <Link
                                v-if="post.canEdit"
                                :href="edit(post.id)"
                                class="font-medium hover:underline"
                                >{{ post.title }}</Link
                            >
                            <span v-else class="font-medium">{{
                                post.title
                            }}</span>
                            <a
                                v-if="post.url"
                                :href="post.url"
                                target="_blank"
                                rel="noopener"
                                class="ml-2 inline-flex align-middle text-muted-foreground hover:text-foreground"
                                aria-label="Voir sur le site"
                                ><ExternalLink class="size-3.5"
                            /></a>
                            <p class="text-xs text-muted-foreground">
                                {{ post.author }}
                            </p>
                        </td>
                        <td class="p-3">{{ post.category }}</td>
                        <td class="p-3">
                            <span
                                class="rounded-full px-2 py-0.5 text-xs"
                                :class="
                                    post.status === 'published'
                                        ? 'bg-emerald-100 text-emerald-800'
                                        : 'bg-amber-100 text-amber-800'
                                "
                                >{{ post.statusLabel }}</span
                            >
                        </td>
                        <td class="p-3 text-muted-foreground">
                            {{ formatDate(post.updatedAt) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pager :page="posts" />
    </AdminPage>
</template>
