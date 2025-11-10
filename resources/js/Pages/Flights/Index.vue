<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, inject } from 'vue';
import Pagination from '@/Components/Pagination.vue';
import { toast } from 'vue3-toastify';

defineOptions({ layout: AppLayout });

const swal = inject('$swal');

const props = defineProps({
  flights: Object, // paginator
  filters: Object, // { search, per_page, is_active }
});

const auth_user = usePage().props.auth?.user || {};
const open_index = ref(null);

const form = useForm({
  search:   props.filters?.search   || '',
  is_active:props.filters?.is_active|| '',
  per_page: props.filters?.per_page || 10,
});

const per_page_options = [5, 10, 15, 20, 25, 50, 100];

function ApplyFilters() {
  form.get(route('Flights.index'), {
    preserveState: true,
    replace: true,
  });
}

function DeleteFlight(flight) {
  swal.fire({
    title: `حذف رحلة؟`,
    html: `سيتم حذف الرحلة <strong class="text-blue-500">${flight.from_airport} → ${flight.to_airport}</strong> نهائيًا.<br>هل أنت متأكد؟`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: 'red',
    cancelButtonColor: 'gray',
    cancelButtonText: 'إلغاء',
    confirmButtonText: 'نعم، حذف',
    preConfirm: () => {
      router.delete(route('Flights.destroy', { Flight: flight.id }), {
        preserveState: true,
        onSuccess: () => toast.success('تم حذف الرحلة بنجاح'),
        onError: () => toast.error('حدث خطأ أثناء الحذف'),
      });
    },
  });
}

function ToggleActive(flight, status) {
  swal.fire({
    title: status == 1 ? 'تفعيل الرحلة؟' : 'إلغاء التفعيل؟',
    html: `سيتم ${status == 1 ? 'تفعيل' : 'إلغاء تفعيل'} الرحلة <strong class="text-blue-500">${flight.from_airport} → ${flight.to_airport}</strong>.`,
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: status == 1 ? 'green' : 'orange',
    cancelButtonColor: 'gray',
    cancelButtonText: 'إلغاء',
    confirmButtonText: 'نعم',
    preConfirm: () => {
      router.put(route('Flights.ToggleActive', { id : flight.id }), { is_active: status }, {
        preserveState: true,
        onSuccess: () =>
          toast.success(status == 1 ? 'تم تفعيل الرحلة' : 'تم إلغاء التفعيل'),
        onError: () => toast.error('حدث خطأ أثناء التحديث'),
      });
    },
  });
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
  <Head title="عرض الرحلات" />
  <div class="mx-auto px-4 py-8 w-full">
    <h1 class="text-3xl font-bold text-blue-800 mb-6 pb-3 border-b border-gray-200">
      عرض وإدارة الرحلات
    </h1>

    <!-- فلاتر -->
    <form class="bg-white p-6 rounded-xl shadow-md mb-8 border border-gray-200" @submit.prevent="ApplyFilters">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
        <!-- البحث -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">البحث بالمطار أو الهاتف</label>
          <input
            v-model="form.search"
            type="text"
            placeholder="ابحث..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#32506c] focus:border-[#32506c] transition"
          >
        </div>

        <!-- الحالة -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">الحالة</label>
          <select
            v-model="form.is_active"
            class="w-full py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#32506c] focus:border-[#32506c] transition"
          >
            <option value="">الكل</option>
            <option value="1">مفعّل</option>
            <option value="2">غير مفعّل</option>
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

        <!-- زر بحث -->
        <div class="flex items-end">
          <button
            class="bg-[#c5b26b] hover:bg-[#b3a15f] text-white font-medium py-2 px-6 rounded-lg transition duration-300 transform hover:-translate-y-0.5 hover:shadow-md"
          >
            بحث
          </button>
        </div>
      </div>
    </form>

    <!-- الجدول -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
      <div class="overflow-x-auto table_container">
        <table class="divide-y divide-gray-200 w-full">
          <thead class="bg-blue-800">
            <tr class="text-right text-white text-xs font-medium">
              <th class="px-6 py-3 w-20">#</th>
              <th class="px-6 py-3">موعد الإقلاع</th>
              <th class="px-6 py-3">من</th>
              <th class="px-6 py-3">إلى</th>
              <th class="px-6 py-3">الهاتف</th>
              <th class="px-6 py-3">الحالة</th>
              <th class="px-6 py-3 w-48">العمليات</th>
            </tr>
          </thead>

          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="(flight, index) in flights.data" :key="flight.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 text-sm text-gray-600">
                {{ flights.from + index }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                {{  flight.depart_at  }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-900">
                {{ flight.from_airport }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-900">
                {{ flight.to_airport }}
              </td>

              <td class="px-6 py-4 text-sm text-gray-700">
                {{ flight.phone }}
              </td>

              <td class="px-6 py-4">
                <span class="text-xs px-2 py-1 rounded-md" :class="statusClass(flight.is_active)">
                  {{ statusLabel(flight.is_active) }}
                </span>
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
                        <Link :href="route('Flights.edit', { Flight: flight.id })">
                          <button class="w-full text-right px-4 py-2 hover:bg-gray-100">
                            <fa class="ml-1 text-blue-500" :icon="'edit'" /> تعديل
                          </button>
                        </Link>
                      </li>

                      <li v-if="flight.is_active == 2">
                        <button
                          @click="ToggleActive(flight, 1)"
                          class="w-full text-right px-4 py-2 hover:bg-gray-100 text-green-600"
                        >
                          <fa class="ml-1" icon="toggle-on" /> تفعيل
                        </button>
                      </li>
                      <li v-else>
                        <button
                          @click="ToggleActive(flight, 2)"
                          class="w-full text-right px-4 py-2 hover:bg-gray-100 text-yellow-600"
                        >
                          <fa class="ml-1" icon="toggle-off" /> إلغاء التفعيل
                        </button>
                      </li>

                      <li>
                        <button
                          @click="DeleteFlight(flight)"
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

            <tr v-if="!flights.data?.length">
              <td colspan="7" class="px-6 py-6 text-center text-sm text-gray-500">
                لا توجد بيانات لعرضها
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <Pagination
        :links="flights.links"
        :from="flights.from"
        :to="flights.to"
        :total="flights.total"
        :currentPage="flights.current_page"
        :lastPage="flights.last_page"
      />
    </div>
  </div>
</template>
