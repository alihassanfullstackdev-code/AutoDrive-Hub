<script setup lang="ts">
import { ref, onMounted } from "vue";
import { Head } from "@inertiajs/vue3";
import GuestLayout from "@/layouts/GuestLayout.vue";
import Preloader from "@/components/Preloader.vue";
import Hero from "@/components/landing/Hero.vue";
import Services from "@/components/landing/Services.vue";
import Fleet from "@/components/landing/Fleet.vue";

const isLoading = ref(true);

onMounted(() => {
  setTimeout(() => {
    isLoading.value = false;
  }, 2500);
});
</script>

<template>
  <Head title="Premium Limo & Chauffeur Service" />

  <Preloader :loading="isLoading" />

  <GuestLayout v-if="!isLoading">
    <div class="fade-in-page">
      <section id="home">
        <Hero />
      </section>

      <section id="fleet" class="py-20 bg-slate-50">
        <div class="container mx-auto px-6">
          <Fleet />
        </div>
      </section>

      <section id="services" class="py-20 bg-white">
        <Services />
      </section>
    </div>
  </GuestLayout>
</template>

<style scoped>
/* Smooth entry animation for the entire page */
.fade-in-page {
  animation: fadeIn 1.2s ease-out forwards;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
