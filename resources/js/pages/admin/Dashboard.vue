<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/slug';
import { dashboard } from '@/routes/admin';
import { create as createPost, edit as editPost } from '@/routes/admin/posts';
import { index as messages } from '@/routes/admin/messages';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Tableau de bord', href: dashboard() }] },
});

defineProps<{
    stats: {
        published: number;
        drafts: number;
        calculations30d: number;
        unreadMessages: number | null;
    };
    recentPosts: {
        id: number;
        title: string;
        status: string;
        statusLabel: string;
        category: string;
        updatedAt: string | null;
    }[];
}>();
</script>

<template>
    <AdminPage
        title="Tableau de bord"
        description="Ce qui est publié, ce qui attend, et l'usage des calculateurs."
    >
        <template #actions>
            <Button as-child
                ><Link :href="createPost()"
                    ><Plus /> Nouvel article</Link
                ></Button
            >
        </template>

        <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-xl border p-4">
                <dt class="text-sm text-muted-foreground">Articles publiés</dt>
                <dd class="mt-1 text-3xl font-semibold">
                    {{ stats.published }}
                </dd>
            </div>
            <div class="rounded-xl border p-4">
                <dt class="text-sm text-muted-foreground">Brouillons</dt>
                <dd class="mt-1 text-3xl font-semibold">{{ stats.drafts }}</dd>
            </div>
            <div class="rounded-xl border p-4">
                <dt class="text-sm text-muted-foreground">
                    Calculs (30 jours)
                </dt>
                <dd class="mt-1 text-3xl font-semibold">
                    {{ stats.calculations30d }}
                </dd>
            </div>
            <div
                v-if="stats.unreadMessages !== null"
                class="rounded-xl border p-4"
            >
                <dt class="text-sm text-muted-foreground">
                    Messages à traiter
                </dt>
                <dd class="mt-1 text-3xl font-semibold">
                    <Link :href="messages()" class="hover:underline">{{
                        stats.unreadMessages
                    }}</Link>
                </dd>
            </div>
        </dl>

        <section class="rounded-xl border">
            <h2 class="border-b p-4 font-semibold">Dernières modifications</h2>
            <p
                v-if="recentPosts.length === 0"
                class="p-4 text-sm text-muted-foreground"
            >
                Aucun article pour l'instant. Commence par une idée de la liste
                « Idées d'articles ».
            </p>
            <ul v-else class="divide-y">
                <li
                    v-for="post in recentPosts"
                    :key="post.id"
                    class="flex flex-wrap items-center justify-between gap-2 p-4"
                >
                    <div class="min-w-0">
                        <Link
                            :href="editPost(post.id)"
                            class="font-medium hover:underline"
                            >{{ post.title }}</Link
                        >
                        <p class="text-xs text-muted-foreground">
                            {{ post.category }} · modifié le
                            {{ formatDate(post.updatedAt) }}
                        </p>
                    </div>
                    <span
                        class="rounded-full px-2 py-0.5 text-xs"
                        :class="
                            post.status === 'published'
                                ? 'bg-emerald-100 text-emerald-800'
                                : 'bg-amber-100 text-amber-800'
                        "
                        >{{ post.statusLabel }}</span
                    >
                </li>
            </ul>
        </section>
    </AdminPage>
</template>
