<script setup>
import Loading from '@/Layouts/Loading.vue';  
import Navbar from '@/Layouts/WebSiteLayout/Navbar.vue';
import Footer from '@/Layouts/WebSiteLayout/Footer.vue';
import OfferDetailsModal from '@/Components/WebsiteComponents/OfferDetailsModel.vue';
import { usePage, Link   ,  Head }   from '@inertiajs/vue3'
import * as constants from "@/JsFiles/constants.js";
 
import {  ref , computed    } from 'vue';
const page = usePage()
const props = defineProps(['offers', 'company']);

// المتغيرات التفاعلية
const selectedOffer = ref(null);
const isModalOpen = ref(false);
const selectedRoomType = ref('all');
const selectedDuration = ref('all');

// فتح الموديل
const openOfferModal = (offer) => {
  selectedOffer.value = offer;
  isModalOpen.value = true;
};

// تجميع العروض حسب (room_type + duration_days_number)
const groupedOffers = computed(() => {
  const groups = {};
  
  props.offers.forEach(offer => {
    offer.offers_details.forEach(detail => {
      const key = `${detail.room_type}_${detail.duration_days_number}`;
      
      if (!groups[key]) {
        groups[key] = {
          room_type: detail.room_type,
          duration_days_number: detail.duration_days_number,
          room_type_text: constants.roomType[detail.room_type],
          duration_text: `${detail.duration_days_number} يوم`,
          offers: []
        };
      }
      
      // إضافة العرض للمجموعة مع تجنب التكرار
      if (!groups[key].offers.find(o => o.id === offer.id)) {
        groups[key].offers.push({
          ...offer,
          mecca_hotels: offer.offers_details.filter(d => d.city === 1 && d.room_type === detail.room_type && d.duration_days_number === detail.duration_days_number),
          medina_hotels: offer.offers_details.filter(d => d.city === 2 && d.room_type === detail.room_type && d.duration_days_number === detail.duration_days_number)
        });
      }
    });
  });
  
  return Object.values(groups);
});

// التصفية حسب نوع الغرفة وعدد الأيام
const filteredOffers = computed(() => {
  return groupedOffers.value.filter(group => {
    const roomMatch = selectedRoomType.value === 'all' || group.room_type.toString() === selectedRoomType.value;
    const durationMatch = selectedDuration.value === 'all' || group.duration_days_number.toString() === selectedDuration.value;
    return roomMatch && durationMatch;
  });
});

// الحصول على قيم الفلترة من constants
const roomTypes = computed(() => {
  return Object.entries(constants.roomType).map(([key, value]) => ({
    value: key,
    text: value
  }));
});

const durations = computed(() => {
  return constants.duration_days_number.map(days => ({
    value: days.toString(),
    text: `${days} يوم`
  }));
});
</script>

<template>
  <Head :title="`عروض ${company.name}`" />

  <div class="min-h-screen bg-gradient-to-br from-[#1a1205] via-[#b98a1f] to-[#e3b337]" dir="rtl"> 
    <Loading /> 
    <Navbar :user="page.props.auth?.user" :constants="constants" />

    <main class="pt-16">
      <!-- قسم معلومات الشركة -->
            <!-- قسم معلومات الشركة -->
            <section class="py-12 bg-gradient-to-r from-[#1a1205] to-[#b98a1f]">
            <div class="container mx-auto px-6">
                <div class="flex flex-col md:flex-row items-center gap-8">
                <!-- شعار الشركة -->
                <div class="flex-shrink-0">
                    <div class="w-32 h-32 bg-white rounded-full p-3 border-4 border-[#d4a62b]">
                    <img 
                        :src="`/storage/${company.company_logo}`" 
                        :alt="company.name"
                        class="w-full h-full object-contain rounded-full"
                    />
                    </div>
                </div>

                <!-- معلومات الشركة -->
                <div class="flex-1 text-center md:text-right">
                    <h1 class="text-4xl font-bold text-[#d4a62b] mb-4">{{ company.name }}</h1>
                    <p class="text-xl text-[#cfcfcf] mb-2">
                    <span class="text-[#d4a62b] font-semibold">المدير:</span> {{ company.manager_name }}
                    </p>
                    <p class="text-lg text-[#cfcfcf]">
                    <span class="text-[#d4a62b] font-semibold">الموقع:</span> {{ company.location }}
                    </p>
                </div>

                <!-- زر الحجز الرئيسي -->
                <div class="flex-shrink-0">
                    <Link 
                    :href="route('BookingCreate',  company.id )"
                    class="bg-[#d4a62b] text-black px-8 py-4 rounded-lg font-semibold hover:bg-[#e3b337] transform hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2 shadow-lg hover:shadow-xl"
                    >
                 
              <fa icon="check"  class="w-5 h-5  "   />
                    احجز الآن
                    </Link>
                </div>
                </div>
            </div>
            </section>
      <!-- فلترة العروض -->
      <section class="py-8 bg-[#1a1205]/50">
        <div class="container mx-auto px-6">
          <div class="flex flex-col md:flex-row gap-4 justify-center items-center">
            <!-- فلترة نوع الغرفة -->
            <div class="flex items-center gap-3">
              <label class="text-[#d4a62b] font-semibold">نوع الغرفة:</label>
              <select v-model="selectedRoomType" class="bg-[#2a1d0a] border border-[#d4a62b] text-[#cfcfcf] rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#d4a62b]">
                <option value="all">الكل</option>
                <option v-for="room in roomTypes" :key="room.value" :value="room.value">
                  {{ room.text }}
                </option>
              </select>
            </div>

            <!-- فلترة عدد الأيام -->
            <div class="flex items-center gap-3">
              <label class="text-[#d4a62b] font-semibold">مدة الإقامة:</label>
              <select v-model="selectedDuration" class="bg-[#2a1d0a] border border-[#d4a62b] text-[#cfcfcf] rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#d4a62b]">
                <option value="all">الكل</option>
                <option v-for="duration in durations" :key="duration.value" :value="duration.value">
                  {{ duration.text }}
                </option>
              </select>
            </div>
          </div>
        </div>
      </section>

      <!-- عرض المجموعات -->
      <section class="py-16">
        <div class="container mx-auto px-6">
          <div v-if="filteredOffers.length > 0" class="space-y-8">
            <div v-for="group in filteredOffers" :key="`${group.room_type}_${group.duration_days_number}`" class="bg-[#1a1205]/80 backdrop-blur-sm rounded-2xl border-2 border-[#d4a62b]/30 p-6">
              <!-- عنوان المجموعة -->
              <div class="text-center mb-6">
                <h3 class="text-2xl font-bold text-[#d4a62b] mb-2">
                  {{ group.room_type_text }} - {{ group.duration_text }}
                </h3>
                <div class="w-16 h-1 bg-[#d4a62b] mx-auto rounded-full"></div>
              </div>

              <!-- العروض في هذه المجموعة -->
              <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div v-for="offer in group.offers" :key="offer.id" 
                  class="bg-[#2a1d0a]/60 rounded-xl border border-[#d4a62b]/20 p-6 hover:border-[#d4a62b] hover:transform hover:-translate-y-1 transition-all duration-300 cursor-pointer"
                  @click="openOfferModal(offer)">
                  
                  <!-- رأس البطاقة -->
                  <div class="flex justify-between items-start mb-4">
                    <h4 class="text-xl font-bold text-[#d4a62b]">{{ offer.name }}</h4>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold"
                      :class="offer.offer_type == 1 ? 'bg-green-500/20 text-green-300' : 'bg-purple-500/20 text-purple-300'">
                      {{ constants.offer_type[offer.offer_type] }}
                    </span>
                  </div>

                  <!-- فنادق مكة -->
                  <div class="mb-4">
                    <h5 class="text-[#d4a62b] font-semibold mb-3">�️ فنادق مكة:</h5>
                    <div class="space-y-2">
                      <div v-for="hotel in offer.mecca_hotels" :key="hotel.id" class="flex justify-between items-center text-[#cfcfcf] text-sm">
                        <span>{{ hotel.hotel.name }} ({{ hotel.hotel.stars }} نجوم)</span>
                        <span class="text-[#d4a62b] font-bold">{{ hotel.price }} دينار </span>
                      </div>
                    </div>
                  </div>

                  <!-- فنادق المدينة -->
                  <div v-if="offer.medina_hotels.length > 0">
                    <h5 class="text-[#d4a62b] font-semibold mb-3">🕌 فنادق المدينة:</h5>
                    <div class="space-y-2">
                      <div v-for="hotel in offer.medina_hotels" :key="hotel.id" class="flex justify-between items-center text-[#cfcfcf] text-sm">
                        <span>{{ hotel.hotel.name }} ({{ hotel.hotel.stars }} نجوم)</span>
                        <span class="text-gray-400">-</span>
                      </div>
                    </div>
                  </div>

                  <!-- زر التفاصيل -->
                  <div class="mt-4 text-center">
                    <button class="text-[#d4a62b] hover:text-[#e3b337] font-semibold transition-colors">
                      عرض التفاصيل ←
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- لا توجد عروض -->
          <div v-else class="text-center py-16">
            <div class="bg-[#1a1205]/80 backdrop-blur-sm rounded-2xl p-12 border-2 border-[#d4a62b]/30">
              <div class="text-6xl mb-4">🔍</div>
              <h3 class="text-2xl font-bold text-[#d4a62b] mb-4">لا توجد عروض مطابقة للبحث</h3>
              <p class="text-lg text-[#cfcfcf]">جرب تغيير معايير البحث</p>
            </div>
          </div>
        </div>
      </section>
    </main>

    <Footer />

    <!-- الموديل -->
    <OfferDetailsModal 
      v-if="isModalOpen"
      :offer="selectedOffer"
      :company="company"
      @close="isModalOpen = false"
    />
  </div>
</template>