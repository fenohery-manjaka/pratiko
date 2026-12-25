<script setup lang="ts">
/** Joue un défi dans l'administration, sans rien enregistrer. */
import { ref } from 'vue';
import DefiJoue from './Defi.vue';
import type { Defi, Regles } from './types';

defineProps<{ defi: Defi; regles: Regles }>();

const partie = ref(0);
</script>

<template>
    <DefiJoue
        :key="partie"
        :defi="defi"
        :regles="regles"
        libelle-suite="Rejouer"
        @suite="partie += 1"
    />
</template>
