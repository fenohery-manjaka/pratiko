<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ExternalLink, Plus, Trash2 } from '@lucide/vue';
import { ref, watch } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import FormField from '@/components/admin/FormField.vue';
import MediaPicker from '@/components/admin/MediaPicker.vue';
import NativeSelect from '@/components/admin/NativeSelect.vue';
import TextArea from '@/components/admin/TextArea.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { slugify } from '@/lib/slug';
import { index, store, update } from '@/routes/admin/users';
import type { MediaItem, Option } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Comptes et auteurs', href: index() }] },
});

type Link = { label: string; url: string };

const props = defineProps<{
    user: {
        id: number | null;
        name: string;
        slug: string;
        email: string;
        role: string;
        bio: string;
        avatar_media_id: number | null;
        links: Link[];
        url: string | null;
    };
    roles: Option<string>[];
    media: MediaItem[];
}>();

const form = useForm({
    name: props.user.name,
    slug: props.user.slug,
    email: props.user.email,
    role: props.user.role,
    bio: props.user.bio,
    avatar_media_id: props.user.avatar_media_id,
    links: props.user.links.map((link) => ({ ...link })),
});

const slugTouched = ref(props.user.slug !== '');
watch(
    () => form.name,
    (name) => {
        if (!slugTouched.value) {
            form.slug = slugify(name);
        }
    },
);

function linkError(position: number, field: keyof Link): string | undefined {
    return (form.errors as Record<string, string>)[
        `links.${position}.${field}`
    ];
}

function submit(): void {
    if (props.user.id) {
        form.put(update(props.user.id).url);
    } else {
        form.post(store().url);
    }
}
</script>

<template>
    <AdminPage
        :title="user.id ? 'Modifier le compte' : 'Nouveau compte'"
        description="Le nom, la photo, la biographie et les liens forment la page auteur publique."
    >
        <template #actions>
            <Button v-if="user.url" variant="outline" as-child
                ><a :href="user.url" target="_blank" rel="noopener"
                    ><ExternalLink /> Page auteur</a
                ></Button
            >
        </template>
        <form class="grid max-w-3xl grid-cols-1 gap-5" @submit.prevent="submit">
            <div class="grid gap-5 sm:grid-cols-2">
                <FormField
                    label="Nom affiché"
                    for="name"
                    :error="form.errors.name"
                >
                    <Input
                        id="name"
                        v-model="form.name"
                        maxlength="120"
                        required
                    />
                </FormField>
                <FormField
                    label="Adresse de la page auteur"
                    for="slug"
                    :error="form.errors.slug"
                    :hint="`/auteur/${form.slug}`"
                >
                    <Input
                        id="slug"
                        v-model="form.slug"
                        maxlength="120"
                        required
                        @input="slugTouched = true"
                    />
                </FormField>
                <FormField
                    label="E-mail de connexion"
                    for="email"
                    :error="form.errors.email"
                >
                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                    />
                </FormField>
                <FormField
                    label="Rôle"
                    for="role"
                    :error="form.errors.role"
                    hint="Rédacteur : écrit ses brouillons, ne publie pas."
                >
                    <NativeSelect
                        id="role"
                        v-model="form.role"
                        :options="roles"
                    />
                </FormField>
            </div>
            <FormField
                label="Biographie"
                for="bio"
                :error="form.errors.bio"
                hint="Ton expérience, ce qui te rend crédible sur le sujet."
            >
                <TextArea
                    id="bio"
                    v-model="form.bio"
                    :rows="5"
                    :maxlength="2000"
                />
            </FormField>
            <FormField label="Photo" :error="form.errors.avatar_media_id">
                <MediaPicker
                    v-model="form.avatar_media_id"
                    :media="media"
                    label="Choisir une photo"
                />
            </FormField>
            <section class="grid grid-cols-1 gap-3 rounded-xl border p-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold">Liens (YouTube, réseaux…)</h2>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        :disabled="form.links.length >= 6"
                        @click="form.links.push({ label: '', url: 'https://' })"
                        ><Plus /> Ajouter</Button
                    >
                </div>
                <div
                    v-for="(link, position) in form.links"
                    :key="position"
                    class="grid gap-2 sm:grid-cols-[1fr_2fr_auto] sm:items-start"
                >
                    <FormField
                        label="Libellé"
                        :error="linkError(position, 'label')"
                        ><Input v-model="link.label" maxlength="60"
                    /></FormField>
                    <FormField
                        label="Adresse"
                        :error="linkError(position, 'url')"
                        ><Input v-model="link.url" type="url"
                    /></FormField>
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon"
                        class="mt-6 text-red-600"
                        aria-label="Retirer le lien"
                        @click="form.links.splice(position, 1)"
                        ><Trash2
                    /></Button>
                </div>
            </section>
            <div>
                <Button type="submit" :disabled="form.processing"
                    >Enregistrer</Button
                >
            </div>
        </form>
    </AdminPage>
</template>
