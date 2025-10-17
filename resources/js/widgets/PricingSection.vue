<script setup lang="ts">
import { ref } from 'vue';
import PricingCard from '../components/PricingCard.vue';
import BillingToggle from '../components/BillingToggle.vue';

const isAnnual = ref(true);

const pricingPlans = [
    {
        name: "Free",
        description: "Perfect for small businesses",
        price: {
            monthly: 0,
            annual: 0
        },
        features: [
            "1 barber",
            "50 appointments / month",
            "Email support",
            "Basic analytics"
        ],
        cta: {
            text: "Get started",
            href: "#signup",
            variant: "primary" as const
        }
    },
    {
        name: "Pro",
        description: "Great for growing businesses and teams",
        price: {
            monthly: 19,
            annual: 19 // 19 * 12
        },
        features: [
            "Up to 5 barbers",
            "1,000 appointments / month",
            "Reminder credits included",
            "Priority email support",
            "Advanced analytics",
            "Custom booking page"
        ],
        cta: {
            text: "Start Pro",
            href: "#pro-signup",
            variant: "secondary" as const
        },
        popular: true,
        highlighted: true
    },
    {
        name: "Premium",
        description: "For large organizations with complex needs",
        price: {
            monthly: 49,
            annual: 49
        },
        features: [
            "Unlimited barbers",
            "Unlimited appointments",
            "Priority phone support",
            "Custom integrations",
            "White-label options",
            "Dedicated account manager"
        ],
        cta: {
            text: "Contact Sales",
            href: "#contact",
            variant: "outline" as const
        }
    }
];
</script>

<template>
    <section id="pricing" class="bg-black mt-10 mb-10 pb-20">
        <div class="container mx-auto px-6 text-center">
            <!-- Header -->
            <h2 class="text-5xl text-gold-600 font-bold">PLANS THAT SCALE WITH YOU</h2>
            <p class="mt-2 text-lg text-gray-200">Simple predictable pricing per barber or per month.</p>

            <!-- Billing Toggle -->
            <BillingToggle v-model="isAnnual" />

            <!-- Pricing Cards -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <PricingCard
                    v-for="(plan, index) in pricingPlans"
                    :key="index"
                    :plan="plan"
                    :is-annual="isAnnual"
                />
            </div>

            <!-- Additional Info -->
            <div class="mt-8 text-gray-400 text-sm">
                <p>All plans include 14-day free trial. No credit card required.</p>
            </div>
        </div>
    </section>
</template>
