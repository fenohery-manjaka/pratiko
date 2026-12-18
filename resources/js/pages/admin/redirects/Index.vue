<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import FormField from '@/components/admin/FormField.vue';
import Pager from '@/components/admin/Pager.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatDate } from '@/lib/slug';
import { destroy, index, store } from '@/routes/admin/redirects';
import type { Paginated } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Redirections', href: index() }] },
});

defineProps<{
    redirects: Paginated<{
        id: number;
        from_path: string;
        to_path: string;
        hits: number;
        lastHitAt: string | null;
    }>;
}>();

const form = useForm({ from_path: '', to_path: '' });

function remove(id: number): void {
    if (
        window.confirm(
            "Supprimer cette redirection ? L'ancienne adresse renverra une erreur 404.",
        )
    ) {
        router.delete(destroy(id).url, { preserveScroll: true });
    }
}
</script>

<template>
    <AdminPage
        title="Redirections 301"
        description="Créées automatiquement quand l'adresse d'un contenu publié change. Ajoute ici les autres cas."
    >
        <form
            class="grid gap-3 rounded-xl border p-4 md:grid-cols-[1fr_1fr_auto] md:items-end"
            @submit.prevent="
                form.post(store().url, {
                    preserveScroll: true,
                    onSuccess: () => form.reset(),
                })
            "
        >
            <FormField
                label="Ancienne adresse"
                for="from"
                :error="form.errors.from_path"
                ><Input
                    id="from"
                    v-model="form.from_path"
                    placeholder="/blog/ancienne-adresse"
                    required
            /></FormField>
            <FormField
                label="Nouvelle adresse"
                for="to"
                :error="form.errors.to_path"
                ><Input
                    id="to"
                    v-model="form.to_path"
                    placeholder="/blog/escaliers/nouvelle-adresse"
                    required
            /></FormField>
            <Button type="submit" :disabled="form.processing"
                ><Plus /> Ajouter</Button
            >
        </form>

        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full min-w-[36rem] text-sm">
                <thead
                    class="bg-muted/50 text-left text-xs text-muted-foreground"
                >
                    <tr>
                        <th class="p-3 font-medium">De</th>
                        <th class="p-3 font-medium">Vers</th>
                        <th class="p-3 font-medium">Passages</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-if="redirects.data.length === 0">
                        <td
                            colspan="4"
                            class="p-6 text-center text-muted-foreground"
                        >
                            Aucune redirection.
                        </td>
                    </tr>
                    <tr v-for="redirect in redirects.data" :key="redirect.id">
                        <td class="p-3 font-mono text-xs">
                            {{ redirect.from_path }}
                        </td>
                        <td class="p-3 font-mono text-xs">
                            {{ redirect.to_path }}
                        </td>
                        <td class="p-3">
                            {{ redirect.hits
                            }}<span
                                v-if="redirect.lastHitAt"
                                class="block text-xs text-muted-foreground"
                                >dernier :
                                {{ formatDate(redirect.lastHitAt) }}</span
                            >
                        </td>
                        <td class="p-3 text-right">
                            <Button
                                variant="ghost"
                                size="sm"
                                class="text-red-600"
                                @click="remove(redirect.id)"
                                >Supprimer</Button
                            >
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pager :page="redirects" />
    </AdminPage>
</template>
