<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArchiveIcon,
    ArchiveRestoreIcon,
    EllipsisVertical,
    MailIcon,
    MailOpenIcon,
    StarIcon,
    Trash2Icon,
    EyeIcon,
} from 'lucide-vue-next';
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
import { Badge } from '@/components/ui/badge';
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
import messageRoute from '@/routes/messages';
import type { PaginatedResource } from '@/types';
import type { Message } from '@/types/model/message';

// Props
defineProps<{
    messages: PaginatedResource<Message>;
    filters: {
        status: 'inbox' | 'archived';
    };
}>();

// Refs
const breadcrumbs = ref([
    {
        title: 'Messages',
        href: messageRoute.index(),
    },
]);

const pendingDelete = ref<Message | null>(null);

// Functions
function confirmDelete() {
    if (!pendingDelete.value) {
        return;
    }

    router.delete(messageRoute.destroy(pendingDelete.value.id), {
        onFinish: () => {
            pendingDelete.value = null;
        },
    });
}

function toggleRead(message: Message) {
    router.patch(
        messageRoute.toggleRead(message.id),
        {},
        { preserveScroll: true },
    );
}

function toggleImportant(message: Message) {
    router.patch(
        messageRoute.toggleImportant(message.id),
        {},
        { preserveScroll: true },
    );
}

function toggleArchive(message: Message) {
    router.patch(
        messageRoute.toggleArchive(message.id),
        {},
        { preserveScroll: true },
    );
}

function switchStatus(status: 'inbox' | 'archived') {
    router.get(messageRoute.index(), { status }, { preserveState: true });
}
</script>

<template>
    <Head title="Messages" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <AlertDialog :open="!!pendingDelete">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle
                        >Are you absolutely sure?</AlertDialogTitle
                    >
                    <AlertDialogDescription>
                        This will permanently delete the message from
                        <strong>{{ pendingDelete?.name }}</strong
                        >. This action cannot be undone.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel @click="pendingDelete = null"
                        >Cancel</AlertDialogCancel
                    >
                    <AlertDialogAction
                        @click="confirmDelete"
                        variant="destructive"
                    >
                        <Trash2Icon class="mr-2 size-4" />
                        Delete
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>

        <ContentList title="Messages" :records="messages">
            <template #filters>
                <div class="inline-flex gap-1 rounded-lg bg-muted p-1">
                    <button
                        v-for="status in ['inbox', 'archived'] as const"
                        :key="status"
                        :aria-pressed="filters.status === status"
                        class="rounded-md px-4 py-2 text-sm font-medium capitalize"
                        :class="
                            filters.status === status
                                ? 'bg-card text-brand shadow-xs'
                                : 'text-muted-foreground hover:text-foreground'
                        "
                        @click="switchStatus(status)"
                    >
                        {{ status }}
                    </button>
                </div>
            </template>
            <Table>
                <TableHeader class="sticky top-0 z-10 bg-muted">
                    <TableRow>
                        <TableHead class="w-10 text-center">
                            <StarIcon class="mx-auto size-4" />
                        </TableHead>
                        <TableHead>Sender</TableHead>
                        <TableHead>Subject</TableHead>
                        <TableHead>Date</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="w-10 text-right">Action</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="message in messages.data"
                        :key="message.id"
                        :class="[
                            !message.isRead ? 'bg-muted/30 font-semibold' : '',
                        ]"
                    >
                        <TableCell class="text-center">
                            <button
                                :aria-pressed="message.isImportant"
                                aria-label="Important"
                                @click="toggleImportant(message)"
                                class="transition-colors hover:text-primary"
                            >
                                <StarIcon
                                    :class="[
                                        'mx-auto size-4',
                                        message.isImportant
                                            ? 'fill-signal text-signal'
                                            : 'text-muted-foreground',
                                    ]"
                                />
                            </button>
                        </TableCell>
                        <TableCell>
                            <div class="flex flex-col">
                                <span>{{ message.name }}</span>
                                <span
                                    class="text-xs font-normal text-muted-foreground"
                                    >{{ message.email }}</span
                                >
                            </div>
                        </TableCell>
                        <TableCell>
                            <div class="flex items-center gap-2">
                                <Link
                                    :href="messageRoute.show(message.id)"
                                    class="hover:underline"
                                >
                                    {{ message.subject }}
                                </Link>
                                <Badge
                                    v-if="!message.isRead"
                                    variant="secondary"
                                    class="h-4 px-1.5 py-0 text-[10px]"
                                    >New</Badge
                                >
                            </div>
                        </TableCell>
                        <TableCell class="text-xs text-muted-foreground">
                            {{ message.diffForHumans }}
                        </TableCell>
                        <TableCell>
                            <Badge
                                :variant="
                                    message.status === 'archived'
                                        ? 'outline'
                                        : 'default'
                                "
                                class="capitalize"
                            >
                                {{ message.status }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <DropdownMenu>
                                <DropdownMenuTrigger as-child>
                                    <Button
                                        variant="ghost"
                                        size="icon"
                                        aria-label="Actions"
                                    >
                                        <EllipsisVertical class="size-4" />
                                    </Button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent align="end">
                                    <DropdownMenuLabel
                                        >Actions</DropdownMenuLabel
                                    >

                                    <DropdownMenuItem as-child>
                                        <Link
                                            :href="
                                                messageRoute.show(message.id)
                                            "
                                        >
                                            <EyeIcon class="mr-2 size-4" />
                                            View Details
                                        </Link>
                                    </DropdownMenuItem>

                                    <DropdownMenuItem
                                        @click="toggleRead(message)"
                                    >
                                        <component
                                            :is="
                                                message.isRead
                                                    ? MailIcon
                                                    : MailOpenIcon
                                            "
                                            class="mr-2 size-4"
                                        />
                                        Mark as
                                        {{ message.isRead ? 'Unread' : 'Read' }}
                                    </DropdownMenuItem>

                                    <DropdownMenuItem
                                        @click="toggleArchive(message)"
                                    >
                                        <component
                                            :is="
                                                message.status === 'inbox'
                                                    ? ArchiveIcon
                                                    : ArchiveRestoreIcon
                                            "
                                            class="mr-2 size-4"
                                        />
                                        {{
                                            message.status === 'inbox'
                                                ? 'Archive'
                                                : 'Move to Inbox'
                                        }}
                                    </DropdownMenuItem>

                                    <DropdownMenuItem
                                        class="text-destructive focus:text-destructive"
                                        @click="pendingDelete = message"
                                    >
                                        <Trash2Icon class="mr-2 size-4" />
                                        Delete Permanently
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
