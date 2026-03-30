<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

// Props define karein taake data dynamic ho sakay
interface Stat {
  label: string;
  value: string;
}

defineProps<{
  stats: Stat[]
}>();
</script>

<template>
  <section class="relative py-32 overflow-hidden">
    <img 
      src="/images/aboutpage_cta_background_d455ed8091.webp" 
      class="absolute inset-0 w-full h-full object-cover" 
      alt="CTA BG" 
    />
    <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-sm"></div>

    <div class="container mx-auto px-6 relative z-10 text-center">
      <h2 class="text-4xl md:text-6xl font-black text-white uppercase italic tracking-tighter mb-8 max-w-4xl mx-auto">
        Trusted by Corporations. <br/><span class="text-indigo-500">Backed by Numbers.</span>
      </h2>
      
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-16 max-w-5xl mx-auto">
        <div v-for="stat in stats" :key="stat.label">
          <p class="text-3xl md:text-5xl font-black text-white italic mb-1">{{ stat.value }}</p>
          <p class="text-indigo-400 uppercase text-[9px] font-black tracking-[0.3em]">{{ stat.label }}</p>
        </div>
      </div>

      <div class="flex flex-col md:flex-row gap-4 justify-center">
        <Link 
          href="/contact" 
          class="px-12 py-5 bg-indigo-600 text-white font-black uppercase tracking-widest rounded-full hover:bg-indigo-700 transition-all transform hover:-translate-y-1 shadow-lg shadow-indigo-500/20"
        >
          Book Now
        </Link>
        <Link 
          href="/contact" 
          class="px-12 py-5 border-2 border-white text-white font-black uppercase tracking-widest rounded-full hover:bg-white hover:text-slate-900 transition-all transform hover:-translate-y-1"
        >
          Contact Us
        </Link>
      </div>
    </div>
  </section>
</template>