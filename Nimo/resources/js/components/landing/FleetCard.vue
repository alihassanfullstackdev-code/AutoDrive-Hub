<script setup lang="ts">
defineProps<{ car: any }>();
defineEmits(['view-details']);
</script>

<template>
  <div class="group relative bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-slate-100 flex flex-col">
    <div class="aspect-[16/10] overflow-hidden bg-slate-50 flex items-center justify-center p-4">
      <img :src="car.image" :alt="car.name" loading="lazy" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-700" />
    </div>

    <div class="p-8 flex-grow flex flex-col justify-between">
      <div>
        <span class="text-[10px] font-black uppercase tracking-widest text-indigo-500 mb-1 block">{{ car.tag }}</span>
        <h4 class="text-2xl font-black text-slate-900 uppercase italic leading-tight">{{ car.name }}</h4>
        <p class="text-slate-500 text-sm mb-6 font-medium">{{ car.model }} • {{ car.capacity }}</p>
      </div>
      
      <button @click="$emit('view-details', car)" class="w-full py-4 border-2 border-slate-900 text-slate-900 font-black uppercase text-[10px] tracking-[0.2em] rounded-xl hover:bg-slate-900 hover:text-white transition-all duration-300">
        View Details
      </button>
    </div>
  </div>
</template>