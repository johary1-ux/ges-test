<script setup>
defineProps({
    active: {
        type: Boolean,
        default: true,
    },
    activeLabel: {
        type: String,
        default: 'Actif',
    },
    inactiveLabel: {
        type: String,
        default: 'Inactif',
    },
});
</script>

<template>
    <span
        class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium"
        :class="
            active
                ? 'bg-green-100 text-green-800'
                : 'bg-gray-100 text-gray-600'
        "
    >
        {{ active ? activeLabel : inactiveLabel }}
    </span>
</template>
