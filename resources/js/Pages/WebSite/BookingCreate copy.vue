<script setup>
import Loading from '@/Layouts/Loading.vue';  
import Navbar from '@/Layouts/WebSiteLayout/Navbar.vue';
import Footer from '@/Layouts/WebSiteLayout/Footer.vue';
import { usePage } from '@inertiajs/vue3'
import * as constants from "@/JsFiles/constants.js";
import { Head } from '@inertiajs/vue3';
import { ref, computed, reactive, watch } from 'vue';

const page = usePage()
const props = defineProps(["offers", "company", "flights"]);

// البيانات التفاعلية
const selectedFlight = ref(null);
const selectedOffer = ref(null);
const selectedRoomDuration = ref(null);
const selectedMeccaHotel = ref(null);
const selectedMedinaHotel = ref(null);

const adultsCount = ref(1);
const childrenCount = ref(0);

// بيانات الأشخاص - نربطها مباشرة بالعدادات
const adults = reactive([{ name: '', age: '', passport: null }]);
const children = reactive([]);

// الحجوزات المؤقتة
const tempBookings = ref([]);
const showConfirmModal = ref(false);

// تجميع العروض مع تفاصيلها
const offerOptions = computed(() => {
  return props.offers.map(offer => ({
    value: offer,
    text: `${offer.name} - ${constants.offer_type[offer.offer_type]}`,
    offer: offer
  }));
});

// تجميع خيارات الغرف والأيام للعرض المختار
const roomDurationOptions = computed(() => {
  if (!selectedOffer.value) return [];
  
  const options = [];
  const seen = new Set();
  
  selectedOffer.value.offers_details.forEach(detail => {
    if (detail.city === 1 && detail.price) {
      const key = `${detail.room_type}_${detail.duration_days_number}`;
      
      if (!seen.has(key)) {
        seen.add(key);
        options.push({
          value: {
            room_type: detail.room_type,
            duration_days_number: detail.duration_days_number,
            mecca_detail: detail
          },
          text: `${constants.roomType[detail.room_type]} - ${detail.duration_days_number} يوم - ${detail.price} دينار`,
          price: detail.price,
          room_type: detail.room_type,
          duration: detail.duration_days_number
        });
      }
    }
  });
  
  return options;
});

// الحصول على تفاصيل الفنادق للخيار المختار
const getHotelDetails = computed(() => {
  if (!selectedOffer.value || !selectedRoomDuration.value) return { mecca: [], medina: [] };
  
  const roomType = selectedRoomDuration.value.room_type;
  const duration = selectedRoomDuration.value.duration_days_number;
  
  const meccaHotels = selectedOffer.value.offers_details
    .filter(detail => detail.city === 1 && detail.room_type === roomType && detail.duration_days_number === duration)
    .map(detail => ({
      ...detail,
      hotel: detail.hotel,
      price: detail.price
    }));
  
  const medinaHotels = selectedOffer.value.offers_details
    .filter(detail => detail.city === 2 && detail.room_type === roomType && detail.duration_days_number === duration)
    .map(detail => ({
      ...detail,
      hotel: detail.hotel,
      price: detail.price
    }));
  
  return { mecca: meccaHotels, medina: medinaHotels };
});

// حساب السعة المتبقية
const remainingCapacity = computed(() => {
  if (!selectedRoomDuration.value) return 0;
  
  const roomCapacity = selectedRoomDuration.value.room_type;
  const totalPeople = adultsCount.value + Math.max(0, childrenCount.value - 2);
  
  return Math.max(0, roomCapacity - totalPeople);
});

// هل يمكن إضافة أطفال؟
const canAddChildren = computed(() => {
  return childrenCount.value < 2 || remainingCapacity.value > 0;
});

// تحديث بيانات البالغين بناءً على العدد
const updateAdultsData = () => {
  const currentLength = adults.length;
  
  if (adultsCount.value > currentLength) {
    // إضافة بالغين جدد
    for (let i = currentLength; i < adultsCount.value; i++) {
      adults.push({ name: '', age: '', passport: null });
    }
  } else if (adultsCount.value < currentLength) {
    // إزالة بالغين من النهاية
    adults.splice(adultsCount.value, currentLength - adultsCount.value);
  }
};

// تحديث بيانات الأطفال بناءً على العدد
const updateChildrenData = () => {
  const currentLength = children.length;
  
  if (childrenCount.value > currentLength) {
    // إضافة أطفال جدد
    for (let i = currentLength; i < childrenCount.value; i++) {
      children.push({ name: '', age: 0, passport: null });
    }
  } else if (childrenCount.value < currentLength) {
    // إزالة أطفال من النهاية
    children.splice(childrenCount.value, currentLength - childrenCount.value);
  }
};

// إضافة بالغ
const addAdult = () => {
  if (remainingCapacity.value > 0) {
    adultsCount.value++;
    updateAdultsData();
  }
};

// إزالة بالغ
const removeAdult = () => {
  if (adultsCount.value > 1) {
    adultsCount.value--;
    updateAdultsData();
  }
};

// إضافة طفل
const addChild = () => {
  if (canAddChildren.value) {
    childrenCount.value++;
    updateChildrenData();
  }
};

// إزالة طفل
const removeChild = () => {
  if (childrenCount.value > 0) {
    childrenCount.value--;
    updateChildrenData();
  }
};

// عندما يختار نوع الغرفة
const onRoomDurationSelect = () => {
  selectedMeccaHotel.value = null;
  selectedMedinaHotel.value = null;
  adultsCount.value = 1;
  childrenCount.value = 0;
  
  // إعادة تعيين بيانات الأشخاص
  adults.splice(0, adults.length, { name: '', age: '', passport: null });
  children.splice(0, children.length);
};

// حساب السعر الإجمالي
const totalPrice = computed(() => {
  if (!selectedMeccaHotel.value) return 0;
  
  let total = 0;
  
  // سعر البالغين (السعر الأساسي × عدد البالغين)
  total += selectedMeccaHotel.value.price * adultsCount.value;
  
  // سعر الأطفال
  children.forEach(child => {
    if (child.age === 0) {
      // أقل من سنة: 1400 دينار
      total += 1400;
    } else if (child.age >= 1 && child.age <= 10) {
      // من سنة إلى 10 سنوات: 4000 دينار
      total += 4000;
    }
  });
  
  return total;
});

// إضافة للحجوزات المؤقتة
const addToTempBookings = () => {
  const booking = {
    flight: selectedFlight.value,
    offer: selectedOffer.value,
    roomDuration: selectedRoomDuration.value,
    meccaHotel: selectedMeccaHotel.value,
    medinaHotel: selectedMedinaHotel.value,
    adults: [...adults],
    children: [...children],
    totalPrice: totalPrice.value
  };
  
  tempBookings.value.push(booking);
  
  // إعادة تعيين النموذج
  selectedRoomDuration.value = null;
  selectedMeccaHotel.value = null;
  selectedMedinaHotel.value = null;
  adultsCount.value = 1;
  childrenCount.value = 0;
  adults.splice(0, adults.length, { name: '', age: '', passport: null });
  children.splice(0, children.length);
};

// تأكيد الحجز النهائي
const confirmBooking = () => {
  showConfirmModal.value = true;
};

// تنفيذ الحفظ النهائي
const finalizeBooking = () => {
  // هنا سيتم إرسال البيانات للباك إند
  alert('تم تأكيد الحجز بنجاح!');
  showConfirmModal.value = false;
  // إعادة تعيين كل شيء
  tempBookings.value = [];
  selectedFlight.value = null;
  selectedOffer.value = null;
};
</script>

<template>
  <Head :title="`حجز مع ${company.name}`" />

  <div class="min-h-screen bg-gradient-to-br from-[#1a1205] via-[#b98a1f] to-[#e3b337]">
    <Loading /> 
    <Navbar :user="page.props.auth?.user" :constants="constants" />

    <main class="pt-16" dir="rtl">
      <!-- معلومات الشركة -->
      <section class="py-8 bg-gradient-to-r from-[#1a1205] to-[#b98a1f]">
        <div class="container mx-auto px-6">
          <div class="flex flex-col md:flex-row items-center gap-8">
            <div class="flex-shrink-0">
              <div class="w-20 h-20 bg-white rounded-full p-2 border-4 border-[#d4a62b]">
                <img 
                  :src="`/storage/${company.company_logo}`" 
                  :alt="company.name"
                  class="w-full h-full object-contain rounded-full"
                />
              </div>
            </div>
            <div class="flex-1 text-center md:text-right">
              <h1 class="text-3xl font-bold text-[#d4a62b] mb-2">حجز مع {{ company.name }}</h1>
              <p class="text-lg text-[#cfcfcf]">اختر رحلتك وعرضك المناسب</p>
            </div>
          </div>
        </div>
      </section>

      <!-- نموذج الحجز -->
      <section class="py-12">
        <div class="container mx-auto px-6">
          <div class="max-w-4xl mx-auto">
            
            <!-- اختيار الرحلة -->
            <div class="bg-[#0a0804] rounded-2xl border-2 border-[#d4a62b] p-6 mb-6">
              <h2 class="text-xl font-bold text-[#d4a62b] mb-4">اختر رحلة الطيران</h2>
              <select v-model="selectedFlight" class="w-full bg-[#1a1205] border border-[#d4a62b] text-white rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#d4a62b]">
                <option value="" disabled>اختر رحلة الطيران</option>
                <option v-for="flight in flights" :key="flight.id" :value="flight">
                  {{ flight.from_airport }} → {{ flight.to_airport }} - {{ new Date(flight.depart_at).toLocaleDateString('ar-SA') }}
                </option>
              </select>
            </div>

            <!-- اختيار العرض -->
            <div class="bg-[#0a0804] rounded-2xl border-2 border-[#d4a62b] p-6 mb-6">
              <h2 class="text-xl font-bold text-[#d4a62b] mb-4">اختر العرض</h2>
              <select v-model="selectedOffer" @change="selectedRoomDuration = null" class="w-full bg-[#1a1205] border border-[#d4a62b] text-white rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#d4a62b]">
                <option value="" disabled>اختر العرض</option>
                <option v-for="option in offerOptions" :key="option.offer.id" :value="option.offer">
                  {{ option.text }}
                </option>
              </select>
            </div>

            <!-- اختيار نوع الغرفة والمدة -->
            <div v-if="selectedOffer" class="bg-[#0a0804] rounded-2xl border-2 border-[#d4a62b] p-6 mb-6">
              <h2 class="text-xl font-bold text-[#d4a62b] mb-4">اختر نوع الغرفة والمدة</h2>
              <select v-model="selectedRoomDuration" @change="onRoomDurationSelect" class="w-full bg-[#1a1205] border border-[#d4a62b] text-white rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#d4a62b]">
                <option value="" disabled>اختر نوع الغرفة والمدة</option>
                <option v-for="option in roomDurationOptions" :key="`${option.room_type}_${option.duration}`" :value="option.value">
                  {{ option.text }}
                </option>
              </select>
            </div>

            <!-- اختيار الفنادق -->
            <div v-if="selectedRoomDuration" class="bg-[#0a0804] rounded-2xl border-2 border-[#d4a62b] p-6 mb-6">
              <h2 class="text-xl font-bold text-[#d4a62b] mb-4">اختر الفنادق</h2>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- فنادق مكة -->
                <div>
                  <label class="block text-[#d4a62b] font-semibold mb-3 flex items-center gap-2">
                    <fa icon="kaaba" class="w-4 h-4" />
                    فندق مكة
                  </label>
                  <select v-model="selectedMeccaHotel" class="w-full bg-[#1a1205] border border-[#d4a62b] text-white rounded-lg px-4 py-3">
                    <option value="" disabled>اختر فندق مكة</option>
                    <option v-for="hotel in getHotelDetails.mecca" :key="hotel.id" :value="hotel">
                      {{ hotel.hotel.name }} ({{ hotel.price }} دينار)
                    </option>
                  </select>
                </div>

                <!-- فنادق المدينة -->
                <div>
                  <label class="block text-[#d4a62b] font-semibold mb-3 flex items-center gap-2">
                    <fa icon="mosque" class="w-4 h-4" />
                    فندق المدينة
                  </label>
                  <select v-model="selectedMedinaHotel" class="w-full bg-[#1a1205] border border-[#d4a62b] text-white rounded-lg px-4 py-3">
                    <option value="" disabled>اختر فندق المدينة</option>
                    <option v-for="hotel in getHotelDetails.medina" :key="hotel.id" :value="hotel">
                      {{ hotel.hotel.name }}
                    </option>
                  </select>
                </div>
              </div>
            </div>

            <!-- اختيار عدد الأشخاص -->
            <div v-if="selectedMeccaHotel && selectedMedinaHotel" class="bg-[#0a0804] rounded-2xl border-2 border-[#d4a62b] p-6 mb-6">
              <h2 class="text-xl font-bold text-[#d4a62b] mb-4">عدد الأشخاص</h2>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- البالغين -->
                <div>
                  <label class="block text-[#d4a62b] font-semibold mb-2">البالغين</label>
                  <div class="flex items-center gap-3">
                    <button @click="removeAdult" 
                      class="w-10 h-10 bg-[#d4a62b] text-black rounded-lg font-bold disabled:opacity-50">
                      -
                    </button>
                    <span class="text-white text-lg font-semibold">{{ adultsCount }}</span>
                    <button @click="addAdult" 
                      :disabled="remainingCapacity <= 0"
                      class="w-10 h-10 bg-[#d4a62b] text-black rounded-lg font-bold disabled:opacity-50">
                      +
                    </button>
                  </div>
                  <p class="text-sm text-[#cfcfcf] mt-2">السعة المتبقية: {{ remainingCapacity }}</p>
                </div>

                <!-- الأطفال -->
                <div>
                  <label class="block text-[#d4a62b] font-semibold mb-2">الأطفال</label>
                  <div class="flex items-center gap-3">
                    <button @click="removeChild" 
                      class="w-10 h-10 bg-[#d4a62b] text-black rounded-lg font-bold disabled:opacity-50">
                      -
                    </button>
                    <span class="text-white text-lg font-semibold">{{ childrenCount }}</span>
                    <button @click="addChild" 
                      :disabled="!canAddChildren"
                      class="w-10 h-10 bg-[#d4a62b] text-black rounded-lg font-bold disabled:opacity-50">
                      +
                    </button>
                  </div>
                  <p class="text-sm text-[#cfcfcf] mt-2">
                    {{ childrenCount < 2 ? `طفلين مجانيين متبقي: ${2 - childrenCount}` : 'لا يوجد أطفال مجانيين' }}
                  </p>
                </div>
              </div>

              <!-- بيانات البالغين -->
              <div class="mb-6">
                <h3 class="text-lg font-bold text-[#d4a62b] mb-3">بيانات البالغين</h3>
                <div v-for="(adult, index) in adults" :key="index" class="bg-[#1a1205] border border-[#d4a62b]/30 rounded-lg p-4 mb-3">
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                      <label class="block text-[#d4a62b] text-sm mb-1">الاسم</label>
                      <input v-model="adult.name" type="text" class="w-full bg-[#2a1d0a] border border-[#d4a62b] text-white rounded px-3 py-2">
                    </div>
                    <div>
                      <label class="block text-[#d4a62b] text-sm mb-1">العمر</label>
                      <input v-model="adult.age" type="text" class="w-full bg-[#2a1d0a] border border-[#d4a62b] text-white rounded px-3 py-2">
                    </div>
                    <div>
                      <label class="block text-[#d4a62b] text-sm mb-1">جواز السفر</label>
                      <input type="file" @change="adult.passport = $event.target.files[0]" class="w-full bg-[#2a1d0a] border border-[#d4a62b] text-white rounded px-3 py-2">
                    </div>
                  </div>
                </div>
              </div>

              <!-- بيانات الأطفال -->
              <div v-if="childrenCount > 0">
                <h3 class="text-lg font-bold text-[#d4a62b] mb-3">بيانات الأطفال</h3>
                <div v-for="(child, index) in children" :key="index" class="bg-[#1a1205] border border-[#d4a62b]/30 rounded-lg p-4 mb-3">
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                      <label class="block text-[#d4a62b] text-sm mb-1">الاسم</label>
                      <input v-model="child.name" type="text" class="w-full bg-[#2a1d0a] border border-[#d4a62b] text-white rounded px-3 py-2">
                    </div>
                    <div>
                      <label class="block text-[#d4a62b] text-sm mb-1">العمر</label>
                      <select v-model="child.age" class="w-full bg-[#2a1d0a] border border-[#d4a62b] text-white rounded px-3 py-2">
                        <option v-for="age in constants.children_ages" :key="age" :value="age">
                          {{ age === 0 ? 'أقل من سنة' : age }} {{ age !== 0 ? 'سنة' : '' }}
                        </option>
                      </select>
                    </div>
                    <div>
                      <label class="block text-[#d4a62b] text-sm mb-1">جواز السفر</label>
                      <input type="file" @change="child.passport = $event.target.files[0]" class="w-full bg-[#2a1d0a] border border-[#d4a62b] text-white rounded px-3 py-2">
                    </div>
                  </div>
                </div>
              </div>

              <!-- السعر الإجمالي -->
              <div class="bg-[#1a1205] border-2 border-[#d4a62b] rounded-lg p-4 mt-6">
                <h3 class="text-xl font-bold text-[#d4a62b] text-center">الإجمالي: {{ totalPrice }} دينار</h3>
              </div>
            </div>

            <!-- أزرار الإضافة -->
            <div v-if="selectedMeccaHotel && selectedMedinaHotel && adultsCount > 0" class="text-center space-y-4">
              <button @click="addToTempBookings" 
                class="bg-[#d4a62b] text-black px-8 py-4 rounded-lg font-semibold hover:bg-[#e3b337] transform hover:scale-105 transition-all duration-300 mx-2">
                إضافة الحجز
              </button>
              
              <button v-if="tempBookings.length > 0" @click="confirmBooking" 
                class="bg-green-600 text-white px-8 py-4 rounded-lg font-semibold hover:bg-green-700 transform hover:scale-105 transition-all duration-300 mx-2">
                تأكيد الحجز
              </button>
            </div>

            <!-- عرض الحجوزات المؤقتة -->
            <div v-if="tempBookings.length > 0" class="bg-[#0a0804] rounded-2xl border-2 border-[#d4a62b] p-6 mt-6">
              <h2 class="text-xl font-bold text-[#d4a62b] mb-4">الحجوزات المضافة</h2>
              <div v-for="(booking, index) in tempBookings" :key="index" class="bg-[#1a1205] border border-[#d4a62b]/30 rounded-lg p-4 mb-3">
                <div class="flex justify-between items-center">
                  <div>
                    <p class="text-white font-semibold">{{ booking.offer.name }}</p>
                    <p class="text-[#cfcfcf] text-sm">{{ constants.roomType[booking.roomDuration.room_type] }} - {{ booking.roomDuration.duration_days_number }} يوم</p>
                    <p class="text-[#cfcfcf] text-sm">{{ booking.adults.length }} بالغ, {{ booking.children.length }} طفل</p>
                  </div>
                  <div class="text-right">
                    <p class="text-[#d4a62b] font-bold">{{ booking.totalPrice }} دينار</p>
                    <button @click="tempBookings.splice(index, 1)" class="text-red-500 hover:text-red-400 text-sm">
                      حذف
                    </button>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>
    </main>

    <Footer />

    <!-- موديل تأكيد الحجز -->
    <div v-if="showConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm">
      <div class="bg-[#0a0804] border-2 border-[#d4a62b] rounded-2xl p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-[#d4a62b] mb-4 text-center">تأكيد الحجز</h3>
        <p class="text-white text-center mb-6">هل أنت متأكد من تأكيد الحجز؟</p>
        <div class="flex gap-4 justify-center">
          <button @click="showConfirmModal = false" 
            class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors">
            إلغاء
          </button>
          <button @click="finalizeBooking" 
            class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors">
            تأكيد
          </button>
        </div>
      </div>
    </div>
  </div>
</template>