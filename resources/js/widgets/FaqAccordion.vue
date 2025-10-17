<script setup lang="ts">
import { ref } from 'vue';

const faqItems = ref([
    {
        id: 1,
        question: "How does billing work?",
        answer: "Subscriptions are charged monthly or yearly through Stripe. You can switch plans anytime. Yearly plans apply a 10% discount automatically when you toggle annual billing.",
        isOpen: true
    },
    {
        id: 2,
        question: "What counts as consumption?",
        answer: "Appointments are the primary consumption unit. Each confirmed booking consumes one appointment credit. Reminder credits are tracked separately.",
        isOpen: false
    },
    // ... include all other FAQ items
]);

const toggleFAQ = (index: number) => {
    faqItems.value.forEach((item, i) => {
        if (i === index) {
            item.isOpen = !item.isOpen;
        } else {
            item.isOpen = false; // Close others (accordion behavior)
            // Remove this line if you want multiple FAQs open at once
        }
    });
};
</script>

<template>
    <section id="faq" class="py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-5xl font-semibold text-gold-600 uppercase tracking-wide">FAQ</h2>
                <p class="mt-2 text-3xl font-bold text-stone-50">Frequently asked questions</p>
                <p class="mt-2 text-stone-400 max-w-2xl mx-auto">
                    Answers to common questions about BarberTrack, billing, and features.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-1">
                <div
                    v-for="(item, index) in faqItems"
                    :key="item.id"
                    class="group bg-stone-900 rounded-lg p-6 shadow cursor-pointer"
                    @click="toggleFAQ(index)"
                >
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-stone-50">{{ item.question }}</h3>
                        <svg
                            class="ml-4 w-5 h-5 text-gold-600 transform transition-transform duration-200"
                            :class="{ 'rotate-180': item.isOpen }"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                            aria-hidden="true"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M10 3a1 1 0 01.707.293l5 5a1 1 0 01-1.414 1.414L10 5.414 5.707 9.707A1 1 0 114.293 8.293l5-5A1 1 0 0110 3z"
                                clip-rule="evenodd"
                            />
                        </svg>
                    </div>
                    <div
                        class="mt-4 text-stone-400 transition-all duration-200 overflow-hidden"
                        :class="item.isOpen ? 'max-h-96 opacity-100' : 'max-h-0 opacity-0'"
                    >
                        {{ item.answer }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
