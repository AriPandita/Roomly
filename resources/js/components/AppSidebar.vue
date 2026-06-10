<script setup lang="ts">
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { CalendarCheck, DoorClosed, LayoutGrid, Users } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

const page = usePage();
const user = page.props.auth.user as unknown as {
    id: number;
    name: string;
    email: string;
    role: string;
} | null;

const mainNavItems: NavItem[] = [
    {
        title: 'Schedule',
        href: '/dashboard',
        icon: LayoutGrid,
    },
    {
        title: 'My Bookings',
        href: '/user-booking',
        icon: CalendarCheck,
    },
    ...(user?.role === 'admin'
        ? [
              {
                  title: 'Rooms',
                  href: '/room',
                  icon: DoorClosed,
              },
              {
                  title: 'Users',
                  href: '/users',
                  icon: Users,
              },
          ]
        : []),
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('dashboard')">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
