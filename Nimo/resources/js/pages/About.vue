<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/layouts/GuestLayout.vue';
import ServiceGrid from '@/components/landing/ServiceGrid.vue';
import StatsCTA from '@/components/landing/StatsCTA.vue';
import { Clock, ShieldCheck, Star, Users } from 'lucide-vue-next';

const stats = [
  { label: 'Years Experience', value: '15+' },
  { label: 'Luxury Vehicles', value: '25+' },
  { label: 'Happy Clients', value: '10k+' },
  { label: 'Chauffeurs', value: '30+' },
];

const values = [
  { 
    title: 'Punctuality', 
    icon: Clock,
    desc: "We understand the value of your time. Our chauffeurs arrive early to ensure you're never kept waiting." 
  },
  { 
    title: 'Excellence', 
    icon: Star,
    desc: 'We maintain the highest standards in every aspect of our service, from vehicle maintenance to chauffeur training.' 
  },
  { 
    title: 'Safety', 
    icon: ShieldCheck,
    desc: 'Your safety is our priority. Our vehicles undergo rigorous safety inspections and background-checked drivers.' 
  },
  { 
    title: 'Client Focus', 
    icon: Users,
    desc: 'We tailor our services to meet your specific needs, ensuring a personalized experience for every client.' 
  }
];

const aboutServices = [
  {
    title: 'Airport Transfers',
    image: '/images/Airport_Transfers_75a7b58b9e.webp',
    desc: 'Reliable, punctual, and stress-free transfers to and from all major airports.'
  },
  {
    title: 'Corporate Transportation',
    image: '/images/Corporate_Transportation_7a388e1f73.webp',
    desc: 'Dedicated executive travel solutions for meetings and corporate events.'
  }
];
</script>

<template>
  <Head title="About Us - Empire Link Limo" />

  <GuestLayout>
    <section class="relative h-[75vh] flex items-center overflow-hidden">
      <img 
        src="http://googleusercontent.com/image_collection/image_retrieval/667322055723076510_0" 
        class="absolute inset-0 w-full h-full object-cover" 
        alt="About Empire Link Limo"
      />
      <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-[2px]"></div>

      <div class="container mx-auto px-6 relative z-10">
        <h1 class="text-6xl md:text-9xl font-black uppercase italic tracking-tighter text-white mb-6 leading-[0.85]">
          Beyond <br/> <span class="text-indigo-500">Transportation.</span>
        </h1>
        <p class="text-slate-200 max-w-2xl text-lg md:text-xl font-medium leading-relaxed">
          Since 2010, we have been providing the ultimate chauffeur experience with a focus on safety, luxury, and punctuality.
        </p>
      </div>
    </section>

    <section class="py-24 bg-white overflow-hidden">
      <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-20 items-center">
          <div class="relative group">
            <div class="aspect-[4/5] rounded-[3rem] overflow-hidden shadow-2xl transition-all duration-700 group-hover:scale-[1.02]">
              <img src="/images/about_page_ourstory_98280a0f58.webp" alt="Our Story" class="w-full h-full object-cover" />
            </div>
            <div class="absolute -bottom-10 -right-10 bg-indigo-600 p-12 rounded-[2rem] hidden lg:block shadow-2xl">
              <p class="text-white text-6xl font-black italic tracking-tighter">15</p>
              <p class="text-indigo-100 uppercase text-[10px] font-black tracking-[0.3em] mt-2">Years Legacy</p>
            </div>
          </div>
          
          <div class="space-y-8">
            <h2 class="text-4xl md:text-7xl font-black text-slate-900 uppercase italic tracking-tighter leading-[0.9]">
              Crafting Memories <br/><span class="text-indigo-600">On Every Mile</span>
            </h2>
            <div class="space-y-6 text-slate-500 text-lg leading-relaxed">
              <p>Hum sirf gaariyan nahi chalate, hum aapke safar ko aik tajarba banate hain. Hamari team mein har chauffeur professional training yafta hai aur har vehicle premium condition mein hai.</p>
              <p>Whether it's a corporate event, a wedding, or an airport transfer, we ensure you arrive in style and on time, every single time.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-24 bg-slate-50">
      <div class="container mx-auto px-6">
        <div class="text-center mb-20">
          <h2 class="text-4xl md:text-6xl font-black text-slate-900 uppercase italic mb-4 tracking-tighter">Our Values</h2>
          <p class="text-slate-400 uppercase tracking-widest text-[11px] font-bold">The principles that guide every mile</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div v-for="value in values" :key="value.title" class="bg-white p-10 rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 border border-slate-100 group">
            <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500 group-hover:rotate-6">
              <component :is="value.icon" :size="32" stroke-width="1.5" />
            </div>
            <h4 class="text-xl font-black text-slate-900 uppercase italic mb-4">{{ value.title }}</h4>
            <p class="text-slate-500 text-sm leading-relaxed font-medium">{{ value.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <div class="bg-white pt-24">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-6xl font-black text-slate-900 uppercase italic mb-4 tracking-tighter">What We Do</h2>
            <p class="text-slate-400 uppercase tracking-widest text-[11px] font-bold">Our Core Expertise</p>
        </div>
        <ServiceGrid :services="aboutServices" />
    </div>

    <StatsCTA :stats="stats" />
  </GuestLayout>
</template>