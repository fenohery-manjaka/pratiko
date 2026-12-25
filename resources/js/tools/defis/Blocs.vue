<script setup lang="ts">
/** Affiche une suite de textes et de codes, partout de la même façon. */
import BlocCode from './BlocCode.vue';
import type { Bloc } from './types';

defineProps<{ blocs: Bloc[] }>();
</script>

<template>
    <div class="space-y-4">
        <template v-for="(bloc, i) in blocs" :key="i">
            <BlocCode v-if="bloc.sorte === 'code'" :bloc="bloc" />
            <!-- HTML nettoyé par le serveur à l'enregistrement (HtmlSanitizer). -->
            <div v-else class="prose-site" v-html="bloc.html" />
        </template>
    </div>
</template>
