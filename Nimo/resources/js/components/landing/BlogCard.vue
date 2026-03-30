<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{ post: any }>();
</script>

<template>
  <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-xl transition-all border border-slate-100 flex flex-col group">
    <div class="h-64 overflow-hidden relative">
      <img :src="post.image" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" :alt="post.title" />
      <div class="absolute top-4 left-4">
        <span class="bg-white/90 backdrop-blur-md text-slate-900 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest">{{ post.category }}</span>
      </div>
    </div>
    <div class="p-10 flex-1 flex flex-col">
      <h3 class="text-2xl font-black text-slate-900 uppercase italic mb-4 leading-tight group-hover:text-indigo-600 transition-colors">
        {{ post.title }}
      </h3>
      <p class="text-slate-500 text-sm mb-8 line-clamp-3 leading-relaxed">{{ post.excerpt }}</p>
      <div class="mt-auto pt-6 border-t border-slate-50 flex items-center justify-between">
        <span class="text-slate-400 text-[10px] uppercase font-bold">{{ post.date }}</span>
        <Link :href="'/blog/' + post.id" class="text-indigo-600 font-black uppercase text-[10px] tracking-widest hover:translate-x-1 transition-transform">
          Read More →
        </Link>
      </div>
    </div>
  </div>
</template>