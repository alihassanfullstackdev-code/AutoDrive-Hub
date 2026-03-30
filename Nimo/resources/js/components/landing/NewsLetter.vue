<script setup lang="ts">
import { Mail } from 'lucide-vue-next';
</script>

<template>
  <div class="relative bg-indigo-950 rounded-[3rem] p-10 md:p-20 overflow-hidden text-center shadow-3xl">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
       <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
    </div>
    <div class="relative z-10 max-w-2xl mx-auto">
      <h2 class="text-3xl md:text-5xl font-black text-white uppercase italic tracking-tighter mb-6">
        Stay Updated with <br/> <span class="text-indigo-400">Executive Insights</span>
      </h2>
      <p class="text-indigo-200 mb-10 text-lg font-medium">Subscribe to receive exclusive travel tips and industry trends delivered to your inbox.</p>
      <form @submit.prevent="" class="flex flex-col md:flex-row gap-4">
        <input type="email" placeholder="Enter your business email" class="flex-1 px-8 py-5 rounded-full bg-white/10 border border-white/20 text-white placeholder:text-indigo-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" required />
        <button class="px-10 py-5 bg-white text-indigo-950 font-black uppercase tracking-widest rounded-full hover:bg-indigo-50 transition-all flex items-center justify-center gap-2 active:scale-95">
          Subscribe <Mail :size="18" />
        </button>
      </form>
      <p class="mt-6 text-indigo-400/60 text-[10px] uppercase tracking-widest">We value your privacy. Unsubscribe anytime.</p>
    </div>
  </div>
</template>