<script setup lang="ts">
import { ArrowUpRight } from 'lucide-vue-next';
import { Breadcrumbs } from '@/components/nav';
import { SidebarTrigger } from '@/components/ui/sidebar';
import type { BreadcrumbItem } from '@/types';

defineProps<{ breadcrumbs?: BreadcrumbItem[] }>();
</script>

<template>
    <header
        class="flex min-h-18 items-center justify-between gap-3 border-b px-4 sm:px-7 lg:px-10"
    >
        <div class="flex items-center gap-3">
            <SidebarTrigger class="-ml-2 size-10" />
            <Breadcrumbs
                v-if="breadcrumbs?.length"
                :breadcrumbs="breadcrumbs"
            />
            <span v-else class="text-sm">Settings</span>
        </div>
        <a
            href="https://akmalkeisin.com"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex shrink-0 items-center gap-1.5 py-3 text-sm font-medium text-primary hover:underline"
            aria-label="View portfolio"
        >
            <span class="hidden sm:inline">View portfolio</span
            ><ArrowUpRight class="size-4" />
        </a>
    </header>
</template>
