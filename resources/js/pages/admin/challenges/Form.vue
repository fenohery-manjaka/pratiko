<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import FormField from '@/components/admin/FormField.vue';
import NativeSelect from '@/components/admin/NativeSelect.vue';
import TextArea from '@/components/admin/TextArea.vue';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/slug';
import {
    destroy,
    index,
    preview,
    publish,
    store,
    update,
} from '@/routes/admin/challenges';
import { update as handleReport } from '@/routes/admin/challenges/reports';
import type { ChallengeRow, Option } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Défis', href: index() }] },
});

type Report = {
    id: number;
    reason: string;
    message: string | null;
    createdAt: string | null;
    handled: boolean;
};

const props = defineProps<{
    challenge: (ChallengeRow & { source: string; reports: Report[] }) | null;
    templates: Record<string, string>;
    types: Option<string>[];
}>();

const type = ref<string | null>(props.types[0]?.value ?? null);
const form = useForm({
    source: props.challenge?.source ?? props.templates[type.value ?? ''] ?? '',
});

const untouched = computed(() =>
    Object.values(props.templates).includes(form.source),
);

function applyTemplate(): void {
    const template = props.templates[type.value ?? ''];

    if (
        template &&
        (untouched.value ||
            window.confirm('Remplacer le texte par le modèle de ce type ?'))
    ) {
        form.source = template;
    }
}

function save(): void {
    if (props.challenge) {
        form.put(update(props.challenge.id).url, { preserveScroll: true });
    } else {
        form.post(store().url);
    }
}

function setPublished(value: boolean): void {
    router.post(
        publish().url,
        { ids: [props.challenge?.id], publish: value },
        { preserveScroll: true },
    );
}

function remove(): void {
    if (props.challenge && window.confirm('Supprimer ce défi ?')) {
        router.delete(destroy(props.challenge.id).url);
    }
}

function toggleReport(report: Report): void {
    router.patch(handleReport(report.id).url, {}, { preserveScroll: true });
}
</script>

<template>
    <AdminPage
        :title="challenge ? challenge.title : 'Nouveau défi'"
        :description="
            challenge
                ? `${challenge.type} · ${challenge.isPublished ? 'publié' : 'brouillon'} · /outils/defis-code-ia?defi=${challenge.slug}`
                : 'Choisis un type, remplis le modèle, enregistre, puis joue l’aperçu.'
        "
    >
        <template v-if="challenge" #actions>
            <Button variant="outline" as-child>
                <a
                    :href="preview(challenge.id).url"
                    target="_blank"
                    rel="noopener"
                    >Jouer l'aperçu</a
                >
            </Button>
            <Button
                :disabled="form.isDirty"
                @click="setPublished(!challenge.isPublished)"
                >{{
                    challenge.isPublished ? 'Repasser en brouillon' : 'Publier'
                }}</Button
            >
        </template>

        <form class="grid gap-4" @submit.prevent="save">
            <FormField
                v-if="!challenge"
                label="Type de défi"
                for="type"
                hint="Le modèle propose un geste ; tu peux en enchaîner plusieurs (« ## Étape : choisir », « lignes » ou « ordonner »)."
            >
                <NativeSelect
                    id="type"
                    v-model="type"
                    :options="types"
                    @change="applyTemplate"
                />
            </FormField>
            <FormField
                label="Fiche"
                for="source"
                :error="form.errors.source"
                hint="Bon choix : « ### [x] ». Mauvais choix : « ### [ ] ». Retour d'un choix : une ligne qui commence par « > ». Lignes à trouver : « Attendu : 4, 6-9 »."
            >
                <TextArea
                    id="source"
                    v-model="form.source"
                    :rows="28"
                    class="font-mono md:text-[0.8125rem]"
                    spellcheck="false"
                />
            </FormField>
            <div class="flex flex-wrap items-center gap-3">
                <Button type="submit" :disabled="form.processing"
                    >Enregistrer</Button
                >
                <p v-if="form.isDirty" class="text-sm text-muted-foreground">
                    Modifications non enregistrées.
                </p>
                <Button
                    v-if="challenge && !challenge.isPublished"
                    type="button"
                    variant="ghost"
                    class="ml-auto text-red-600"
                    @click="remove"
                    >Supprimer</Button
                >
            </div>
        </form>

        <section v-if="challenge" class="grid gap-3">
            <h2 class="text-lg font-semibold">Signalements</h2>
            <ul class="divide-y rounded-xl border">
                <li
                    v-if="challenge.reports.length === 0"
                    class="p-6 text-center text-sm text-muted-foreground"
                >
                    Aucun signalement.
                </li>
                <li
                    v-for="report in challenge.reports"
                    :key="report.id"
                    class="flex flex-wrap items-center justify-between gap-3 p-4"
                    :class="report.handled && 'opacity-60'"
                >
                    <div class="min-w-0">
                        <p class="font-medium">{{ report.reason }}</p>
                        <p
                            v-if="report.message"
                            class="text-sm break-words whitespace-pre-line"
                        >
                            {{ report.message }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ formatDate(report.createdAt) }}
                        </p>
                    </div>
                    <Button
                        variant="outline"
                        size="sm"
                        @click="toggleReport(report)"
                        >{{
                            report.handled ? 'Rouvrir' : 'Marquer traité'
                        }}</Button
                    >
                </li>
            </ul>
        </section>
    </AdminPage>
</template>
