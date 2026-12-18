<script setup lang="ts">
import { Link, router, useForm } from '@inertiajs/vue3';
import { CheckCircle2, CircleAlert, Eye, Trash2 } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import FormField from '@/components/admin/FormField.vue';
import MediaPicker from '@/components/admin/MediaPicker.vue';
import NativeSelect from '@/components/admin/NativeSelect.vue';
import RichEditor from '@/components/admin/RichEditor.vue';
import SeoPanel from '@/components/admin/SeoPanel.vue';
import TextArea from '@/components/admin/TextArea.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { slugify } from '@/lib/slug';
import { destroy, index, store, update } from '@/routes/admin/posts';
import type { MediaItem, Option } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Articles', href: index() }] },
});

type PostForm = {
    id: number | null;
    type: string;
    title: string;
    slug: string;
    excerpt: string;
    body_html: string;
    category_id: number | null;
    tool_id: number | null;
    cover_media_id: number | null;
    status: string;
    seo_title: string;
    seo_description: string;
    canonical_url: string;
    noindex: boolean;
    publishedAt: string | null;
    url: string | null;
    previewUrl: string | null;
    wasPublished: boolean;
};

const props = defineProps<{
    post: PostForm;
    canPublish: boolean;
    types: Option<string>[];
    categories: Option<number>[];
    tools: Option<number>[];
    media: MediaItem[];
    siteUrl: string;
}>();

const form = useForm({
    type: props.post.type,
    title: props.post.title,
    slug: props.post.slug,
    excerpt: props.post.excerpt,
    body_html: props.post.body_html,
    category_id: props.post.category_id,
    tool_id: props.post.tool_id,
    cover_media_id: props.post.cover_media_id,
    status: props.post.status,
    seo_title: props.post.seo_title,
    seo_description: props.post.seo_description,
    canonical_url: props.post.canonical_url,
    noindex: props.post.noindex,
});

const slugTouched = ref(props.post.slug !== '');
watch(
    () => form.title,
    (title) => {
        if (!slugTouched.value) {
            form.slug = slugify(title);
        }
    },
);

const categorySlug = computed(() => {
    const label =
        props.categories.find((category) => category.value === form.category_id)
            ?.label ?? 'categorie';

    return slugify(label);
});
const publicUrl = computed(
    () =>
        `${props.siteUrl}/blog/${categorySlug.value}/${form.slug || 'adresse'}`,
);
const slugChangedAfterPublication = computed(
    () => props.post.wasPublished && form.slug !== props.post.slug,
);

/** Contrôles du cahier des charges avant publication. */
const checks = computed(() => {
    const html = form.body_html;
    const toolLinks =
        (html.match(/href="[^"]*\/outils\//g) ?? []).length +
        (form.tool_id ? 1 : 0);
    const articleLinks = (
        html.match(/href="[^"]*\/blog\/[^"/]+\/[^"]+"/g) ?? []
    ).length;
    const words = html
        .replace(/<[^>]+>/g, ' ')
        .split(/\s+/)
        .filter(Boolean).length;

    return [
        {
            ok:
                form.title.length > 0 &&
                (form.seo_title || form.title).length <= 60,
            label: 'Titre SEO de 60 caractères au plus',
        },
        {
            ok: (form.seo_description || form.excerpt).length >= 50,
            label: "Description ou résumé d'au moins 50 caractères",
        },
        {
            ok: form.cover_media_id !== null,
            label: 'Image de couverture avec texte alternatif',
        },
        {
            ok: toolLinks >= 1,
            label: 'Au moins un lien vers un outil (outil lié ou lien dans le texte)',
        },
        {
            ok: articleLinks >= 2,
            label: "Au moins deux liens vers d'autres articles",
        },
        {
            ok: /<h2[\s>]/.test(html),
            label: 'Au moins un titre de partie (H2)',
        },
        {
            ok: words >= 800,
            label: `800 mots au moins (${words} actuellement)`,
        },
    ];
});

function submit(): void {
    if (props.post.id) {
        form.put(update(props.post.id).url, { preserveScroll: true });
    } else {
        form.post(store().url);
    }
}

function remove(): void {
    if (
        props.post.id &&
        window.confirm('Supprimer cet article ? Cette action est définitive.')
    ) {
        router.delete(destroy(props.post.id).url);
    }
}
</script>

<template>
    <AdminPage
        :title="post.id ? 'Modifier l\'article' : 'Nouvel article'"
        :description="
            post.url
                ? 'Publié : ' + post.url
                : 'Brouillon : invisible sur le site tant qu\'il n\'est pas publié.'
        "
    >
        <template #actions>
            <Button v-if="post.previewUrl" variant="outline" as-child>
                <a :href="post.previewUrl" target="_blank" rel="noopener"
                    ><Eye /> Aperçu</a
                >
            </Button>
            <Button
                v-if="post.id"
                variant="ghost"
                class="text-red-600"
                @click="remove"
                ><Trash2 /> Supprimer</Button
            >
        </template>

        <form
            class="grid grid-cols-[minmax(0,1fr)] gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]"
            @submit.prevent="submit"
        >
            <div class="grid min-w-0 grid-cols-1 content-start gap-5">
                <FormField label="Titre" for="title" :error="form.errors.title">
                    <Input
                        id="title"
                        v-model="form.title"
                        maxlength="200"
                        required
                        class="text-lg"
                    />
                </FormField>

                <FormField
                    label="Adresse (slug)"
                    for="slug"
                    :error="form.errors.slug"
                    :hint="publicUrl"
                >
                    <Input
                        id="slug"
                        v-model="form.slug"
                        maxlength="160"
                        required
                        @input="slugTouched = true"
                    />
                    <p
                        v-if="slugChangedAfterPublication"
                        class="text-xs text-amber-700"
                    >
                        L'adresse change : une redirection 301 sera créée depuis
                        l'ancienne.
                    </p>
                </FormField>

                <FormField
                    label="Résumé (chapeau)"
                    for="excerpt"
                    :error="form.errors.excerpt"
                    hint="Une ou deux phrases, affichées sous le titre et dans les listes."
                >
                    <TextArea
                        id="excerpt"
                        v-model="form.excerpt"
                        :rows="2"
                        :maxlength="300"
                    />
                </FormField>

                <FormField
                    label="Contenu"
                    for="body"
                    :error="form.errors.body_html"
                >
                    <RichEditor
                        id="body"
                        v-model="form.body_html"
                        :media="media"
                    />
                </FormField>

                <SeoPanel
                    v-model:title="form.seo_title"
                    v-model:description="form.seo_description"
                    :fallback-title="form.title"
                    :fallback-description="form.excerpt"
                    :url="publicUrl"
                    :errors="form.errors"
                />

                <section class="grid grid-cols-1 gap-4 rounded-xl border p-4">
                    <h2 class="font-semibold">Options avancées</h2>
                    <FormField
                        label="URL canonique (si le contenu existe ailleurs)"
                        for="canonical_url"
                        :error="form.errors.canonical_url"
                    >
                        <Input
                            id="canonical_url"
                            v-model="form.canonical_url"
                            type="url"
                            placeholder="Vide : l'adresse de l'article"
                        />
                    </FormField>
                    <label class="flex items-center gap-2 text-sm">
                        <input
                            v-model="form.noindex"
                            type="checkbox"
                            class="size-4"
                        />
                        Ne pas indexer cet article (noindex)
                    </label>
                </section>
            </div>

            <aside class="grid content-start gap-5">
                <section class="grid grid-cols-1 gap-4 rounded-xl border p-4">
                    <FormField
                        label="État"
                        for="status"
                        :error="form.errors.status"
                    >
                        <NativeSelect
                            id="status"
                            v-model="form.status"
                            :options="
                                canPublish
                                    ? [
                                          {
                                              value: 'draft',
                                              label: 'Brouillon',
                                          },
                                          {
                                              value: 'published',
                                              label: 'Publié',
                                          },
                                      ]
                                    : [{ value: 'draft', label: 'Brouillon' }]
                            "
                        />
                        <p
                            v-if="!canPublish"
                            class="text-xs text-muted-foreground"
                        >
                            Seul l'administrateur publie.
                        </p>
                    </FormField>
                    <Button type="submit" :disabled="form.processing">{{
                        form.processing ? 'Enregistrement…' : 'Enregistrer'
                    }}</Button>
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm text-emerald-700"
                    >
                        Enregistré.
                    </p>
                </section>

                <section class="grid grid-cols-1 gap-4 rounded-xl border p-4">
                    <FormField
                        label="Catégorie"
                        for="category"
                        :error="form.errors.category_id"
                    >
                        <NativeSelect
                            id="category"
                            v-model="form.category_id"
                            :options="categories"
                            placeholder="Choisir…"
                        />
                        <Link
                            v-if="categories.length === 0"
                            href="/admin/categories/create"
                            class="text-xs underline"
                            >Créer une catégorie d'abord</Link
                        >
                    </FormField>
                    <FormField
                        label="Type"
                        for="type"
                        :error="form.errors.type"
                    >
                        <NativeSelect
                            id="type"
                            v-model="form.type"
                            :options="types"
                        />
                    </FormField>
                    <FormField
                        label="Outil lié"
                        for="tool"
                        :error="form.errors.tool_id"
                        hint="Affiche l'encadré « Calcule-le directement »."
                    >
                        <NativeSelect
                            id="tool"
                            v-model="form.tool_id"
                            :options="tools"
                            placeholder="Aucun"
                        />
                    </FormField>
                    <FormField
                        label="Image de couverture"
                        :error="form.errors.cover_media_id"
                    >
                        <MediaPicker
                            v-model="form.cover_media_id"
                            :media="media"
                        />
                    </FormField>
                </section>

                <section class="rounded-xl border p-4">
                    <h2 class="font-semibold">Avant de publier</h2>
                    <ul class="mt-3 grid gap-2 text-sm">
                        <li
                            v-for="check in checks"
                            :key="check.label"
                            class="flex gap-2"
                        >
                            <CheckCircle2
                                v-if="check.ok"
                                class="mt-0.5 size-4 shrink-0 text-emerald-600"
                            />
                            <CircleAlert
                                v-else
                                class="mt-0.5 size-4 shrink-0 text-amber-600"
                            />
                            <span
                                :class="check.ok ? 'text-muted-foreground' : ''"
                                >{{ check.label }}</span
                            >
                        </li>
                    </ul>
                </section>
            </aside>
        </form>
    </AdminPage>
</template>
