<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { AppLogoIcon } from '@/components/layout';
import { home } from '@/routes';

defineProps<{ title?: string; description?: string }>();
</script>

<template>
    <main class="grid min-h-dvh place-items-center px-6 py-10">
        <div class="mx-auto w-full max-w-sm">
            <Link
                :href="home()"
                class="inline-flex items-center gap-3 font-display text-2xl font-semibold text-brand"
            >
                <AppLogoIcon class="w-14" />Akmal Keisin
            </Link>
            <h1 class="page-title mt-10">{{ title }}</h1>
            <p class="mt-2 mb-8 text-muted-foreground">{{ description }}</p>
            <slot />
        </div>
    </main>
</template>
