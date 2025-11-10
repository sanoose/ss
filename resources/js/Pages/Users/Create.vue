<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, usePage , Link } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';
import { ElSelect, ElOption } from 'element-plus';
import * as constants from '@/JsFiles/constants.js';
import { watch, computed } from 'vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
  // تُرسل من الباك-إند فقط للسوبر/الأدمن
  companies: {
    type: Array,
    default: () => []
  }
});
 

const user = usePage().props.auth?.user || {};

const form = useForm({
  name: 's3',
  email: 's1',
  phone: '092545454',
  location:  'طرابلس',
  password: '1',
  password_confirmation: '1',
  user_level: 2,
  company_id: null,
});

const isSuperOrAdmin = computed(() => [1, 2].includes(parseInt(user.user_level || 0)));
const needsCompany   = computed(() => [3, 4].includes(parseInt(form.user_level || 0)));

// ربط company_id حسب المستوى ودور المستخدم الحالي
watch(
  () => form.user_level,
  (lvl) => {
    const level = parseInt(lvl || 0);
    if ([1, 2].includes(level)) {
      form.company_id = null;
    } else if ([3, 4].includes(level)) {
      if (!isSuperOrAdmin.value) {
        // أدمن الشركة لا يختار شركة من الواجهة
        form.company_id = null; // الباك-إند سيربطه بشركة الأدمن الحالي
      }
    }
  },
  { immediate: true }
);

function CreateUser() {
  form.post(route('Users.Store'), {
    onSuccess: () => toast.success('تم إضافة المستخدم بنجاح'),
    onError: () => toast.error('حدث خطأ أثناء الإضافة'),
  });
}
</script>

<template>
  <Head title="إضافة مستخدم" />
  <div class="w-full py-10 px-10 bg-white" dir="rtl">
    <h1 class="text-3xl font-bold text-right mb-6">إضافة مستخدم جديد</h1>
    <hr /><br />
    <form @submit.prevent="CreateUser()">
      <section>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- الاسم -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              الاسم <span class="text-red-500">*</span>
            </label>
            <input v-model="form.name" type="text" required class="input-field" />
            <p v-if="form.errors.name" class="error-text">{{ form.errors.name }}</p>
          </div>

          <!-- البريد الإلكتروني -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              البريد الإلكتروني <span class="text-red-500">*</span>
            </label>
            <input v-model="form.email" type="text" required class="input-field" />
            <p v-if="form.errors.email" class="error-text">{{ form.errors.email }}</p>
          </div>

          <!-- كلمة المرور -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              كلمة المرور <span class="text-red-500">*</span>
            </label>
            <input v-model="form.password" type="password" required class="input-field" placeholder="••••••" autocomplete="off" />
            <p v-if="form.errors.password" class="error-text">{{ form.errors.password }}</p>
          </div>

          <!-- تأكيد كلمة المرور -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              تأكيد كلمة المرور <span class="text-red-500">*</span>
            </label>
            <input v-model="form.password_confirmation" type="password" required class="input-field" placeholder="••••••" autocomplete="off" />
            <p v-if="form.errors.password_confirmation" class="error-text">{{ form.errors.password_confirmation }}</p>
          </div>

          <!-- رقم الهاتف -->
          <div>
            <label class="block text-sm font-medium text-gray-700">
              رقم الهاتف <span class="text-red-500">*</span>
            </label>
            <input v-model="form.phone" type="text" required class="input-field" />
            <p v-if="form.errors.phone" class="error-text">{{ form.errors.phone }}</p>
          </div>

          <!-- الموقع -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">الموقع</label>
            <textarea v-model="form.location" rows="3" class="input-field"></textarea>
            <p v-if="form.errors.location" class="error-text">{{ form.errors.location }}</p>
          </div>

          <!-- الصلاحية -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">
              الصلاحية <span class="text-red-500">*</span>
            </label>
            <el-select v-model="form.user_level" placeholder="اختر الصلاحية" class="w-full" filterable>
              <el-option
                v-for="(label, key) in constants.user_level"
                :key="key"
                :label="label"
                :value="parseInt(key)"
                v-show="parseInt(key) >= (user.user_level || 0)"
              />
            </el-select>
            <p v-if="form.errors.user_level" class="error-text">{{ form.errors.user_level }}</p>
          </div>

          <!-- الشركة: تظهر فقط إذا كان المستخدم الحالي سوبر/أدمن واختير مستوى 3 أو 4 -->
          <div class="md:col-span-2" v-if="isSuperOrAdmin && needsCompany">
            <label class="block text-sm font-medium text-gray-700">
              الشركة  <span class="text-red-500">*</span>
            </label>
            <el-select v-model="form.company_id" placeholder="اختر الشركة" class="w-full" filterable>
              <el-option
                v-for="co in (props.companies || [])"
                :key="co.id"
                :label="co.name"
                :value="co.id"
              />
            </el-select>
            <p v-if="form.errors.company_id" class="error-text">{{ form.errors.company_id }}</p>
          </div>
        </div>
      </section>

      <div class="mt-10 text-left">
        <Link
          :href="route('Users.Index')"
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
          {{ form.processing ? '...جاري الحفظ' : 'حفظ المستخدم' }}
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
