<script setup lang="ts">
import { Link, router, useForm } from '@inertiajs/vue3';
import { Plus, Upload } from '@lucide/vue';
import { computed, reactive, ref, watch } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import NativeSelect from '@/components/admin/NativeSelect.vue';
import Pager from '@/components/admin/Pager.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    create,
    edit,
    importMethod,
    index,
    preview,
    publish,
} from '@/routes/admin/challenges';
import type { ChallengeRow, Option, Paginated } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Défis', href: index() }] },
});

type Filters = {
    search?: string | null;
    type?: string | null;
    technology?: string | null;
    mechanism?: string | null;
    status?: string | null;
};

const props = defineProps<{
    challenges: Paginated<ChallengeRow>;
    filters: Filters;
    types: Option<string>[];
    technologies: Option<string>[];
    mechanisms: Option<string>[];
    importMaxFiles: number;
}>();

const filters = reactive({
    search: props.filters.search ?? '',
    type: props.filters.type ?? null,
    technology: props.filters.technology ?? null,
    mechanism: props.filters.mechanism ?? null,
    status: props.filters.status ?? null,
});

let timer: ReturnType<typeof setTimeout> | undefined;
watch(filters, () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        const query = Object.fromEntries(
            Object.entries(filters).filter(([, value]) => value),
        );
        router.get(index().url, query, { preserveState: true, replace: true });
    }, 300);
});

const selected = ref<number[]>([]);
const allSelected = computed(
    () =>
        props.challenges.data.length > 0 &&
        props.challenges.data.every((row) => selected.value.includes(row.id)),
);

// Une sélection ne survit pas à un changement de liste : on ne publie que ce qu'on voit.
watch(
    () => props.challenges.data.map((row) => row.id).join(),
    () => (selected.value = []),
);

function toggleAll(): void {
    selected.value = allSelected.value
        ? []
        : props.challenges.data.map((row) => row.id);
}

function setPublished(value: boolean): void {
    router.post(
        publish().url,
        { ids: selected.value, publish: value },
        { preserveScroll: true, onSuccess: () => (selected.value = []) },
    );
}

const importForm = useForm({ sheets: [] as File[] });
const importErrors = computed(() =>
    Object.values(importForm.errors as Record<string, string>).flatMap(
        (message) => message.split('\n'),
    ),
);

function importSheets(event: Event): void {
    const input = event.target as HTMLInputElement;
    importForm.sheets = [...(input.files ?? [])];
    importForm.clearErrors();

    if (importForm.sheets.length > props.importMaxFiles) {
        importForm.setError(
            'sheets',
            `${props.importMaxFiles} fiches au plus à la fois : tu en as choisi ${importForm.sheets.length}. Rien n’a été importé.`,
        );
        input.value = '';

        return;
    }

    importForm.post(importMethod().url, {
        preserveScroll: true,
        onFinish: () => (input.value = ''),
    });
}
</script>

<template>
    <AdminPage
        title="Défis"
        description="Les défis du jeu « Reste le boss de ton code ». Seuls les défis publiés se jouent sur le site."
    >
        <template #actions>
            <Button variant="outline" as-child>
                <label class="cursor-pointer focus-within:ring-2">
                    <Upload /> Importer des fiches
                    <input
                        type="file"
                        accept=".md,.txt"
                        multiple
                        class="sr-only"
                        :disabled="importForm.processing"
                        @change="importSheets"
                    />
                </label>
            </Button>
            <Button as-child
                ><Link :href="create()"><Plus /> Nouveau défi</Link></Button
            >
        </template>

        <div
            v-if="importErrors.length"
            class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-900"
            role="alert"
        >
            <p class="font-medium">Fiches refusées</p>
            <ul class="mt-1 list-disc pl-5">
                <li v-for="message in importErrors" :key="message">
                    {{ message }}
                </li>
            </ul>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <Input
                v-model="filters.search"
                type="search"
                placeholder="Rechercher un titre"
                aria-label="Rechercher un titre"
            />
            <NativeSelect
                v-model="filters.type"
                :options="types"
                placeholder="Tous les types"
                aria-label="Type"
            />
            <NativeSelect
                v-model="filters.technology"
                :options="technologies"
                placeholder="Toutes les technos"
                aria-label="Techno"
            />
            <NativeSelect
                v-model="filters.mechanism"
                :options="mechanisms"
                placeholder="Tous les mécanismes"
                aria-label="Mécanisme"
            />
            <NativeSelect
                v-model="filters.status"
                :options="[
                    { value: 'draft', label: 'Brouillons' },
                    { value: 'published', label: 'Publiés' },
                    { value: 'reported', label: 'Signalés' },
                ]"
                placeholder="Tous les états"
                aria-label="État"
            />
        </div>

        <div class="flex min-h-9 flex-wrap items-center gap-3 text-sm">
            <template v-if="selected.length">
                <span
                    >{{ selected.length }} sélectionné{{
                        selected.length > 1 ? 's' : ''
                    }}</span
                >
                <Button size="sm" @click="setPublished(true)">Publier</Button>
                <Button size="sm" variant="outline" @click="setPublished(false)"
                    >Repasser en brouillon</Button
                >
            </template>
            <span v-else class="text-muted-foreground"
                >Coche des défis pour les publier ensemble.</span
            >
        </div>

        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full min-w-[52rem] text-sm">
                <thead
                    class="bg-muted/50 text-left text-xs text-muted-foreground"
                >
                    <tr>
                        <th class="w-10 p-3">
                            <input
                                type="checkbox"
                                class="size-4 align-middle"
                                :checked="allSelected"
                                aria-label="Tout sélectionner"
                                @change="toggleAll"
                            />
                        </th>
                        <th class="p-3 font-medium">Défi</th>
                        <th class="p-3 font-medium">Type</th>
                        <th class="p-3 font-medium">Mécanisme</th>
                        <th class="p-3 font-medium">Réussite</th>
                        <th class="p-3 font-medium">État</th>
                        <th class="p-3 font-medium">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-if="challenges.data.length === 0">
                        <td
                            colspan="7"
                            class="p-6 text-center text-muted-foreground"
                        >
                            Aucun défi ne correspond.
                        </td>
                    </tr>
                    <tr v-for="row in challenges.data" :key="row.id">
                        <td class="p-3">
                            <input
                                v-model="selected"
                                type="checkbox"
                                class="size-4 align-middle"
                                :value="row.id"
                                :aria-label="'Sélectionner : ' + row.title"
                            />
                        </td>
                        <td class="p-3">
                            <Link
                                :href="edit(row.id)"
                                class="font-medium hover:underline"
                                >{{ row.title }}</Link
                            >
                            <p class="text-xs text-muted-foreground">
                                {{ row.technology }} · {{ row.level }}
                            </p>
                        </td>
                        <td class="p-3">{{ row.type }}</td>
                        <td class="p-3">{{ row.mechanism }}</td>
                        <td class="p-3">
                            <template v-if="row.successRate !== null">
                                {{ row.successRate }} %
                                <span class="text-xs text-muted-foreground"
                                    >sur {{ row.played }}</span
                                >
                            </template>
                            <span v-else class="text-muted-foreground"
                                >pas joué</span
                            >
                        </td>
                        <td class="p-3">
                            <span
                                class="rounded-full px-2 py-0.5 text-xs whitespace-nowrap"
                                :class="
                                    row.isPublished
                                        ? 'bg-emerald-100 text-emerald-800'
                                        : 'bg-amber-100 text-amber-800'
                                "
                                >{{
                                    row.isPublished ? 'Publié' : 'Brouillon'
                                }}</span
                            >
                            <Link
                                v-if="row.openReports"
                                :href="edit(row.id)"
                                class="mt-1 block text-xs font-medium text-red-600 hover:underline"
                                >{{ row.openReports }} signalement{{
                                    row.openReports > 1 ? 's' : ''
                                }}</Link
                            >
                        </td>
                        <td class="p-3 text-right">
                            <Button variant="ghost" size="sm" as-child>
                                <a
                                    :href="preview(row.id).url"
                                    target="_blank"
                                    rel="noopener"
                                    :aria-label="'Jouer : ' + row.title"
                                    >Jouer</a
                                >
                            </Button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pager :page="challenges" />
    </AdminPage>
</template>
