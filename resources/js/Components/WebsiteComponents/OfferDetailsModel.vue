 <script setup>
import { computed } from  'vue' ;
import * as constants from "@/JsFiles/constants.js";
 
const props = defineProps({
  offer: Object,
  company: Object
});

const emit = defineEmits(['close']);

// تجميع الفنادق حسب المدينة
const groupedHotels = computed(() => {
  const groups = {};
  
  props.offer.offers_details.forEach(detail => {
    const key = `${detail.room_type}_${detail.duration_days_number}`;
    if (!groups[key]) {
      groups[key] = {
        room_type: detail.room_type,
        duration_days_number: detail.duration_days_number,
        room_type_text: constants.roomType[detail.room_type],
        duration_text: `${detail.duration_days_number} يوم`,
        mecca_hotels: [],
        medina_hotels: []
      };
    }
    
    if (detail.city === 1) {
      groups[key].mecca_hotels.push(detail);
    } else if (detail.city === 2) {
      groups[key].medina_hotels.push(detail);
    }
  });
  
  return Object.values(groups);
});
</script>

<template>
  <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
    <div class="bg-gradient-to-b from-[#1a1205] to-[#2a1d0a] rounded-2xl border-2 border-[#d4a62b] max-w-4xl w-full max-h-[90vh] overflow-y-auto">
      <!-- الرأس -->
      <div class="sticky top-0 bg-[#1a1205] border-b border-[#d4a62b] p-6 rounded-t-2xl">
        <div class="flex justify-between items-start">
          <div>
            <h2 class="text-2xl font-bold text-[#d4a62b]">{{ offer.name }}</h2>
            <p class="text-[#cfcfcf] mt-1">{{ company.name }}</p>
          </div>
          <button @click="emit('close')" class="text-[#d4a62b] hover:text-[#e3b337] text-2xl">
            &times;
          </button>
        </div>
 
        <div class="flex gap-4 mt-4">
          <span class="px-3 py-1 rounded-full text-sm font-semibold"
            :class="offer.offer_type == 1 ? 'bg-green-500/20 text-green-300' : 'bg-purple-500/20 text-purple-300'">
            {{ constants.offer_type[offer.offer_type] }}
          </span>
        </div>
      </div>

      <!-- المحتوى -->
      <div class="p-6">
        <div v-for="group in groupedHotels" :key="`${group.room_type}_${group.duration_days_number}`" class="mb-8 last:mb-0">
          
          <!-- عنوان المجموعة -->
          <div class="text-center mb-6">
            <h3 class="text-xl font-bold text-[#d4a62b]">
              {{ group.room_type_text }} - {{ group.duration_text }}
            </h3>
          </div>

          <!-- شبكة الفنادق -->
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- فنادق مكة -->
            <div class="bg-[#2a1d0a]/60 rounded-xl border border-[#d4a62b]/30 p-4">
              <h4 class="text-lg font-bold text-[#d4a62b] mb-4 text-center"> <fa icon="kaaba" class="w-5 h-5" /> فنادق مكة</h4>
              <div class="space-y-4">
                <div v-for="hotel in group.mecca_hotels" :key="hotel.id" 
                  class="bg-[#1a1205] rounded-lg p-4 border border-[#d4a62b]/20">
                  
                  <div class="flex justify-between items-start mb-3">
                    <h5 class="font-semibold text-[#cfcfcf]">{{ hotel.hotel.name }}</h5>
                    <span class="text-yellow-400">⭐ {{ hotel.hotel.stars }}</span>
                  </div>
                  
                  <div class="text-sm text-[#cfcfcf] space-y-1">
                    <p>📍 {{ hotel.hotel.distance_meters }} من الحرم</p>
                    <p>🏷️ أقرب معلم: {{ hotel.hotel.nearest_landmark }}</p>
                    <p class="text-[#d4a62b] font-bold text-lg mt-2">السعر: {{ hotel.price }} دينار</p>
                  </div>
                  <div class="mt-3 flex gap-2">
                    <a :href="hotel.hotel.map_url" target="_blank" 
                      class="flex-1 bg-[#d4a62b] text-black py-2 rounded text-center text-sm font-semibold hover:bg-[#e3b337] transition-colors">
                      عرض الموقع
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <!-- فنادق المدينة -->
            <div class="bg-[#2a1d0a]/60 rounded-xl border border-[#d4a62b]/30 p-4">
              <h4 class="text-lg font-bold text-[#d4a62b] mb-4 text-center"><fa icon="mosque" class="w-5 h-5" />  فنادق المدينة</h4>
              <div class="space-y-4">
                <div v-for="hotel in group.medina_hotels" :key="hotel.id" 
                  class="bg-[#1a1205] rounded-lg p-4 border border-[#d4a62b]/20">
                  
                  <div class="flex justify-between items-start mb-3">
                    <h5 class="font-semibold text-[#cfcfcf]">{{ hotel.hotel.name }}</h5>
                    <span class="text-yellow-400">⭐ {{ hotel.hotel.stars }}</span>
                  </div>
                  
                  <div class="text-sm text-[#cfcfcf] space-y-1">
                    <p>📍 {{ hotel.hotel.distance_meters }} من المسجد النبوي</p>
                    <p>🏷️ أقرب معلم: {{ hotel.hotel.nearest_landmark }}</p>
                    <p class="text-gray-400 text-lg mt-2">-</p>
                  </div>

                  <div class="mt-3">
                    <a :href="hotel.hotel.map_url" target="_blank" 
                      class="w-full bg-[#d4a62b] text-black py-2 rounded text-center text-sm font-semibold hover:bg-[#e3b337] transition-colors block">
                      عرض الموقع
                    </a>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- وصف العرض -->
        <div v-if="offer.offers_details[0]?.offer_details" class="bg-[#2a1d0a]/60 rounded-xl border border-[#d4a62b]/30 p-6 mt-6">
          <h4 class="text-lg font-bold text-[#d4a62b] mb-3">تفاصيل العرض</h4>
          <p class="text-[#cfcfcf] leading-relaxed">{{ offer.offers_details[0].offer_details }}</p>
        </div>
      </div>
    </div>
  </div>
</template>