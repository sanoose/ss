<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';
import { ref, watch  , computed  } from 'vue';
import { addDays, addYears, setHours, setMinutes, setSeconds, formatISO } from 'date-fns';



defineOptions({ layout: AppLayout });

const now = new Date();
const depart_at = ref(formatISO(setSeconds(setMinutes(setHours(now, 23), 0), 0)).slice(0, 16));

const form = useForm({
  depart_at: depart_at.value  , 
  from_airport: 'معيتيقة',
  to_airport: 'جدة',
  phone: '092545454',
  is_active: 1 , // الافتراضي غير مفعّل
});

function StoreFlight() {
  form.post(route('Flights.store'), {
    onSuccess: () => {
      toast.success('تمت إضافة الرحلة بنجاح');
      form.reset('depart_at','from_airport','to_airport','phone','is_active');
    },
    onError: () => toast.error('حدث خطأ أثناء الحفظ'),
  });
}
</script>

<template>
  <Head title="إضافة رحلة جديدة" />
  <div class="w-full py-10 px-10 bg-white" dir="rtl">
    <h1 class="text-3xl font-bold text-right mb-6">نموذج إضافة رحلة جديدة</h1>
    <hr /><br />

    <form @submit.prevent="StoreFlight()">
      <section>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">
              موعد الإقلاع <span class="text-red-500">*</span>
            </label>
            <input v-model="form.depart_at" type="datetime-local" required class="input-field" />
            <p v-if="form.errors.depart_at" class="error-text">{{ form.errors.depart_at }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">
              من مطار <span class="text-red-500">*</span>
            </label>
            <input v-model="form.from_airport" type="text" required class="input-field" placeholder="مثال: معيتيقة" />
            <p v-if="form.errors.from_airport" class="error-text">{{ form.errors.from_airport }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">
              إلى مطار <span class="text-red-500">*</span>
            </label>
            <input v-model="form.to_airport" type="text" required class="input-field" placeholder="مثال: بنينا" />
            <p v-if="form.errors.to_airport" class="error-text">{{ form.errors.to_airport }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">
              هاتف التواصل <span class="text-red-500">*</span>
            </label>
            <input v-model="form.phone" type="text" required class="input-field" placeholder="0912345678" />
            <p v-if="form.errors.phone" class="error-text">{{ form.errors.phone }}</p>
          </div>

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
        <Link :href="route('Flights.index')" class="px-8 py-3 text-white font-semibold rounded-lg bg-yellow-600 hover:bg-yellow-700 transition duration-200" :disabled="form.processing">
          <fa icon="arrow-right" /> رجوع
        </Link>
        &nbsp;
        <button type="submit" class="px-8 py-3 text-white font-semibold rounded-lg bg-blue-600 hover:bg-blue-700 transition duration-200" :disabled="form.processing">
          {{ form.processing ? '...جاري الحفظ' : 'حفظ البيانات' }}
        </button>
      </div>
    </form>
  </div>
</template>

<style scoped>
.input-field { @apply w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition; }
.error-text { @apply mt-1 text-sm text-red-600; }
</style>
