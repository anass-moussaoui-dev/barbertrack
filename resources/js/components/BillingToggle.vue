<script setup lang="ts">
interface BillingToggleProps {
    modelValue: boolean;
}

defineProps<BillingToggleProps>();

const emit = defineEmits<{
    'update:modelValue': [value: boolean];
}>();

const toggleBilling = (event: Event) => {
    const target = event.target as HTMLInputElement;
    emit('update:modelValue', target.checked);
};
</script>

<template>
    <div class="my-4 flex justify-center items-center space-x-3">
    <span
        class="font-medium transition-colors duration-200"
        :class="modelValue ? 'text-gray-400' : 'text-white'"
    >
      Monthly
    </span>

        <label for="billing-toggle" class="relative inline-flex items-center cursor-pointer">
            <input
                type="checkbox"
                id="billing-toggle"
                class="sr-only peer"
                :checked="modelValue"
                @change="toggleBilling"
            >
            <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-checked:bg-gold-600 transition-colors duration-200"></div>
            <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow-md transform transition-transform duration-200 peer-checked:translate-x-5"></div>
        </label>

        <span
            class="font-medium transition-colors duration-200"
            :class="modelValue ? 'text-white' : 'text-gray-400'"
        >
      Annual <span class="text-gold-600">(Save 10%)</span>
    </span>
    </div>
</template>
