<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, inject, computed } from 'vue';
import Pagination from '@/Components/Pagination.vue';
import { toast } from 'vue3-toastify';
import { cities } from  "@/JsFiles/constants.js"; 

defineOptions({ layout: AppLayout });

const swal = inject('$swal');

const props = defineProps({
  hotels: Object,   // paginator
  filters: Object,  // { search, per_page, city, stars }
});

const auth_user = usePage().props.auth?.user || {};
const open_index = ref(null);

const form = useForm({
  search:  props.filters?.search || '',
  city:    props.filters?.city   || '',
  stars:   props.filters?.stars  || '',
  per_page:props.filters?.per_page || 10,
});

const per_page_options = [5, 10, 15, 20, 25, 50, 100];
const cityOptions = Object.entries(cities); // [['1','مكة'],['2','المدينة']]
const starOptions = [1,2,3,4,5];

function ApplyFilters() {
  form.get(route('Hotels.index'), {
    preserveState: true,
    replace: true,
  });
}

function DeleteHotel(hotel) {
  swal.fire({
    title: `حذف فندق؟`,
    html: `سيتم حذف الفندق <strong class="text-blue-500">${hotel.name}</strong> نهائيًا.<br>هل أنت متأكد؟`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: 'red',
    cancelButtonColor: 'gray',
    cancelButtonText: 'إلغاء',
    confirmButtonText: 'نعم، حذف',
    preConfirm: () => {
      router.delete(route('Hotels.destroy', { Hotel: hotel.id }), {
        preserveState: true,
        onSuccess: () => toast.success('تم حذف الفندق بنجاح'),
        onError: () => toast.error('حدث خطأ أثناء الحذف'),
      });
    },
  });
}

function cityLabel(v) {
  // v يصل من الباك رقمًا أو نصًا. نطابقه مع constants.
  const key = String(v ?? '');
  return cities[key] ?? '—';
}
</script>

<template>
  <Head title="عرض الفنادق" />
  <div class="mx-auto px-4 py-8 w-full">
    <h1 class="text-3xl font-bold text-blue-800 mb-6 pb-3 border-b border-gray-200">
      عرض وإدارة الفنادق
    </h1>

    <!-- فلاتر -->
    <form class="bg-white p-6 rounded-xl shadow-md mb-8 border border-gray-200" @submit.prevent="ApplyFilters">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
        <!-- البحث بالاسم -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">البحث بالاسم</label>
          <input
            v-model="form.search"
            type="text"
            placeholder="ابحث..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#32506c] focus:border-[#32506c] transition"
          >
        </div>

        <!-- المدينة -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">المدينة</label>
          <el-select
            v-model="form.city"
            placeholder="اختر المدينة"
            clearable
            filterable
            class="w-full"
            @change="ApplyFilters"
          >
            <el-option :label="'الكل'" :value="''" />
            <el-option
              v-for="[val,label] in cityOptions"
              :key="val"
              :label="label"
              :value="val"
            />
          </el-select>
        </div>

        <!-- النجوم -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">عدد النجوم</label>
          <select
            v-model="form.stars"
            class="w-full py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#32506c] focus:border-[#32506c] transition bg-white"
            @change="ApplyFilters"
          >
            <option value="">الكل</option>
            <option v-for="s in starOptions" :key="s" :value="s">{{ s }}</option>
          </select>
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
              <th class="px-6 py-3">اسم الفندق</th>
              <th class="px-6 py-3">المدينة</th>
              <th class="px-6 py-3">النجوم</th>
              <th class="px-6 py-3">المسافة</th>
              <th class="px-6 py-3">أقرب معلم</th>
              <th class="px-6 py-3">تابع لشركة</th>
              <th class="px-6 py-3 w-48">العمليات</th>
            </tr>
          </thead>

          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="(hotel, index) in hotels.data" :key="hotel.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 text-sm text-gray-600">
                {{ hotels.from + index }}
              </td>

              <td class="px-6 py-4 text-sm font-medium text-gray-900">
                {{ hotel.name }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-900">
                {{ cityLabel(hotel.city) }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-900">
                {{ hotel.stars }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-700">
                {{ hotel.distance_meters }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-700">
                <template v-if="hotel.map_url">
                  <a
                    :href="hotel.map_url"
                    target="_blank"
                    rel="noopener"
                    class="text-blue-600 hover:underline"
                    title="افتح على الخريطة"
                  >{{ hotel.nearest_landmark }}</a>
                </template>
                <template v-else>
                  {{ hotel.nearest_landmark }}
                </template>
              </td>

                     <td class="px-6 py-4 text-sm text-gray-700">
                {{ hotel?.company?.name || '—' }}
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
                    class="absolute z-10 right-[0px] mt-2 w-40 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                  >
                    <ul class="py-1 text-sm text-gray-700">
                      <li>
                        <Link :href="route('Hotels.edit', { Hotel: hotel.id })">
                          <button class="w-full text-right px-4 py-2 hover:bg-gray-100">
                            <fa class="ml-1 text-blue-500" :icon="'edit'" /> تعديل
                          </button>
                        </Link>
                      </li>
                      <li>
                        <button
                          @click="DeleteHotel(hotel)"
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

            <tr v-if="!hotels.data?.length">
              <td colspan="7" class="px-6 py-6 text-center text-sm text-gray-500">
                لا توجد بيانات لعرضها
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <Pagination
        :links="hotels.links"
        :from="hotels.from"
        :to="hotels.to"
        :total="hotels.total"
        :currentPage="hotels.current_page"
        :lastPage="hotels.last_page"
      />
    </div>
  </div>
</template>
