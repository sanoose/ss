<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';

defineOptions({ layout: AppLayout });

const props = defineProps({
  flight: {
    type: Object,
    required: true, // { id, depart_at, from_airport, to_airport, phone, is_active }
  },
});
 
const form = useForm({
  depart_at:  props.flight?.depart_at ,
  from_airport: props.flight?.from_airport ?? '',
  to_airport: props.flight?.to_airport ?? '',
  phone: props.flight?.phone ?? '',
  is_active: props.flight?.is_active ?? 2,
});

function UpdateFlight() {
  form.put(route('Flights.update', { Flight: props.flight.id }), {
    method: 'put',
    onSuccess: () => toast.success('تم تحديث بيانات الرحلة'),
    onError: () => toast.error('حدث خطأ أثناء التحديث'),
  });
}
</script>

<template>
  <Head title="تعديل رحلة" />
  <div class="w-full py-10 px-10 bg-white" dir="rtl">
    <h1 class="text-3xl font-bold text-right mb-6">نموذج تعديل رحلة</h1>
    <hr /><br />

    <form @submit.prevent="UpdateFlight()">
      <section>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- موعد الإقلاع -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              موعد الإقلاع <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.depart_at"
              type="datetime-local"
              required
              class="input-field"
            />
            <p v-if="form.errors.depart_at" class="error-text">{{ form.errors.depart_at }}</p>
          </div>

          <!-- من مطار -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              من مطار <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.from_airport"
              type="text"
              required
              class="input-field"
              placeholder="مثال: معيتيقة"
            />
            <p v-if="form.errors.from_airport" class="error-text">{{ form.errors.from_airport }}</p>
          </div>

          <!-- إلى مطار -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              إلى مطار <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.to_airport"
              type="text"
              required
              class="input-field"
              placeholder="مثال: بنينا"
            />
            <p v-if="form.errors.to_airport" class="error-text">{{ form.errors.to_airport }}</p>
          </div>

          <!-- هاتف التواصل -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              هاتف التواصل <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.phone"
              type="text"
              required
              class="input-field"
              placeholder="0912345678"
            />
            <p v-if="form.errors.phone" class="error-text">{{ form.errors.phone }}</p>
          </div>

          <!-- الحالة -->
          <div class="md:col-span-2">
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
        </div>
      </section>

      <div class="mt-10 text-left">
        <Link
          :href="route('Flights.index')"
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
.input-field {
  @apply w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition;
}
.error-text {
  @apply mt-1 text-sm text-red-600;
}
</style>
