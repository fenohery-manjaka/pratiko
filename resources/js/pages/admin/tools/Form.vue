<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp, ExternalLink, Plus, Trash2 } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import FormField from '@/components/admin/FormField.vue';
import NativeSelect from '@/components/admin/NativeSelect.vue';
import RichEditor from '@/components/admin/RichEditor.vue';
import SeoPanel from '@/components/admin/SeoPanel.vue';
import TextArea from '@/components/admin/TextArea.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { destroy, index, store, update } from '@/routes/admin/tools';
import type { Option } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Outils', href: index() }] },
});

type Faq = { question: string; answer_html: string };

const props = defineProps<{
    tool: {
        id: number | null;
        name: string;
        slug: string;
        component_key: string;
        summary: string;
        intro_html: string;
        howto_html: string;
        is_published: boolean;
        position: number;
        seo_title: string;
        seo_description: string;
        faqs: Faq[];
        url: string | null;
        wasPublished: boolean;
    };
    components: Option<string>[];
}>();

const form = useForm({
    name: props.tool.name,
    slug: props.tool.slug,
    component_key: props.tool.component_key,
    summary: props.tool.summary,
    intro_html: props.tool.intro_html,
    howto_html: props.tool.howto_html,
    is_published: props.tool.is_published,
    position: props.tool.position,
    seo_title: props.tool.seo_title,
    seo_description: props.tool.seo_description,
    faqs: props.tool.faqs.map((faq) => ({ ...faq })),
});

function move(position: number, direction: -1 | 1): void {
    const target = position + direction;

    if (target < 0 || target >= form.faqs.length) {
        return;
    }

    const [item] = form.faqs.splice(position, 1);
    form.faqs.splice(target, 0, item);
}

function submit(): void {
    if (props.tool.id) {
        form.put(update(props.tool.id).url, { preserveScroll: true });
    } else {
        form.post(store().url);
    }
}

function remove(): void {
    if (props.tool.id && window.confirm('Supprimer cet outil ?')) {
        router.delete(destroy(props.tool.id).url);
    }
}

function faqError(position: number, field: keyof Faq): string | undefined {
    return (form.errors as Record<string, string>)[`faqs.${position}.${field}`];
}
</script>

<template>
    <AdminPage
        :title="tool.id ? 'Modifier l\'outil' : 'Nouvelle page d\'outil'"
    >
        <template #actions>
            <Button
                v-if="tool.url && tool.wasPublished"
                variant="outline"
                as-child
            >
                <a :href="tool.url" target="_blank" rel="noopener"
                    ><ExternalLink /> Voir la page</a
                >
            </Button>
            <Button
                v-if="tool.id && !tool.wasPublished"
                variant="ghost"
                class="text-red-600"
                @click="remove"
                ><Trash2 /> Supprimer</Button
            >
        </template>

        <form class="grid max-w-4xl grid-cols-1 gap-5" @submit.prevent="submit">
            <div class="grid gap-5 sm:grid-cols-2">
                <FormField label="Nom" for="name" :error="form.errors.name">
                    <Input
                        id="name"
                        v-model="form.name"
                        maxlength="120"
                        required
                    />
                </FormField>
                <FormField
                    label="Adresse (slug)"
                    for="slug"
                    :error="form.errors.slug"
                    :hint="`/outils/${form.slug}`"
                >
                    <Input
                        id="slug"
                        v-model="form.slug"
                        maxlength="120"
                        required
                    />
                    <p
                        v-if="tool.wasPublished && form.slug !== tool.slug"
                        class="text-xs text-amber-700"
                    >
                        L'adresse change : une redirection 301 sera créée.
                    </p>
                </FormField>
                <FormField
                    label="Calculateur"
                    for="component"
                    :error="form.errors.component_key"
                >
                    <NativeSelect
                        id="component"
                        v-model="form.component_key"
                        :options="components"
                    />
                </FormField>
                <FormField
                    label="Ordre d'affichage"
                    for="position"
                    :error="form.errors.position"
                >
                    <Input
                        id="position"
                        v-model="form.position"
                        type="number"
                        min="0"
                    />
                </FormField>
            </div>

            <FormField
                label="Phrase de présentation"
                for="summary"
                :error="form.errors.summary"
                hint="Sous le titre et dans la liste des outils."
            >
                <TextArea
                    id="summary"
                    v-model="form.summary"
                    :rows="2"
                    :maxlength="255"
                />
            </FormField>

            <FormField
                label="Texte explicatif (sous le calculateur)"
                :error="form.errors.intro_html"
            >
                <RichEditor v-model="form.intro_html" />
            </FormField>

            <FormField label="Mode d'emploi" :error="form.errors.howto_html">
                <RichEditor v-model="form.howto_html" />
            </FormField>

            <section class="grid grid-cols-1 gap-4 rounded-xl border p-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold">Questions fréquentes</h2>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="
                            form.faqs.push({ question: '', answer_html: '' })
                        "
                        ><Plus /> Ajouter</Button
                    >
                </div>
                <p
                    v-if="form.faqs.length === 0"
                    class="text-sm text-muted-foreground"
                >
                    Aucune question. Vise 5 à 8 questions.
                </p>
                <div
                    v-for="(faq, position) in form.faqs"
                    :key="position"
                    class="grid grid-cols-1 gap-3 rounded-lg border p-3"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs text-muted-foreground"
                            >Question {{ position + 1 }}</span
                        >
                        <div class="flex gap-1">
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-sm"
                                aria-label="Monter"
                                @click="move(position, -1)"
                                ><ArrowUp
                            /></Button>
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-sm"
                                aria-label="Descendre"
                                @click="move(position, 1)"
                                ><ArrowDown
                            /></Button>
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-sm"
                                class="text-red-600"
                                aria-label="Supprimer la question"
                                @click="form.faqs.splice(position, 1)"
                                ><Trash2
                            /></Button>
                        </div>
                    </div>
                    <FormField
                        label="Question"
                        :error="faqError(position, 'question')"
                    >
                        <Input v-model="faq.question" maxlength="255" />
                    </FormField>
                    <FormField
                        label="Réponse"
                        :error="faqError(position, 'answer_html')"
                    >
                        <RichEditor v-model="faq.answer_html" />
                    </FormField>
                </div>
            </section>

            <SeoPanel
                v-model:title="form.seo_title"
                v-model:description="form.seo_description"
                :fallback-title="form.name"
                :fallback-description="form.summary"
                :url="`/outils/${form.slug}`"
                :errors="form.errors"
            />

            <label class="flex items-center gap-2 text-sm">
                <input
                    v-model="form.is_published"
                    type="checkbox"
                    class="size-4"
                />
                Publier la page (visible sur le site et dans le sitemap)
            </label>

            <div>
                <Button type="submit" :disabled="form.processing"
                    >Enregistrer</Button
                >
            </div>
        </form>
    </AdminPage>
</template>
