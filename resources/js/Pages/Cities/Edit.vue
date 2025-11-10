<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';

defineOptions({ layout: AppLayout });

const props = defineProps({
  city_data: Object,
});

const form = useForm({
  id: props.city_data.id,
  name: props.city_data.name,
});

function UpdateCity() {
  form.put(route('Cities.update', { City: form.id }), {
    onSuccess: () => toast.success('تم تحديث بيانات المدينة بنجاح'),
    onError: () => toast.error('حدث خطأ أثناء التحديث'),
  });
}
</script>

<template>
  <Head title="تعديل المدينة" />
  <div class="w-full py-10 px-10 bg-white" dir="rtl">
    <h1 class="text-3xl font-bold text-right mb-6">تعديل بيانات المدينة</h1>
    <hr /><br />

    <form @submit.prevent="UpdateCity()">
      <section>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- اسم المدينة -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">
              اسم المدينة <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.name"
              type="text"
              required
              class="input-field"
              placeholder="أدخل اسم المدينة"
            />
            <p v-if="form.errors.name" class="error-text">{{ form.errors.name }}</p>
          </div>
        </div>
      </section>

      <div class="mt-10 text-left">
        <Link
          :href="route('Cities.index')"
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
          {{ form.processing ? '...جاري التحديث' : 'تحديث البيانات' }}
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
