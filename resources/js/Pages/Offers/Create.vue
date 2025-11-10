<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, Link, usePage } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';
import { offer_type } from '@/JsFiles/constants.js';

defineOptions({ layout: AppLayout });

const props = defineProps({
  companies: { type: Array, default: () => [] } // يأتي من الكنترولر عند user_level <= 2
});

const auth_user = usePage().props.auth?.user || {};

const offerTypeOptions = Object.entries(offer_type); // [['1','اقتصادي'],['2','VIP']]

const form = useForm({
  name: 'العرض رقم 1',
  offer_type: '1',   // الافتراضي VIP
  is_active:  1,      // غير مفعل افتراضياً
  company_id: auth_user.user_level <= 2 ? '' : null, // فقط للإداري
});

function StoreOffer() {
  form.post(route('Offers.store'), {
    onSuccess: () => {
      toast.success('تمت إضافة العرض بنجاح');
 
    },
    onError: () => toast.error('حدث خطأ أثناء الحفظ'),
  });
}
</script>

<template>
  <Head title="إضافة عرض جديد" />
  <div class="w-full py-10 px-10 bg-white" dir="rtl">
    <h1 class="text-3xl font-bold text-right mb-6">نموذج إضافة عرض جديد</h1>
    <hr /><br />

    <form @submit.prevent="StoreOffer()">
      <section>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- اسم العرض -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">
              اسم العرض <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.name"
              type="text"
              required
              class="input-field"
              placeholder="أدخل اسم العرض"
            />
            <p v-if="form.errors.name" class="error-text">{{ form.errors.name }}</p>
          </div>

          <!-- نوع العرض -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              نوع العرض <span class="text-red-500">*</span>
            </label>
            <select v-model="form.offer_type" required class="select-field">
              <option v-for="[val,label] in offerTypeOptions" :key="val" :value="val">{{ label }}</option>
            </select>
            <p v-if="form.errors.offer_type" class="error-text">{{ form.errors.offer_type }}</p>
          </div>

          <!-- الحالة -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">الحالة</label>
            <div class="flex gap-6 rounded-lg border border-gray-300 p-3">
              <label class="flex items-center gap-2">
                <input type="radio" value="1" v-model="form.is_active" />
                <span>مفعّل</span>
              </label>
              <label class="flex items-center gap-2">
                <input type="radio" value="2" v-model="form.is_active" />
                <span>غير مفعّل</span>
              </label>
            </div>
            <p v-if="form.errors.is_active" class="error-text">{{ form.errors.is_active }}</p>
          </div>

          <!-- الشركة (للسوبر أدمن والإدمن فقط) -->
          <div v-if="auth_user.user_level <= 2" class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">الشركة</label>
            <el-select
              v-model="form.company_id"
              placeholder="اختر الشركة"
              clearable
              filterable
              class="w-full"
            >
              <el-option
                v-for="c in props.companies"
                :key="c.id"
                :label="c.name"
                :value="c.id"
              />
            </el-select>
            <p v-if="form.errors.company_id" class="error-text">{{ form.errors.company_id }}</p>
          </div>
        </div>
      </section>

      <div class="mt-10 text-left">
        <Link
          :href="route('Offers.index')"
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
