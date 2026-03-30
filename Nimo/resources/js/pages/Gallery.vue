<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/layouts/GuestLayout.vue';
import StatsCTA from '@/components/landing/StatsCTA.vue';
import { Maximize2, X, Phone, Mail, MapPin } from 'lucide-vue-next';

// 1. Gallery Data with Categories
const galleryItems = [
  { 
    url: '/images/limousine_parked_at_airport_hanger_with_a_private_plane_793c614722.webp', 
    title: 'Seamless Luxury Travel Experience', 
    category: 'Corporate Travel' 
  },
  { 
    url: '/images/fleet_of_limousine_7979a5c203.webp', 
    title: 'Executive Fleet, Ready to Roll', 
    category: 'Luxury Vehicles' 
  },
  { 
    url: '/images/Whats_App_Image_2025_04_21_at_20_08_58_1006e7f3_min_525ce927ed.webp', 
    title: 'VIP Interior Comfort', 
    category: 'Luxury Vehicles' 
  },
  { 
    url: '/images/Whats_App_Image_2025_04_21_at_20_09_02_a0b4b6aabackorg97kb_439891fc33.webp', 
    title: 'Corporate NYC Standards', 
    category: 'New York' 
  },
];

// 2. States & Filters
const categories = ['All', 'Corporate Travel', 'Luxury Vehicles', 'New York'];
const selectedCategory = ref('All');
const activeImage = ref<string | null>(null);

const filteredGallery = computed(() => {
  if (selectedCategory.value === 'All') return galleryItems;
  return galleryItems.filter(item => item.category === selectedCategory.value);
});

// 3. Stats Data for CTA
const stats = [
  { label: 'Years Experience', value: '15+' },
  { label: 'Luxury Vehicles', value: '25+' },
  { label: 'Happy Clients', value: '10k+' },
  { label: 'Chauffeurs', value: '30+' },
];

const openLightbox = (url: string) => {
  activeImage.value = url;
  document.body.style.overflow = 'hidden';
};
</script>

<template>
  <Head title="Gallery - Empire Link Limo" />

  <GuestLayout>
    <section class="relative h-[60vh] flex items-center overflow-hidden bg-slate-900">
      <img src="/images/fleet_of_limousine_7979a5c203.webp" class="absolute inset-0 w-full h-full object-cover opacity-40" alt="Gallery Hero" />
      <div class="absolute inset-0 bg-gradient-to-t from-white via-slate-950/60 to-slate-950/80"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center">
        <h1 class="text-5xl md:text-8xl font-black text-white uppercase italic tracking-tighter mb-6">
          Experience Luxury <br/> <span class="text-indigo-500">In Every Frame</span>
        </h1>
        <p class="text-slate-300 max-w-3xl mx-auto text-lg md:text-xl font-medium leading-relaxed">
          Browse our gallery to explore the elegance, sophistication, and attention to detail that define Empire Link Limo.
        </p>
      </div>
    </section>

    <section class="py-24 bg-white">
      <div class="container mx-auto px-6">
        
        <div class="flex flex-wrap justify-center gap-4 mb-16">
          <button 
            v-for="cat in categories" 
            :key="cat"
            @click="selectedCategory = cat"
            :class="selectedCategory === cat ? 'bg-indigo-600 text-white shadow-xl' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
            class="px-8 py-3 rounded-full font-black uppercase text-[10px] tracking-widest transition-all duration-300"
          >
            {{ cat }}
          </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-10">
          <transition-group name="gallery-anim">
            <div 
              v-for="(item, index) in filteredGallery" 
              :key="item.url"
              class="group relative h-[500px] overflow-hidden rounded-[2.5rem] bg-slate-100 cursor-zoom-in shadow-2xl"
              @click="openLightbox(item.url)"
            >
              <img :src="item.url" class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110" :alt="item.title" />
              <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-80"></div>
              
              <div class="absolute bottom-0 left-0 p-10 w-full">
                <span class="text-indigo-400 text-[10px] font-black uppercase tracking-[0.3em] mb-2 block">{{ item.category }}</span>
                <h3 class="text-3xl font-black text-white uppercase italic leading-none">{{ item.title }}</h3>
              </div>

              <div class="absolute top-8 right-8 bg-white/10 backdrop-blur-md p-4 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                <Maximize2 class="text-white" :size="20" />
              </div>
            </div>
          </transition-group>
        </div>
      </div>
    </section>

    <StatsCTA :stats="stats" />

    <div v-if="activeImage" class="fixed inset-0 z-[100] bg-slate-950/98 backdrop-blur-xl flex items-center justify-center p-4 md:p-20" @click="activeImage = null">
      <button class="absolute top-10 right-10 text-white hover:text-indigo-500 transition-colors">
        <X :size="40" />
      </button>
      <img :src="activeImage" class="max-w-full max-h-full object-contain rounded-xl shadow-2xl shadow-indigo-500/10" />
    </div>
  </GuestLayout>
</template>

<style scoped>
.gallery-anim-enter-active, .gallery-anim-leave-active { transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
.gallery-anim-enter-from, .gallery-anim-leave-to { opacity: 0; transform: scale(0.9) translateY(30px); }
.gallery-anim-move { transition: transform 0.6s ease; }
</style>