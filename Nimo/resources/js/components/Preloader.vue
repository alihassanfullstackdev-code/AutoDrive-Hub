<template>
  <transition name="fade">
    <div v-if="loading" class="fixed inset-0 z-[100] bg-slate-950 flex flex-col items-center justify-center">
      <div class="relative w-72">
          
          <div class="car-runner mb-1">
              <svg 
                class="w-12 h-12 text-indigo-500 engine-vibration" 
                viewBox="0 0 24 24" 
                fill="currentColor" 
                xmlns="http://www.w3.org/2000/svg"
              >
                  <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
              </svg>
          </div>

          <div class="relative h-1.5 w-full bg-slate-800/50 rounded-full overflow-hidden border border-white/5">
              <div class="h-full bg-indigo-500 animate-drive shadow-[0_0_20px_rgba(99,102,241,0.8)]"></div>
              
              <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent animate-shimmer"></div>
          </div>
      </div>

      <div class="mt-10 text-center overflow-hidden">
          <h1 class="text-3xl font-black text-white tracking-[0.3em] uppercase animate-text-reveal">
              Empire<span class="text-indigo-500">Link</span>
          </h1>
          <p class="text-[10px] text-slate-500 tracking-[0.5em] uppercase mt-2 font-bold opacity-0 animate-subtext">
              Limousine Service
          </p>
      </div>
    </div>
  </transition>
</template>

<script setup lang="ts">
defineProps<{
  loading: boolean;
}>();
</script>

<style scoped>
/* 1. Synchronized Drive Animation */
/* Iski timing aur transform ko bar ke saath match kiya gaya hai */
.car-runner {
    animation: car-drive 1.6s infinite cubic-bezier(0.45, 0.05, 0.55, 0.95);
    width: fit-content;
}

@keyframes car-drive {
    0% { 
        transform: translateX(-20px); 
        opacity: 0;
    }
    15% {
        opacity: 1;
    }
    85% {
        opacity: 1;
    }
    100% { 
        transform: translateX(250px); 
        opacity: 0;
    }
}

/* 2. Progress Bar Animation */
.animate-drive {
    animation: bar-grow 1.6s infinite cubic-bezier(0.45, 0.05, 0.55, 0.95);
}

@keyframes bar-grow {
    0% { width: 0%; }
    100% { width: 100%; }
}

/* 3. Engine Vibration (Making it feel alive) */
.engine-vibration {
    animation: vibration 0.2s infinite ease-in-out;
}

@keyframes vibration {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-2px); }
}

/* 4. Text Reveal Effects */
.animate-text-reveal {
    animation: reveal 1s ease-out forwards;
}

@keyframes reveal {
    from { transform: translateY(30px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.animate-subtext {
    animation: fadeIn 1s ease-out 0.5s forwards;
}

@keyframes fadeIn {
    to { opacity: 1; }
}

/* 5. Road Shimmer */
.animate-shimmer {
    animation: shimmer 2s infinite linear;
}

@keyframes shimmer {
    from { transform: translateX(-100%); }
    to { transform: translateX(100%); }
}

/* 6. Smooth Page Transition */
.fade-leave-active {
    transition: opacity 0.8s ease;
}
.fade-leave-to {
    opacity: 0;
}
</style>