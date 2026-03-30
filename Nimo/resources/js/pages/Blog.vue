<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/layouts/GuestLayout.vue';
import StatsCTA from '@/components/landing/StatsCTA.vue';
import FeaturedPost from '@/components/landing/FeaturedPost.vue';
import BlogCard from '@/components/landing/BlogCard.vue';
import Newsletter from '@/components/landing/NewsLetter.vue';

// 1. Blog Data
const blogPosts = [
  {
    id: 1,
    title: 'What Chauffeur Life in New York Teaches You About People',
    excerpt: 'Life as a chauffeur in New York City is a nonstop ride through chaos, charm, and concrete. From Wall Street execs to late-night partygoers, every passenger has a story.',
    image: '/images/Whats_App_Image_2025_06_18_at_20_37_47_2895806d_30272df6ed.webp',
    date: 'June 18, 2025',
    author: 'Admin',
    category: 'Corporate Travel',
    featured: true
  },
  {
    id: 2,
    title: 'Executive Fleet: The Standards of Luxury',
    excerpt: 'Behind every smooth ride is a rigorous maintenance schedule and a commitment to vehicle excellence.',
    image: '/images/Corporate_Transportation_7a388e1f73.webp',
    date: 'June 20, 2025',
    author: 'Admin',
    category: 'Luxury Vehicles',
    featured: false
  }
];

// 2. Filter Logic & Categories
const categories = ['All', 'Corporate Travel', 'Luxury Vehicles', 'New York'];
const selectedCategory = ref('All');

const filteredPosts = computed(() => {
  const posts = selectedCategory.value === 'All' 
    ? blogPosts 
    : blogPosts.filter(p => p.category === selectedCategory.value);
  
  return selectedCategory.value === 'All' ? posts.filter(p => !p.featured) : posts;
});

const featuredPost = blogPosts.find(p => p.featured);

const stats = [
  { label: 'Weekly Readers', value: '5k+' },
  { label: 'Travel Guides', value: '100+' },
  { label: 'Industry Awards', value: '12' },
  { label: 'Years of Wisdom', value: '15+' },
];
</script>

<template>
  <Head title="Blog & Insights - Empire Link Limo" />

  <GuestLayout>
    <section class="relative pt-48 pb-32 bg-slate-950 overflow-hidden">
      <div class="absolute inset-0">
        <img 
          src="/images/Corporate_Transportation_7a388e1f73.webp" 
          class="w-full h-full object-cover opacity-20 blur-sm scale-110" 
          alt="Blog Background"
        />
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950 via-slate-950/90 to-slate-50"></div>
        
        <div class="absolute top-0 right-0 w-1/2 h-full bg-indigo-600/10 blur-[120px] rounded-full"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-indigo-500/10 blur-[100px] rounded-full"></div>
      </div>

      <div class="container mx-auto px-6 relative z-10 text-center">
        <div class="inline-block px-5 py-2 mb-8 border border-white/10 bg-white/5 rounded-full backdrop-blur-md">
          <p class="text-[10px] font-black uppercase tracking-[0.4em] text-indigo-400">The Executive Journal</p>
        </div>

        <h1 class="text-6xl md:text-9xl font-black text-white uppercase italic tracking-tighter leading-[0.85] mb-8">
          Insights & <br/> 
          <span class="relative inline-block">
            <span class="relative z-10 text-indigo-500">News</span>
            <span class="absolute inset-0 bg-indigo-600/20 blur-2xl rounded-full"></span>
          </span>
        </h1>

        <p class="text-slate-400 uppercase tracking-[0.5em] text-[11px] font-black max-w-xl mx-auto leading-relaxed mb-16">
          Expertly curated advice for the <span class="text-white">modern traveler</span>
        </p>

        <div class="flex justify-center">
          <div class="w-px h-20 bg-gradient-to-b from-indigo-500 via-indigo-500/50 to-transparent"></div>
        </div>
      </div>
    </section>

    <div class="bg-white border-y border-slate-100 sticky top-20 z-40 backdrop-blur-md bg-white/90">
      <div class="container mx-auto px-6 py-4">
        <div class="flex flex-wrap justify-center items-center gap-6 md:gap-12">
          <button 
            v-for="cat in categories" :key="cat"
            @click="selectedCategory = cat"
            :class="selectedCategory === cat ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-slate-400 hover:text-slate-900'"
            class="font-black uppercase text-[11px] tracking-widest transition-all pb-2 -mb-[18px]"
          >
            {{ cat }}
          </button>
        </div>
      </div>
    </div>

    <section class="py-24 bg-slate-50">
      <div class="container mx-auto px-6">
        
        <div v-if="featuredPost && selectedCategory === 'All'" class="mb-32 flex justify-center">
          <FeaturedPost :post="featuredPost" class="max-w-6xl w-full shadow-2xl" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-12 gap-y-16 justify-items-center">
          <BlogCard 
            v-for="post in filteredPosts" 
            :key="post.id" 
            :post="post" 
            class="w-full max-w-[420px]"
          />
        </div>

        <div v-if="filteredPosts.length === 0" class="py-32 text-center">
          <div class="w-20 h-px bg-slate-200 mx-auto mb-8"></div>
          <p class="text-slate-400 uppercase tracking-widest text-sm font-bold">No articles found in this category.</p>
        </div>

        <div class="mt-40 flex justify-center">
          <Newsletter class="max-w-5xl w-full" />
        </div>
      </div>
    </section>

    <StatsCTA :stats="stats" />
  </GuestLayout>
</template>

<style scoped>
/* Optional: Smooth entry for the sticky bar shadow */
.sticky {
  box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
}
</style>