<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/layouts/GuestLayout.vue';
import { Car, ShieldCheck, Clock, CheckCircle2 } from 'lucide-vue-next';

const services = [
  {
    title: 'Airport Transfers',
    image: '/images/Airport_Transfers_75a7b58b9e.webp',
    desc: 'Reliable, punctual, and stress-free transfers to and from all major airports.'
  },
  {
    title: 'Corporate Transportation',
    image: '/images/Corporate_Transportation_7a388e1f73.webp',
    desc: 'Dedicated executive travel solutions for meetings, roadshows, and corporate events.'
  },
  {
    title: 'City Tours & Sightseeing',
    image: '/images/City_Tours_Sightseeing_001347274d.webp',
    desc: 'Experience the city in ultimate comfort with our personalized sightseeing tours.'
  },
  {
    title: 'Events & Special Occasions',
    image: '/images/Events_Special_Occasions_956264e809.webp',
    desc: 'Make your weddings, galas, and private parties unforgettable with a touch of luxury.'
  }
];

const highlights = [
  {
    title: 'Premium Fleet',
    icon: Car,
    desc: 'Our meticulously maintained vehicles represent the pinnacle of luxury and comfort.'
  },
  {
    title: 'Professional Chauffeurs',
    icon: ShieldCheck,
    desc: 'Professionally trained and committed to providing discreet, exceptional service.'
  },
  {
    title: 'Reliability',
    icon: Clock,
    desc: 'With a 99.8% on-time rate, we understand that punctuality is non-negotiable.'
  }
];
</script>

<template>
  <Head title="Our Services - Empire Link Limo" />

  <GuestLayout>
    <section class="relative h-[60vh] flex items-center overflow-hidden bg-slate-900">
      <div class="absolute inset-0 opacity-40">
        <img src="/images/Corporate_Transportation_7a388e1f73.webp" class="w-full h-full object-cover" alt="Services Hero" />
      </div>
      <div class="absolute inset-0 bg-gradient-to-r from-slate-950 to-transparent"></div>
      
      <div class="container mx-auto px-6 relative z-10">
        <h1 class="text-5xl md:text-8xl font-black text-white uppercase italic tracking-tighter mb-4">
          Our <span class="text-indigo-500">Premium</span> <br/> Services
        </h1>
        <p class="text-slate-300 max-w-xl text-lg font-medium">
          Tailored transportation solutions designed for those who value time, luxury, and professional excellence.
        </p>
      </div>
    </section>

    <section class="py-24 bg-white">
      <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
          <div v-for="service in services" :key="service.title" class="group relative h-[400px] overflow-hidden rounded-[2.5rem] bg-slate-900">
            <img :src="service.image" class="absolute inset-0 w-full h-full object-cover opacity-60 transition-transform duration-700 group-hover:scale-110" :alt="service.title" />
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
            
            <div class="absolute bottom-0 left-0 p-10">
              <h3 class="text-3xl font-black text-white uppercase italic mb-3">{{ service.title }}</h3>
              <p class="text-slate-300 max-w-md mb-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                {{ service.desc }}
              </p>
              <Link href="/contact" class="inline-flex items-center gap-2 text-indigo-400 font-bold uppercase text-xs tracking-widest group-hover:text-white transition-colors">
                Book This Service <CheckCircle2 :size="16" />
              </Link>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-24 bg-slate-50">
      <div class="container mx-auto px-6">
        <div class="max-w-4xl mb-16">
          <h2 class="text-4xl md:text-6xl font-black text-slate-900 uppercase italic tracking-tighter mb-6">
            Why Leading Professionals <br/> Choose <span class="text-indigo-600">Empire Link Limo</span>
          </h2>
          <p class="text-slate-600 text-lg leading-relaxed font-medium">
            We go beyond transportation — we deliver a premium experience. With industry-trained chauffeurs, a meticulously maintained fleet, real-time tracking, and 24/7 client support, Empire Link Limo is the trusted choice for corporate leaders, executives, and VIPs who expect nothing less than excellence.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div v-for="item in highlights" :key="item.title" class="bg-white p-10 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-500">
            <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-6">
              <component :is="item.icon" :size="28" stroke-width="1.5" />
            </div>
            <h4 class="text-xl font-black text-slate-900 uppercase italic mb-3">{{ item.title }}</h4>
            <p class="text-slate-500 text-sm leading-relaxed">{{ item.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <section class="relative py-24 overflow-hidden mx-6 my-12 rounded-[3rem]">
      <img src="/images/aboutpage_cta_background_d455ed8091.webp" class="absolute inset-0 w-full h-full object-cover" alt="CTA BG" />
      <div class="absolute inset-0 bg-indigo-950/90 backdrop-blur-sm"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center">
        <h2 class="text-4xl md:text-5xl font-black text-white uppercase italic mb-6">
          Ready to Experience Premium Travel?
        </h2>
        <p class="text-slate-300 max-w-2xl mx-auto mb-10 text-lg font-medium">
          Whether you need a ride for a corporate meeting, airport transfer, or a special event, Empire Link Limo is here to provide a seamless, luxurious experience.
        </p>
        <div class="flex flex-col md:flex-row gap-4 justify-center">
          <Link href="/contact" class="px-12 py-5 bg-white text-indigo-900 font-black uppercase tracking-widest rounded-full hover:bg-slate-100 transition-all">
            Book Now
          </Link>
          <Link href="/contact" class="px-12 py-5 border-2 border-white text-white font-black uppercase tracking-widest rounded-full hover:bg-white/10 transition-all">
            Contact Us
          </Link>
        </div>
      </div>
    </section>
  </GuestLayout>
</template>