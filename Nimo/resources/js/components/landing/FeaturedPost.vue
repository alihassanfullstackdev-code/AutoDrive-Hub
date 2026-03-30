<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Calendar, User, ArrowRight } from 'lucide-vue-next';

defineProps<{ post: any }>();
</script>

<template>
  <div class="group relative bg-white rounded-[3rem] overflow-hidden shadow-2xl flex flex-col lg:flex-row items-center border border-slate-100">
    <div class="w-full lg:w-1/2 h-[400px] lg:h-[600px] overflow-hidden">
      <img :src="post.image" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105" />
    </div>
    <div class="w-full lg:w-1/2 p-10 lg:p-20">
      <span class="bg-indigo-600 text-white px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest mb-6 inline-block">Featured Insight</span>
      <h2 class="text-4xl md:text-5xl font-black text-slate-900 uppercase italic tracking-tighter mb-6 leading-none">
        {{ post.title }}
      </h2>
      <p class="text-slate-500 text-lg mb-8 leading-relaxed">{{ post.excerpt }}</p>
      <div class="flex items-center gap-6 text-slate-400 text-sm mb-10">
        <span class="flex items-center gap-2"><Calendar :size="16" /> {{ post.date }}</span>
        <span class="flex items-center gap-2"><User :size="16" /> By {{ post.author }}</span>
      </div>
      <Link :href="'/blog/' + post.id" class="inline-flex items-center gap-3 text-indigo-600 font-black uppercase tracking-widest group-hover:gap-5 transition-all">
        Read Full Article <ArrowRight :size="20" />
      </Link>
    </div>
  </div>
</template>