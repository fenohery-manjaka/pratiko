<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ImagePlus } from '@lucide/vue';
import { ref, watch } from 'vue';
import AdminPage from '@/components/admin/AdminPage.vue';
import MediaPicker from '@/components/admin/MediaPicker.vue';
import Pager from '@/components/admin/Pager.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { destroy, index, update } from '@/routes/admin/media';
import type { MediaItem, Paginated } from '@/types/admin';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Médiathèque', href: index() }] },
});

const props = defineProps<{ media: Paginated<MediaItem> }>();
const pickerOpen = ref(false);
const alts = ref<Record<number, string>>({});
watch(
    () => props.media.data,
    (items) => items.forEach((item) => (alts.value[item.id] ??= item.alt)),
    { immediate: true },
);

function saveAlt(item: MediaItem): void {
    router.put(
        update(item.id).url,
        { alt: alts.value[item.id] },
        { preserveScroll: true },
    );
}

function remove(item: MediaItem): void {
    if (
        window.confirm(
            "Supprimer cette image ? Les articles qui l'utilisent en couverture n'en auront plus.",
        )
    ) {
        router.delete(destroy(item.id).url, { preserveScroll: true });
    }
}

function kilobytes(size: number): string {
    return `${Math.round(size / 1024)} Ko`;
}
</script>

<template>
    <AdminPage
        title="Médiathèque"
        description="Toute image est convertie en WebP (1600 px de large au plus) avec une vignette. Le texte alternatif est obligatoire."
    >
        <template #actions>
            <Button @click="pickerOpen = true"
                ><ImagePlus /> Envoyer une image</Button
            >
        </template>

        <MediaPicker
            v-model:open="pickerOpen"
            :media="media.data"
            mode="insert"
            @insert="pickerOpen = false"
        />

        <p
            v-if="media.data.length === 0"
            class="rounded-xl border border-dashed p-6 text-center text-sm text-muted-foreground"
        >
            La médiathèque est vide.
        </p>
        <ul v-else class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <li
                v-for="item in media.data"
                :key="item.id"
                class="overflow-hidden rounded-xl border"
            >
                <a :href="item.url" target="_blank" rel="noopener"
                    ><img
                        :src="item.thumbUrl"
                        :alt="item.alt"
                        class="aspect-video w-full object-cover"
                        loading="lazy"
                /></a>
                <div class="grid gap-2 p-3">
                    <p class="text-xs text-muted-foreground">
                        {{ item.width }} × {{ item.height }} ·
                        {{ kilobytes(item.size) }}
                    </p>
                    <template v-if="item.canEdit">
                        <Input
                            v-model="alts[item.id]"
                            maxlength="255"
                            :aria-label="
                                'Texte alternatif de l\'image ' + item.id
                            "
                        />
                        <div class="flex justify-between">
                            <Button
                                size="sm"
                                variant="outline"
                                :disabled="
                                    alts[item.id] === item.alt || !alts[item.id]
                                "
                                @click="saveAlt(item)"
                                >Enregistrer</Button
                            >
                            <Button
                                size="sm"
                                variant="ghost"
                                class="text-red-600"
                                @click="remove(item)"
                                >Supprimer</Button
                            >
                        </div>
                    </template>
                    <p v-else class="text-sm">{{ item.alt }}</p>
                </div>
            </li>
        </ul>

        <Pager :page="media" />
    </AdminPage>
</template>
