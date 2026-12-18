<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import AdminPage from '@/components/admin/AdminPage.vue';
import Pager from '@/components/admin/Pager.vue';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/slug';
import { destroy, index, update } from '@/routes/admin/messages';
import type { Paginated } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Messages', href: index() }] },
});

type Message = {
    id: number;
    name: string;
    email: string;
    message: string;
    createdAt: string | null;
    handled: boolean;
};

defineProps<{ messages: Paginated<Message>; retentionDays: number }>();

function toggle(message: Message): void {
    router.put(
        update(message.id).url,
        { handled: !message.handled },
        { preserveScroll: true },
    );
}

function remove(message: Message): void {
    if (window.confirm('Supprimer ce message ?')) {
        router.delete(destroy(message.id).url, { preserveScroll: true });
    }
}
</script>

<template>
    <AdminPage
        title="Messages de contact"
        :description="`Réponds depuis ta messagerie (bouton « Répondre »). Les messages sont effacés automatiquement après ${retentionDays} jours.`"
    >
        <p
            v-if="messages.data.length === 0"
            class="rounded-xl border border-dashed p-6 text-center text-sm text-muted-foreground"
        >
            Aucun message.
        </p>
        <ul class="grid gap-3">
            <li
                v-for="message in messages.data"
                :key="message.id"
                class="rounded-xl border p-4"
                :class="message.handled ? 'opacity-60' : ''"
            >
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="font-medium">
                            {{ message.name }}
                            <span class="font-normal text-muted-foreground"
                                >· {{ message.email }}</span
                            >
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ formatDate(message.createdAt) }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <Button variant="outline" size="sm" as-child
                            ><a
                                :href="`mailto:${message.email}?subject=${encodeURIComponent('Re : ton message')}`"
                                >Répondre</a
                            ></Button
                        >
                        <Button
                            variant="outline"
                            size="sm"
                            @click="toggle(message)"
                            >{{
                                message.handled
                                    ? 'Marquer à traiter'
                                    : 'Marquer comme traité'
                            }}</Button
                        >
                        <Button
                            variant="ghost"
                            size="sm"
                            class="text-red-600"
                            @click="remove(message)"
                            >Supprimer</Button
                        >
                    </div>
                </div>
                <p class="mt-3 text-sm whitespace-pre-line">
                    {{ message.message }}
                </p>
            </li>
        </ul>
        <Pager :page="messages" />
    </AdminPage>
</template>
