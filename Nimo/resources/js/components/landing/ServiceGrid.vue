<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { CheckCircle2 } from 'lucide-vue-next';

defineProps<{
  services: Array<{
    title: string;
    image: string;
    desc: string;
  }>
}>();
</script>

<template>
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
</template>