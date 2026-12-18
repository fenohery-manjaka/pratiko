<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ImagePlus, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { store as storeMedia } from '@/routes/admin/media';
import type { MediaItem } from '@/types/admin';

const props = defineProps<{
    media: MediaItem[];
    /** « select » : choisit une image (v-model) ; « insert » : émet l'image à insérer. */
    mode?: 'select' | 'insert';
    label?: string;
}>();

const emit = defineEmits<{ insert: [media: MediaItem] }>();
const model = defineModel<number | null>({ default: null });
const open = defineModel<boolean>('open', { default: false });

const selected = computed(
    () => props.media.find((item) => item.id === model.value) ?? null,
);
const file = ref<File | null>(null);
const alt = ref('');
const uploading = ref(false);
const errors = ref<Record<string, string>>({});

function choose(item: MediaItem): void {
    if (props.mode === 'insert') {
        emit('insert', item);
    } else {
        model.value = item.id;
    }

    open.value = false;
}

function upload(): void {
    if (!file.value) {
        errors.value = { file: 'Choisis une image.' };

        return;
    }

    uploading.value = true;
    router.post(
        storeMedia().url,
        { file: file.value, alt: alt.value },
        {
            forceFormData: true,
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                errors.value = {};
                file.value = null;
                alt.value = '';

                const newest = props.media[0];

                if (newest) {
                    choose(newest);
                }
            },
            onError: (bag) => {
                errors.value = bag;
            },
            onFinish: () => {
                uploading.value = false;
            },
        },
    );
}
</script>

<template>
    <div class="grid gap-2">
        <div v-if="mode !== 'insert'" class="flex items-center gap-3">
            <img
                v-if="selected"
                :src="selected.thumbUrl"
                :alt="selected.alt"
                class="h-20 w-32 rounded-md border object-cover"
            />
            <div
                v-else
                class="grid h-20 w-32 place-items-center rounded-md border border-dashed text-xs text-muted-foreground"
            >
                Aucune image
            </div>
            <div class="flex flex-col gap-1">
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    @click="open = true"
                    ><ImagePlus /> {{ label ?? 'Choisir une image' }}</Button
                >
                <Button
                    v-if="selected"
                    type="button"
                    variant="ghost"
                    size="sm"
                    @click="model = null"
                    ><X /> Retirer</Button
                >
            </div>
        </div>

        <Dialog v-model:open="open">
            <DialogContent class="max-h-[90vh] overflow-y-auto sm:max-w-3xl">
                <DialogHeader>
                    <DialogTitle>Médiathèque</DialogTitle>
                    <DialogDescription
                        >Choisis une image ou envoie-en une nouvelle : elle sera
                        convertie en WebP.</DialogDescription
                    >
                </DialogHeader>

                <form
                    class="grid gap-3 rounded-lg border p-3 sm:grid-cols-[1fr_1fr_auto] sm:items-end"
                    @submit.prevent="upload"
                >
                    <div class="grid gap-1.5">
                        <Label for="media-file">Image (JPG, PNG, WebP)</Label>
                        <input
                            id="media-file"
                            type="file"
                            accept="image/jpeg,image/png,image/webp,image/gif"
                            class="text-sm"
                            @change="
                                file =
                                    ($event.target as HTMLInputElement)
                                        .files?.[0] ?? null
                            "
                        />
                        <InputError :message="errors.file" />
                    </div>
                    <div class="grid gap-1.5">
                        <Label for="media-alt"
                            >Texte alternatif (obligatoire)</Label
                        >
                        <Input
                            id="media-alt"
                            v-model="alt"
                            maxlength="255"
                            placeholder="Ce que montre l'image"
                        />
                        <InputError :message="errors.alt" />
                    </div>
                    <Button type="submit" :disabled="uploading">{{
                        uploading ? 'Envoi…' : 'Envoyer'
                    }}</Button>
                </form>

                <p
                    v-if="media.length === 0"
                    class="text-sm text-muted-foreground"
                >
                    La médiathèque est vide.
                </p>
                <ul v-else class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <li v-for="item in media" :key="item.id">
                        <button
                            type="button"
                            class="group block w-full overflow-hidden rounded-md border text-left focus-visible:ring-2 focus-visible:ring-ring"
                            :class="
                                item.id === model ? 'ring-2 ring-primary' : ''
                            "
                            @click="choose(item)"
                        >
                            <img
                                :src="item.thumbUrl"
                                :alt="item.alt"
                                class="aspect-video w-full object-cover"
                                loading="lazy"
                            />
                            <span
                                class="block truncate p-1.5 text-xs text-muted-foreground"
                                >{{ item.alt }}</span
                            >
                        </button>
                    </li>
                </ul>
            </DialogContent>
        </Dialog>
    </div>
</template>
