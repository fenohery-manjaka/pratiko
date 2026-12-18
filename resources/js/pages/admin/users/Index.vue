<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import { Button } from '@/components/ui/button';
import { create, destroy, edit, index } from '@/routes/admin/users';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Comptes et auteurs', href: index() }] },
});

defineProps<{
    users: {
        id: number;
        name: string;
        email: string;
        role: string;
        twoFactor: boolean;
        postsCount: number;
        isMe: boolean;
    }[];
}>();

function remove(id: number): void {
    if (window.confirm('Supprimer ce compte ?')) {
        router.delete(destroy(id).url, { preserveScroll: true });
    }
}
</script>

<template>
    <AdminPage
        title="Comptes et auteurs"
        description="L'inscription publique est fermée : crée ici un compte, il reçoit un lien pour choisir son mot de passe."
    >
        <template #actions>
            <Button as-child
                ><Link :href="create()"><Plus /> Nouveau compte</Link></Button
            >
        </template>
        <ul class="divide-y rounded-xl border">
            <li
                v-for="user in users"
                :key="user.id"
                class="flex flex-wrap items-center justify-between gap-2 p-4"
            >
                <div>
                    <Link
                        :href="edit(user.id)"
                        class="font-medium hover:underline"
                        >{{ user.name }}</Link
                    >
                    <span
                        v-if="user.isMe"
                        class="ml-2 text-xs text-muted-foreground"
                        >(toi)</span
                    >
                    <p class="text-xs text-muted-foreground">
                        {{ user.email }} · {{ user.role }} ·
                        {{ user.postsCount }} article(s) · double
                        authentification
                        {{ user.twoFactor ? 'active' : 'inactive' }}
                    </p>
                </div>
                <Button
                    v-if="!user.isMe && user.postsCount === 0"
                    variant="ghost"
                    size="sm"
                    class="text-red-600"
                    @click="remove(user.id)"
                    >Supprimer</Button
                >
            </li>
        </ul>
    </AdminPage>
</template>
