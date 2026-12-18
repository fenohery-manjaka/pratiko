<script setup lang="ts" generic="T extends string | number">
import type { Option } from '@/types/admin';

defineProps<{
    options: Option<T>[];
    placeholder?: string;
    id?: string;
}>();

const model = defineModel<T | null>();
</script>

<template>
    <select
        :id="id"
        v-model="model"
        class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-base shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 md:text-sm dark:bg-input/30"
    >
        <option v-if="placeholder !== undefined" :value="null">
            {{ placeholder }}
        </option>
        <option
            v-for="option in options"
            :key="option.value"
            :value="option.value"
        >
            {{ option.label }}
        </option>
    </select>
</template>
