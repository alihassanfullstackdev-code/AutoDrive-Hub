<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/layouts/GuestLayout.vue';
import StatsCTA from '@/components/landing/StatsCTA.vue';
import { Phone, Mail, MapPin, Clock, Send, MessageSquare } from 'lucide-vue-next';

// 1. Stats Data for consistency
const stats = [
  { label: 'Response Time', value: '< 15m' },
  { label: 'Available', value: '24/7' },
  { label: 'Service Areas', value: 'NYC/NJ' },
  { label: 'VIP Support', value: '100%' },
];

// 2. Form Logic
const form = ref({
  name: '',
  email: '',
  subject: '',
  message: ''
});

const isSubmitting = ref(false);

const submitForm = () => {
  isSubmitting.value = true;
  // Handle form submission logic here
  setTimeout(() => {
    isSubmitting.value = false;
    alert('Thank you! Your message has been sent to our executive team.');
  }, 2000);
};
</script>

<template>
  <Head title="Contact Us - Empire Link Limo" />

  <GuestLayout>
    <section class="relative pt-48 pb-32 bg-slate-950 overflow-hidden">
      <div class="absolute inset-0">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-indigo-600/10 blur-[120px] rounded-full"></div>
        <div class="absolute inset-0 opacity-[0.05]" 
             style="background-image: radial-gradient(#fff 0.5px, transparent 0.5px); background-size: 30px 30px;">
        </div>
      </div>

      <div class="container mx-auto px-6 relative z-10 text-center">
        <div class="inline-block px-5 py-2 mb-8 border border-white/10 bg-white/5 rounded-full backdrop-blur-md">
          <p class="text-[10px] font-black uppercase tracking-[0.4em] text-indigo-400">Available 24/7 For You</p>
        </div>

        <h1 class="text-6xl md:text-9xl font-black text-white uppercase italic tracking-tighter leading-[0.85] mb-8">
          Get In <br/> <span class="text-indigo-500">Touch</span>
        </h1>

        <p class="text-slate-400 uppercase tracking-[0.5em] text-[11px] font-black max-w-xl mx-auto leading-relaxed">
          Premium chauffeur services at your <span class="text-white">fingertips</span>
        </p>
      </div>
    </section>

    <section class="py-24 bg-white relative -mt-16 z-20 rounded-t-[4rem]">
      <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
          
          <div class="lg:col-span-4 space-y-12">
            <div>
              <h2 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter mb-8">Contact Information</h2>
              <div class="space-y-8">
                <div class="flex items-start gap-6 group">
                  <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                    <Phone :size="20" />
                  </div>
                  <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Call Us Anytime</p>
                    <p class="text-xl font-bold text-slate-900">917-775-3373</p>
                  </div>
                </div>
                <div class="flex items-start gap-6 group">
                  <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                    <Mail :size="20" />
                  </div>
                  <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Email Support</p>
                    <p class="text-xl font-bold text-slate-900">info@empirelinklimo.com</p>
                  </div>
                </div>
                <div class="flex items-start gap-6 group">
                  <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                    <MapPin :size="20" />
                  </div>
                  <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Our Location</p>
                    <p class="text-xl font-bold text-slate-900">Staten Island, New York</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="p-8 bg-slate-900 rounded-[2.5rem] text-white overflow-hidden relative group">
              <Clock class="absolute -right-4 -top-4 text-white/5 group-hover:rotate-12 transition-transform duration-700" :size="150" />
              <h3 class="text-xl font-black uppercase italic mb-6 relative z-10">Operating Hours</h3>
              <div class="space-y-4 relative z-10">
                <div class="flex justify-between border-b border-white/10 pb-2">
                  <span class="text-slate-400 text-sm">Mon - Sun</span>
                  <span class="font-bold text-indigo-400 uppercase tracking-widest text-sm">24 Hours</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">We are available around the clock for all your transportation needs, including holidays.</p>
              </div>
            </div>
          </div>

          <div class="lg:col-span-8">
            <div class="bg-slate-50 p-10 md:p-16 rounded-[3rem] border border-slate-100 shadow-sm">
              <div class="mb-12">
                <h3 class="text-3xl md:text-5xl font-black text-slate-900 uppercase italic tracking-tighter mb-4">Send a Message</h3>
                <p class="text-slate-500">Have a specific request? Drop us a line and we'll get back to you shortly.</p>
              </div>

              <form @submit.prevent="submitForm" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Full Name</label>
                    <input v-model="form.name" type="text" placeholder="John Doe" class="w-full px-8 py-5 rounded-full bg-white border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all" required />
                  </div>
                  <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Email Address</label>
                    <input v-model="form.email" type="email" placeholder="john@example.com" class="w-full px-8 py-5 rounded-full bg-white border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all" required />
                  </div>
                </div>
                <div class="space-y-2">
                  <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Subject</label>
                  <input v-model="form.subject" type="text" placeholder="Reservation Inquiry" class="w-full px-8 py-5 rounded-full bg-white border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all" required />
                </div>
                <div class="space-y-2">
                  <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Message</label>
                  <textarea v-model="form.message" rows="5" placeholder="Tell us about your requirements..." class="w-full px-8 py-6 rounded-[2rem] bg-white border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all resize-none" required></textarea>
                </div>

                <button 
                  type="submit" 
                  :disabled="isSubmitting"
                  class="w-full md:w-auto px-12 py-5 bg-indigo-600 text-white font-black uppercase tracking-widest rounded-full hover:bg-indigo-700 transition-all flex items-center justify-center gap-3 disabled:opacity-50"
                >
                  <span v-if="!isSubmitting">Send Inquiry</span>
                  <span v-else>Sending...</span>
                  <Send :size="18" />
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-24 bg-white overflow-hidden">
      <div class="container mx-auto px-6 mb-16 text-center">
        <h2 class="text-4xl md:text-6xl font-black text-slate-900 uppercase italic tracking-tighter">Our Service Area</h2>
        <p class="text-slate-400 uppercase tracking-widest text-[11px] font-bold mt-4">Serving New York, New Jersey, and Beyond</p>
      </div>
      <div class="h-[500px] w-full bg-slate-100 grayscale hover:grayscale-0 transition-all duration-1000">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.15830869428!2d-74.119763!3d40.6976637!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY!5e0!3m2!1sen!2sus!4v1654567890123!5m2!1sen!2sus" 
          width="100%" height="100%" style="border:0;" allowfullscreen="true" loading="lazy">
        </iframe>
      </div>
    </section>

    <StatsCTA :stats="stats" />
  </GuestLayout>
</template>

<style scoped>
/* Chrome, Safari, Edge, Opera - hide number input arrows */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
</style>