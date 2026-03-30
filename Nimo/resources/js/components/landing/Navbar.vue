<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3'; // Link import lazmi hai

const isScrolled = ref(false);
const isMenuOpen = ref(false);

onMounted(() => {
    window.addEventListener('scroll', () => {
        isScrolled.value = window.scrollY > 50;
    });
});

// 1. Updated NavLinks with real page paths
const navLinks = [
    { name: 'Home', href: '/' },
    { name: 'About', href: '/about' },
    { name: 'Fleet', href: '/fleet' },
    { name: 'Services', href: '/services' },
    { name: 'Gallery', href: '/gallery' },
    { name: 'Blog', href: '/blog' },
    { name: 'Contact', href: '/contact' },
];
</script>

<template>
    <header 
        :class="[
            'fixed top-0 left-0 right-0 z-[100] transition-all duration-700 ease-in-out border-b',
            isScrolled 
                ? 'bg-slate-950/80 backdrop-blur-xl border-white/5 py-3 shadow-2xl' 
                : 'bg-transparent border-transparent py-6'
        ]">

        <nav class="container mx-auto px-6 flex items-center justify-between">
            <Link href="/" class="flex flex-col group relative overflow-hidden">
                <span class="text-2xl md:text-3xl font-black tracking-tighter text-white leading-none">
                    EMPIRE<span class="text-indigo-500 group-hover:text-indigo-400 transition-colors">LINK</span>
                </span>
                <div class="flex items-center gap-2 mt-1">
                    <div class="h-[1px] w-4 bg-indigo-500 group-hover:w-full transition-all duration-500"></div>
                    <span class="text-[9px] tracking-[0.4em] text-slate-400 uppercase font-bold">Limousine</span>
                </div>
            </Link>

            <div class="hidden lg:flex items-center gap-10 text-white">
                <Link 
                    v-for="(link, index) in navLinks" 
                    :key="link.name" 
                    :href="link.href" 
                    class="nav-link-item"
                    :style="{ transitionDelay: `${index * 50}ms` }"
                >
                    {{ link.name }}
                    <span class="nav-underline"></span>
                </Link>
            </div>

            <div class="hidden lg:flex items-center gap-4">
                <Link href="/contact" class="group relative px-7 py-3 overflow-hidden rounded-full bg-transparent border border-white/20 text-white transition-all hover:border-indigo-500">
                    <span class="relative z-10 text-[11px] font-black uppercase tracking-[0.2em]">Book Now</span>
                    <div class="absolute inset-0 bg-indigo-600 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                </Link>
            </div>

            <button 
                @click="isMenuOpen = !isMenuOpen" 
                class="lg:hidden w-10 h-10 flex flex-col items-center justify-center gap-1.5 focus:outline-none"
            >
                <span :class="['w-6 h-0.5 bg-white transition-all duration-300', isMenuOpen ? 'rotate-45 translate-y-2' : '']"></span>
                <span :class="['w-6 h-0.5 bg-white transition-all duration-300', isMenuOpen ? 'opacity-0' : '']"></span>
                <span :class="['w-6 h-0.5 bg-white transition-all duration-300', isMenuOpen ? '-rotate-45 -translate-y-2' : '']"></span>
            </button>
        </nav>

        <transition name="menu-slide">
            <div v-if="isMenuOpen" class="fixed inset-0 top-0 left-0 w-full h-screen bg-slate-950 z-[-1] flex flex-col items-center justify-center p-12">
                <div class="flex flex-col items-center gap-8">
                    <Link 
                        v-for="link in navLinks" 
                        :key="link.name" 
                        :href="link.href" 
                        @click="isMenuOpen = false"
                        class="text-3xl font-black text-white hover:text-indigo-500 transition-colors uppercase tracking-tighter"
                    >
                        {{ link.name }}
                    </Link>
                    <Link href="/contact" @click="isMenuOpen = false" class="mt-8 px-12 py-5 bg-indigo-600 text-white font-black uppercase tracking-widest rounded-xl text-center">
                        Book Your Ride
                    </Link>
                </div>
            </div>
        </transition>
    </header>
</template>