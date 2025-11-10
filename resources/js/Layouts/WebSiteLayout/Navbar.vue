<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3'

const page = usePage()

const props = defineProps({
  user: Object,
  constants: Object
})

const isMainMenuOpen = ref(false)

const toggleMainMenu = () => {
  isMainMenuOpen.value = !isMainMenuOpen.value
}

const isCurrentUrl = (url) => {
  return page.url === url
}

// روابط القائمة - ثابتة بالعربية فقط
const menuItems = computed(() => {
  const items = [
    { label: 'الرئيسية', href: '/' },
    { label: 'عن الموقع', href: '/#about' },
    { label: 'رحلات الحج', href: '/#hajj' },
    { label: 'رحلات العمرة', href: '/#umrah' },
    { label: 'الفنادق', href: '/#hotels' },
    { label: 'الخدمات', href: '/#services' },
    { label: 'اتصل بنا', href: '/#contact' }
  ]

  if (props.user) { 
    items.push( 
      { label: 'لوحة التحكم', href: route('Dashboard') }
    )
  } else {
    items.push(
      { label: 'تسجيل الدخول', href: route('login') },
 
    )
  }

  return items
})
</script>

<template>
  <nav class="fixed top-0 left-0 right-0 z-50 w-full border-b border-[#d4a62b]/30 shadow-lg bg-gradient-to-b from-[#1a1205] to-[#b98a1f]" dir="rtl">
    
    <div class="max-w-7xl mx-auto px-4 py-3 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between  h-16 gap-2 flex-row-reverse">
        
        <div class="flex items-center justify-between  h-16 gap-2 flex-row-reverse">
          <!-- الشعار -->
              <div class="flex-shrink-0">
                <Link href="/" class="flex items-center">
                  <img src="/storage/logo/logo.png" alt="موقع الحج والعمرة" class="h-10 w-auto">
                </Link>
              </div>

                      <!-- القسم الأيسر -->
              <div class="flex items-center space-x-2 rtl:space-x-reverse">
                
                <!-- زر التسجيل/الملف الشخصي -->
                <Link v-if="!user" :href="route('login')" 
                      class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-[#1a1205] border border-[#d4a62b] rounded-md hover:bg-[#d4a62b] hover:text-black transition-all duration-300">
                   تسجيل الدخول
                  <fa icon="arrow-right" class="h-3 w-3 mr-2" />
                </Link>

                <Link v-else :href="route('Dashboard')" 
                      class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-[#1a1205] border border-[#d4a62b] rounded-md hover:bg-[#d4a62b] hover:text-black transition-all duration-300">
                  لوحة التحكم
                  <fa icon="user" class="h-3 w-3 mr-2" />
                </Link>

                <!-- زر القائمة في الموبايل -->
                <button @click="toggleMainMenu" type="button" 
                        class="inline-flex items-center justify-center p-2 rounded-md text-xl text-white bg-[#1a1205] border border-[#d4a62b] hover:bg-[#d4a62b] hover:text-black md:hidden transition-all duration-300">
                  <span class="sr-only">فتح القائمة</span>
                  <fa icon="bars" class="h-4 w-4" />
                </button>
              </div>
        </div>
    
        
 
        <!-- القائمة الرئيسية (ديسكتوب) -->
        <div class="hidden md:flex items-center space-x-1 rtl:space-x-reverse">
          <Link v-for="item in menuItems" :key="item.label" 
            :href="item.href"
            class="px-3 py-2 text-sm font-medium transition-all duration-300 whitespace-nowrap"
            :class="[
              isCurrentUrl(item.href) 
                ? 'text-white bg-[#1a1205] border border-[#d4a62b] rounded-md' 
                : 'text-[#ffffff] hover:text-white hover:bg-[#1a1205] hover:border hover:border-[#d4a62b] hover:rounded-md',
            ]"
            :method="item.method || 'get'">
            {{ item.label }}
          </Link>
        </div>
      </div>
    </div>

    <!-- القائمة في الموبايل -->
    <div :class="['md:hidden', isMainMenuOpen ? 'block' : 'hidden']">
      <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-gradient-to-b from-[#1a1205] to-[#b98a1f] border-t border-[#d4a62b]/30">
        <Link v-for="item in menuItems" :key="item.label" :href="item.href"
          class="block px-3 py-2 rounded-md text-base font-medium transition-all duration-300"
          :class="isCurrentUrl(item.href) 
            ? 'bg-[#d4a62b] text-black border border-[#1a1205]' 
            : 'text-white bg-[#1a1205] border border-[#d4a62b] hover:bg-[#d4a62b] hover:text-black'"
          :method="item.method || 'get'"
          @click="isMainMenuOpen = false">
          {{ item.label }}
        </Link>
      </div>
    </div>
  </nav>
</template>

<style scoped>
nav {
  background: linear-gradient(135deg, #1a1205 0%, #b98a1f 50%, #e3b337 100%);
}

/* تأثيرات للشعار */
img {
  /* filter: brightness(0) invert(1); */
  border-radius:  15px;
}

/* تأثير تألق للروابط */
.hover-glow:hover {
  box-shadow: 0 0 15px rgba(212, 166, 43, 0.5);
}
</style>