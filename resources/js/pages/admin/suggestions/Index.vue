<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import FormField from '@/components/admin/FormField.vue';
import NativeSelect from '@/components/admin/NativeSelect.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { destroy, index, store, update } from '@/routes/admin/suggestions';
import type { Option } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Suggestions', href: index() }] },
});

type Suggestion = {
    id: number;
    tool_id: number;
    mechanism: string | null;
    phrase: string;
    target_tool_id: number | null;
    target_post_id: number | null;
    position: number;
    is_active: boolean;
    clicks: number;
    tool: string;
    target: string | null;
};

const props = defineProps<{
    suggestions: Suggestion[];
    tools: Option<number>[];
    posts: Option<number>[];
    mechanisms: Option<string>[];
}>();

const editing = ref<number | null>(null);
const form = useForm({
    tool_id: null as number | null,
    mechanism: null as string | null,
    phrase: '',
    target_tool_id: null as number | null,
    target_post_id: null as number | null,
    position: 0,
    is_active: true,
});

const targets = computed(() =>
    props.tools.filter((tool) => tool.value !== form.tool_id),
);

function edit(suggestion: Suggestion): void {
    editing.value = suggestion.id;
    form.clearErrors();
    form.tool_id = suggestion.tool_id;
    form.mechanism = suggestion.mechanism;
    form.phrase = suggestion.phrase;
    form.target_tool_id = suggestion.target_tool_id;
    form.target_post_id = suggestion.target_post_id;
    form.position = suggestion.position;
    form.is_active = suggestion.is_active;
}

function stop(): void {
    editing.value = null;
    form.reset();
    form.clearErrors();
}

function save(): void {
    const options = { preserveScroll: true, onSuccess: stop };

    if (editing.value) {
        form.put(update(editing.value).url, options);
    } else {
        form.post(store().url, options);
    }
}

function remove(suggestion: Suggestion): void {
    if (window.confirm('Supprimer cette suggestion ?')) {
        router.delete(destroy(suggestion.id).url, {
            preserveScroll: true,
            onSuccess: () => editing.value === suggestion.id && stop(),
        });
    }
}
</script>

<template>
    <AdminPage
        title="Suggestions"
        description="Après un résultat, le visiteur voit une seule proposition : l'outil ou le guide utile juste après."
    >
        <form
            class="grid gap-4 rounded-xl border p-4 md:grid-cols-2"
            @submit.prevent="save"
        >
            <FormField
                label="Après l'outil"
                for="tool_id"
                :error="form.errors.tool_id"
            >
                <NativeSelect
                    id="tool_id"
                    v-model="form.tool_id"
                    :options="tools"
                    placeholder="Choisir"
                />
            </FormField>
            <FormField
                label="Seulement si ce mécanisme est raté"
                for="mechanism"
                hint="Pour le jeu de défis. Laisse vide pour toujours proposer."
                :error="form.errors.mechanism"
            >
                <NativeSelect
                    id="mechanism"
                    v-model="form.mechanism"
                    :options="mechanisms"
                    placeholder="Toujours"
                />
            </FormField>
            <FormField
                label="Phrase affichée"
                for="phrase"
                class="md:col-span-2"
                :error="form.errors.phrase"
            >
                <Input
                    id="phrase"
                    v-model="form.phrase"
                    maxlength="160"
                    placeholder="Calcule ton prix de vente avant de lancer"
                    required
                />
            </FormField>
            <FormField
                label="Mène à l'outil"
                for="target_tool_id"
                :error="form.errors.target_tool_id"
            >
                <NativeSelect
                    id="target_tool_id"
                    v-model="form.target_tool_id"
                    :options="targets"
                    placeholder="Aucun"
                    @change="form.target_post_id = null"
                />
            </FormField>
            <FormField
                label="… ou au guide"
                for="target_post_id"
                :error="form.errors.target_post_id"
            >
                <NativeSelect
                    id="target_post_id"
                    v-model="form.target_post_id"
                    :options="posts"
                    placeholder="Aucun"
                    @change="form.target_tool_id = null"
                />
            </FormField>
            <FormField
                label="Ordre"
                for="position"
                hint="La plus petite passe d'abord."
                :error="form.errors.position"
            >
                <Input
                    id="position"
                    v-model.number="form.position"
                    type="number"
                    min="0"
                    max="9999"
                />
            </FormField>
            <label class="flex items-center gap-2 self-center text-sm">
                <input
                    v-model="form.is_active"
                    type="checkbox"
                    class="size-4"
                />
                Active
            </label>
            <div class="flex gap-2 md:col-span-2">
                <Button type="submit" :disabled="form.processing">{{
                    editing ? 'Enregistrer' : 'Ajouter'
                }}</Button>
                <Button
                    v-if="editing"
                    type="button"
                    variant="outline"
                    @click="stop"
                    >Annuler</Button
                >
            </div>
        </form>

        <ul class="divide-y rounded-xl border">
            <li
                v-if="suggestions.length === 0"
                class="p-6 text-center text-sm text-muted-foreground"
            >
                Aucune suggestion pour l'instant.
            </li>
            <li
                v-for="suggestion in suggestions"
                :key="suggestion.id"
                class="flex flex-wrap items-center justify-between gap-3 p-4"
            >
                <div class="min-w-0">
                    <p class="font-medium">
                        {{ suggestion.phrase }}
                        <span
                            v-if="!suggestion.is_active"
                            class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-800"
                            >Inactive</span
                        >
                    </p>
                    <p class="text-xs text-muted-foreground">
                        {{ suggestion.tool }} → {{ suggestion.target }}
                        <template v-if="suggestion.mechanism">
                            · si « {{ suggestion.mechanism }} » est
                            raté</template
                        >
                        · {{ suggestion.clicks }} clic{{
                            suggestion.clicks > 1 ? 's' : ''
                        }}
                    </p>
                </div>
                <div class="flex gap-2">
                    <Button
                        variant="outline"
                        size="sm"
                        @click="edit(suggestion)"
                        >Modifier</Button
                    >
                    <Button
                        variant="ghost"
                        size="sm"
                        class="text-red-600"
                        @click="remove(suggestion)"
                        >Supprimer</Button
                    >
                </div>
            </li>
        </ul>
    </AdminPage>
</template>
