<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
</script>

<template>
    <div class="flex aspect-square size-10 items-center justify-center rounded-lg bg-gradient-to-br from-green-500 to-emerald-600 text-white">
        <AppLogoIcon class="size-6 fill-current" />
    </div>
    <div class="ml-3 grid flex-1 text-left text-sm leading-tight">
        <span class="truncate font-semibold text-foreground">Roomly</span>
        <span class="truncate text-xs text-muted-foreground">E-Office</span>
    </div>
</template>
