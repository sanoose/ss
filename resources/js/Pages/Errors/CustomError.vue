<template>
  <div class="flex flex-col items-center justify-center min-h-screen bg-gradient-to-br from-[#1a1205] via-[#b98a1f] to-[#e3b337] text-center p-6">
    <!-- أيقونة الخطأ -->
    <div class="mb-8">
      <div class="w-32 h-32 bg-[#1a1205] rounded-full border-4 border-[#d4a62b] flex items-center justify-center">
        <span class="text-6xl text-[#d4a62b]">⚠️</span>
      </div>
    </div>
    
    <!-- رقم الخطأ -->
    <h1 class="text-8xl font-bold text-[#d4a62b] mb-4 drop-shadow-lg">{{ status }}</h1>
    
    <!-- رسالة الخطأ -->
    <div class="bg-[#1a1205]/90 backdrop-blur-sm rounded-2xl border-2 border-[#d4a62b] p-8 max-w-md mx-auto mb-8">
      <p class="text-2xl text-white font-semibold leading-relaxed">{{ message }}</p>
    </div>
    
    <!-- زر العودة -->
    <Link 
      href="/" 
      class="bg-[#d4a62b] text-black px-8 py-4 rounded-lg font-semibold hover:bg-[#e3b337] transform hover:scale-105 transition-all duration-300 flex items-center gap-2 shadow-lg"
    >
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
      </svg>
      العودة للرئيسية
    </Link>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
const props = defineProps({ status: Number, message: String })
</script>