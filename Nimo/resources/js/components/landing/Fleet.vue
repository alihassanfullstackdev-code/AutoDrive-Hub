<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3'; // Link import karein
import FleetCard from '@/components/landing/FleetCard.vue';
import FleetModel from '@/components/landing/FleetModel.vue';

const vehicles = [
  { name: 'BMW 7 Series', model: 'BMW 750i', capacity: '3 Passengers', image: '/images/BMW_7_Series_44892fb205.webp', tag: 'Executive' },
  { name: 'Cadillac Escalade', model: 'Luxury Edition', capacity: '6 Passengers', image: '/images/Cadillac_Escalade_7b52910e6a.webp', tag: 'Elite' },
  { name: 'Cadillac XT6', model: 'Premium Luxury', capacity: '6 Passengers', image: '/images/Cadillac_XT_6_304df7037e.webp', tag: 'Popular' },
];

const selectedCar = ref(null);
</script>

<template>
  <div class="mb-16 text-center">
    <h2 class="text-4xl md:text-6xl font-black text-slate-900 uppercase italic tracking-tighter mb-4">
      Discover Our <span class="text-indigo-600">Elite Fleet</span>
    </h2>
    <p class="text-slate-500 max-w-2xl mx-auto text-lg">Choose your ride for a premium experience.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <FleetCard 
      v-for="car in vehicles" 
      :key="car.name" 
      :car="car" 
      @view-details="selectedCar = $event" 
    />
  </div>

  <div class="mt-16 text-center">
    <Link 
      href="/fleet" 
      class="inline-flex items-center gap-4 px-12 py-5 bg-slate-900 text-white font-black rounded-full uppercase text-xs tracking-widest hover:bg-indigo-600 transition-all duration-300 transform hover:-translate-y-1 shadow-xl"
    >
      View Complete Fleet
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
      </svg>
    </Link>
  </div>

  <FleetModel :car="selectedCar" @close="selectedCar = null" />
</template>