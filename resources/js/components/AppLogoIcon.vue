<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

interface Props {
    className?: HTMLAttributes['class'];
}

defineProps<Props>();
</script>

<template>
    <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" :class="className" v-bind="$attrs">
        <defs>
            <mask id="logo-mask">
                <!-- Everything white is opaque, black is transparent -->
                <rect width="100" height="100" rx="24" fill="white" />
                <text
                    x="50"
                    y="69"
                    font-family="system-ui, -apple-system, sans-serif"
                    font-size="58"
                    font-weight="900"
                    fill="black"
                    text-anchor="middle"
                >
                    R
                </text>
            </mask>
        </defs>
        <!-- This rect will have the current text color and be masked by our letter R -->
        <rect width="100" height="100" rx="24" class="fill-current" mask="url(#logo-mask)" />
    </svg>
</template>
