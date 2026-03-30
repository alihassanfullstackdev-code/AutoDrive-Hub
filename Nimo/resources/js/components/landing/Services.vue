<script setup lang="ts">
const services = [
  {
    title: 'Airport Transfers',
    desc: 'Punctual and stress-free rides to JFK, LGA, and Newark.',
    icon: 'fa-plane-arrival'
  },
  {
    title: 'Corporate Events',
    desc: 'Professional transportation for your executives and clients.',
    icon: 'fa-briefcase'
  },
  {
    title: 'Wedding Service',
    desc: 'Make your special day unforgettable with our luxury limos.',
    icon: 'fa-heart'
  },
  {
    title: 'City Tours',
    desc: 'Explore New York City in the comfort of a private chauffeur.',
    icon: 'fa-monument'
  }
];
</script>

<template>
  <div class="container mx-auto px-6">
    <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
      <div class="max-w-2xl">
        <h2 class="text-xs font-black uppercase tracking-[0.3em] text-indigo-600 mb-4 text-center md:text-left">Our Expertise</h2>
        <h3 class="text-4xl md:text-5xl font-black text-slate-900 leading-tight">World Class Services For Every Occasion</h3>
      </div>
      <button class="text-sm font-black uppercase tracking-widest text-slate-900 border-b-2 border-indigo-600 pb-1">View All Services</button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
      <div v-for="service in services" :key="service.title" class="group">
        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-2xl text-slate-900 mb-8 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-sm">
          <i :class="['fas', service.icon]"></i>
        </div>
        <h4 class="text-xl font-bold text-slate-900 mb-4 tracking-tight">{{ service.title }}</h4>
        <p class="text-slate-500 text-sm leading-relaxed">{{ service.desc }}</p>
      </div>
    </div>
  </div>
</template>