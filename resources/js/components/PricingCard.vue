<script setup lang="ts">
interface PricingPlan {
    name: string;
    description: string;
    price: {
        monthly: number;
        annual: number;
    };
    features: string[];
    cta: {
        text: string;
        href: string;
        variant: 'primary' | 'secondary' | 'outline';
    };
    popular?: boolean;
    highlighted?: boolean;
}

interface PricingCardProps {
    plan: PricingPlan;
    isAnnual: boolean;
}

defineProps<PricingCardProps>();

const getButtonClasses = (variant: string) => {
    const baseClasses = "mt-6 inline-block w-full text-center px-4 py-2 rounded font-medium transition-colors duration-200";

    switch (variant) {
        case 'primary':
            return `${baseClasses} bg-gold-600 hover:bg-gold-700 text-white`;
        case 'secondary':
            return `${baseClasses} bg-gold-500 hover:bg-gold-600 text-white`;
        case 'outline':
            return `${baseClasses} bg-transparent border border-gold-600 text-gold-600 hover:bg-gold-600 hover:text-white`;
        default:
            return `${baseClasses} bg-gold-600 hover:bg-gold-700 text-white`;
    }
};
</script>

<template>
    <div
        class="p-8 text-left rounded-sm shadow transition-all duration-300"
        :class="[
      plan.highlighted
        ? 'bg-gold-700 border-1 border-gold-600 transform scale-105'
        : 'bg-stone-900 hover:border-gold-600 border-stone-700 border-1'
    ]"
    >
        <!-- Popular Badge -->
        <span
            v-if="plan.popular"
            class="inline-flex items-center rounded-sm bg-stone-900 px-2 py-1 text-xs font-medium text-stone-50 inset-ring inset-ring-stone-500/10 mb-4"
        >
      Most Popular
    </span>

        <!-- Plan Name & Description -->
        <div class="text-2xl text-white font-bold">{{ plan.name }}</div>
        <div class="text-sm text-white/80 mt-1">{{ plan.description }}</div>

        <!-- Price -->
        <div class="mt-3">
      <span class="text-3xl font-extrabold text-white">
        €{{ isAnnual ? Math.floor(plan.price.annual * 0.9) : plan.price.monthly }}
      </span>
            <span class="text-base font-medium text-white/80">/mo</span>

        </div>

        <!-- Features -->
        <ul class="mt-4 space-y-2 text-white text-left">
            <li
                v-for="(feature, index) in plan.features"
                :key="index"
                class="flex items-start"
            >
                <svg
                    class="w-5 h-5 text-gold-500 mr-2 mt-0.5 flex-shrink-0"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ feature }}
            </li>
        </ul>

        <!-- Call to Action -->
        <a
            :href="plan.cta.href"
            :class="getButtonClasses(plan.cta.variant)"
        >
            {{ plan.cta.text }}
        </a>
    </div>
</template>

<style scoped>
.inset-ring {
    box-shadow: inset 0 0 0 1px rgb(255 255 255 / 0.1);
}
</style>
