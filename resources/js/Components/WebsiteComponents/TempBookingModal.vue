<script setup>
import * as constants from "@/JsFiles/constants.js";

const props = defineProps({
  booking: Object,
  company: Object
});

const emit = defineEmits(['close']);
</script>

<template>
  <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
    <div class="bg-gradient-to-b from-[#1a1205] to-[#2a1d0a] rounded-2xl border-2 border-[#d4a62b] max-w-4xl w-full max-h-[90vh] overflow-y-auto" dir="rtl">
      
      <!-- الرأس -->
      <div class="sticky top-0 bg-[#1a1205] border-b border-[#d4a62b] p-6 rounded-t-2xl">
        <div class="flex justify-between items-start">
          <div>
            <h2 class="text-2xl font-bold text-[#d4a62b]">تفاصيل الحجز</h2>
            <p class="text-[#cfcfcf] mt-1">{{ company.name }}</p>
          </div>
          <button @click="emit('close')" class="text-[#d4a62b] hover:text-[#e3b337] text-2xl">
            &times;
          </button>
        </div>
      </div>

      <!-- المحتوى -->
      <div class="p-6 space-y-6">
        <!-- معلومات الرحلة والعرض -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-[#2a1d0a]/60 rounded-lg p-4">
            <h3 class="text-[#d4a62b] font-semibold mb-2">الرحلة</h3>
            <p class="text-white">{{ booking.flight.from_airport }} → {{ booking.flight.to_airport }}</p>
            <p class="text-[#cfcfcf] text-sm">{{ booking.flight.depart_at  }}</p>
          </div>
          
          <div class="bg-[#2a1d0a]/60 rounded-lg p-4">
            <h3 class="text-[#d4a62b] font-semibold mb-2">العرض</h3>
            <p class="text-white">{{ booking.offer.name }}</p>
            <p class="text-[#cfcfcf] text-sm">{{ constants.offer_type[booking.offer.offer_type] }}</p>
          </div>
        </div>

        <!-- الغرفة والمدة -->
        <div class="bg-[#2a1d0a]/60 rounded-lg p-4">
          <h3 class="text-[#d4a62b] font-semibold mb-2">نوع الغرفة والمدة</h3>
          <p class="text-white">{{ constants.roomType[booking.roomDuration.room_type] }}</p>
          <p class="text-[#cfcfcf]">{{ booking.roomDuration.duration_days_number }} يوم</p>
        </div>

        <!-- الفنادق -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-[#2a1d0a]/60 rounded-lg p-4">
            <h3 class="text-[#d4a62b] font-semibold mb-2 flex items-center gap-2">
              <fa icon="kaaba" class="w-4 h-4" />
              فندق مكة
            </h3>
            <p class="text-white">{{ booking.meccaHotel.hotel.name }}</p>
            <p class="text-[#cfcfcf] text-sm">⭐ {{ booking.meccaHotel.hotel.stars }} نجوم</p>
            <p class="text-[#cfcfcf] text-sm">📍 {{ booking.meccaHotel.hotel.distance_meters }}</p>
            <p class="text-[#d4a62b] font-bold mt-2">{{ booking.meccaHotel.price }} دينار</p>
          </div>
          
          <div class="bg-[#2a1d0a]/60 rounded-lg p-4">
            <h3 class="text-[#d4a62b] font-semibold mb-2 flex items-center gap-2">
              <fa icon="mosque" class="w-4 h-4" />
              فندق المدينة
            </h3>
            <p class="text-white">{{ booking.medinaHotel.hotel.name }}</p>
            <p class="text-[#cfcfcf] text-sm">⭐ {{ booking.medinaHotel.hotel.stars }} نجوم</p>
            <p class="text-[#cfcfcf] text-sm">📍 {{ booking.medinaHotel.hotel.distance_meters }}</p>
          </div>
        </div>

        <!-- البالغين -->
        <div class="bg-[#2a1d0a]/60 rounded-lg p-4">
          <h3 class="text-[#d4a62b] font-semibold mb-3">البالغين ({{ booking.adults.length }})</h3>
          <div class="space-y-4">
            <div v-for="(adult, index) in booking.adults" :key="index" class="bg-[#1a1205] rounded-lg p-4 border border-[#d4a62b]/20">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <p class="text-white font-semibold text-lg">{{ adult.name }}</p>
                  <p class="text-[#cfcfcf]">العمر: {{ adult.age }}</p>
                </div>
                <div v-if="adult.passportPreview" class="text-center">
                  <p class="text-[#d4a62b] text-sm mb-2">جواز السفر</p>
                  <img :src="adult.passportPreview" alt="جواز السفر" class="w-96  object-cover rounded border border-[#d4a62b] mx-auto">
                </div>
                <div v-else class="text-center">
                  <p class="text-gray-500 text-sm">لم يتم رفع صورة جواز السفر</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- الأطفال -->
        <div v-if="booking.children.length > 0" class="bg-[#2a1d0a]/60 rounded-lg p-4">
          <h3 class="text-[#d4a62b] font-semibold mb-3">الأطفال ({{ booking.children.length }})</h3>
          <div class="space-y-4">
            <div v-for="(child, index) in booking.children" :key="index" class="bg-[#1a1205] rounded-lg p-4 border border-[#d4a62b]/20">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <p class="text-white font-semibold text-lg">{{ child.name }}</p>
                  <p class="text-[#cfcfcf]">
                    العمر: {{ child.age === 0 ? 'أقل من سنة' : child.age + ' سنة' }}
                    <span v-if="index < 2" class="text-green-400 text-sm mr-2">(مجاني)</span>
                    <span v-else class="text-yellow-400 text-sm mr-2">(سعر كامل)</span>
                  </p>
                </div>
                <div v-if="child.passportPreview" class="text-center">
                  <p class="text-[#d4a62b] text-sm mb-2">جواز السفر</p>
                  <img :src="child.passportPreview" alt="جواز السفر" class=" w-96   object-cover rounded border border-[#d4a62b] mx-auto">
                </div>
                <div v-else class="text-center">
                  <p class="text-gray-500 text-sm">لم يتم رفع صورة جواز السفر</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- السعر الإجمالي -->
        <div class="bg-[#1a1205] border-2 border-[#d4a62b] rounded-lg p-4 text-center">
          <h3 class="text-xl font-bold text-[#d4a62b]">الإجمالي: {{ booking.totalPrice }} دينار</h3>
        </div>
      </div>
    </div>
  </div>
</template>