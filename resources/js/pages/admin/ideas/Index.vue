<script setup lang="ts">
import { Link, router, useForm } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import FormField from '@/components/admin/FormField.vue';
import NativeSelect from '@/components/admin/NativeSelect.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { destroy, index, store, update } from '@/routes/admin/ideas';
import { create as createPost } from '@/routes/admin/posts';
import type { Option } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: "Idées d'articles", href: index() }] },
});

type Idea = {
    id: number;
    question: string;
    keyword: string | null;
    tool_id: number | null;
    status: string;
    post_id: number | null;
    post: string | null;
};

defineProps<{
    ideas: Idea[];
    statuses: Option<string>[];
    tools: Option<number>[];
}>();

const form = useForm({
    question: '',
    keyword: '',
    tool_id: null as number | null,
    status: 'todo',
    post_id: null as number | null,
});

function add(): void {
    form.post(store().url, {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}

function setStatus(idea: Idea, status: string): void {
    router.put(
        update(idea.id).url,
        { ...idea, status },
        { preserveScroll: true },
    );
}

function remove(idea: Idea): void {
    if (window.confirm('Supprimer cette idée ?')) {
        router.delete(destroy(idea.id).url, { preserveScroll: true });
    }
}
</script>

<template>
    <AdminPage
        title="Idées d'articles"
        description="La liste des sujets : une vraie question, son mot-clé et l'outil vers lequel l'article mènera."
    >
        <form
            class="grid gap-3 rounded-xl border p-4 md:grid-cols-[2fr_1fr_1fr_auto] md:items-end"
            @submit.prevent="add"
        >
            <FormField
                label="Question"
                for="question"
                :error="form.errors.question"
            >
                <Input
                    id="question"
                    v-model="form.question"
                    maxlength="255"
                    placeholder="Quelle hauteur de marche pour un escalier ?"
                    required
                />
            </FormField>
            <FormField
                label="Mot-clé"
                for="keyword"
                :error="form.errors.keyword"
            >
                <Input id="keyword" v-model="form.keyword" maxlength="120" />
            </FormField>
            <FormField label="Outil lié" for="idea-tool">
                <NativeSelect
                    id="idea-tool"
                    v-model="form.tool_id"
                    :options="tools"
                    placeholder="Aucun"
                />
            </FormField>
            <Button type="submit" :disabled="form.processing"
                ><Plus /> Ajouter</Button
            >
        </form>

        <ul class="divide-y rounded-xl border">
            <li
                v-if="ideas.length === 0"
                class="p-6 text-center text-sm text-muted-foreground"
            >
                Aucune idée pour l'instant.
            </li>
            <li
                v-for="idea in ideas"
                :key="idea.id"
                class="grid gap-2 p-4 sm:grid-cols-[1fr_auto] sm:items-center"
            >
                <div>
                    <p class="font-medium">{{ idea.question }}</p>
                    <p class="text-xs text-muted-foreground">
                        {{ idea.keyword || 'sans mot-clé' }}
                        <template v-if="idea.tool_id">
                            ·
                            {{
                                tools.find((t) => t.value === idea.tool_id)
                                    ?.label
                            }}</template
                        >
                        <template v-if="idea.post">
                            · article : {{ idea.post }}</template
                        >
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <select
                        :value="idea.status"
                        class="h-8 rounded-md border bg-transparent px-2 text-sm"
                        :aria-label="'État de : ' + idea.question"
                        @change="
                            setStatus(
                                idea,
                                ($event.target as HTMLSelectElement).value,
                            )
                        "
                    >
                        <option
                            v-for="status in statuses"
                            :key="status.value"
                            :value="status.value"
                        >
                            {{ status.label }}
                        </option>
                    </select>
                    <Button
                        v-if="!idea.post_id"
                        variant="outline"
                        size="sm"
                        as-child
                    >
                        <Link
                            :href="
                                createPost({
                                    query: {
                                        title: idea.question,
                                        tool: idea.tool_id ?? undefined,
                                    },
                                })
                            "
                            >Rédiger</Link
                        >
                    </Button>
                    <Button
                        variant="ghost"
                        size="sm"
                        class="text-red-600"
                        @click="remove(idea)"
                        >Supprimer</Button
                    >
                </div>
            </li>
        </ul>
    </AdminPage>
</template>
