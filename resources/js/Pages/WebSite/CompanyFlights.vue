<script setup>
import Loading from '@/Layouts/Loading.vue';  
import Navbar from '@/Layouts/WebSiteLayout/Navbar.vue';
import Footer from '@/Layouts/WebSiteLayout/Footer.vue';
import { usePage, Link } from '@inertiajs/vue3'
import * as constants from "@/JsFiles/constants.js";
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage()
const props = defineProps(["flights"]);

// الحصول على بيانات الشركة من أول رحلة
const company = computed(() => {
  return props.flights[0]?.company;
});

// تنسيق التاريخ والوقت
const formatDateTime = (dateTime) => {
  const date = new Date(dateTime);
  return {
    date: date.toLocaleDateString('ar-SA'),
    time: date.toLocaleTimeString('ar-SA', { hour: '2-digit', minute: '2-digit' }),
    day: date.toLocaleDateString('ar-SA', { weekday: 'long' })
  };
};

 
</script>

<template>
  <Head :title="`رحلات طيران ${company?.name}`" />

  <div class="min-h-screen bg-gradient-to-br from-[#1a1205] via-[#b98a1f] to-[#e3b337]">
    <Loading /> 
    <Navbar :user="page.props.auth?.user" :constants="constants" />

    <!-- المحتوى الرئيسي -->
    <main class="pt-16" dir="rtl">
      <!-- قسم معلومات الشركة -->
      <section class="py-12 bg-gradient-to-r from-[#1a1205] to-[#b98a1f]">
        <div class="container mx-auto px-6">
          <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- شعار الشركة -->
            <div class="flex-shrink-0">
              <div class="w-32 h-32 bg-white rounded-full p-3 border-4 border-[#d4a62b]">
                <img 
                  :src="`/storage/${company?.company_logo}`" 
                  :alt="company?.name"
                  class="w-full h-full object-contain rounded-full"
                />
              </div>
            </div>

            <!-- معلومات الشركة -->
            <div class="flex-1 text-center md:text-right">
              <h1 class="text-4xl font-bold text-[#d4a62b] mb-4">رحلات طيران {{ company?.name }}</h1>
              <p class="text-xl text-[#cfcfcf] mb-2">
                <span class="text-[#d4a62b] font-semibold">المدير:</span> {{ company?.manger_name }}
              </p>
              <p class="text-lg text-[#cfcfcf]">
                <span class="text-[#d4a62b] font-semibold">للحجز:</span> {{ company?.phone }}
              </p>
            </div>

            <!-- زر العودة -->
            <div class="flex-shrink-0">
              <Link 
                :href="route('CompanyOffers', company?.id)"
                class="bg-[#1a1205] border border-[#d4a62b] text-[#d4a62b] px-6 py-3 rounded-lg font-semibold hover:bg-[#d4a62b] hover:text-black transform hover:scale-105 transition-all duration-300 flex items-center gap-2"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                العودة للعروض
              </Link>
            </div>
          </div>
        </div>
      </section>

      <!-- قسم رحلات الطيران -->
      <section class="py-16">
        <div class="container mx-auto px-6">
          <!-- عنوان القسم -->
          <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-[#d4a62b] mb-4">جدول الرحلات</h2>
            <div class="w-20 h-1 bg-[#d4a62b] mx-auto rounded-full"></div>
            <p class="text-lg text-[#cfcfcf] mt-4">
              اختر الرحلة المناسبة لك من جدول رحلاتنا
            </p>
          </div>

          <!-- شبكة الرحلات -->
          <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6 ">
            <div 
              v-for="flight in flights" 
              :key="flight.id"
              class="bg-[#1a1205]  backdrop-blur-sm rounded-2xl border-2 border-[#d4a62b]/30 p-6 hover:border-[#d4a62b] hover:transform hover:-translate-y-2 transition-all duration-300 group"
            >
              <!-- رأس البطاقة -->
              <div class="flex justify-between items-start mb-4">
                <div class="flex items-center gap-2">
                  <fa icon="paper-plane" class="w-6 h-6 text-[#d4a62b]" />
                  <span class="text-[#d4a62b] font-bold text-lg">رحلة {{ flight.id }}</span>
                </div>
                <div class="text-right">
                  <div class="text-[#cfcfcf] text-sm">{{ formatDateTime(flight.depart_at).day }}</div>
                  <div class="text-[#d4a62b] font-semibold">{{ formatDateTime(flight.depart_at).date }}</div>
                </div>
              </div>

              <!-- معلومات الرحلة -->
              <div class="space-y-4">
                <!-- من -->
                <div class="flex items-center gap-3">
                  <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                  <div class="flex-1">
                    <div class="text-[#d4a62b] font-semibold">من</div>
                    <div class="text-[#cfcfcf] text-sm">{{ flight.from_airport }}</div>
                  </div>
                  <div class="text-[#d4a62b] font-bold text-lg">
                    {{ formatDateTime(flight.depart_at).time }}
                  </div>
                </div>

                <!-- إلى -->
                <div class="flex items-center gap-3">
                  <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                  <div class="flex-1">
                    <div class="text-[#d4a62b] font-semibold">إلى</div>
                    <div class="text-[#cfcfcf] text-sm">{{ flight.to_airport }}</div>
               
                  </div>
                </div>

                <!-- خط الطيران -->
                <div class="flex justify-center my-2">
                  <div class="w-full h-px bg-gradient-to-r from-transparent via-[#d4a62b] to-transparent"></div>
                </div>

                <!-- معلومات الاتصال -->
                <div class="bg-[#2a1d0a]/50 rounded-lg p-3 border border-[#d4a62b]/20">
                  <div class="flex items-center justify-between text-sm">
                    <span class="text-[#cfcfcf]">للحجز والاستفسار:</span>
                    <a :href="`tel:${flight.phone}`" class="text-[#d4a62b] hover:text-[#e3b337] font-semibold transition-colors">
                      {{ flight.phone }}
                    </a>
                  </div>
                </div>
              </div>

              <!-- أزرار الحجز -->
              <div class="flex gap-3 mt-6">
                <Link :href = "route('BookingCreate', company?.id)" 
                  class="flex-1 bg-[#d4a62b] text-black py-3 rounded-lg font-semibold hover:bg-[#e3b337] transform hover:scale-105 transition-all duration-300 text-center"
                >
                  احجز الآن
                </Link>
                <a 
                  :href="`https://wa.me/${flight.phone.replace('+', '')}`" 
                  target="_blank"
                  class="flex-1 bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transform hover:scale-105 transition-all duration-300 text-center flex items-center justify-center gap-2"
                >
                      <fa :icon="['fab', 'whatsapp']"  class="w-4 h-4" />
   
                  واتساب
                </a>
              </div>
            </div>
          </div>

          <!-- ملاحظة -->
          <div class="mt-12 text-center">
            <div class="bg-[#1a1205]/80 backdrop-blur-sm rounded-2xl p-6 border-2 border-[#d4a62b]/30 max-w-2xl mx-auto">
              <h3 class="text-xl font-bold text-[#d4a62b] mb-3">معلومات مهمة</h3>
              <p class="text-[#cfcfcf] leading-relaxed">
                • يرجى التواصل مع الشركة قبل 48 ساعة على الأقل من موعد الرحلة<br>
                • تأكد من وجود جميع المستندات المطلوبة<br>
                • الأسعار قابلة للتغيير حسب توفر المقاعد
              </p>
            </div>
          </div>
        </div>
      </section>
    </main>

    <Footer />
  </div>
</template>

<style scoped>
/* تأثيرات إضافية */
.group:hover {
  box-shadow: 0 15px 40px rgba(212, 166, 43, 0.25);
}

/* تحسينات للشاشات الصغيرة */
@media (max-width: 768px) {
  .container {
    padding-left: 1rem;
    padding-right: 1rem;
  }
}
</style>