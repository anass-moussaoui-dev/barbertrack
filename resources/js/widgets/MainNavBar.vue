<script setup lang="ts">
import { onMounted, onBeforeUnmount } from 'vue';

function handleAnchorClick(e: Event) {
    const a = e.currentTarget as HTMLAnchorElement;
    const href = a.getAttribute('href') ?? '';
    if (!href.startsWith('#')) return;

    const id = href.slice(1);
    const target = document.getElementById(id);
    if (!target) return;

    e.preventDefault();

    // compute offset (header height). adjust extra gap if you want spacing
    const header = document.querySelector('header') as HTMLElement | null;
    const offset = (header?.offsetHeight ?? 0) + 10;

    const top = target.getBoundingClientRect().top + window.scrollY - offset;

    window.history.pushState(null, '', `#${id}`); // update URL without jumping
    window.scrollTo({ top, behavior: 'smooth' });
}

let anchors: NodeListOf<HTMLAnchorElement>;

onMounted(() => {
    anchors = document.querySelectorAll('a[href^="#"]');
    anchors.forEach(a => a.addEventListener('click', handleAnchorClick));
});

onBeforeUnmount(() => {
    anchors?.forEach(a => a.removeEventListener('click', handleAnchorClick));
});
</script>

<template>
    <header class="bg-transparent shadow">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex text-white items-center gap-3">
                <span class="text-3xl font-semibold">BarberTrack</span>
            </a>

            <nav class="hidden md:flex gap-6 items-center">
                <a href="#features" class="text-gray-50 hover:text-gold-400">Features</a>
                <a href="#pricing" class="text-gray-50 hover:text-gold-400">Pricing</a>
                <a href="#faq" class="text-gray-50 hover:text-gold-400">FAQ</a>
                <a href="/app" class="ml-4 inline-flex items-center px-4 py-2 bg-gold-600 text-white rounded-none hover:bg-gold-700">Login</a>
            </nav>

            <button id="mobileMenuBtn" class="md:hidden p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </header>
</template>
