<script setup lang="ts">
import { computed } from 'vue';
import FormField from '@/components/admin/FormField.vue';
import TextArea from '@/components/admin/TextArea.vue';
import { Input } from '@/components/ui/input';

const props = defineProps<{
    fallbackTitle: string;
    fallbackDescription?: string;
    url: string;
    siteName?: string;
    errors: Partial<Record<'seo_title' | 'seo_description', string>>;
}>();

const title = defineModel<string>('title', { required: true });
const description = defineModel<string>('description', { required: true });

const shownTitle = computed(() => {
    const base = title.value || props.fallbackTitle || 'Titre de la page';
    const full = props.siteName ? `${base} · ${props.siteName}` : base;

    return full.length <= 60 ? full : base.slice(0, 59) + '…';
});
const shownDescription = computed(() =>
    (description.value || props.fallbackDescription || '').slice(0, 155),
);

function counterClass(length: number, max: number): string {
    return length > max
        ? 'text-red-600'
        : length > max * 0.9
          ? 'text-amber-600'
          : 'text-muted-foreground';
}
</script>

<template>
    <section class="grid grid-cols-1 gap-4 rounded-xl border p-4">
        <h2 class="font-semibold">Référencement (SEO)</h2>

        <FormField label="Titre SEO" for="seo_title" :error="errors.seo_title">
            <Input
                id="seo_title"
                v-model="title"
                maxlength="60"
                :placeholder="fallbackTitle"
            />
            <p class="text-xs" :class="counterClass(title.length, 60)">
                {{ title.length }} / 60 caractères. Vide : le titre de la page
                est repris.
            </p>
        </FormField>

        <FormField
            label="Description SEO"
            for="seo_description"
            :error="errors.seo_description"
        >
            <TextArea
                id="seo_description"
                v-model="description"
                :rows="3"
                :maxlength="155"
            />
            <p class="text-xs" :class="counterClass(description.length, 155)">
                {{ description.length }} / 155 caractères. Vide : le résumé est
                repris.
            </p>
        </FormField>

        <div class="rounded-lg bg-muted/50 p-3">
            <p class="text-xs text-muted-foreground">Aperçu dans Google</p>
            <p class="mt-1 truncate text-xs text-emerald-700">{{ url }}</p>
            <p class="truncate text-lg text-blue-800 dark:text-blue-400">
                {{ shownTitle }}
            </p>
            <p class="line-clamp-2 text-sm text-muted-foreground">
                {{
                    shownDescription ||
                    'Ajoute une description pour donner envie de cliquer.'
                }}
            </p>
        </div>
    </section>
</template>
