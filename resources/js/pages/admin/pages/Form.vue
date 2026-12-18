<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ExternalLink } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import FormField from '@/components/admin/FormField.vue';
import RichEditor from '@/components/admin/RichEditor.vue';
import SeoPanel from '@/components/admin/SeoPanel.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index, update } from '@/routes/admin/pages';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Pages fixes', href: index() }] },
});

const props = defineProps<{
    page: {
        id: number;
        title: string;
        body_html: string;
        seo_title: string;
        seo_description: string;
        url: string;
    };
}>();

const form = useForm({
    title: props.page.title,
    body_html: props.page.body_html,
    seo_title: props.page.seo_title,
    seo_description: props.page.seo_description,
});
</script>

<template>
    <AdminPage :title="'Modifier : ' + page.title">
        <template #actions>
            <Button variant="outline" as-child
                ><a :href="page.url" target="_blank" rel="noopener"
                    ><ExternalLink /> Voir la page</a
                ></Button
            >
        </template>
        <form
            class="grid max-w-4xl grid-cols-1 gap-5"
            @submit.prevent="
                form.put(update(page.id).url, { preserveScroll: true })
            "
        >
            <FormField label="Titre" for="title" :error="form.errors.title">
                <Input
                    id="title"
                    v-model="form.title"
                    maxlength="200"
                    required
                />
            </FormField>
            <FormField label="Contenu" :error="form.errors.body_html">
                <RichEditor v-model="form.body_html" />
            </FormField>
            <SeoPanel
                v-model:title="form.seo_title"
                v-model:description="form.seo_description"
                :fallback-title="form.title"
                :url="page.url"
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
