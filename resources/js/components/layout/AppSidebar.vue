<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    FileText,
    FolderOpen,
    LayoutGrid,
    Layers,
    Library,
    Tag,
    Mail,
} from 'lucide-vue-next';
import { AppLogo } from '@/components/layout';
import { NavMain, NavUser } from '@/components/nav';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import article from '@/routes/article';
import category from '@/routes/category';
import messages from '@/routes/messages';
import project from '@/routes/project';
import tag from '@/routes/tag';
import techStack from '@/routes/tech-stack';
import type { NavItem } from '@/types';

const workspace: NavItem[] = [
    { title: 'Dashboard', href: dashboard(), icon: LayoutGrid },
    { title: 'Messages', href: messages.index(), icon: Mail },
];
const publishing: NavItem[] = [
    { title: 'Article', href: article.index(), icon: FileText },
    { title: 'Project', href: project.index(), icon: FolderOpen },
];
const library: NavItem[] = [
    { title: 'Category', href: category.index(), icon: Library },
    { title: 'Tag', href: tag.index(), icon: Tag },
    { title: 'Tech Stack', href: techStack.index(), icon: Layers },
];
</script>

<template>
    <Sidebar collapsible="icon">
        <SidebarHeader class="h-18 justify-center border-b">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link
                            :href="dashboard()"
                            aria-label="Akmal Keisin dashboard"
                        >
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>
        <SidebarContent class="gap-5 py-5">
            <NavMain label="Workspace" :items="workspace" />
            <NavMain label="Publishing" :items="publishing" />
            <NavMain label="Library" :items="library" />
        </SidebarContent>
        <SidebarFooter class="border-t py-4">
            <NavUser />
        </SidebarFooter>
    </Sidebar>
</template>
