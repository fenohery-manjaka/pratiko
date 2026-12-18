<script setup lang="ts">
defineProps<{ id?: string; rows?: number; maxlength?: number }>();

const model = defineModel<string>();
</script>

<template>
    <textarea
        :id="id"
        v-model="model"
        :rows="rows ?? 3"
        :maxlength="maxlength"
        class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 md:text-sm dark:bg-input/30"
    />
</template>
