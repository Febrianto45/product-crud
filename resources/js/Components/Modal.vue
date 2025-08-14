<template>
    <div v-if="show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium">{{ title }}</h3>
                <button @click="$emit('close')" class="text-gray-500 hover:text-gray-700">
                    &times;
                </button>
            </div>
            <div class="mb-4">
                <slot></slot>
            </div>
            <div class="flex justify-end space-x-2">
                <slot name="footer"></slot>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    show: Boolean,
    title: String
});

defineEmits(['close']);
</script>