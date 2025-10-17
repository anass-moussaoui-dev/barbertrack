<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';

const currentSlide = ref(0);
let autoSlideInterval: number;

const testimonials = [
    {
        id: 1,
        quote: "“BarberTrack made our scheduling effortless. We've saved countless hours managing clients.”",
        name: "Judith Black",
        role: "CEO of Workcation",
        image: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
    },
    {
        id: 2,
        quote: "“Thanks to BarberTrack, our barbershop runs smoother than ever — clients love it!”",
        name: "Daniel Carter",
        role: "Founder of Trimly",
        image: "https://images.unsplash.com/photo-1502685104226-ee32379fefbe?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
    },
    {
        id: 3,
        quote: "“Their billing system is flawless — automatic invoices and reminders saved us time.”",
        name: "Sofia Martinez",
        role: "Owner of Glow Studio",
        image: "https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
    }
];

const goToSlide = (index: number) => {
    currentSlide.value = index;
};

const nextSlide = () => {
    currentSlide.value = (currentSlide.value + 1) % testimonials.length;
};

onMounted(() => {
    autoSlideInterval = window.setInterval(nextSlide, 5000);
});

onUnmounted(() => {
    if (autoSlideInterval) {
        clearInterval(autoSlideInterval);
    }
});
</script>

<template>
    <section class="relative isolate overflow-hidden bg-gold-600 px-6 py-6 sm:py-16 lg:px-8">
        <!-- Background Effects -->
        <div
            class="absolute inset-0 -z-10 bg-[radial-gradient(45rem_50rem_at_top,var(--color-gold-600),bg-gold-600)] opacity-50"
        ></div>
        <div
            class="absolute inset-y-0 right-1/2 -z-10 mr-16 w-[200%] origin-bottom-left skew-x-[-30deg] bg-gold-600 shadow-xl ring-1 shadow-amber-600/10 ring-gold-600 sm:mr-28 lg:mr-0 xl:mr-16 xl:origin-center"
        ></div>

        <!-- Header -->
        <div class="mx-auto max-w-2xl lg:max-w-4xl text-center">
            <h2 class="text-white font-semibold text-5xl uppercase tracking-wide">
                Trusted by Innovative Companies
            </h2>
            <p class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">
                Don't just take our word for it
            </p>
            <p class="mt-4  p-2 text-lg text-stone-50 bg-stone-800">
                Here's what our customers have to say about BarberTrack.
            </p>
        </div>

        <!-- Carousel -->
        <div class="mx-auto mt-16 max-w-4xl">
            <div class="relative overflow-hidden">
                <!-- Slides -->
                <div
                    class="flex transition-transform duration-500 ease-in-out"
                    :style="{ transform: `translateX(-${currentSlide * 100}%)` }"
                >
                    <div
                        v-for="testimonial in testimonials"
                        :key="testimonial.id"
                        class="w-full flex-shrink-0 px-4"
                    >
                        <figure class="mx-auto max-w-2xl">
                            <blockquote class="text-center text-3xl font-semibold leading-8 text-stone-50 sm:text-3xl sm:leading-9">
                                <p>{{ testimonial.quote }}</p>
                            </blockquote>
                            <figcaption class="mt-10">
                                <img
                                    :src="testimonial.image"
                                    :alt="testimonial.name"
                                    class="mx-auto h-12 w-12 rounded-full"
                                />
                                <div class="mt-4 flex items-center justify-center space-x-3 text-base">
                                    <div class="font-semibold text-gray-50">{{ testimonial.name }}</div>
                                    <svg viewBox="0 0 2 2" width="3" height="3" aria-hidden="true" class="fill-gold-100">
                                        <circle cx="1" cy="1" r="1" />
                                    </svg>
                                    <div class="text-gold-200">{{ testimonial.role }}</div>
                                </div>
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </div>

            <!-- Dots -->
            <div class="mt-10 flex justify-center space-x-3">
                <button
                    v-for="(_, index) in testimonials"
                    :key="index"
                    @click="goToSlide(index)"
                    class="h-3 w-3 rounded-full transition-colors duration-300"
                    :class="currentSlide === index ? 'bg-gold-300' : 'bg-stone-900'"
                    :aria-label="`Go to testimonial ${index + 1}`"
                ></button>
            </div>
        </div>
    </section>
</template>
