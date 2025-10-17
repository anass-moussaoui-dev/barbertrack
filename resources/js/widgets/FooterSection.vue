<script setup lang="ts">
import { computed } from 'vue';

const currentYear = computed(() => new Date().getFullYear());

const footerSections = [
    {
        title: "Product",
        links: [
            { text: "Features", href: "#features" },
            { text: "Pricing", href: "#pricing" },
            { text: "FAQ", href: "#faq" }
        ]
    },
    {
        title: "Company",
        links: [
            { text: "About", href: "#" },
            { text: "Careers", href: "#" },
            { text: "Contact", href: "#" }
        ]
    }
];
</script>

<template>
    <footer class="bg-transparent border-t border-t-gray-900">
        <div class="container mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Brand Section -->
            <div>
                <div class="flex items-center gap-3">
                    <div class="font-semibold text-white text-2xl">BarberTrack</div>
                </div>
                <p class="mt-4 text-gray-200 max-w-md">
                    Client and booking management for modern barbershops.
                </p>
            </div>

            <!-- Links Sections -->
            <div
                v-for="(section, index) in footerSections"
                :key="index"
            >
                <h4 class="font-semibold text-gold-500 mb-3">{{ section.title }}</h4>
                <ul class="space-y-2">
                    <li v-for="(link, linkIndex) in section.links" :key="linkIndex">
                        <a
                            :href="link.href"
                            class="text-gray-300 hover:text-gold-500 transition-colors duration-200"
                        >
                            {{ link.text }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Copyright Section -->
        <div class="border-t border-t-gray-900">
            <div class="container mx-auto px-6 py-6 text-sm text-gray-500">
                © {{ currentYear }} BarberTrack. All rights reserved.
            </div>
        </div>
    </footer>
</template>

<style scoped>
/* Additional custom styles if needed */
</style>
