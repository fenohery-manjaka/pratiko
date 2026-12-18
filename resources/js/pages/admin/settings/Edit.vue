<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AdminPage from '@/components/admin/AdminPage.vue';
import FormField from '@/components/admin/FormField.vue';
import TextArea from '@/components/admin/TextArea.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { edit, update } from '@/routes/admin/settings';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Réglages', href: edit() }] },
});

type StoredSettings = Record<string, string | null> & {
    adsense_slots?: Record<string, string | null> | null;
};

const props = defineProps<{
    settings: StoredSettings;
    slots: { key: string; label: string }[];
}>();

const text = (key: string): string =>
    (props.settings[key] as string | null) ?? '';

const settingsForm = useForm({
    site_name: text('site_name'),
    site_tagline: text('site_tagline'),
    site_description: text('site_description'),
    publisher_name: text('publisher_name'),
    contact_email: text('contact_email'),
    adsense_client: text('adsense_client'),
    adsense_slots: Object.fromEntries(
        props.slots.map((slot) => [
            slot.key,
            props.settings.adsense_slots?.[slot.key] ?? '',
        ]),
    ) as Record<string, string>,
    ads_txt: text('ads_txt'),
    search_console_verification: text('search_console_verification'),
    umami_script_url: text('umami_script_url'),
    umami_website_id: text('umami_website_id'),
});

function error(key: string): string | undefined {
    return (settingsForm.errors as Record<string, string>)[key];
}
</script>

<template>
    <AdminPage
        title="Réglages"
        description="Identité du site, publicité, mesure d'audience et Search Console."
    >
        <form
            class="grid max-w-3xl gap-6"
            @submit.prevent="
                settingsForm.put(update().url, { preserveScroll: true })
            "
        >
            <section class="grid grid-cols-1 gap-4 rounded-xl border p-4">
                <h2 class="font-semibold">Identité du site</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField
                        label="Nom du site"
                        for="site_name"
                        :error="settingsForm.errors.site_name"
                        ><Input
                            id="site_name"
                            v-model="settingsForm.site_name"
                            maxlength="40"
                    /></FormField>
                    <FormField
                        label="Éditeur (nom commercial)"
                        for="publisher_name"
                        :error="settingsForm.errors.publisher_name"
                        ><Input
                            id="publisher_name"
                            v-model="settingsForm.publisher_name"
                            maxlength="80"
                    /></FormField>
                </div>
                <FormField
                    label="Accroche"
                    for="site_tagline"
                    :error="settingsForm.errors.site_tagline"
                    ><Input
                        id="site_tagline"
                        v-model="settingsForm.site_tagline"
                        maxlength="120"
                /></FormField>
                <FormField
                    label="Description de l'accueil (Google)"
                    for="site_description"
                    :error="settingsForm.errors.site_description"
                    :hint="`${settingsForm.site_description.length} / 155`"
                >
                    <TextArea
                        id="site_description"
                        v-model="settingsForm.site_description"
                        :rows="2"
                        :maxlength="155"
                    />
                </FormField>
                <FormField
                    label="E-mail qui reçoit les messages de contact"
                    for="contact_email"
                    :error="settingsForm.errors.contact_email"
                    ><Input
                        id="contact_email"
                        v-model="settingsForm.contact_email"
                        type="email"
                /></FormField>
            </section>

            <section class="grid grid-cols-1 gap-4 rounded-xl border p-4">
                <h2 class="font-semibold">Publicité AdSense</h2>
                <p class="text-sm text-muted-foreground">
                    Sans identifiant, aucune annonce ni script publicitaire
                    n'est chargé. Active d'abord le message de consentement dans
                    AdSense (Confidentialité et messages).
                </p>
                <FormField
                    label="Identifiant éditeur"
                    for="adsense_client"
                    :error="settingsForm.errors.adsense_client"
                    ><Input
                        id="adsense_client"
                        v-model="settingsForm.adsense_client"
                        placeholder="ca-pub-1234567890123456"
                /></FormField>
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField
                        v-for="slot in slots"
                        :key="slot.key"
                        :label="slot.label"
                        :for="`slot-${slot.key}`"
                        :error="error(`adsense_slots.${slot.key}`)"
                    >
                        <Input
                            :id="`slot-${slot.key}`"
                            v-model="settingsForm.adsense_slots[slot.key]"
                            inputmode="numeric"
                            placeholder="Numéro d'emplacement"
                        />
                    </FormField>
                </div>
                <FormField
                    label="Contenu du fichier ads.txt"
                    for="ads_txt"
                    :error="settingsForm.errors.ads_txt"
                    hint="La ligne fournie par AdSense, servie à /ads.txt."
                >
                    <TextArea
                        id="ads_txt"
                        v-model="settingsForm.ads_txt"
                        :rows="3"
                    />
                </FormField>
            </section>

            <section class="grid grid-cols-1 gap-4 rounded-xl border p-4">
                <h2 class="font-semibold">Mesure et Google</h2>
                <FormField
                    label="Code de validation Search Console (balise meta)"
                    for="gsc"
                    :error="settingsForm.errors.search_console_verification"
                    ><Input
                        id="gsc"
                        v-model="settingsForm.search_console_verification"
                /></FormField>
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField
                        label="Umami : adresse du script"
                        for="umami_url"
                        :error="settingsForm.errors.umami_script_url"
                        ><Input
                            id="umami_url"
                            v-model="settingsForm.umami_script_url"
                            type="url"
                    /></FormField>
                    <FormField
                        label="Umami : identifiant du site"
                        for="umami_id"
                        :error="settingsForm.errors.umami_website_id"
                        ><Input
                            id="umami_id"
                            v-model="settingsForm.umami_website_id"
                    /></FormField>
                </div>
            </section>

            <div>
                <Button type="submit" :disabled="settingsForm.processing"
                    >Enregistrer</Button
                >
            </div>
        </form>
    </AdminPage>
</template>
