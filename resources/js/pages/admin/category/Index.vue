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
import categoryRoute from '@/routes/category';
import type { PaginatedResource } from '@/types';
import type { Category } from '@/types/model/category';

// Props
defineProps<{
    categories: PaginatedResource<Category>;
}>();

// Refs
const breadcrumbs = ref([
    {
        title: 'Category',
        href: categoryRoute.index(),
    },
]);

const pendingDelete = ref<Category | null>(null);
function confirmDelete() {
    if (!pendingDelete.value) {
        return;
    }

    router.delete(categoryRoute.destroy(pendingDelete.value.id), {
        onFinish: () => {
            pendingDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Category" />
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
                        variant="destructive"
                    >
                        <Trash2Icon />
                        Delete
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>

        <ContentList
            title="Categories"
            :records="categories"
            :create-url="categoryRoute.create().url"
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
                    <TableRow
                        v-for="(category, index) in categories.data"
                        :key="category.id"
                    >
                        <TableCell class="font-medium">{{
                            (categories.meta.from ?? 0) + index
                        }}</TableCell>
                        <TableCell>{{ category.name }}</TableCell>
                        <TableCell>{{ category.articleCount }}</TableCell>
                        <TableCell>{{ category.createdAt }}</TableCell>
                        <TableCell>{{ category.updatedAt }}</TableCell>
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
                                        <Link
                                            :href="
                                                categoryRoute.edit(category.id)
                                            "
                                        >
                                            <SquarePen class="mr-2 size-4" />
                                            Edit
                                        </Link>
                                    </DropdownMenuItem>

                                    <!--
                                        No AlertDialogTrigger here.
                                        The item just sets the ref — the dialog
                                        is rendered outside this dropdown entirely.
                                    -->
                                    <DropdownMenuItem
                                        class="text-destructive focus:text-destructive"
                                        @click="pendingDelete = category"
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
