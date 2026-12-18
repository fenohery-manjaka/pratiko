<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Label } from '@/components/ui/label';

defineProps<{
    label: string;
    for?: string;
    hint?: string;
    error?: string;
}>();
</script>

<template>
    <div class="grid min-w-0 gap-1.5">
        <Label :for="$props.for">{{ label }}</Label>
        <slot />
        <p
            v-if="hint && !error"
            class="text-xs [overflow-wrap:anywhere] break-words text-muted-foreground"
        >
            {{ hint }}
        </p>
        <InputError :message="error" />
    </div>
</template>
