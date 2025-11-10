<template>
  <section class="welcome-section" id="WelcomeMessage">
    <div class="container mx-auto px-6 bg-white rounded-2xl shadow-lg border border-gray-200 py-12 relative overflow-hidden">
      <!-- الزخارف -->
      <i class="decoration decoration-1 fas fa-quote-right"></i>
      <i class="decoration decoration-2 fas fa-quote-left"></i>
      
      <!-- العنوان الرئيسي -->
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-blue-900 mb-4">
          {{ $t('welcomeSection.title') }}
        </h2>
        <div class="w-24 h-1 bg-gold mx-auto mb-8"></div>
      </div>

      <!-- المحتوى -->
      <div class="header flex flex-col lg:flex-row justify-center items-center mb-16">
        <!-- الشخص الأول -->
        <div class="image-container mb-12 lg:mb-0 flex-1 min-w-[300px] max-w-[400px]">
          <div class="circle-image mx-auto">
            <img src="/images/welcomemessage/1.jpg" :alt="$t('welcomeSection.person1.name')" class="w-full h-full object-cover">
          </div>
          <div class="person-info mt-6 mx-auto">
            <div class="person-name">{{ $t('welcomeSection.person1.name') }}</div>
            <div class="person-title">{{ $t('welcomeSection.person1.title') }}</div>
          </div>
        </div>
        
        <!-- الفاصل -->
        <div class="divider hidden lg:block mx-8"></div>
        <div class="horizontal-divider lg:hidden w-1 h-8 bg-gradient-to-r from-transparent via-blue-900 to-transparent my-8 mx-auto"></div>
        
        <!-- الشخص الثاني -->
        <div class="image-container flex-1 min-w-[300px] max-w-[400px]">
          <div class="circle-image mx-auto">
            <img src="/images/welcomemessage/2.jpg" :alt="$t('welcomeSection.person2.name')" class="w-full h-full object-cover">
          </div>
          <div class="person-info mt-6 mx-auto">
            <div class="person-name">{{ $t('welcomeSection.person2.name') }}</div>
            <div class="person-title">{{ $t('welcomeSection.person2.title') }}</div>
          </div>
        </div>
      </div>
      
      <!-- الرسالة الترحيبية -->
      <div class="welcome-content text-center">
        <h3 class="greeting text-3xl text-blue-900 font-bold mb-8 pb-4 border-b-2 border-gold inline-block">
          {{ $t('welcomeSection.greeting') }}
        </h3>
        
        <div class="message text-lg text-gray-700 text-justify leading-loose mb-8">
          <p v-for="(paragraph, index) in messageParagraphs" :key="index" class="mb-6">
            {{ paragraph }}
          </p>
        </div>
        
        <div class="date bg-blue-900 text-white py-4 px-8 rounded-xl shadow-lg inline-block transition-all duration-300 hover:scale-105">
          <i class="fas fa-calendar-alt mr-2"></i>
          {{ $t('welcomeSection.meetText') }}
          <span class="gold-text font-bold">{{ $t('welcomeSection.meetDate') }}</span>
        </div>
        
        <!-- تم تغيير text-right إلى text-left -->
        <div class="signature text-blue-900 text-left italic font-semibold mt-8">
          {{ $t('welcomeSection.signature') }}
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

// تقسيم الرسالة إلى فقرات
const messageParagraphs = computed(() => {
  const fullMessage = t('welcomeSection.message')
  return fullMessage.split('\n\n').filter(p => p.trim() !== '')
})
</script>

<style scoped>
.welcome-section {
  padding: 4rem 0;
}

@media (min-width: 768px) {
  .welcome-section {
    padding: 6rem 0;
  }
}

.container {
  max-width: 1200px;
  position: relative;
}

.welcome-content {
  padding: 5%;
}

.bg-gold {
  background-color: #D4AF37;
}

.text-gold {
  color: #D4AF37;
}

.circle-image {
  width: 160px;
  height: 160px;
  border-radius: 50%;
  overflow: hidden;
  border: 4px solid #D4AF37;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.circle-image:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.person-info {
  text-align: center;
  padding: 12px 20px;
  background: linear-gradient(135deg, #0a2e5e 0%, #1a4b8c 100%);
  color: white;
  border-radius: 10px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  min-height: 100px; /* ارتفاع ثابت للخانات */
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.person-name {
  font-weight: bold;
  font-size: 1.1rem;
  margin-bottom: 5px;
  color: #D4AF37;
}

.person-title {
  font-size: 0.9rem;
  line-height: 1.4;
}

.divider {
  height: 200px;
  width: 3px;
  background: linear-gradient(to bottom, transparent 0%, #0a2e5e 15%, #0a2e5e 85%, transparent 100%);
  position: relative;
}

.divider::before {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 15px;
  height: 15px;
  background: #0a2e5e;
  border-radius: 50%;
  box-shadow: 0 0 10px rgba(10, 46, 94, 0.5);
}

.divider::after {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 25px;
  height: 25px;
  border: 2px solid #D4AF37;
  border-radius: 50%;
}

.decoration {
  position: absolute;
  pointer-events: none;
  opacity: 0.1;
  color: #0a2e5e;
  font-size: 5rem;
  z-index: 0;
}

.decoration-1 {
  top: 20px;
  right: 20px;
}

.decoration-2 {
  bottom: 20px;
  left: 20px;
}

.gold-text {
  color: #D4AF37;
}

.horizontal-divider {
  position: relative;
}

.horizontal-divider::before {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 15px;
  height: 15px;
  background: #0a2e5e;
  border-radius: 50%;
  box-shadow: 0 0 10px rgba(10, 46, 94, 0.5);
}

.horizontal-divider::after {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 25px;
  height: 25px;
  border: 2px solid #D4AF37;
  border-radius: 50%;
}
</style>