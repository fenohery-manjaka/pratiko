<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Download } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import Pager from '@/components/admin/Pager.vue';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/slug';
import { destroy, exportMethod, index } from '@/routes/admin/subscribers';
import type { Paginated } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Abonnés', href: index() }] },
});

type Subscriber = {
    id: number;
    email: string;
    source: string;
    createdAt: string | null;
    status: string;
};

defineProps<{
    subscribers: Paginated<Subscriber>;
    counts: { active: number; pending: number; unsubscribed: number };
    retentionDays: number;
}>();

function remove(subscriber: Subscriber): void {
    if (
        window.confirm(
            `Supprimer définitivement ${subscriber.email} ? (demande d'effacement)`,
        )
    ) {
        router.delete(destroy(subscriber.id).url, { preserveScroll: true });
    }
}
</script>

<template>
    <AdminPage
        title="Abonnés à la liste"
        :description="`Inscription en deux temps : l'adresse compte seulement après le clic de confirmation. Les inscriptions jamais confirmées sont effacées après ${retentionDays} jours.`"
    >
        <template #actions>
            <Button variant="outline" as-child>
                <a :href="exportMethod().url"
                    ><Download /> Exporter les confirmés (CSV)</a
                >
            </Button>
        </template>

        <dl class="grid grid-cols-3 gap-3">
            <div class="rounded-xl border p-4">
                <dt class="text-xs text-muted-foreground">Confirmés</dt>
                <dd class="text-2xl font-semibold">{{ counts.active }}</dd>
            </div>
            <div class="rounded-xl border p-4">
                <dt class="text-xs text-muted-foreground">En attente</dt>
                <dd class="text-2xl font-semibold">{{ counts.pending }}</dd>
            </div>
            <div class="rounded-xl border p-4">
                <dt class="text-xs text-muted-foreground">Désinscrits</dt>
                <dd class="text-2xl font-semibold">
                    {{ counts.unsubscribed }}
                </dd>
            </div>
        </dl>

        <p
            v-if="subscribers.data.length === 0"
            class="rounded-xl border border-dashed p-6 text-center text-sm text-muted-foreground"
        >
            Aucun abonné pour l'instant. Le formulaire est sur l'accueil, les
            articles et les pages d'outil.
        </p>
        <ul v-else class="divide-y rounded-xl border">
            <li
                v-for="subscriber in subscribers.data"
                :key="subscriber.id"
                class="flex flex-wrap items-center justify-between gap-2 p-3"
            >
                <div>
                    <p class="font-medium">{{ subscriber.email }}</p>
                    <p class="text-xs text-muted-foreground">
                        {{ subscriber.status }} · depuis «
                        {{ subscriber.source }} » ·
                        {{ formatDate(subscriber.createdAt) }}
                    </p>
                </div>
                <Button
                    variant="ghost"
                    size="sm"
                    class="text-red-600"
                    @click="remove(subscriber)"
                    >Supprimer</Button
                >
            </li>
        </ul>
        <Pager :page="subscribers" />
    </AdminPage>
</template>
