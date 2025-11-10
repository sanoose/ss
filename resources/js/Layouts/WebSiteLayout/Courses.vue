<script setup>
import { Link } from '@inertiajs/vue3';

import { useI18n } from 'vue-i18n'

const { t , locale  } = useI18n()
 
const props = defineProps({
  users : { type: Array },
  constants: { type: Object }
});
</script>

<template>
  <section class="py-12 md:py-20" id="Courses"  dir = "rtl">
    <div class="container mx-auto px-4">
      <div class="border-2 border-gold-500 rounded-2xl shadow-xl p-6 md:p-10 bg-white">
        <!-- العنوان الرئيسي -->
        <div class="text-center mb-10">
          <h2 class="text-3xl md:text-4xl font-bold text-gold-500 mb-2">
            {{  t('Courses.title')  }}
          </h2>
          <div class="w-20 h-1 bg-gold-500 mx-auto mb-6"></div>
          <p class="text-xl">  {{  t('Courses.sub_title')  }}
              <!-- أبرز المتحدثين والخبراء المشاركين في الملتقى -->
            </p>
        </div>

        <!-- بطاقات المشاركين -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div 
                    v-for="user in users" 
                    :key="user.id"
                    class=" participant_box bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 transition-all duration-300 hover:shadow-lg hover:border-gold-400 flex flex-col items-center text-center p-5 relative group"
                >
                    <!-- شارة ذهبية -->
                    <div class="absolute top-0 right-0   px-3 py-1  text-2xl  font-bold rounded-bl-lg "
                    :class = "user.participant.participant_type  == 1 ?  'text-gold-500': 'text-blue-500' ">
                    <fa icon ="home" class = ''  v-if = "user.participant.participant_type  == 1 "/>       <fa icon ="globe" v-if = "user.participant.participant_type  == 2 " />
     
                    </div>

                    <!-- الصورة الشخصية -->
                    <div class="w-28 h-28 rounded-full overflow-hidden border-3 border-gold-500 mb-3 mt-2 relative ">
                        <img 
                            :src="user.profile_photo_url || '/images/avatar-placeholder.png'" 
                            :alt="`${user.participant.first_name} ${user.participant.last_name}`" 
                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                        >
                    </div>

                    <!-- معلومات المشارك -->
                    <div class="w-full space-y-3 text-right"  >
                        <!-- الاسم -->
                        <div class="flex items-center justify-start">
                            <span class="text-gray-500 ml-2">
                                <fa icon = "user" />
                            </span>
                            <span class="text-gold-600 font-semibold"> {{  t('Courses.name')  }} :</span>
                            <span class="text-gray-700 mr-1">
                                {{ user.participant.first_name }} {{ user.participant.last_name }}
                            </span>
                        </div>
                        
                        <!-- البلد -->
                        <div class="flex items-center justify-start">
                            <span class="text-gray-500 ml-2">
                                                   <fa icon = "map-location" />
                            </span>
                            <span class="text-gold-600 font-semibold">{{  t('Courses.country')  }}  :</span>
                            <span class="text-gray-700 mr-1">
                      
                                    {{   locale == 'ar'    ? user.participant.country?.name_ar :  user.participant.country?.name_en  }}
                            </span>
                        </div>
                        <div class="flex items-center justify-start">
                            <span class="text-gray-500 ml-2">
                                                   <fa icon = "envelope" />
                            </span>
                            <span class="text-gold-600 font-semibold">{{  t('Courses.email')  }}  :</span>
                            <span class="text-gray-700 mr-1">
                                {{ user.email }}
                            </span>
                        </div>
                        
                    <!-- مكان العمل -->
                    <div class="flex items-center justify-start">
                            <span class="text-gray-500 ml-2">
                               <fa icon = "building" />
                            </span>
                            <span class="text-gold-600 font-semibold"> {{  t('Courses.org')  }}  :</span>
                            <span class="text-gray-700 mr-1">
                                {{ user.participant.organization }}
                            </span>
                        </div>

                                   <!-- المهنة -->
                          <div class="flex items-center justify-start">
                            <span class="text-gray-500 ml-2">
                                  <fa icon = "briefcase" />
                            </span>
                            <span class="text-gold-600 font-semibold">{{  t('Courses.job')  }} :</span>
                            <span class="text-gray-700 mr-1">
                                {{ user.participant.job_title }}
                            </span>
                        </div>
                          <div class="flex items-center justify-start">
                            <span class="text-gray-500 ml-2">
                                  <!-- <fa icon = "circle-check" /> -->
                                  <fa icon = "th-large" />
                            </span>

                            <span class="text-gold-600 font-semibold">  {{  t('Courses.type')  }} :</span>
                            <span class="text-gray-700 mr-1">
                                {{   t(`Courses.attendance_type.${user.participant.attendance_type}`)   }} 
                            </span>
                        </div>
                    </div>

                    <!-- خط فاصل ذهبي -->
                    <div class="w-full h-px bg-gradient-to-r from-transparent via-gold-400 to-transparent my-3"></div>
 
        
                </div>
        </div>

        <!-- زر عرض الكل -->
        <div class="text-center mt-10">
            <Link :href = "route('Participants.AllParticipants' , {attendance_type : '2'})">
          <button class="bg-gold-500 hover:bg-gold-600 text-white font-medium py-2 px-6 rounded-full text-base transition-all duration-300 inline-flex items-center">
                {{  t('Courses.show')  }}     <fa icon ="users"  class="w-6 h-6 inline-block" />
          </button>
        </Link>
        </div>
      </div>
    </div>
  </section>
</template>

<style>
/* تعريف الألوان */
.bg-gold-500 { background-color: #D4AF37; }
.bg-gold-400 { background-color: #e5c563; }
.bg-gold-600 { background-color: #c9a227; }
.border-gold-500 { border-color: #D4AF37; }
.border-gold-400 { border-color: #e5c563; }
.text-gold-500 { color: #D4AF37; }
.text-gold-600 { color: #c9a227; }
.hover\:bg-gold-600:hover { background-color: #c9a227; }
.hover\:border-gold-400:hover { border-color: #e5c563; }

/* تأثيرات الحركة */
.transition-all {
  transition: all 0.3s ease;
}

/* تأثير رفع البطاقة */
.group:hover {
  transform: translateY(-3px);
}

/* ظل للبطاقات */
.shadow-md {
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}
.hover\:shadow-lg:hover {
  box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
}
</style>