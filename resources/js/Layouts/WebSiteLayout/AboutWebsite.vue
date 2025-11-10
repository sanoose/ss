<script setup>
// لا حاجة لاستيراد أي شيء للترجمة - كل شيء بالعربية
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
  <section class="py-16 md:py-24 bg-gradient-to-b from-[#1a1205] to-[#b98a1f]" id="about">
    <div class="container mx-auto px-6">
      <!-- العنوان الرئيسي والخط الذهبي -->
      <div class="text-center mb-12 pt-8">
        <h2 class="text-4xl font-bold text-[#d4a62b] mb-4 drop-shadow-lg">
          عن موقعنا
        </h2>
        <div class="w-24 h-1 bg-[#d4a62b] mx-auto mb-8 rounded-full"></div>
      </div>   
  
      <!-- المحتوى الرئيسي -->
      <div class="max-w-4xl mx-auto text-center">
        <!-- الشعار والعنوان -->
        <h3 class="text-3xl md:text-4xl font-bold text-white mb-8 leading-tight">
          نقدم لكم أفضل رحلات<br>
          <span class="text-[#d4a62b]">الحج والعمرة</span>
        </h3>

        <!-- الوصف -->
        <div class="mb-8">
          <p class="text-xl text-[#cfcfcf] leading-relaxed mb-6">
            نسعى لتقديم تجربة روحانية متكاملة تجمع بين الراحة النفسية والجسدية، 
            مع الالتزام بأعلى معايير الجودة والخدمة في رحلات الحج والعمرة.
          </p>
          
          <p class="text-lg text-[#cfcfcf] leading-relaxed">
            نفتخر بكوننا الوجهة الموثوقة للآلاف من الحجاج والمعتمرين، 
            حيث نضمن لكم رحلة مباركة تليق بزيارة بيت الله الحرام.
          </p>
        </div>

        <!-- المميزات -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
          <div class="bg-[#1a1205]/80 backdrop-blur-sm p-6 rounded-lg border border-[#d4a62b]/30 hover:border-[#d4a62b] transition-all duration-300">
            <div class="w-12 h-12 bg-[#d4a62b] rounded-full flex items-center justify-center mx-auto mb-4">
              <span class="text-black font-bold text-lg">✓</span>
            </div>
            <h4 class="text-[#d4a62b] font-semibold text-lg mb-2">رحلات مضمونة</h4>
            <p class="text-[#cfcfcf] text-sm">برامج شاملة بضمانات كاملة</p>
          </div>

          <div class="bg-[#1a1205]/80 backdrop-blur-sm p-6 rounded-lg border border-[#d4a62b]/30 hover:border-[#d4a62b] transition-all duration-300">
            <div class="w-12 h-12 bg-[#d4a62b] rounded-full flex items-center justify-center mx-auto mb-4">
              <span class="text-black font-bold text-lg">🏨</span>
            </div>
            <h4 class="text-[#d4a62b] font-semibold text-lg mb-2">فنادق فاخرة</h4>
            <p class="text-[#cfcfcf] text-sm">إقامة في أفضل الفنادق القريبة</p>
          </div>

          <div class="bg-[#1a1205]/80 backdrop-blur-sm p-6 rounded-lg border border-[#d4a62b]/30 hover:border-[#d4a62b] transition-all duration-300">
            <div class="w-12 h-12 bg-[#d4a62b] rounded-full flex items-center justify-center mx-auto mb-4">
              <span class="text-black font-bold text-lg">👥</span>
            </div>
            <h4 class="text-[#d4a62b] font-semibold text-lg mb-2">مرشدين متخصصين</h4>
            <p class="text-[#cfcfcf] text-sm">مرافقة مرشدين على أعلى مستوى</p>
          </div>
        </div>

        <!-- إحصائيات -->
        <div class="bg-[#1a1205] border border-[#d4a62b] rounded-xl p-8 shadow-2xl hover:shadow-[#d4a62b]/20 transition-all duration-500 transform hover:-translate-y-2">
          <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center">
              <div class="text-3xl md:text-4xl font-bold text-[#d4a62b] mb-2">+5000</div>
              <div class="text-[#cfcfcf] text-sm">حاج ومعتمر</div>
            </div>
            <div class="text-center">
              <div class="text-3xl md:text-4xl font-bold text-[#d4a62b] mb-2">+50</div>
              <div class="text-[#cfcfcf] text-sm">رحلة ناجحة</div>
            </div>
            <div class="text-center">
              <div class="text-3xl md:text-4xl font-bold text-[#d4a62b] mb-2">+10</div>
              <div class="text-[#cfcfcf] text-sm">سنوات خبرة</div>
            </div>
            <div class="text-center">
              <div class="text-3xl md:text-4xl font-bold text-[#d4a62b] mb-2">98%</div>
              <div class="text-[#cfcfcf] text-sm">رضى العملاء</div>
            </div>
          </div>
        </div>

        <!-- دعوة للعمل -->
        <div class="mt-12">
          <p class="text-xl text-[#d4a62b] font-semibold mb-6">
            انطلق في رحلتك المباركة مع ثقة وطمأنينة
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <button class="bg-[#d4a62b] text-black px-8 py-3 rounded-lg font-semibold hover:bg-[#e3b337] transition-all duration-300 transform hover:scale-105">
          
                     <Link href="#footer">      استفسر عن الرحلات    </Link>
            </button>
            <button class="border-2 border-[#d4a62b] text-[#d4a62b] px-8 py-3 rounded-lg font-semibold hover:bg-[#d4a62b] hover:text-black transition-all duration-300 transform hover:scale-105">
              <Link href="#footer">  اتصل بنا </Link>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
/* تأثيرات إضافية */
.drop-shadow-lg {
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.5));
}

/* تحسينات للشاشات الصغيرة */
@media (max-width: 768px) {
  h2 {
    font-size: 2rem !important;
  }
  
  h3 {
    font-size: 1.75rem !important;
  }
}

/* تأثيرات الحركة */
.transition-all {
  transition: all 0.3s ease;
}

/* تأثير الـ hover على البطاقات */
.bg-\[\#1a1205\]\/80:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(212, 166, 43, 0.2);
}
</style>