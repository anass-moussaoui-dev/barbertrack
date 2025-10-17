<script setup lang="ts">
import Button from '../components/ui/button/Button.vue';

const stats = {
    trustedBy: "500+ barbershops",
    users: [
        "https://images.unsplash.com/photo-1491528323818-fdd1faba62cc?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
        "https://images.unsplash.com/photo-1550525811-e5869dd03032?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
        "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2.25&w=256&h=256&q=80",
        "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
    ]
};

const appScreenshot = "https://picsum.photos/seed/picsum/1280/720";
</script>

<template>
    <section class="bg-gradient-to-b from-stone-900 via-black to-black">
        <div class="container mx-auto px-6 py-16">
            <!-- Main Heading -->
            <div>
                <h1 class="text-4xl font-sans font-extrabold text-center text-white leading-tight">
                    Manage bookings & clients.
                </h1>
                <h1 class="text-6xl font-sans font-extrabold text-center text-white leading-tight">
                    <span class="text-gold-600">Grow Your Barbershop.</span>
                </h1>
            </div>

            <!-- Subtitle -->
            <div class="mx-auto">
                <p class="mt-6 text-lg  text-center text-white max-w-2xl mx-auto">
                    BarberTrack centralizes appointments, staff scheduling, client history, and payments.
                    Works on desktop and mobile. Start free today.
                </p>
            </div>

            <!-- Call to Action Buttons -->
            <div class="mx-auto">
                <div class="mt-8 flex justify-center gap-3">
                    <button
                        href="#pricing"
                        variant="primary"
                        class="px-5 py-3 rounded-none bg-gold-500"
                    >
                        Start free
                    </button>
                    <button
                        href="#features"
                        variant="secondary"
                        class="px-5 py-3 rounded-none bg-white"
                    >
                        View features
                    </button>
                </div>

                <!-- Trust Indicators -->
                <div class="mt-8 mb-4 flex justify-center items-center gap-6">
                    <div class="flex items-center gap-3">
                        <div class="flex -space-x-1 overflow-hidden">
                            <img
                                v-for="(user, index) in stats.users"
                                :key="index"
                                :src="user"
                                alt="Barber customer"
                                class="inline-block size-6 rounded-full outline -outline-offset-1 outline-black/5"
                            />
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Trusted by</div>
                            <div class="font-medium text-white">{{ stats.trustedBy }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- App Screenshot -->
            <div class="mt-12 lg:mt-0 mx-auto lg:w-6/12">
                <div class="bg-gray-900 rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition-transform duration-300">
                    <img
                        src="http://localhost:8000/storage/main_app.png"
                        alt="BarberTrack app screenshot"
                        class="w-full object-cover"
                    />
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
/* Additional custom styles if needed */
</style>
