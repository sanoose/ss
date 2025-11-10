<script setup>
import { ref } from "vue";
import { router } from '@inertiajs/vue3'

let is_loading = ref(false);
router.on("start", () => {
  is_loading.value = true;
});
router.on("finish", () => {
  is_loading.value = false;
});
</script>

<template>
  <transition
    name="fade"
    :duration="{ enter: 500, leave: 800 }"
    v-if="is_loading"
  >
    <div class="loader-overlay">
      <div class="loader-container">
        <div class="loader-content">
          <span class="loader"></span>
          <h3 class="loader-text">... الرجاء الإنتظار</h3>
        </div>
      </div>
    </div>
  </transition>
</template>

<style scoped>
/* تأثيرات الانتقال */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.5s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

/* تصميم اللودر المعدل */
.loader-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, rgba(26, 18, 5, 0.9) 0%, rgba(185, 138, 31, 0.8) 100%);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
  backdrop-filter: blur(5px);
}

.loader-container {
  background: linear-gradient(145deg, #1a1205 0%, #2a1d0a 100%);
  padding: 2.5rem 3rem;
  border-radius: 16px;
  box-shadow: 
    0 10px 30px rgba(212, 166, 43, 0.3),
    0 0 0 1px rgba(212, 166, 43, 0.2),
    inset 0 1px 0 rgba(255, 255, 255, 0.1);
  text-align: center;
  max-width: 90%;
  width: 320px;
  border: 1px solid rgba(212, 166, 43, 0.3);
}

.loader-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1.5rem;
}

.loader {
  width: 60px;
  height: 60px;
  border: 3px solid rgba(212, 166, 43, 0.2);
  border-top: 3px solid #d4a62b;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  box-shadow: 0 0 15px rgba(212, 166, 43, 0.3);
}

.loader-text {
  color: #d4a62b;
  font-size: 1.2rem;
  margin: 0;
  font-weight: 600;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
  letter-spacing: 0.5px;
}

@keyframes spin {
  0% { 
    transform: rotate(0deg); 
    border-top-color: #d4a62b;
    box-shadow: 0 0 15px rgba(212, 166, 43, 0.3);
  }
  50% { 
    border-top-color: #e3b337;
    box-shadow: 0 0 20px rgba(227, 179, 55, 0.5);
  }
  100% { 
    transform: rotate(360deg); 
    border-top-color: #d4a62b;
    box-shadow: 0 0 15px rgba(212, 166, 43, 0.3);
  }
}

/* تأثير نبض إضافي للنص */
.loader-text {
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.7;
  }
}

/* تأثيرات إضافية للخلفية */
.loader-overlay::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: radial-gradient(circle at center, rgba(212, 166, 43, 0.1) 0%, transparent 70%);
  animation: backgroundPulse 3s ease-in-out infinite;
}

@keyframes backgroundPulse {
  0%, 100% {
    opacity: 0.5;
  }
  50% {
    opacity: 0.8;
  }
}
</style>