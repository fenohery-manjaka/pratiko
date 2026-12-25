<script setup lang="ts">
/** Signaler un défi faux ou peu clair, sans rien demander sur soi. */
import { ref } from 'vue';
import { report } from '@/routes/challenges';
import { demander } from '../partage/requete';
import type { Option } from './types';

const props = defineProps<{ slug: string; raisons: Option[] }>();

const raison = ref(props.raisons[0]?.cle ?? '');
const message = ref('');
const etat = ref<'saisie' | 'envoi' | 'envoye' | 'echec'>('saisie');

async function envoyer(): Promise<void> {
    etat.value = 'envoi';

    try {
        const { statut } = await demander(report.url(props.slug), {
            methode: 'POST',
            corps: { raison: raison.value, message: message.value || null },
        });
        etat.value = statut < 300 ? 'envoye' : 'echec';
    } catch {
        etat.value = 'echec';
    }
}
</script>

<template>
    <p v-if="etat === 'envoye'" class="text-ink font-semibold" role="status">
        Merci, on va relire ce défi.
    </p>
    <details v-else>
        <summary
            class="inline-flex min-h-11 cursor-pointer items-center text-[0.9375rem] text-muted underline underline-offset-4"
        >
            Signaler un problème dans ce défi
        </summary>
        <form
            class="rounded-panel bg-surface mt-2 max-w-xl space-y-4 p-4"
            @submit.prevent="envoyer"
        >
            <label class="block">
                <span class="field-label">Le problème</span>
                <select v-model="raison" class="field">
                    <option v-for="r in raisons" :key="r.cle" :value="r.cle">
                        {{ r.nom }}
                    </option>
                </select>
            </label>
            <label class="block">
                <span class="field-label">Une précision (facultatif)</span>
                <textarea
                    v-model="message"
                    rows="3"
                    maxlength="500"
                    class="field py-2.5"
                />
            </label>
            <p v-if="etat === 'echec'" class="field-error" role="alert">
                L’envoi n’a pas marché. Réessaie dans un moment.
            </p>
            <button
                type="submit"
                class="btn-outline"
                :disabled="etat === 'envoi'"
            >
                Envoyer
            </button>
        </form>
    </details>
</template>
