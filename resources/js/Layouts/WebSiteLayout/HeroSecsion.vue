<script setup>
import { ref, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'

const currentImageIndex = ref(0)
const images = [
  '/storage/website/1.png',
  '/storage/website/2.png',
  '/storage/website/3.png',
  '/storage/website/4.png',
  '/storage/website/5.png'
]

// تبديل الصور كل 5 ثواني
onMounted(() => {
  setInterval(() => {
    currentImageIndex.value = (currentImageIndex.value + 1) % images.length
  }, 5000)
})
</script>

<template>
  <section class="relative h-screen overflow-hidden">
    <!-- خلفية متغيرة للصور -->
    <div class="absolute inset-0 transition-all duration-1000 ease-in-out">
      <img 
        v-for="(image, index) in images" 
        :key="index"
        :src="image" 
        :alt="`خلفية الحج والعمرة ${index + 1}`"
        class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000"
        :class="index === currentImageIndex ? 'opacity-100' : 'opacity-0'"
      />
    </div>

    <!-- طبقة تدرج لوني فوق الصور -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1a1205]/80 via-[#b98a1f]/60 to-[#e3b337]/40"></div>



    <!-- المحتوى -->
    <div class="relative z-10 h-full flex items-center justify-center text-center px-6">
      <div class="max-w-4xl mx-auto  hero-content">
        <!-- العنوان الرئيسي -->
        <h1 class="text-4xl md:text-6xl font-bold mb-6 text-[#d4a62b] drop-shadow-lg">
          رحلات الحج والعمرة
        </h1>

        <!-- الوصف -->
        <p class="text-xl md:text-2xl mb-8 text-[#ffffff] drop-shadow-md leading-relaxed">
          نساعدك في رحلتك المباركة إلى بيت الله الحرام<br>
          بأفضل الخدمات وأعلى معايير الجودة
        </p>

        <!-- الأزرار -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
          <!-- زر عرض الرحلات -->
          <Link 
            :href="'#companies'" 
            class="bg-[#d4a62b] text-black px-8 py-4 rounded-lg text-lg font-semibold hover:bg-[#e3b337] transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl"
          >
           الشركات
          </Link>

          <!-- زر الاستفسار -->
          <Link 
            :href="'#footer'" 
            class="border-2 border-[#d4a62b] text-[#d4a62b] px-8 py-4 rounded-lg text-lg font-semibold hover:bg-[#d4a62b] hover:text-black transition-all duration-300 transform hover:scale-105"
          >
            استفسر الآن
          </Link>
        </div>

        <!-- المميزات السريعة -->
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 text-[#cfcfcf]">
          <div class="flex items-center justify-center space-x-2 rtl:space-x-reverse">
            <div class="w-3 h-3 bg-[#d4a62b] rounded-full"></div>
            <span>رحلات مضمونة</span>
          </div>
          <div class="flex items-center justify-center space-x-2 rtl:space-x-reverse">
            <div class="w-3 h-3 bg-[#d4a62b] rounded-full"></div>
            <span>فنادق فاخرة</span>
          </div>
          <div class="flex items-center justify-center space-x-2 rtl:space-x-reverse">
            <div class="w-3 h-3 bg-[#d4a62b] rounded-full"></div>
            <span>دعم متواصل</span>
          </div>
        </div>
      </div>
    </div>

    <!-- مؤشر الصور -->
    <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 z-10 flex space-x-2 rtl:space-x-reverse">
      <button 
        v-for="(_, index) in images" 
        :key="index"
        class="w-3 h-3 rounded-full transition-all duration-300"
        :class="index === currentImageIndex ? 'bg-[#d4a62b]' : 'bg-white/50'"
        @click="currentImageIndex = index"
      ></button>
    </div>

    <!-- زر التمرير للأسفل -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-10 animate-bounce">
      <div class="w-6 h-10 border-2 border-[#d4a62b] rounded-full flex justify-center">
        <div class="w-1 h-3 bg-[#d4a62b] rounded-full mt-2"></div>
      </div>
    </div>
  </section>
</template>

<style scoped>
/* تأثيرات سلسة للصور */
img {
  transition: opacity 1s ease-in-out;
}

/* تأثيرات النص */
.drop-shadow-lg {
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.5));
}

.drop-shadow-md {
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
}

/* تأثيرات الحركة */
@keyframes bounce {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}

.animate-bounce {
  animation: bounce 2s infinite;
}

/* تحسينات للشاشات الصغيرة */
@media (max-width: 768px) {
  h1 {
    font-size: 2.5rem;
  }
  
  p {
    font-size: 1.1rem;
  }
}


    .hero-content {
      background: #0000008c;
    padding: 30px;
    border-radius: 20px;
    }

</style>