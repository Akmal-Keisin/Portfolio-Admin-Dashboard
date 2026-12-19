<script setup lang="ts">
import StarterKit from '@tiptap/starter-kit';
import type { JSONContent } from '@tiptap/vue-3';
import { useEditor, EditorContent } from '@tiptap/vue-3';
import { cn } from '@/lib/utils';

const emit = defineEmits(['update:content']);
const props = defineProps<{
    content?: JSONContent;
}>();

const editor = useEditor({
    extensions: [StarterKit],
    injectCSS: false,
    editorProps: {
        attributes: {
            class: cn([
                // Core Typography & Layout
                'prose min-h-[200px] w-full max-w-none wrap-anywhere text-foreground dark:prose-invert prose-headings:font-display prose-headings:text-brand prose-a:text-primary prose-strong:text-foreground',

                // Base Shadcn Form Input Styles
                'rounded-md border border-input bg-card p-4 text-base transition-[color,box-shadow]',
                'selection:bg-primary placeholder:text-muted-foreground',

                // States (Focus, Disabled, Invalid)
                'outline-none focus:outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50',
                'disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50',
                'aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40',
            ]),
        },
    },
    onCreate: ({ editor }) => {
        emit('update:content', editor.getJSON());
    },
    onUpdate: (props) => {
        emit('update:content', props.editor.getJSON());
    },
    content: props.content ?? '',
});
</script>

<template>
    <editor-content :editor="editor" />
</template>
