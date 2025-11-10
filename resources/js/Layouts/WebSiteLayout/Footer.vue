<template>
  <footer class="bg-gradient-to-t from-[#1a1205] to-[#b98a1f] text-white py-12 border-t border-[#d4a62b]/30" id="footer"> 
    <div class="container mx-auto px-6">
      <div class="flex flex-col items-center text-center space-y-8">
        <!-- الشعار -->
        <img src="/storage/logo/logo.png" alt="موقع الحج والعمرة" class="h-28  filter brightness(0) invert(1)">
        <!-- معلومات الاتصال -->
        <div class="flex flex-col sm:flex-row gap-6 text-lg" dir="ltr">
          <!-- رقم السعودية --> 
          <a 
            href="https://wa.me/966536690317" 
            target="_blank"
            class="flex items-center justify-center hover:text-[#d4a62b] transition-colors text-[#ffffff]"
          >
            <span>+966 53 669 0317</span> &nbsp;
            <fa :icon="['fas', 'mobile-retro']" class="mr-2 text-[#d4a62b]" />
          </a>

          <!-- البريد الإلكتروني -->
          <a 
            href="mailto:support@hajj-umrah.com"
            class="flex items-center justify-center hover:text-[#d4a62b] transition-colors text-[#ffffff]"
          >
            <span>support@hajj-umrah.com</span> &nbsp;
            <fa :icon="['fas', 'envelope']" class="mr-2 text-[#d4a62b]" />
          </a>
        </div>
          
        <!-- روابط التنقل -->
        <div class="flex flex-wrap justify-center gap-x-6 gap-y-3 text-[#cfcfcf]">
          <Link href="/#about" class="hover:text-[#d4a62b] transition-colors">
            عن الموقع
          </Link>
          <Link href="/#hajj" class="hover:text-[#d4a62b] transition-colors">
            رحلات الحج
          </Link>
          <Link href="/#umrah" class="hover:text-[#d4a62b] transition-colors">
            رحلات العمرة
          </Link>
          <Link href="/#hotels" class="hover:text-[#d4a62b] transition-colors">
            الفنادق
          </Link>
          <Link href="/#services" class="hover:text-[#d4a62b] transition-colors">
            الخدمات
          </Link>
          <Link href="/#contact" class="hover:text-[#d4a62b] transition-colors">
            اتصل بنا
          </Link>
          <Link :href="route('register')" class="hover:text-[#d4a62b] transition-colors">
            إنشاء حساب
          </Link>
          <Link :href="route('login')" class="hover:text-[#d4a62b] transition-colors">
            تسجيل الدخول
          </Link>
        </div>

        <!-- وسائل التواصل الاجتماعي -->
        <div class="flex space-x-6 rtl:space-x-reverse">
          <!-- تويتر -->
          <a href="#" class="text-[#1DA1F2] hover:scale-110 transition-transform hover:text-[#d4a62b]">
            <fa :icon="['fab', 'twitter']" class="h-6 w-6" />
          </a>
          
          <!-- فيسبوك -->
          <a href="#" class="text-[#1877F2] hover:scale-110 transition-transform hover:text-[#d4a62b]">
            <fa :icon="['fab', 'facebook-f']" class="h-6 w-6" />
          </a>
          
          <!-- انستجرام -->
          <a href="#" class="text-[#E4405F] hover:scale-110 transition-transform hover:text-[#d4a62b]">
            <fa :icon="['fab', 'instagram']" class="h-6 w-6" />
          </a>
          
          <!-- يوتيوب -->
          <a href="#" class="text-[#FF0000] hover:scale-110 transition-transform hover:text-[#d4a62b]">
            <fa :icon="['fab', 'youtube']" class="h-6 w-6" />
          </a>

          <!-- واتساب -->
          <a href="https://wa.me/966536690317" class="text-[#25D366] hover:scale-110 transition-transform hover:text-[#d4a62b]">
            <fa :icon="['fab', 'whatsapp']" class="h-6 w-6" />
          </a>
        </div>

        <!-- حقوق النشر -->
        <p class="text-[#cfcfcf] text-sm">
          © 2024 موقع الحج والعمرة. جميع الحقوق محفوظة.
        </p>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<style scoped>
footer {
  background: linear-gradient(to top, #1a1205 0%, #b98a1f 50%, #e3b337 100%);
}

/* تأثيرات إضافية للأيقونات */
.fa-mobile-retro, .fa-envelope {
  transition: transform 0.3s ease;
}
.flex:hover .fa-mobile-retro, .flex:hover .fa-envelope {
  transform: rotate(5deg);
}

/* تأثير تألق للأيقونات */
.fab {
  filter: drop-shadow(0 0 8px rgba(212, 166, 43, 0.3));
}

img {
    border-radius: 20px;
}
</style>