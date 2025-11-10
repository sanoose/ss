<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, usePage, useForm } from '@inertiajs/vue3';
import { ref, inject } from 'vue';
import Pagination from '@/Components/Pagination.vue';
import { toast } from 'vue3-toastify';
import { cities, roomType, offer_type  , duration_days_number  } from '@/JsFiles/constants.js';

defineOptions({ layout: AppLayout });

const swal = inject('$swal');

const props = defineProps({
  offers_details: Object, // paginator
  offers: Array,          // {id, name, offer_type}
  hotels: Array,          // {id, name, city}
  filters: Object,        // { offer_id, hotel_id, room_type, per_page }
});

const auth_user = usePage().props.auth?.user || {};
const open_index = ref(null);

const form = useForm({
  offer_id: parseInt(props.filters?.offer_id )|| '',
  hotel_id:  parseInt(props.filters?.hotel_id) || '',
  room_type: parseInt(props.filters?.room_type )|| '',
  duration_days_number:  props.filters?.duration_days_number  || '', 
  per_page: props.filters?.per_page || 10,
});

const per_page_options = [5, 10, 20, 50, 100];

function ApplyFilters() {
  form.get(route('OffersDetails.index'), {
    preserveState: true,
    replace: true,
  });
}

function DeleteDetail(detail) {
  swal.fire({
    title: 'حذف تفاصيل عرض؟',
    html: `سيتم حذف تفاصيل العرض <strong class="text-blue-500">${detail.offer?.name}</strong> نهائيًا.<br>هل أنت متأكد؟`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: 'red',
    cancelButtonColor: 'gray',
    cancelButtonText: 'إلغاء',
    confirmButtonText: 'نعم، حذف',
    preConfirm: () => {
      router.delete(route('OffersDetails.destroy', { OffersDetail : detail.id }), {
        preserveState: true,
        onSuccess: () => toast.success('تم حذف تفاصيل العرض بنجاح'),
        onError: () => toast.error('حدث خطأ أثناء الحذف'),
      });
    },
  });
}
</script>

<template>
  <Head title="تفاصيل العروض" />

  <div class="mx-auto px-4 py-8 w-full">
    <h1 class="text-3xl font-bold text-blue-800 mb-6 pb-3 border-b border-gray-200">
      عرض تفاصيل العروض
    </h1>

    <!-- فلاتر -->
    <form class="bg-white p-6 rounded-xl shadow-md mb-8 border border-gray-200" @submit.prevent="ApplyFilters">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">

        <!-- رقم العرض -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">العرض</label>
          <el-select v-model="form.offer_id" placeholder="اختر العرض" clearable filterable class="w-full">
            <el-option v-for="offer in props.offers" :key="offer.id"
              :label="`${offer.name} (${offer_type[offer.offer_type]})`"
              :value="offer.id" />
          </el-select>
        </div>

        <!-- الفندق -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">الفندق</label>
          <el-select v-model="form.hotel_id" placeholder="اختر الفندق" clearable filterable class="w-full">
            <el-option v-for="hotel in props.hotels" :key="hotel.id"
              :label="`${hotel.name} (${cities[hotel.city]})`"
              :value="hotel.id" />
          </el-select>
        </div>

        <!-- نوع الغرفة -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">نوع الغرفة</label>
          <el-select v-model="form.room_type" placeholder="اختر النوع" clearable filterable class="w-full">
            <el-option v-for="(label, key) in roomType" :key="key" :label="label" :value="Number(key)" />
          </el-select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">عدد الأيام</label>
          <el-select
            v-model="form.duration_days_number"
            placeholder="اختر المدة"
            clearable
            filterable
            class="w-full"
          >
            <el-option :label="'الكل'" :value="''" />
            <el-option
              v-for="d in duration_days_number"
              :key="d"
              :label="`${d} يوم`"
              :value="d"
            />
          </el-select>
        </div>


        <!-- عدد السجلات -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">عدد السجلات</label>
          <select v-model="form.per_page" @change="ApplyFilters"
            class="w-full py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#32506c] focus:border-[#32506c] transition">
            <option v-for="option in per_page_options" :value="option" :key="option">{{ option }}</option>
          </select>
        </div>
      </div>

      <div class="flex space-x-3">
        <button
          class="bg-[#c5b26b] hover:bg-[#b3a15f] text-white font-medium py-2 px-6 rounded-lg transition duration-300 transform hover:-translate-y-0.5 hover:shadow-md">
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
              <th class="px-6 py-3">العرض</th>
              <th class="px-6 py-3">الفندق</th>
              <th class="px-6 py-3">المدينة</th>
              <th class="px-6 py-3">نوع الغرفة</th>
              <th class="px-6 py-3">عدد الأيام</th>
              <th class="px-6 py-3">تفاصيل الإقامة</th>
              <th class="px-6 py-3">السعر</th>
              <th class="px-6 py-3">الوصف</th>
              <th class="px-6 py-3 w-48">العمليات</th>
            </tr>
          </thead>

          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="(detail, index) in offers_details.data" :key="detail.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 text-sm text-gray-600">
                {{ offers_details.from + index }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                {{ detail.offer?.name }} ({{ offer_type[detail.offer?.offer_type] }})
              </td>
              <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                {{ detail.hotel?.name }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-700">
                {{ cities[detail.city] ?? '—' }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-700">
                {{ roomType[detail.room_type] }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-700">
                {{ detail.duration_days_number }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-700">
                {{ detail.duration_days_details }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-700">
              <span v-if=" detail.price ">   {{ detail.price }} د.ل </span> <span v-else>/</span>
              </td>
            <td
            class="px-6 py-4 text-sm text-gray-700 truncate max-w-xs cursor-pointer"
              :title="detail.offer_details"
            >
              {{ detail.offer_details.length > 25 ? detail.offer_details.slice(0, 25) + '…' : detail.offer_details }}
            </td>

              <!-- العمليات -->
              <td class="px-6 py-4 text-sm text-gray-700">
                <div class="relative inline-block text-left pl-[40px]">
                  <button
                    @click="open_index = open_index === index ? null : index"
                    class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <fa icon="ellipsis-vertical" /> العمليات
                  </button>

                  <div v-if="open_index === index"
                    class="absolute z-10 right-[0px] mt-2 w-40 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                    <ul class="py-1 text-sm text-gray-700">
                      <li>
                        <Link :href="route('OffersDetails.edit', { OffersDetail : detail.id })">
                          <button class="w-full text-right px-4 py-2 hover:bg-gray-100">
                            <fa class="ml-1 text-blue-500" :icon="'edit'" /> تعديل
                          </button>
                        </Link>
                      </li>
                      <li>
                        <button @click="DeleteDetail(detail)"
                          class="w-full text-right px-4 py-2 hover:bg-gray-100 text-red-600">
                          <fa class="ml-1" icon="trash-can" /> حذف
                        </button>
                      </li>
                    </ul>
                  </div>
                </div>
              </td>
            </tr>

            <tr v-if="!offers_details.data?.length">
              <td colspan="10" class="px-6 py-6 text-center text-sm text-gray-500">
                لا توجد بيانات لعرضها
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <Pagination
        :links="offers_details.links"
        :from="offers_details.from"
        :to="offers_details.to"
        :total="offers_details.total"
        :currentPage="offers_details.current_page"
        :lastPage="offers_details.last_page"
      />
    </div>
  </div>
</template>
