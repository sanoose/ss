<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, Link, usePage } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';
import { offer_type } from '@/JsFiles/constants.js';

defineOptions({ layout: AppLayout });

const props = defineProps({
  offer: { type: Object, required: true }, // { id, name, offer_type, is_active, company_id }
  companies: { type: Array, default: () => [] }
});

const auth_user = usePage().props.auth?.user || {};
const offerTypes = Object.entries(offer_type);

const form = useForm({
  name: props.offer?.name ?? '',
  offer_type: String(props.offer?.offer_type ?? '2'),
  is_active: String(props.offer?.is_active ?? '2'),
  company_id: props.offer?.company_id ?? '',
});

function UpdateOffer() {
  form.put(route('Offers.update', { Offer: props.offer.id }), {
    preserveScroll: true,
    onSuccess: () => toast.success('تم تحديث بيانات العرض بنجاح'),
    onError: () => toast.error('حدث خطأ أثناء التحديث'),
  });
}
</script>

<template>
  <Head title="تعديل العرض" />
  <div class="w-full py-10 px-10 bg-white" dir="rtl">
    <h1 class="text-3xl font-bold text-right mb-6">نموذج تعديل عرض</h1>
    <hr /><br />

    <form @submit.prevent="UpdateOffer()">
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
              <option v-for="[val,label] in offerTypes" :key="val" :value="val">{{ label }}</option>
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

          <!-- الشركة (فقط للإداريين) -->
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
          {{ form.processing ? '...جاري الحفظ' : 'تحديث البيانات' }}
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
