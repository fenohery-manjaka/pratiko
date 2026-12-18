<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import FormField from '@/components/admin/FormField.vue';
import NativeSelect from '@/components/admin/NativeSelect.vue';
import RichEditor from '@/components/admin/RichEditor.vue';
import SeoPanel from '@/components/admin/SeoPanel.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { slugify } from '@/lib/slug';
import { index, store, update } from '@/routes/admin/categories';
import type { Option } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Catégories', href: index() }] },
});

const props = defineProps<{
    category: {
        id: number | null;
        name: string;
        slug: string;
        intro_html: string;
        tool_id: number | null;
        position: number;
        seo_title: string;
        seo_description: string;
    };
    tools: Option<number>[];
}>();

const form = useForm({ ...props.category });
const slugTouched = ref(props.category.slug !== '');
watch(
    () => form.name,
    (name) => {
        if (!slugTouched.value) {
            form.slug = slugify(name);
        }
    },
);

function submit(): void {
    if (props.category.id) {
        form.put(update(props.category.id).url);
    } else {
        form.post(store().url);
    }
}
</script>

<template>
    <AdminPage
        :title="category.id ? 'Modifier la catégorie' : 'Nouvelle catégorie'"
    >
        <form class="grid max-w-3xl grid-cols-1 gap-5" @submit.prevent="submit">
            <FormField label="Nom" for="name" :error="form.errors.name">
                <Input id="name" v-model="form.name" maxlength="120" required />
            </FormField>
            <FormField
                label="Adresse (slug)"
                for="slug"
                :error="form.errors.slug"
                :hint="
                    `/blog/${form.slug}` +
                    (category.id
                        ? ' — la changer redirige l\'ancienne page et ses articles.'
                        : '')
                "
            >
                <Input
                    id="slug"
                    v-model="form.slug"
                    maxlength="120"
                    required
                    @input="slugTouched = true"
                />
            </FormField>
            <FormField label="Introduction" :error="form.errors.intro_html">
                <RichEditor v-model="form.intro_html" />
            </FormField>
            <div class="grid gap-5 sm:grid-cols-2">
                <FormField
                    label="Outil lié"
                    for="tool"
                    :error="form.errors.tool_id"
                >
                    <NativeSelect
                        id="tool"
                        v-model="form.tool_id"
                        :options="tools"
                        placeholder="Aucun"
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
            <SeoPanel
                v-model:title="form.seo_title"
                v-model:description="form.seo_description"
                :fallback-title="form.name"
                :url="`/blog/${form.slug}`"
                :errors="form.errors"
            />
            <div>
                <Button type="submit" :disabled="form.processing"
                    >Enregistrer</Button
                >
            </div>
        </form>
    </AdminPage>
</template>
