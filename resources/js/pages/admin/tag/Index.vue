<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { EllipsisVertical, SquarePen, Trash2Icon } from 'lucide-vue-next';
import { ref } from 'vue';
import ContentList from '@/components/shared/ContentList.vue';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import Table from '@/components/ui/table/Table.vue';
import TableBody from '@/components/ui/table/TableBody.vue';
import TableCell from '@/components/ui/table/TableCell.vue';
import TableHead from '@/components/ui/table/TableHead.vue';
import TableHeader from '@/components/ui/table/TableHeader.vue';
import TableRow from '@/components/ui/table/TableRow.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import tagRoute from '@/routes/tag';
import type { PaginatedResource } from '@/types';
import type { Tag } from '@/types/model/tag';

// Props
defineProps<{
    tags: PaginatedResource<Tag>;
}>();

// Refs
const breadcrumbs = ref([
    {
        title: 'Tag',
        href: tagRoute.index(),
    },
]);

const pendingDelete = ref<Tag | null>(null);

// Functions
function confirmDelete() {
    if (!pendingDelete.value) {
        return;
    }

    router.delete(tagRoute.destroy(pendingDelete.value.id), {
        onFinish: () => {
            pendingDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Tag" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <!-- Delete confirmation dialog — lives OUTSIDE the table, controlled by ref -->
        <AlertDialog :open="!!pendingDelete">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle
                        >Are you absolutely sure?</AlertDialogTitle
                    >
                    <AlertDialogDescription>
                        This will permanently delete
                        <strong>{{ pendingDelete?.name }}</strong
                        >. This action cannot be undone.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel @click="pendingDelete = null">
                        Cancel
                    </AlertDialogCancel>
                    <AlertDialogAction
                        @click="confirmDelete"
                        class="bg-destructive"
                    >
                        <Trash2Icon />
                        Delete
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>

        <ContentList
            title="Tags"
            :records="tags"
            :create-url="tagRoute.create().url"
        >
            <Table>
                <TableHeader class="sticky top-0 z-10 bg-muted">
                    <TableRow>
                        <TableHead class="w-10">No</TableHead>
                        <TableHead>Name</TableHead>
                        <TableHead>Article Counts</TableHead>
                        <TableHead>Created At</TableHead>
                        <TableHead>Updated At</TableHead>
                        <TableHead class="w-10">Action</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody class="**:data-[slot=table-cell]:first:w-8">
                    <TableRow v-for="(tag, index) in tags.data" :key="tag.id">
                        <TableCell class="font-medium">{{
                            (tags.meta.from ?? 0) + index
                        }}</TableCell>
                        <TableCell>{{ tag.name }}</TableCell>
                        <TableCell>{{ tag.articleCount }}</TableCell>
                        <TableCell>{{ tag.createdAt }}</TableCell>
                        <TableCell>{{ tag.updatedAt }}</TableCell>
                        <TableCell>
                            <DropdownMenu>
                                <DropdownMenuTrigger as-child>
                                    <Button
                                        variant="ghost"
                                        size="icon"
                                        aria-label="Actions"
                                    >
                                        <EllipsisVertical />
                                    </Button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent>
                                    <DropdownMenuLabel
                                        >Actions</DropdownMenuLabel
                                    >

                                    <DropdownMenuItem as-child>
                                        <Link :href="tagRoute.edit(tag.id)">
                                            <SquarePen class="mr-2 size-4" />
                                            Edit
                                        </Link>
                                    </DropdownMenuItem>

                                    <DropdownMenuItem
                                        class="text-destructive focus:text-destructive"
                                        @click="pendingDelete = tag"
                                    >
                                        <Trash2Icon class="mr-2 size-4" />
                                        Delete
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </ContentList>
    </AppLayout>
</template>
