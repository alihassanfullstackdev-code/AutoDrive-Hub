<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/layouts/GuestLayout.vue';
import FleetCard from '@/components/landing/FleetCard.vue';
import FleetModel from '@/components/landing/FleetModel.vue';
import ServiceGrid from '@/components/landing/ServiceGrid.vue';
import StatsCTA from '@/components/landing/StatsCTA.vue';

// 1. Data
const vehicles = [
  { name: 'BMW 7 Series', type: 'Sedan', model: 'BMW 750i', capacity: '3 Pax', image: '/images/BMW_7_Series_44892fb205.webp', tag: 'Executive' },
  { name: 'Cadillac Escalade', type: 'SUV', model: 'Luxury Edition', capacity: '6 Pax', image: '/images/Cadillac_Escalade_7b52910e6a.webp', tag: 'Elite' },
  { name: 'Cadillac XT6', type: 'SUV', model: 'Premium Luxury', capacity: '6 Pax', image: '/images/Cadillac_XT_6_304df7037e.webp', tag: 'Popular' },
  { name: 'Chevrolet Suburban', type: 'SUV', model: 'LTZ Series', capacity: '7 Pax', image: '/images/Chevrolet_Suburban_94f8594ee4.webp', tag: 'Family' },
  { name: 'GMC Yukon XL', type: 'SUV', model: 'Denali', capacity: '7 Pax', image: '/images/GMC_Yukon_XL_f873d3582e.webp', tag: 'VIP' },
  { name: 'Lincoln Aviator', type: 'SUV', model: 'Reserve', capacity: '6 Pax', image: '/images/Lincoln_Aviator_557bfe9eeb.webp', tag: 'Elite' },
  { name: 'Lincoln Continental', type: 'Sedan', model: 'Coach Door', capacity: '3 Pax', image: '/images/Lincoln_Continental_fca3b446c5.webp', tag: 'Classic' },
  { name: 'Lincoln Corsair', type: 'SUV', model: 'Standard', capacity: '4 Pax', image: '/images/Lincoln_Corsair_d706ea09d1.webp', tag: 'Compact' },
];

const statsData = [
  { label: 'Years Experience', value: '15+' },
  { label: 'Luxury Vehicles', value: '25+' },
  { label: 'Happy Clients', value: '10k+' },
  { label: 'Chauffeurs', value: '30+' },
];

const relatedServices = [
  {
    title: 'Airport Transfers',
    image: '/images/Airport_Transfers_75a7b58b9e.webp',
    desc: 'Luxury transfers to and from all major airports.'
  },
  {
    title: 'City Tours',
    image: '/images/City_Tours_Sightseeing_001347274d.webp',
    desc: 'Sightseeing in style with our premium fleet.'
  }
];

// 2. States
const selectedCategory = ref('All');
const selectedCar = ref(null);
const categories = ['All', 'Sedan', 'SUV'];

// 3. Filter Logic
const filteredVehicles = computed(() => {
  if (selectedCategory.value === 'All') return vehicles;
  return vehicles.filter(v => v.type === selectedCategory.value);
});
</script>

<template>
  <Head title="Our Fleet - Elite Luxury Transportation" />

  <GuestLayout>
    <section class="relative h-[65vh] flex items-center overflow-hidden">
      <img 
        src="http://googleusercontent.com/image_collection/image_retrieval/7944511671342393745_0" 
        class="absolute inset-0 w-full h-full object-cover shadow-inner" 
        alt="Fleet Hero"
      />
      <div class="absolute inset-0 bg-slate-950/75 backdrop-blur-[1px]"></div>

      <div class="container mx-auto px-6 relative z-10 text-center">
        <h1 class="text-6xl md:text-8xl font-black text-white uppercase italic tracking-tighter mb-4">
          The <span class="text-indigo-500">Elite</span> Fleet
        </h1>
        <p class="text-slate-300 max-w-2xl mx-auto text-lg md:text-xl font-medium leading-relaxed">
          Explore our world-class collection of luxury vehicles, maintained to perfection for your comfort.
        </p>
      </div>
    </section>

    <div class="py-24 bg-white min-h-screen">
      <div class="container mx-auto px-6">
        
        <div class="flex flex-wrap justify-center gap-3 mb-16 -mt-36 relative z-20">
          <button 
            v-for="cat in categories" 
            :key="cat"
            @click="selectedCategory = cat"
            :class="selectedCategory === cat 
              ? 'bg-indigo-600 text-white shadow-2xl shadow-indigo-200 scale-105' 
              : 'bg-white text-slate-500 hover:bg-slate-50 shadow-lg border-slate-100'"
            class="px-12 py-5 rounded-full font-black uppercase text-[11px] tracking-[0.2em] transition-all duration-300 border"
          >
            {{ cat }}s
          </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
          <transition-group name="fleet-list">
            <FleetCard 
              v-for="car in filteredVehicles" 
              :key="car.name" 
              :car="car" 
              @view-details="selectedCar = $event" 
            />
          </transition-group>
        </div>

        <div v-if="filteredVehicles.length === 0" class="py-20 text-center">
          <p class="text-slate-400 italic text-xl">No vehicles found in this category.</p>
        </div>
      </div>
    </div>

    <div class="bg-slate-50 pt-20 border-t border-slate-100">
      <div class="container mx-auto px-6 text-center">
          <h2 class="text-4xl md:text-5xl font-black uppercase italic text-slate-900 tracking-tighter">Complementary Services</h2>
          <p class="text-slate-400 uppercase tracking-widest text-[10px] font-bold mt-2">Elevate your experience</p>
      </div>
      <ServiceGrid :services="relatedServices" />
    </div>

    <StatsCTA :stats="statsData" />

    <FleetModel :car="selectedCar" @close="selectedCar = null" />
  </GuestLayout>
</template>

<style scoped>
.fleet-list-enter-active, .fleet-list-leave-active { transition: all 0.5s ease; }
.fleet-list-enter-from, .fleet-list-leave-to { opacity: 0; transform: scale(0.9) translateY(30px); }
.fleet-list-move { transition: transform 0.5s ease; }
</style>