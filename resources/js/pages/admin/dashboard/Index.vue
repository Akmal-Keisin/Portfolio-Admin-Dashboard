<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    FileText,
    FolderOpen,
    Mail,
    Plus,
    SquarePen,
} from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import article from '@/routes/article';
import messages from '@/routes/messages';
import project from '@/routes/project';

defineProps<{
    counts: { articles: number; projects: number; unread: number };
    edits: {
        kind: 'article' | 'project';
        slug: string;
        title: string;
        status: string;
        updated_at: string | null;
    }[];
    inbox: {
        id: number;
        subject: string;
        name: string;
        is_read: boolean;
        created_at: string | null;
    }[];
}>();

const breadcrumbs = [{ title: 'Dashboard', href: dashboard() }];
const sections = [
    {
        key: 'articles',
        label: 'Articles',
        href: article.index(),
        icon: FileText,
    },
    {
        key: 'projects',
        label: 'Projects',
        href: project.index(),
        icon: FolderOpen,
    },
    { key: 'unread', label: 'Unread', href: messages.index(), icon: Mail },
] as const;
const date = new Intl.DateTimeFormat('en-GB', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
});
</script>

<template>
    <Head title="Dashboard" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <h1 class="page-title">Portfolio overview</h1>
            <div class="flex flex-wrap gap-2">
                <Button as-child variant="outline">
                    <Link :href="project.create()"><Plus />New project</Link>
                </Button>
                <Button as-child>
                    <Link :href="article.create()"
                        ><SquarePen />New article</Link
                    >
                </Button>
            </div>
        </div>

        <nav
            aria-label="Portfolio totals"
            class="mt-7 grid grid-cols-3 divide-x border-y py-6"
        >
            <Link
                v-for="section in sections"
                :key="section.key"
                :href="section.href"
                class="group grid gap-2 px-2 first:pl-0 sm:px-6 xl:px-9"
            >
                <span
                    class="flex items-center gap-2 text-sm text-muted-foreground group-hover:text-primary"
                >
                    <component
                        :is="section.icon"
                        class="hidden size-4 text-primary sm:block"
                    />
                    {{ section.label }}
                </span>
                <span
                    class="font-display text-4xl font-semibold text-brand tabular-nums group-hover:text-primary sm:text-5xl"
                >
                    {{ counts[section.key] }}
                </span>
            </Link>
        </nav>

        <div class="mt-9 grid items-start gap-8 xl:grid-cols-[1.45fr_1fr]">
            <section class="min-w-0" aria-labelledby="edits">
                <h2
                    id="edits"
                    class="mb-4 font-display text-2xl font-semibold tracking-tight text-brand"
                >
                    Recent edits
                </h2>
                <ul
                    v-if="edits.length"
                    class="divide-y rounded-lg border bg-card"
                >
                    <li
                        v-for="item in edits"
                        :key="item.kind + '/' + item.slug"
                    >
                        <Link
                            :href="
                                item.kind === 'article'
                                    ? article.edit(item.slug)
                                    : project.edit(item.slug)
                            "
                            class="group flex items-center gap-4 rounded-lg px-4 py-4 hover:bg-muted sm:px-5"
                        >
                            <component
                                :is="
                                    item.kind === 'article'
                                        ? FileText
                                        : FolderOpen
                                "
                                class="size-5 shrink-0 text-primary"
                            />
                            <div class="min-w-0 flex-1">
                                <p
                                    class="truncate text-sm font-medium group-hover:text-primary"
                                >
                                    {{ item.title }}
                                </p>
                                <p
                                    class="mt-1 flex flex-wrap items-center gap-x-2 text-xs text-muted-foreground"
                                >
                                    <span class="capitalize">{{
                                        item.kind
                                    }}</span>
                                    <time
                                        v-if="item.updated_at"
                                        :datetime="item.updated_at"
                                        >{{
                                            date.format(
                                                new Date(item.updated_at),
                                            )
                                        }}</time
                                    >
                                </p>
                            </div>
                            <span
                                class="rounded bg-muted px-2 py-1 text-xs text-brand capitalize"
                                >{{ item.status }}</span
                            >
                        </Link>
                    </li>
                </ul>
                <div v-else class="rounded-lg border bg-card p-6">
                    <p class="font-medium">No edits yet</p>
                    <p class="mt-2 text-sm text-muted-foreground">
                        Your latest articles and projects will appear here as
                        you work on them.
                    </p>
                </div>
            </section>

            <section class="min-w-0" aria-labelledby="inbox">
                <div class="mb-4 flex items-center justify-between">
                    <h2
                        id="inbox"
                        class="font-display text-2xl font-semibold tracking-tight text-brand"
                    >
                        Inbox
                    </h2>
                    <Link
                        :href="messages.index()"
                        class="inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:underline"
                        >All messages <ArrowRight class="size-4"
                    /></Link>
                </div>
                <ul
                    v-if="inbox.length"
                    class="divide-y rounded-lg border bg-card"
                >
                    <li v-for="message in inbox" :key="message.id">
                        <Link
                            :href="messages.show(message.id)"
                            class="group block rounded-lg px-4 py-4 hover:bg-muted sm:px-5"
                        >
                            <div class="flex items-center gap-2">
                                <span
                                    v-if="!message.is_read"
                                    class="size-2 shrink-0 rounded-full bg-signal"
                                    ><span class="sr-only">Unread</span></span
                                >
                                <span
                                    class="truncate text-sm"
                                    :class="
                                        message.is_read
                                            ? 'font-normal'
                                            : 'font-semibold'
                                    "
                                    >{{ message.name }}</span
                                >
                                <time
                                    v-if="message.created_at"
                                    :datetime="message.created_at"
                                    class="ml-auto shrink-0 text-xs text-muted-foreground"
                                    >{{
                                        date.format(
                                            new Date(message.created_at),
                                        )
                                    }}</time
                                >
                            </div>
                            <p
                                class="mt-1 truncate text-sm text-muted-foreground group-hover:text-primary"
                            >
                                {{ message.subject }}
                            </p>
                        </Link>
                    </li>
                </ul>
                <p
                    v-else
                    class="rounded-lg border bg-card p-6 text-sm text-muted-foreground"
                >
                    No messages in your inbox.
                </p>
            </section>
        </div>
    </AppLayout>
</template>
