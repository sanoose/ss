<script setup>
import AgendaLayout from './AgendaLayout.vue';


</script>

<template>
    <section class="py-16 md:py-24  "  z-index="10" id="Agenda" >
      <div class="container mx-auto px-6">
        <!-- مربع محيط بالقسم مع شادو مميز -->
        <div class="border-2 border-[#D4AF37] rounded-2xl shadow-2xl p-8 md:p-12 bg-white">
            <AgendaLayout />
        </div>
      </div>
    </section>
  </template>
 
  
  <style scoped>
  /* تأثيرات الحركة للبطاقات */
  .transition-all {
    transition: all 0.3s ease;
  }
  
  /* تحسين مظهر النقاط الذهبية */
  li {
    position: relative;
  }
  </style>