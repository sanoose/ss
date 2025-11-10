<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, inject } from 'vue';
import Pagination from '@/Components/Pagination.vue';
import { toast } from 'vue3-toastify';
import { offer_type } from '@/JsFiles/constants.js';

defineOptions({ layout: AppLayout });

const swal = inject('$swal');

const props = defineProps({
  offers: Object,
  filters: Object,
  companies: Array,
});

const auth_user = usePage().props.auth?.user || {};
const open_index = ref(null);

const form = useForm({
  search: props.filters?.search || '',
  offer_type: props.filters?.offer_type || '',
  company_id: props.filters?.company_id || '',
  per_page: props.filters?.per_page || 10,
});

const per_page_options = [5, 10, 15, 20, 25, 50, 100];
const offerTypes = Object.entries(offer_type);

function ApplyFilters() {
  form.get(route('Offers.index'), {
    preserveState: true,
    replace: true,
  });
}

function DeleteOffer(offer) {
  swal.fire({
    title: `حذف عرض؟`,
    html: `سيتم حذف العرض <strong class="text-blue-500">${offer.name}</strong> نهائيًا.<br>هل أنت متأكد؟`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: 'red',
    cancelButtonColor: 'gray',
    cancelButtonText: 'إلغاء',
    confirmButtonText: 'نعم، حذف',
    preConfirm: () => {
      router.delete(route('Offers.destroy', { Offer: offer.id }), {
        preserveState: true,
        onSuccess: () => toast.success('تم حذف العرض بنجاح'),
        onError: () => toast.error('حدث خطأ أثناء الحذف'),
      });
    },
  });
}

function ToggleActive(offer, status) {
  swal.fire({
    title: status == 1 ? 'تفعيل العرض؟' : 'إيقاف التفعيل؟',
    html: `سيتم ${status == 1 ? 'تفعيل' : 'إيقاف'} العرض <strong class="text-blue-500">${offer.name}</strong>.`,
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: status == 1 ? 'green' : 'orange',
    cancelButtonColor: 'gray',
    cancelButtonText: 'إلغاء',
    confirmButtonText: 'نعم',
    preConfirm: () => {
      router.put(route('Offers.ToggleActive', { id: offer.id }), { is_active: status }, {
        preserveState: true,
        onSuccess: () => toast.success(status == 1 ? 'تم التفعيل بنجاح' : 'تم إيقاف التفعيل'),
        onError: () => toast.error('حدث خطأ أثناء التحديث'),
      });
    },
  });
}

function getOfferTypeLabel(v) {
  return offer_type[String(v)] || '—';
}

function statusLabel(v) {
  return Number(v) === 1 ? 'مفعّل' : 'غير مفعّل';
}
function statusClass(v) {
  return Number(v) === 1
    ? 'bg-green-100 text-green-700 border border-green-200'
    : 'bg-red-100 text-red-700 border border-red-200';
}
</script>

<template>
  <Head title="عرض العروض" />
  <div class="mx-auto px-4 py-8 w-full">
    <h1 class="text-3xl font-bold text-blue-800 mb-6 pb-3 border-b border-gray-200">
      عرض وإدارة العروض
    </h1>

    <!-- الفلاتر -->
    <form class="bg-white p-6 rounded-xl shadow-md mb-8 border border-gray-200" @submit.prevent="ApplyFilters">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
        <!-- البحث -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">البحث بالاسم</label>
          <input
            v-model="form.search"
            type="text"
            placeholder="اكتب اسم العرض..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#32506c] focus:border-[#32506c] transition"
          >
        </div>

        <!-- نوع العرض -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">نوع العرض</label>
          <select
            v-model="form.offer_type"
            class="w-full py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#32506c] focus:border-[#32506c] transition"
          >
            <option value="">الكل</option>
            <option v-for="[val,label] in offerTypes" :key="val" :value="val">{{ label }}</option>
          </select>
        </div>

        <!-- الشركة -->
        <div v-if="auth_user.user_level <= 2">
          <label class="block text-sm font-medium text-gray-700 mb-1">الشركة</label>
          <el-select
            v-model="form.company_id"
            placeholder="اختر الشركة"
            clearable
            filterable
            class="w-full"
          >
            <el-option :label="'الكل'" :value="''" />
            <el-option
              v-for="c in props.companies"
              :key="c.id"
              :label="c.name"
              :value="c.id"
            />
          </el-select>
        </div>

        <!-- عدد السجلات -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">عدد السجلات</label>
          <select
            v-model="form.per_page"
            @change="ApplyFilters"
            class="w-full py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#32506c] focus:border-[#32506c] transition"
          >
            <option v-for="option in per_page_options" :value="option" :key="option">
              {{ option }}
            </option>
          </select>
        </div>
      </div>

      <div class="flex space-x-3">
        <button
          class="bg-[#c5b26b] hover:bg-[#b3a15f] text-white font-medium py-2 px-6 rounded-lg transition duration-300 transform hover:-translate-y-0.5 hover:shadow-md"
        >
          بحث
        </button>
      </div>
    </form>

    <!-- الجدول -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
      <div class="overflow-x-auto table_container">
        <table class="divide-y divide-gray-200 w-full">
          <thead class="bg-blue-800">
            <tr class="text-right text-white text-xs font-medium">
              <th class="px-6 py-3 w-20">#</th>
              <th class="px-6 py-3">اسم العرض</th>
              <th class="px-6 py-3">نوع العرض</th>
              <th class="px-6 py-3">الحالة</th>
              <th v-if="auth_user.user_level <= 2" class="px-6 py-3">الشركة</th>
              <th class="px-6 py-3 w-48">العمليات</th>
            </tr>
          </thead>

          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="(offer, index) in offers.data" :key="offer.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 text-sm text-gray-600">
                {{ offers.from + index }}
              </td>
              <td class="px-6 py-4 text-sm font-medium text-gray-900">
                {{ offer.name }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-700">
                {{ getOfferTypeLabel(offer.offer_type) }}
              </td>
              <td class="px-6 py-4">
                <span class="text-xs px-2 py-1 rounded-md" :class="statusClass(offer.is_active)">
                  {{ statusLabel(offer.is_active) }}
                </span>
              </td>
              <td v-if="auth_user.user_level <= 2" class="px-6 py-4 text-sm text-gray-700">
                {{ offer.company?.name ?? '—' }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-700">
                <div class="relative inline-block text-left pl-[40px]">
                  <button
                    @click="open_index = open_index === index ? null : index"
                    class="text-gray-500 hover:text-gray-700 focus:outline-none"
                  >
                    <fa icon="ellipsis-vertical" /> العمليات
                  </button>

                  <div
                    v-if="open_index === index"
                    class="absolute z-10 right-[0px] mt-2 w-44 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                  >
                    <ul class="py-1 text-sm text-gray-700">
                      <li>
                        <Link :href="route('Offers.edit', { Offer: offer.id })">
                          <button class="w-full text-right px-4 py-2 hover:bg-gray-100">
                            <fa class="ml-1 text-blue-500" :icon="'edit'" /> تعديل
                          </button>
                        </Link>
                      </li>

                      <li v-if="offer.is_active == 2">
                        <button
                          @click="ToggleActive(offer, 1)"
                          class="w-full text-right px-4 py-2 hover:bg-gray-100 text-green-600"
                        >
                          <fa class="ml-1" icon="toggle-on" /> تفعيل
                        </button>
                      </li>

                      <li v-else>
                        <button
                          @click="ToggleActive(offer, 2)"
                          class="w-full text-right px-4 py-2 hover:bg-gray-100 text-yellow-600"
                        >
                          <fa class="ml-1" icon="toggle-off" /> إيقاف التفعيل
                        </button>
                      </li>

                      <li>
                        <button
                          @click="DeleteOffer(offer)"
                          class="w-full text-right px-4 py-2 hover:bg-gray-100 text-red-600"
                        >
                          <fa class="ml-1" icon="trash-can" /> حذف
                        </button>
                      </li>
                    </ul>
                  </div>
                </div>
              </td>
            </tr>

            <tr v-if="!offers.data?.length">
              <td :colspan="auth_user.user_level <= 2 ? 6 : 5" class="px-6 py-6 text-center text-sm text-gray-500">
                لا توجد بيانات لعرضها
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <Pagination
        :links="offers.links"
        :from="offers.from"
        :to="offers.to"
        :total="offers.total"
        :currentPage="offers.current_page"
        :lastPage="offers.last_page"
      />
    </div>
  </div>
</template>
