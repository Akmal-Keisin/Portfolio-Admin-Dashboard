<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Plus, Search } from 'lucide-vue-next';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { PaginatedResource } from '@/types';

defineProps<{
    title: string;
    records: PaginatedResource<unknown>;
    createUrl?: string;
}>();
const url = new URL(usePage().url, 'http://localhost');
const query = ref(url.searchParams.get('q') ?? '');

function search() {
    const q = query.value.trim();
    router.get(url.pathname, q ? { q } : {});
}
</script>

<template>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="page-title">{{ title }}</h1>
        <Button v-if="createUrl" as-child>
            <Link :href="createUrl"><Plus /> Create</Link>
        </Button>
    </div>

    <section class="min-w-0 overflow-hidden rounded-lg border bg-card">
        <div class="flex flex-wrap items-center justify-between gap-3 p-4">
            <slot name="filters">
                <form
                    role="search"
                    class="relative w-full max-w-sm"
                    @submit.prevent="search"
                >
                    <Input
                        v-model="query"
                        :aria-label="`Search ${title}`"
                        type="search"
                        class="h-10 bg-card pr-11"
                        :placeholder="`Search ${title.toLowerCase()}`"
                    />
                    <Button
                        type="submit"
                        variant="ghost"
                        size="icon"
                        aria-label="Search"
                        class="absolute top-0.5 right-1"
                        ><Search
                    /></Button>
                </form>
            </slot>
            <span class="font-mono text-xs text-muted-foreground tabular-nums">
                {{
                    records.data.length
                        ? `${records.meta.from}-${records.meta.to} of ${records.meta.total}`
                        : '0 results'
                }}
            </span>
        </div>
        <slot />
        <div
            v-if="records.data.length === 0"
            class="border-t px-4 py-14 text-center"
        >
            <p class="font-medium">No {{ title.toLowerCase() }} found</p>
            <Link
                v-if="url.searchParams.has('q')"
                class="mt-3 inline-block text-sm text-primary underline"
                :href="url.pathname"
                >Clear search</Link
            >
        </div>
        <nav
            v-if="records.meta.last_page > 1"
            aria-label="Pagination"
            class="flex flex-wrap items-center justify-between gap-2 border-t p-4"
        >
            <Button v-if="records.links.prev" variant="secondary" as-child>
                <Link :href="records.links.prev"><ArrowLeft /> Previous</Link>
            </Button>
            <span class="mx-auto text-sm text-muted-foreground"
                >Page {{ records.meta.current_page }} of
                {{ records.meta.last_page }}</span
            >
            <Button v-if="records.links.next" variant="secondary" as-child>
                <Link :href="records.links.next">Next <ArrowRight /></Link>
            </Button>
        </nav>
    </section>
</template>
