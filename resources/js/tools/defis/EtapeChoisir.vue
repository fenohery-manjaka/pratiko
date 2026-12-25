<script setup lang="ts">
/** Geste « choisir » : une ou plusieurs bonnes réponses. */
import { useId } from 'vue';
import Blocs from './Blocs.vue';
import type { Choix, EtapeChoisir, Reponse } from './types';

const props = defineProps<{
    etape: EtapeChoisir;
    positions: number[];
    corrigee: boolean;
}>();

const reponse = defineModel<Reponse>({ required: true });
const nom = useId();

function choisir(i: number): void {
    if (!props.etape.multiple) {
        reponse.value = [i];
    } else {
        reponse.value = reponse.value.includes(i)
            ? reponse.value.filter((r) => r !== i)
            : [...reponse.value, i];
    }
}

function cadre(choix: Choix, i: number): string {
    const choisi = reponse.value.includes(i);

    if (props.corrigee && choix.juste) {
        return 'border-accent bg-accent-soft';
    }

    if (props.corrigee && choisi) {
        return 'border-alert bg-alert-soft';
    }

    return choisi
        ? 'border-accent bg-white shadow-[inset_0_0_0_1px_var(--color-accent)]'
        : 'border-rule bg-white';
}

function mention(choix: Choix, i: number): string | null {
    const choisi = reponse.value.includes(i);

    if (choix.juste) {
        return choisi ? 'Ta réponse, la bonne' : 'La bonne réponse';
    }

    return choisi ? 'Ta réponse' : null;
}
</script>

<template>
    <div class="space-y-5">
        <Blocs :blocs="etape.blocs" />
        <fieldset class="space-y-3" :disabled="corrigee">
            <legend class="text-ink mb-3 font-semibold">
                {{
                    etape.multiple
                        ? 'Plusieurs réponses sont bonnes'
                        : 'Ta réponse'
                }}
            </legend>
            <div
                v-for="i in positions"
                :key="i"
                class="rounded-tool border transition-colors"
                :class="cadre(etape.choix[i], i)"
            >
                <label
                    class="flex min-h-12 items-start gap-3 p-3.5"
                    :class="!corrigee && 'cursor-pointer'"
                >
                    <input
                        :type="etape.multiple ? 'checkbox' : 'radio'"
                        :name="nom"
                        :checked="reponse.includes(i)"
                        class="mt-1 size-5 shrink-0 accent-accent"
                        @change="choisir(i)"
                    />
                    <span class="min-w-0 flex-1">
                        <!-- HTML nettoyé par le serveur. -->
                        <span
                            class="prose-site block text-[1.0625rem]! leading-normal!"
                            v-html="etape.choix[i].titre"
                        />
                        <span
                            v-if="corrigee && mention(etape.choix[i], i)"
                            class="mt-1 block text-[0.9375rem] font-semibold"
                            :class="
                                etape.choix[i].juste
                                    ? 'text-accent-deep'
                                    : 'text-alert'
                            "
                            >{{ mention(etape.choix[i], i) }}</span
                        >
                    </span>
                </label>
                <div v-if="etape.choix[i].blocs.length" class="px-3.5 pb-3.5">
                    <Blocs :blocs="etape.choix[i].blocs" />
                </div>
                <!-- HTML nettoyé par le serveur. -->
                <p
                    v-if="corrigee && etape.choix[i].retour"
                    class="prose-site px-3.5 pb-3.5 text-base!"
                    v-html="etape.choix[i].retour"
                />
            </div>
        </fieldset>
    </div>
</template>
