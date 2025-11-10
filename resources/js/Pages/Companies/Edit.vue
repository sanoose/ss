<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';
import { ref, computed } from 'vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
  company: { type: Object, required: true }, // { id, name, manager_name, phone, email, city_id, location, is_active, company_logo, logo_url? }
  cities:  { type: Array,  default: () => [] }
});

const existing_logo_url = computed(() => {   console.log(props.company.company_logo); 
  if (props.company?.company_logo) return `/storage/${props.company.company_logo}`;
  console.log(props.company?.company_logo );

  
  return null;
});

const logo_preview = ref(existing_logo_url.value);

const form = useForm({
  name:        props.company?.name ?? '',
  manager_name: props.company?.manager_name ?? '',
  phone:       props.company?.phone ?? '',
  email:       props.company?.email ?? '',
  city_id:     props.company?.city_id ?? '',
  location:    props.company?.location ?? '',
  is_active:   props.company?.is_active ?? 1,
  company_logo: null, // ملف جديد فقط عند الاستبدال
});

function on_logo_change(e) {
  const file = e.target.files?.[0];
  if (!file) return;
  form.company_logo = file;
  logo_preview.value = URL.createObjectURL(file);
}

function clear_selected_file() {
  // يلغي الملف المختار ويعيد المعاينة للشعار القديم إن وجد
  form.company_logo = null;
  logo_preview.value = existing_logo_url.value;
  const input = document.getElementById('company_logo_input');
  if (input) input.value = '';
}

function UpdateCompany() {
  console.log(form);
  
  form.post(route('Companies.Update', { id: props.company.id }), {
    method: 'put',
    forceFormData: true,
    onSuccess: () => toast.success('تم تحديث بيانات الشركة'),
    onError:   () => toast.error('حدث خطأ أثناء التحديث'),
  });
}
</script>

<template>
  <Head title="تعديل شركة" />
  <div class="w-full py-10 px-10 bg-white" dir="rtl">
    <h1 class="text-3xl font-bold text-right mb-6">نموذج تعديل شركة</h1>
    <hr /><br />

    <form @submit.prevent="UpdateCompany()">
      <section>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- اسم الشركة -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">
              اسم الشركة <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.name"
              type="text"
              required
              class="input-field"
              placeholder="أدخل اسم الشركة"
            />
            <p v-if="form.errors.name" class="error-text">{{ form.errors.name }}</p>
          </div>

          <!-- اسم المدير -->
          <div>
            <label class="block text-sm font-medium text-gray-700">اسم المدير</label>
            <input
              v-model="form.manager_name"
              type="text"
              class="input-field"
              placeholder="أدخل اسم المدير"
            />
            <p v-if="form.errors.manager_name" class="error-text">{{ form.errors.manager_name }}</p>
          </div>

          <!-- الهاتف -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              الهاتف <span class="text-red-500">*</span>
            </label>
            <input
              v-model="form.phone"
              type="text"
              required
              class="input-field"
              placeholder="مثال: 0912345678"
            />
            <p v-if="form.errors.phone" class="error-text">{{ form.errors.phone }}</p>
          </div>

          <!-- الإيميل -->
          <div>
            <label class="block text-sm font-medium text-gray-700">الإيميل</label>
            <input
              v-model="form.email"
              type="email"
              class="input-field"
              placeholder="example@domain.com"
            />
            <p v-if="form.errors.email" class="error-text">{{ form.errors.email }}</p>
          </div>

          <!-- المدينة -->
          <div>
            <label class="block text-sm font-medium text-gray-700">المدينة</label>
            <select v-model="form.city_id" class="select-field">
              <option value="">اختر المدينة</option>
              <option v-for="c in cities" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
            <p v-if="form.errors.city_id" class="error-text">{{ form.errors.city_id }}</p>
          </div>

          <!-- الموقع -->
          <div>
            <label class="block text-sm font-medium text-gray-700">الموقع</label>
            <input
              v-model="form.location"
              type="text"
              class="input-field"
              placeholder="مكان الشركة"
            />
            <p v-if="form.errors.location" class="error-text">{{ form.errors.location }}</p>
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

          <!-- شعار الشركة -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">شعار الشركة</label>
            <div class="flex items-center gap-4">
              <input
                id="company_logo_input"
                type="file"
                accept=".png,.jpg,.jpeg,.webp"
                @change="on_logo_change"
                class="block w-full border border-gray-300 rounded-lg p-2.5 md:w-1/2"
              />
              <button
                v-if="form.company_logo"
                type="button"
                @click="clear_selected_file"
                class="px-4 py-2 text-sm rounded-lg border hover:bg-gray-50"
              >
                إزالة الملف المختار
              </button>
            </div>
            <p v-if="form.errors.company_logo" class="error-text">{{ form.errors.company_logo }}</p>

            <div v-if="logo_preview" class="mt-3">
              <img :src="logo_preview" alt="company-logo" class="h-24 w-24 rounded-lg border object-contain p-1" />
              <p class="text-xs text-gray-500 mt-1">يمكنك رفع ملف جديد لاستبدال الشعار الحالي.</p>
            </div>
          </div>
        </div>
      </section>

      <div class="mt-10 text-left">
        <Link
          :href="route('Companies.index')"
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
.select-field {
  /* بدون px-4 التزامًا بتفضيلك */
  @apply w-full py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white;
}
.error-text {
  @apply mt-1 text-sm text-red-600;
}
</style>
