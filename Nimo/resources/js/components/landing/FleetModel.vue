<script setup lang="ts">
defineProps<{ car: any | null }>();
defineEmits(['close']);
</script>

<template>
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="car" class="fixed inset-0 z-[100] flex items-center justify-center p-4 md:p-8">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-md" @click="$emit('close')"></div>
        
        <div class="relative bg-white w-full max-w-5xl max-h-[90vh] overflow-y-auto rounded-[2rem] shadow-2xl flex flex-col md:flex-row">
          <button @click="$emit('close')" class="absolute top-6 right-6 z-10 p-2 bg-slate-100 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 18L18 6M6 6l12 12" stroke-width="2" /></svg>
          </button>

          <div class="md:w-1/2 bg-slate-50 p-8 flex items-center justify-center">
            <img :src="car.image" :alt="car.name" class="w-full h-auto object-contain drop-shadow-2xl" />
          </div>

          <div class="md:w-1/2 p-8 md:p-12">
            <span class="text-indigo-600 font-black uppercase text-xs mb-2 block">{{ car.tag }}</span>
            <h3 class="text-4xl font-black text-slate-900 uppercase italic mb-4">{{ car.name }}</h3>
            <p class="text-slate-500 mb-8">{{ car.model }} • {{ car.capacity }}</p>
            <button class="w-full py-5 bg-indigo-600 text-white font-black uppercase rounded-2xl">Book Now</button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>