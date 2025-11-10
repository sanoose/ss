<script setup>
import { Link } from '@inertiajs/vue3';

// تعريف الـ props
defineProps({
  companies: {
    type: Array,
    required: true,
    default: () => []
  }
})
</script>

<template>
  <section class="py-16 md:py-24 bg-gradient-to-b from-[#1a1205] to-[#b98a1f]" id="companies">
    <div class="container mx-auto px-6">
      <!-- العنوان الرئيسي -->
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-[#d4a62b] mb-4 drop-shadow-lg">
          شركاؤنا المميزون
        </h2>
        <div class="w-24 h-1 bg-[#d4a62b] mx-auto mb-4 rounded-full"></div>
        <p class="text-xl text-[#cfcfcf] max-w-2xl mx-auto">
          نتعاون مع أفضل شركات الحج والعمرة لتقديم خدمات متميزة تناسب جميع الاحتياجات
        </p>
      </div>

      <!-- شبكة الشركات -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
        <div  v-if="companies.length"
          v-for="company in companies" 
          :key="company.id"
          class="bg-[#1a1205]/80 backdrop-blur-sm rounded-xl border border-[#d4a62b]/30 p-6 hover:border-[#d4a62b] hover:transform hover:-translate-y-2 transition-all duration-300 group"
        >
          <!-- شعار الشركة -->
          <div class="flex justify-center mb-6">
            <div class="w-24 h-24 bg-white rounded-full p-2 border-2 border-[#d4a62b] group-hover:scale-110 transition-transform duration-300">
              <img 
                :src= "`/storage/${company.company_logo}`"   
                :alt="company.name"
                class="w-full h-full object-contain rounded-full"
              />
            </div>
          </div>

          <!-- معلومات الشركة -->
          <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-[#d4a62b] mb-2 group-hover:text-[#e3b337] transition-colors">
              {{ company.name }}
            </h3>
            <p class="text-[#cfcfcf] mb-1">
              <span class="text-[#d4a62b] font-semibold">المدير:</span> {{ company.manager_name }}
            </p>
            <p class="text-[#cfcfcf] mb-1">
              <span class="text-[#d4a62b] font-semibold">المدينة:</span> {{ company.city.name }}
            </p>
            <p class="text-[#cfcfcf] mb-1">
              <span class="text-[#d4a62b] font-semibold">الموقع:</span> {{ company.location }}
            </p>
          </div>

          <!-- معلومات الاتصال -->
          <div class="border-t border-[#d4a62b]/30 pt-4 mb-6">
            <div class="flex flex-col space-y-2 text-sm text-[#cfcfcf]">
              <a :href="`tel:${company.phone}`" class="flex items-center justify-center hover:text-[#d4a62b] transition-colors">
                <span class="ml-2">📞</span>
                {{ company.phone }}
              </a>
              <a :href="`mailto:${company.email}`" class="flex items-center justify-center hover:text-[#d4a62b] transition-colors">
                <span class="ml-2">✉️</span>
                {{ company.email }}
              </a>
            </div>
          </div>

          <!-- الأزرار الجديدة -->
          <div class="flex flex-col sm:flex-row gap-3 mt-4">
            <!-- زر تفاصيل عروض الشركة -->
            <Link 
              :href="route('CompanyOffers', company.id)"
              class="flex-1 bg-[#1a1205] border border-[#d4a62b] text-[#d4a62b] py-3 rounded-lg font-semibold hover:bg-[#d4a62b] hover:text-black transform hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2 text-center"
            >
              <span>تفاصيل العروض</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </Link>

            

            <!-- زر احجز الآن -->
            <Link 
              :href="route('BookingCreate', company.id)"
              class="flex-1 bg-[#d4a62b] text-black py-3 rounded-lg font-semibold hover:bg-[#e3b337] transform hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2 text-center"
            >
              <span>احجز الآن</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </Link>
          </div>  

          <div class="flex flex-col sm:flex-row gap-3 mt-4">
      <!-- زر رحلات الطيران -->
        <Link 
          :href="route('CompanyFlights', company.id)"
          class="flex-1 bg-[#0a2e5a] border border-[#1e90ff] text-[#1e90ff] py-3 rounded-lg font-semibold hover:bg-[#1e90ff] hover:text-white transform hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2 text-center"
        >
          <span>رحلات الطيران</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
          </svg>
        </Link>
          </div>

          
        </div>

      </div>
 
       <h1
        class="text-center text-red-700 font-bold text-3xl md:text-4xl !text-red-700 !font-bold"
        v-if="!companies.length"
      >
        لا توجد شركات متاحة حالياً. يرجى العودة لاحقاً.
      </h1>
      <br>

      <!-- قسم إضافي للدعوة -->
      <div class="text-center">
        <div class="bg-[#1a1205] border border-[#d4a62b] rounded-2xl p-8 max-w-4xl mx-auto">
          <h3 class="text-2xl md:text-3xl font-bold text-[#d4a62b] mb-4">
            هل أنت مقدم خدمة للحج والعمرة؟
          </h3>
          <p class="text-lg text-[#cfcfcf] mb-6">
            انضم إلى منصتنا ووسع قاعدة عملائك مع آلاف الحجاج والمعتمرين
          </p>
          <Link 
            :href="'#footer'"
            class="bg-[#d4a62b] text-black px-8 py-3 rounded-lg font-semibold hover:bg-[#e3b337] transform hover:scale-105 transition-all duration-300 inline-block"
          >
          تواصل معنا للانضمام
          </Link>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
/* تأثيرات إضافية */
.drop-shadow-lg {
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.5));
}

/* تحسينات للشاشات الصغيرة */
@media (max-width: 768px) {
  .container {
    padding-left: 1rem;
    padding-right: 1rem;
  }
  
  h2 {
    font-size: 2rem !important;
  }
}

/* تأثيرات الـ hover المحسنة */
.group:hover {
  box-shadow: 0 10px 30px rgba(212, 166, 43, 0.2);
}

/* تأثير على الصور */
img {
  transition: transform 0.3s ease;
}
</style>