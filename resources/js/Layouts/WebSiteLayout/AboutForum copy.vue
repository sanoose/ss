<script setup>
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

</script>

<template>
  <section class="py-16 md:py-24" id="AboutForum">
    <div class="container mx-auto px-6 bg-white">
      <!-- العنوان الرئيسي والخط الأصفر -->
      <div style="text-align: center; margin-bottom: 3rem; padding-top: 2.5rem;">
        <h2 style="font-size: 2.25rem; font-weight: 700; color: #111827; margin-bottom: 0.75rem;">
          {{ t('aboutForum.title') }}
        </h2>
        <div style="width: 6rem; height: 0.25rem; background: #D4AF37; margin: 0 auto 2rem;"></div>
      </div>   
  
      <!-- المحتوى -->
      <div style="padding-bottom: 3rem; text-align: center;">
        <h3 style="font-size: 1.875rem; font-weight: 700; color: #0A2E5A; margin-bottom: 1.5rem; line-height: 1.25;">
          {{ t('aboutForum.mainHeading') }}<br>
          <span style="color: #D4AF37;">{{ t('aboutForum.slogan') }}</span>
        </h3>

        <div style="margin-bottom: 2rem;">
          <p style="font-size: 1.25rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">
            {{ t('aboutForum.patronage') }}
          </p>
          <div style="width: 8rem; height: 0.125rem; background: #D4AF37; margin: 1rem auto;"></div>
          <p style="font-size: 1.125rem; color: #4B5563;">
            {{ t('aboutForum.organizers') }}
          </p>
        </div>

        <div style="color: black; display: inline-block; padding: 0.75rem 1.5rem; border-radius: 0.5rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); transition: all 0.3s ease;">
          <p style="font-size: 1.25rem; font-weight: 700;">
            {{ t('aboutForum.venue') }}
          </p>
          <p style="font-size: 1.125rem;">
            {{ t('aboutForum.date') }}
          </p>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
/* تأثيرات الحركة */
div[style*="background: #0A2E5A"]:hover {
  transform: translateY(-2px);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

/* التجاوب مع أحجام الشاشات */
@media (min-width: 768px) {
  section {
    padding: 6rem 0 !important;
  }
  
  h2 {
    font-size: 3rem !important;
  }
  
  h3 {
    font-size: 2.25rem !important;
  }
}
</style>