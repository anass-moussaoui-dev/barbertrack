<script setup lang="ts">
interface FeatureCardProps {
    title: string;
    description: string;
    icon?: string; // SVG path or icon name
    iconSvg?: string; // Raw SVG content
}

defineProps<FeatureCardProps>();
</script>

<template>
    <div class="p-6 bg-stone-900 rounded-lg shadow hover:shadow-lg hover:border-gold-600 border-stone-700 border-1 transition-all duration-900 group cursor-pointer">
        <div class="text-gold-600 mb-4 group-hover:scale-102 transition-transform duration-600">
            <!-- Slot for custom SVG content -->
            <slot name="icon">
                <!-- Fallback if no slot provided -->
                <div v-if="iconSvg" v-html="iconSvg" class="w-10 h-10"></div>
                <div v-else class="w-10 h-10 flex items-center justify-center">
                    <!-- Default icon placeholder -->
                    <svg viewBox="0 0 24 24" fill="currentColor" class="w-full h-full">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                </div>
            </slot>
        </div>
        <h3 class="font-semibold text-gold-200 text-xl group-hover:text-stone-50 transition-colors duration-300">
            {{ title }}
        </h3>
        <p class="mt-2 text-stone-300 group-hover:text-stone-50 transition-colors duration-300">
            {{ description }}
        </p>
    </div>
</template>

<style scoped>
/* Add any custom styles here */
</style>
