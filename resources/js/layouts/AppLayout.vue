<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import type { BreadcrumbItemType } from '@/types';
import 'primeicons/primeicons.css';
import Toast from 'primevue/toast';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Toast position="top-right" />
        <ConfirmDialog />
        <slot />
    </AppLayout>
</template>

<style>
.p-toast {
    z-index: 9999 !important;
}
</style>
