<script setup lang="ts">
import {
    Bold,
    Code,
    Heading2,
    Heading3,
    ImagePlus,
    Italic,
    Link2,
    List,
    ListOrdered,
    Minus,
    Quote,
    Redo2,
    Undo2,
} from '@lucide/vue';
import Image from '@tiptap/extension-image';
import StarterKit from '@tiptap/starter-kit';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import { onBeforeUnmount, ref, watch } from 'vue';
import MediaPicker from '@/components/admin/MediaPicker.vue';
import type { MediaItem } from '@/types/admin';

const props = defineProps<{ media?: MediaItem[]; id?: string }>();
const model = defineModel<string>({ required: true });

const sourceMode = ref(false);
const pickerOpen = ref(false);

/** Image avec ses dimensions, pour éviter les décalages de mise en page sur le site. */
const SizedImage = Image.extend({
    addAttributes() {
        return {
            ...this.parent?.(),
            width: { default: null },
            height: { default: null },
            loading: { default: 'lazy' },
        };
    },
});

const editor = useEditor({
    content: model.value,
    extensions: [
        StarterKit.configure({
            heading: { levels: [2, 3, 4] },
            link: {
                openOnClick: false,
                autolink: true,
                defaultProtocol: 'https',
            },
        }),
        SizedImage,
    ],
    editorProps: {
        attributes: {
            class: 'prose-admin min-h-[24rem] max-w-none px-4 py-3 outline-none',
            ...(props.id ? { id: props.id } : {}),
        },
    },
    onUpdate: ({ editor: instance }) => {
        model.value = instance.getHTML();
    },
});

watch(model, (value) => {
    if (editor.value && value !== editor.value.getHTML()) {
        editor.value.commands.setContent(value, { emitUpdate: false });
    }
});

onBeforeUnmount(() => editor.value?.destroy());

function setLink(): void {
    const previous = editor.value?.getAttributes('link').href as
        | string
        | undefined;
    const url = window.prompt(
        'Adresse du lien (vide pour retirer le lien)',
        previous ?? 'https://',
    );

    if (url === null) {
        return;
    }

    if (url.trim() === '') {
        editor.value?.chain().focus().extendMarkRange('link').unsetLink().run();

        return;
    }

    editor.value
        ?.chain()
        .focus()
        .extendMarkRange('link')
        .setLink({ href: url.trim() })
        .run();
}

function insertImage(item: MediaItem): void {
    editor.value
        ?.chain()
        .focus()
        .setImage({
            src: item.url,
            alt: item.alt,
            width: item.width,
            height: item.height,
        } as Parameters<
            NonNullable<typeof editor.value>['commands']['setImage']
        >[0])
        .run();
}

type Action = {
    label: string;
    icon: typeof Bold;
    run: () => void;
    active?: () => boolean;
};

const actions: Action[] = [
    {
        label: 'Titre de partie (H2)',
        icon: Heading2,
        run: () =>
            editor.value?.chain().focus().toggleHeading({ level: 2 }).run(),
        active: () => !!editor.value?.isActive('heading', { level: 2 }),
    },
    {
        label: 'Sous-titre (H3)',
        icon: Heading3,
        run: () =>
            editor.value?.chain().focus().toggleHeading({ level: 3 }).run(),
        active: () => !!editor.value?.isActive('heading', { level: 3 }),
    },
    {
        label: 'Gras',
        icon: Bold,
        run: () => editor.value?.chain().focus().toggleBold().run(),
        active: () => !!editor.value?.isActive('bold'),
    },
    {
        label: 'Italique',
        icon: Italic,
        run: () => editor.value?.chain().focus().toggleItalic().run(),
        active: () => !!editor.value?.isActive('italic'),
    },
    {
        label: 'Lien',
        icon: Link2,
        run: setLink,
        active: () => !!editor.value?.isActive('link'),
    },
    {
        label: 'Liste à puces',
        icon: List,
        run: () => editor.value?.chain().focus().toggleBulletList().run(),
        active: () => !!editor.value?.isActive('bulletList'),
    },
    {
        label: 'Liste numérotée',
        icon: ListOrdered,
        run: () => editor.value?.chain().focus().toggleOrderedList().run(),
        active: () => !!editor.value?.isActive('orderedList'),
    },
    {
        label: 'Citation',
        icon: Quote,
        run: () => editor.value?.chain().focus().toggleBlockquote().run(),
        active: () => !!editor.value?.isActive('blockquote'),
    },
    {
        label: 'Séparateur',
        icon: Minus,
        run: () => editor.value?.chain().focus().setHorizontalRule().run(),
    },
    {
        label: 'Annuler',
        icon: Undo2,
        run: () => editor.value?.chain().focus().undo().run(),
    },
    {
        label: 'Rétablir',
        icon: Redo2,
        run: () => editor.value?.chain().focus().redo().run(),
    },
];
</script>

<template>
    <div class="overflow-hidden rounded-md border border-input">
        <div
            class="flex flex-wrap items-center gap-0.5 border-b bg-muted/40 p-1"
        >
            <template v-if="!sourceMode">
                <button
                    v-for="action in actions"
                    :key="action.label"
                    type="button"
                    :title="action.label"
                    :aria-label="action.label"
                    class="grid size-8 place-items-center rounded hover:bg-muted"
                    :class="action.active?.() ? 'bg-muted text-primary' : ''"
                    @click="action.run"
                >
                    <component :is="action.icon" class="size-4" />
                </button>
                <button
                    v-if="media"
                    type="button"
                    title="Insérer une image"
                    aria-label="Insérer une image"
                    class="grid size-8 place-items-center rounded hover:bg-muted"
                    @click="pickerOpen = true"
                >
                    <ImagePlus class="size-4" />
                </button>
            </template>
            <button
                type="button"
                class="ml-auto flex h-8 items-center gap-1 rounded px-2 text-xs hover:bg-muted"
                :aria-pressed="sourceMode"
                @click="sourceMode = !sourceMode"
            >
                <Code class="size-4" /> {{ sourceMode ? 'Éditeur' : 'HTML' }}
            </button>
        </div>

        <EditorContent v-show="!sourceMode" :editor="editor" />
        <textarea
            v-if="sourceMode"
            v-model="model"
            class="block min-h-[24rem] w-full bg-transparent p-3 font-mono text-xs outline-none"
            spellcheck="false"
        />

        <MediaPicker
            v-if="media"
            v-model:open="pickerOpen"
            :media="media"
            mode="insert"
            @insert="insertImage"
        />
    </div>
</template>
