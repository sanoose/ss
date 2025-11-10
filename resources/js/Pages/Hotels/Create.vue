<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';
import { cities } from  "@/JsFiles/constants.js"; 
 
defineOptions({ layout: AppLayout });

const cityOptions = Object.entries(cities); // [['1','مكة'],['2','المدينة']]
const starOptions = [1,2,3,4,5];

const form = useForm({
  name: 'فندق الراحلة',
  city: '1',              // 1=مكة، 2=المدينة
  stars: 5,
  distance_meters: '500 متر',
  nearest_landmark: 'جبل احد',
  map_url: 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d32181.934301069694!2d13.234260745421697!3d32.89023834649214!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x13a892f8356a9f2b%3A0x18bbb5d1266491b!2z2YXYs9is2K8g2KfZhNi12YLYuQ!5e0!3m2!1sar!2sly!4v1762610611671!5m2!1sar!2sly',
});

function StoreHotel() {
  form.post(route('Hotels.store'), {
    onSuccess: () => {
      toast.success('تمت إضافة الفندق بنجاح');
      form.reset('name','city','stars','distance_meters','nearest_landmark','map_url');
      form.city = '2';
    },
    onError: () => toast.error('حدث خطأ أثناء الحفظ'),
  });
}
</script>

<template>
  <Head title="إضافة فندق جديد" />
  <div class="w-full py-10 px-10 bg-white" dir="rtl">
    <h1 class="text-3xl font-bold text-right mb-6">نموذج إضافة فندق جديد</h1>
    <hr /><br />

    <form @submit.prevent="StoreHotel()">
      <section>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- اسم الفندق -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">
              اسم الفندق <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.name"
              type="text"
              required
              class="input-field"
              placeholder="اسم الفندق"
            />
            <p v-if="form.errors.name" class="error-text">{{ form.errors.name }}</p>
          </div>

          <!-- المدينة (باستخدام constants.js) -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              المدينة <span class="text-red-500">*</span>
            </label>
            <select v-model="form.city" required class="select-field">
              <option v-for="[val,label] in cityOptions" :key="val" :value="val">
                {{ label }}
              </option>
            </select>
            <p v-if="form.errors.city" class="error-text">{{ form.errors.city }}</p>
          </div>

          <!-- عدد النجوم -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              عدد النجوم <span class="text-red-500">*</span>
            </label>
            <select v-model="form.stars" required class="select-field">
              <option value="">اختر</option>
              <option v-for="s in starOptions" :key="s" :value="s">{{ s }}</option>
            </select>
            <p v-if="form.errors.stars" class="error-text">{{ form.errors.stars }}</p>
          </div>

          <!-- المسافة -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              المسافة (متر أو وصف) <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.distance_meters"
              type="text"
              required
              class="input-field"
              placeholder="مثال: 800 متر أو 1.2 كم"
            />
            <p v-if="form.errors.distance_meters" class="error-text">{{ form.errors.distance_meters }}</p>
          </div>

          <!-- أقرب معلم -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              أقرب معلم <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.nearest_landmark"
              type="text"
              required
              class="input-field"
              placeholder="مثال: جبل أحد"
            />
            <p v-if="form.errors.nearest_landmark" class="error-text">{{ form.errors.nearest_landmark }}</p>
          </div>

          <!-- رابط الخريطة -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">رابط الخريطة (اختياري)</label>
            <input
              v-model="form.map_url"
              type="url"
              class="input-field"
              placeholder="https://maps.google.com/..."
            />
            <p v-if="form.errors.map_url" class="error-text">{{ form.errors.map_url }}</p>
          </div>
        </div>
      </section>

      <div class="mt-10 text-left">
        <Link
          :href="route('Hotels.index')"
          class="px-8 py-3 text-white font-semibold rounded-lg bg-yellow-600 hover:bg-yellow-700 transition duration-200"
          :disabled="form.processing"
        >
          <fa icon="arrow-right" /> رجوع
        </Link>
        &nbsp;
        <button
          type="submit"
          class="px-8 py-3 text-white font-semibold rounded-lg bg-blue-600 hover:bg-blue-700 transition duration-200"
          :disabled="form.processing"
        >
          {{ form.processing ? '...جاري الحفظ' : 'حفظ البيانات' }}
        </button>
      </div>
    </form>
  </div>
</template>

<style scoped>
.input-field { @apply w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition; }
.select-field { @apply w-full py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white; }
.error-text { @apply mt-1 text-sm text-red-600; }
</style>
