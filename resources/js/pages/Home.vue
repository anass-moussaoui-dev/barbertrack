<script setup lang="ts">
import { Head } from '@inertiajs/vue3'; // Import Head component
import MainNavBar from '@/widgets/MainNavBar.vue';
import HeroSection from '@/widgets/HeroSection.vue';
import FeaturesSection from '@/widgets/FeaturesSection.vue';
import PricingSection from '@/widgets/PricingSection.vue';
import TestimonialCarousel from '@/widgets/TestimonialCarousel.vue';
import FaqAccordion from '@/widgets/FaqAccordion.vue';
import FooterSection from '@/widgets/FooterSection.vue';
import ScrollToTop from '@/components/ScrollToTop.vue';

// If using Option 1, you can access the title prop
defineProps<{
    title?: string;
}>();
</script>

<template>
    <div>
        <!-- Set page title -->
        <Head>
            <title>Client & Appointment Management</title>
            <meta name="description" content="BarberTrack centralizes appointments, staff scheduling, client history, and payments for modern barbershops.">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
        </Head>
        <ScrollToTop></ScrollToTop>
        <!-- Your components -->
        <MainNavBar></MainNavBar>
        <HeroSection></HeroSection>
        <FeaturesSection></FeaturesSection>
        <PricingSection></PricingSection>
        <TestimonialCarousel></TestimonialCarousel>
        <FaqAccordion></FaqAccordion>
        <FooterSection></FooterSection>
    </div>
</template>

<style>
body {
    background: #0a0a0a;
}
</style>
