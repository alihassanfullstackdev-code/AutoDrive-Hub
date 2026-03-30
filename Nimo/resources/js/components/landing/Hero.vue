<template>
  <section
    class="relative min-h-screen flex items-center pt-20 bg-slate-950 overflow-hidden"
  >
    <!-- Background -->
    <div class="absolute inset-0 z-0">
      <!-- LCP ELEMENT: Poster Image -->
      <img
        src="/images/hero-poster.jpg"
        alt=""
        fetchpriority="high"
        decoding="async"
        class="absolute inset-0 w-full h-full object-cover opacity-50"
      />

      <!-- Background Video (mount AFTER LCP) -->
      <video
        v-if="showVideo"
        autoplay
        muted
        loop
        playsinline
        preload="none"
        aria-hidden="true"
        class="absolute inset-0 w-full h-full object-cover opacity-50 pointer-events-none bg-video"
      >
        <source src="/videos/cover.mp4" type="video/mp4" />
      </video>

      <!-- Overlay Gradient -->
      <div
        class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/80 to-transparent z-10"
      ></div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-6 relative z-20">
      <!-- Wrapper handles animation -->
      <div class="hero-text-wrapper max-w-4xl">
        <h1
          class="text-5xl md:text-8xl font-black text-white leading-[0.95] mb-8 uppercase italic"
        >
          REDEFINE <br />
          <span class="text-indigo-500 drop-shadow-[0_0_15px_rgba(99,102,241,0.3)]">
            LUXURY
          </span>
          TRAVEL
        </h1>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted } from "vue";

const showVideo = ref(false);

onMounted(() => {
  // Ensure LCP completes before video mounts
  requestAnimationFrame(() => {
    setTimeout(() => {
      showVideo.value = true;
    }, 1500); // post-LCP delay
  });
});
</script>

<style scoped>
/* =====================================
   LCP-SAFE TEXT ANIMATION (wrapper only)
   ===================================== */
.hero-text-wrapper {
  opacity: 0;
  transform: translateY(4px);
  animation: hero-reveal 0.2s ease-out forwards;
}

@keyframes hero-reveal {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* =====================================
   VIDEO EFFECT (post-LCP)
   ===================================== */
.bg-video {
  animation: slow-zoom 20s infinite alternate ease-in-out;
}

@keyframes slow-zoom {
  from {
    transform: scale(1);
  }
  to {
    transform: scale(1.05);
  }
}

/* =====================================
   FORCE <h1> TO BE LCP-STABLE
   ===================================== */
h1 {
  animation: none !important;
  transition: none !important;
  opacity: 1 !important;
  transform: none !important;
  -webkit-font-smoothing: antialiased;
}

/* Optional: respects user reduced-motion */
@media (prefers-reduced-motion: reduce) {
  .hero-text-wrapper {
    animation: none !important;
    opacity: 1 !important;
    transform: none !important;
  }
}
</style>
