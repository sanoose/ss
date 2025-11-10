<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';
import { duration_days_number, roomType, cities, offer_type } from '@/JsFiles/constants.js';
import { ref, watch } from 'vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
  offers: Array, // {id, name, offer_type}
  hotels: Array, // {id, name, stars, city}
  offer_detail: Object, // السجل الحالي لتعديله
});

const form = useForm({
  id: props.offer_detail.id,
  offer_id: props.offer_detail.offer_id,
  hotel_id: props.offer_detail.hotel_id,
  city: props.offer_detail.city,
  duration_days_number: props.offer_detail.duration_days_number,
  duration_days_details: props.offer_detail.duration_days_details,
  room_type: props.offer_detail.room_type,
  price: props.offer_detail.price,
  offer_details: props.offer_detail.offer_details,
});

const filtered_hotels = ref([]);

// فلترة الفنادق بناء على نوع العرض (اقتصادي / VIP)
watch(() => form.offer_id, (offer_id) => {
  const selected_offer = props.offers.find((o) => o.id === offer_id);
  if (!selected_offer) {
    filtered_hotels.value = [];
    return;
  }

  if (Number(selected_offer.offer_type) === 1) {
    filtered_hotels.value = props.hotels.filter((h) => h.stars <= 4);
  } else if (Number(selected_offer.offer_type) === 2) {
    filtered_hotels.value = props.hotels.filter((h) => h.stars === 5);
  }

  // لو العرض تغيّر، تأكد أن الفندق مازال صالح للنوع الجديد
  const stillValid = filtered_hotels.value.find(h => h.id === form.hotel_id);
  if (!stillValid) {
    form.hotel_id = '';
    form.city = '';
  }
});

// تحديث المدينة تلقائيًا عند تغيير الفندق
watch(() => form.hotel_id, (hotel_id) => {
  const selected_hotel = props.hotels.find((h) => h.id === hotel_id);
  form.city = selected_hotel ? selected_hotel.city : '';
});

// حساب تفاصيل المدة تلقائيًا
watch(() => form.duration_days_number, (days) => {
  if (!days) {
    form.duration_days_details = '';
    return;
  }
  const madina_days = 3;
  const mecca_days = days - madina_days;
  form.duration_days_details = `${mecca_days} أيام مكة + ${madina_days} أيام المدينة`;
});

function UpdateOfferDetail() {
  form.put(route('OffersDetails.update', { OffersDetail: form.id }), {
    preserveScroll: true,
    onSuccess: () => toast.success('تم تحديث تفاصيل العرض بنجاح'),
    onError: () => toast.error('حدث خطأ أثناء التعديل'),
  });
}

// عند تحميل الصفحة أول مرة، جهّز قائمة الفنادق المناسبة لنوع العرض الحالي
const current_offer = props.offers.find(o => o.id === form.offer_id);
if (current_offer) {
  filtered_hotels.value = Number(current_offer.offer_type) === 1
    ? props.hotels.filter(h => h.stars <= 4)
    : props.hotels.filter(h => h.stars === 5);
}
</script>

<template>
  <Head title="تعديل تفاصيل عرض" />
  <div class="w-full py-10 px-10 bg-white" dir="rtl">
    <h1 class="text-3xl font-bold text-right mb-6">تعديل تفاصيل عرض</h1>
    <hr /><br />

    <form @submit.prevent="UpdateOfferDetail">
      <section>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

          <!-- العرض -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">العرض <span class="text-red-500">*</span></label>
            <el-select v-model="form.offer_id" placeholder="اختر العرض" clearable filterable class="w-full">
              <el-option
                v-for="offer in props.offers"
                :key="offer.id"
                :label="`${offer.name} (${offer_type[offer.offer_type]})`"
                :value="offer.id"
              />
            </el-select>
            <p v-if="form.errors.offer_id" class="error-text">{{ form.errors.offer_id }}</p>
          </div>

          <!-- نوع الغرفة -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">نوع الغرفة</label>
            <el-select v-model="form.room_type" placeholder="اختر نوع الغرفة" clearable filterable class="w-full">
              <el-option
                v-for="(label, key) in roomType"
                :key="key"
                :label="label"
                :value="Number(key)"
              />
            </el-select>
            <p v-if="form.errors.room_type" class="error-text">{{ form.errors.room_type }}</p>
          </div>

          <!-- عدد الأيام + تفاصيل الإقامة -->
          <div class="flex gap-2 items-center">
            <div class="flex-1">
              <label class="block text-sm font-medium text-gray-700 mb-1">عدد الأيام</label>
              <el-select
                v-model="form.duration_days_number"
                placeholder="اختر عدد الأيام"
                clearable
                filterable
                class="w-full"
              >
                <el-option
                  v-for="d in duration_days_number"
                  :key="d"
                  :label="`${d} يوم`"
                  :value="d"
                />
              </el-select>
              <p v-if="form.errors.duration_days_number" class="error-text">{{ form.errors.duration_days_number }}</p>
            </div>

            <div class="flex-1">
              <label class="block text-sm font-medium text-gray-700 mb-1">تفاصيل الإقامة</label>
              <input
                v-model="form.duration_days_details"
                type="text"
                readonly
                class="input-field bg-gray-100 cursor-not-allowed"
              />
            </div>
          </div>

          <!-- الفندق -->
          <div class="md:col-span-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">الفندق</label>
            <el-select v-model="form.hotel_id" placeholder="اختر الفندق" clearable filterable class="w-full">
              <el-option
                v-for="hotel in filtered_hotels"
                :key="hotel.id"
                :label="`${hotel.name} - ${cities[hotel.city]} (${hotel.stars}★)`"
                :value="hotel.id"
              />
            </el-select>
            <p v-if="form.errors.hotel_id" class="error-text">{{ form.errors.hotel_id }}</p>
          </div>

          <!-- السعر -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">السعر (للشخص الواحد)</label>
            <input
              v-model="form.price"
              type="number"
              step="0.01"
              required
              class="input-field"
              placeholder="أدخل السعر بالدينار"
            />
            <p v-if="form.errors.price" class="error-text">{{ form.errors.price }}</p>
          </div>

          <!-- الوصف -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">وصف العرض</label>
            <textarea
              v-model="form.offer_details"
              rows="3"
              class="input-field"
              placeholder="أدخل وصفًا موجزًا للعرض"
            ></textarea>
            <p v-if="form.errors.offer_details" class="error-text">{{ form.errors.offer_details }}</p>
          </div>
        </div>
      </section>

      <div class="mt-10 text-left">
        <Link
          :href="route('OffersDetails.index')"
          class="px-8 py-3 text-white font-semibold rounded-lg bg-yellow-600 hover:bg-yellow-700 transition duration-200"
        >
          <fa icon="arrow-right" /> رجوع
        </Link>
        &nbsp;
        <button
          type="submit"
          class="px-8 py-3 text-white font-semibold rounded-lg bg-blue-600 hover:bg-blue-700 transition duration-200"
          :disabled="form.processing"
        >
          {{ form.processing ? '...جاري الحفظ' : 'تحديث البيانات' }}
        </button>
      </div>
    </form>
  </div>
</template>

<style scoped>
.input-field {
  @apply w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition;
}
.error-text {
  @apply mt-1 text-sm text-red-600;
}
</style>
