<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import { Button } from '@/components/ui/button';
import { create, edit, index } from '@/routes/admin/tools';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Outils', href: index() }] },
});

defineProps<{
    tools: {
        id: number;
        name: string;
        slug: string;
        isPublished: boolean;
        calculations30d: number;
        url: string;
    }[];
}>();
</script>

<template>
    <AdminPage
        title="Outils"
        description="Le texte de chaque page d'outil (introduction, mode d'emploi, FAQ) ; le calculateur Vue est choisi dans une liste."
    >
        <template #actions>
            <Button as-child
                ><Link :href="create()"
                    ><Plus /> Nouvelle page d'outil</Link
                ></Button
            >
        </template>

        <ul class="divide-y rounded-xl border">
            <li
                v-if="tools.length === 0"
                class="p-6 text-center text-sm text-muted-foreground"
            >
                Aucun outil.
            </li>
            <li
                v-for="tool in tools"
                :key="tool.id"
                class="flex flex-wrap items-center justify-between gap-2 p-4"
            >
                <div>
                    <Link
                        :href="edit(tool.id)"
                        class="font-medium hover:underline"
                        >{{ tool.name }}</Link
                    >
                    <p class="text-xs text-muted-foreground">
                        /outils/{{ tool.slug }} ·
                        {{ tool.calculations30d }} calcul(s) sur 30 jours
                    </p>
                </div>
                <span
                    class="rounded-full px-2 py-0.5 text-xs"
                    :class="
                        tool.isPublished
                            ? 'bg-emerald-100 text-emerald-800'
                            : 'bg-amber-100 text-amber-800'
                    "
                    >{{ tool.isPublished ? 'Publié' : 'Brouillon' }}</span
                >
            </li>
        </ul>
    </AdminPage>
</template>
