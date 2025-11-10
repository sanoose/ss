<script setup>
import { useI18n } from 'vue-i18n';
const { t } = useI18n();

// Scroll effects remain the same as in your original code
</script>

<template>
  <div class="program-container">
    <div class="program-header">
      <h1 class="program-title">
        <i class="fas fa-calendar-alt"></i> {{ t('agenda.title') }}
      </h1>
    </div>

    <div class="program-actions">
      <a href="/pdf/pdf1.pdf" download class="btn btn-primary" target="_blank">
        <i class="fas fa-download"></i> {{ t('agenda.download') }}
      </a>
    </div>

    <div class="program-schedule">
      <!-- Day 1 -->
      <div class="day-card">
        <div class="day-header">
          <i class="fas fa-calendar-day"></i>
          <span>{{ t('agenda.day1') }}</span>
        </div>

        <div class="sessions-container">
          <!-- Registration Session -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>8:30 - 9:30</span>
            </div>
            <div class="session-details">
              <div class="special-session register-session">
                <i class="fas fa-user-plus"></i>
                <span>{{ t('agenda.sessions.registration') }}</span>
              </div>
            </div>
          </div>

          <!-- Opening Session -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>9:30 - 10:30</span>
            </div>
            <div class="session-details">
              <h3 class="session-title">
                <i class="fas fa-microphone"></i> {{ t('agenda.sessions.opening') }}
              </h3>
              <span class="session-type">{{ t('agenda.sessionTypes.general') }}</span>
              <div class="session-content">
                <ul>
                  <li><i class="fas fa-book-quran" style="margin-left: 5px; color: var(--primary-color);"></i> {{ t('agenda.openingItems.quran') }}</li>
                  <li>{{ t('agenda.openingItems.libyanUnion') }}</li>
                  <li>{{ t('agenda.openingItems.supervision') }}</li>
                  <li>{{ t('agenda.openingItems.sudan') }}</li>
                  <li>{{ t('agenda.openingItems.arabUnion') }}</li>
                  <li>{{ t('agenda.openingItems.worldTakaful') }}</li>
                  <li>{{ t('agenda.openingItems.president') }}</li>
                  <li>{{ t('agenda.openingItems.minister') }}</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Break -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>10:30 - 11:00</span>
            </div>
            <div class="session-details">
              <div class="special-session break-session">
                <i class="fas fa-coffee"></i>
                <span>{{ t('agenda.sessions.break') }}</span>
              </div>
            </div>
          </div>

          <!-- Session 1 -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>11:00 - 11:40</span>
            </div>
            <div class="session-details">
              <h3 class="session-title">
                <i class="fas fa-chalkboard-teacher"></i> {{ t('agenda.sessions.session1') }}
              </h3>
              <span class="session-type">{{ t('agenda.sessionTypes.scientific') }}</span>
              <div class="speaker-info">
                <i class="fas fa-user-tie"></i>
                <span>{{ t('agenda.speakers.presenter') }} {{ t('agenda.speakers.profMohammed') }}</span>
              </div>
              <div class="session-content">
                <p>{{ t('agenda.papers.takafulPractices') }}</p>
              </div>
            </div>
          </div>

          <!-- Discussion -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>11:40 - 12:00</span>
            </div>
            <div class="session-details">
              <div class="special-session discussion-session">
                <i class="fas fa-comments"></i>
                <span>{{ t('agenda.sessions.discussion') }}</span>
              </div>
            </div>
          </div>

          <!-- Session 2 -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>12:00 - 12:40</span>
            </div>
            <div class="session-details">
              <h3 class="session-title">
                <i class="fas fa-chalkboard-teacher"></i> {{ t('agenda.sessions.session2') }}
              </h3>
              <span class="session-type">{{ t('agenda.sessionTypes.scientific') }}</span>
              <div class="speaker-info">
                <i class="fas fa-user-tie"></i>
                <span> {{   t('agenda.speakers.presenter')    }} {{    t('agenda.speakers.drAbdulaziz') }}</span>
              </div>
              <div class="session-content">
                <p>{{ t('agenda.papers.shariaSupervision') }}</p>
              </div>
            </div>

            
          </div>

                    <!-- Discussion -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>12:40 - 13:00</span>
            </div>
            <div class="session-details">
              <div class="special-session discussion-session">
                <i class="fas fa-comments"></i>
                <span>{{ t('agenda.sessions.discussion') }}</span>
              </div>
            </div>
          </div>


                    <!-- Session  3 -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>13:00 - 13:20</span>
            </div>
            <div class="session-details">
              <h3 class="session-title">
                <i class="fas fa-chalkboard-teacher"></i> {{ t('agenda.sessions.session3') }}
              </h3>
              <span class="session-type">{{ t('agenda.sessionTypes.scientific') }}</span>
              <div class="speaker-info">
                <i class="fas fa-user-tie"></i>
                <span>{{   t('agenda.speakers.presenter')    }} {{ t('agenda.speakers.hossam') }}</span>
              </div>
              <div class="session-content">
                <p>{{ t('agenda.papers.insuranceSupervision') }}</p>
              </div>
            </div>

            
          </div>

          <!-- Discussion -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>13:20 - 13:40</span>
            </div>
            <div class="session-details">
              <div class="special-session discussion-session">
                <i class="fas fa-comments"></i>
                <span>{{ t('agenda.sessions.discussion') }}</span>
              </div>
            </div>
          </div>

          <!-- Prayer + Meal -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>13:40 - 15:00</span>
            </div>
            <div class="session-details">
              <div class="special-session prayer-meal">
                <i class="fas fa-utensils"></i>
                <span>{{ t('agenda.sessions.prayerMeal') }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Day 2 -->
      <div class="day-card">
        <div class="day-header">
          <i class="fas fa-calendar-day"></i>
          <span>{{ t('agenda.day2') }}</span>
        </div>

        <div class="sessions-container">
          <!-- Session 1 -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>9:00 - 9:40</span>
            </div>
            <div class="session-details">
              <h3 class="session-title">
                <i class="fas fa-chalkboard-teacher"></i> {{ t('agenda.sessions.session1') }}
              </h3>
              <span class="session-type">{{ t('agenda.sessionTypes.scientific') }}</span>
              <div class="speaker-info">
                <i class="fas fa-user-tie"></i>
                <span>{{ t('agenda.speakers.presenter') }} {{ t('agenda.speakers.salah') }}</span>
              </div>
              <div class="session-content">
                <p>{{ t('agenda.papers.countryModels') }}</p>
              </div>
            </div>
          </div>
          
          <!-- Discussion -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>9:40 - 10:00</span>
            </div>
            <div class="session-details">
              <div class="special-session discussion-session">
                <i class="fas fa-comments"></i>
                <span>{{ t('agenda.sessions.discussion') }}</span>
              </div>
            </div>
          </div>

          <!-- Session 2 -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>10:00 - 10:40</span>
            </div>
            <div class="session-details">
              <h3 class="session-title">
                <i class="fas fa-chalkboard-teacher"></i> {{ t('agenda.sessions.session2') }}
              </h3>
              <span class="session-type">{{ t('agenda.sessionTypes.scientific') }}</span>
              <div class="speaker-info">
                <i class="fas fa-user-tie"></i>
                <span>{{ t('agenda.speakers.presenter') }} {{ t('agenda.speakers.younes') }}</span>
              </div>
              <div class="session-content">
                <p>{{ t('agenda.papers.investmentFactors') }}</p>
              </div>
            </div>
          </div>

          <!-- Discussion -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>10:40 - 11:00</span>
            </div>
            <div class="session-details">
              <div class="special-session discussion-session">
                <i class="fas fa-comments"></i>
                <span>{{ t('agenda.sessions.discussion') }}</span>
              </div>
            </div>
          </div>

          <!-- Break -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>11:00 - 11:30</span>
            </div>
            <div class="session-details">
              <div class="special-session break-session">
                <i class="fas fa-coffee"></i>
                <span>{{ t('agenda.sessions.break') }}</span>
              </div>
            </div>
          </div>

          <!-- Session 3 -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>11:30 - 12:10</span>
            </div>
            <div class="session-details">
              <h3 class="session-title">
                <i class="fas fa-chalkboard-teacher"></i> {{ t('agenda.sessions.session3') }}
              </h3>
              <span class="session-type">{{ t('agenda.sessionTypes.scientific') }}</span>
              <div class="speaker-info">
                <i class="fas fa-user-tie"></i>
                <span>{{ t('agenda.speakers.presenter') }} {{ t('agenda.speakers.youssef') }}</span>
              </div>
              <div class="session-content">
                <p>{{ t('agenda.papers.retakaful') }}</p>
              </div>
            </div>
          </div>

          <!-- Discussion -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>12:10 - 12:30</span>
            </div>
            <div class="session-details">
              <div class="special-session discussion-session">
                <i class="fas fa-comments"></i>
                <span>{{ t('agenda.sessions.discussion') }}</span>
              </div>
            </div>
          </div>

          <!-- Closing Session -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>12:30 - 13:30</span>
            </div>
            <div class="session-details">
              <h3 class="session-title">
                <i class="fas fa-award"></i> {{ t('agenda.sessions.closing') }}
              </h3>
              <div class="session-content">
                <ul>
                  <li>{{ t('agenda.closingItems.recommendations') }}</li>
                  <li>{{ t('agenda.closingItems.honoring') }}</li>
                  <li>{{ t('agenda.closingItems.certificates') }}</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Prayer + Meal -->
          <div class="session-item">
            <div class="session-time">
              <i class="fas fa-clock"></i>
              <span>13:30 - 15:00</span>
            </div>
            <div class="session-details">
              <div class="special-session prayer-meal">
                <i class="fas fa-utensils"></i>
                <span>{{ t('agenda.sessions.prayerMeal') }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>


 
<style scoped>
                :root {
                  --primary-color: #2c5f8b;
                  --secondary-color: #f4b350;
                  --accent-color: #e74c3c;
                  --light-color: #f8f9fa;
                  --dark-color: #2c3e50;
                  --text-color: #333;
                  --border-radius: 12px;
                  --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                  --transition: all 0.3s ease;
                }

                * {
                  box-sizing: border-box;
                  margin: 0;
                  padding: 0;
                }

                body {
                  font-family: 'Tajawal', sans-serif;
                  background-color: #f5f7fa;
                  padding: 20px;
                  color: var(--text-color);
                  line-height: 1.6;
                }

                .program-container {
                  max-width: 1200px;
                  margin: 0 auto;
                }

                .program-header {
                  text-align: center;
                  margin-bottom: 30px;
                  position: relative;
                }

                .program-title {
                  color: var(--primary-color);
                  font-size: 2.2rem;
                  font-weight: 700;
                  margin-bottom: 15px;
                  display: inline-block;
                  position: relative;
                }

                .program-title::after {
                  content: "";
                  position: absolute;
                  bottom: -10px;
                  right: 50%;
                  transform: translateX(50%);
                  width: 100px;
                  height: 4px;
                  background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
                  border-radius: 2px;
                }

                .program-actions {
                  display: flex;
                  justify-content: center;
                  gap: 15px;
                  margin-bottom: 25px;
                }

                .btn {
                  padding: 12px 25px;
                  border-radius: 30px;
                  border: none;
                  font-weight: 600;
                  cursor: pointer;
                  transition: var(--transition);
                  display: flex;
                  align-items: center;
                  gap: 8px;
                  font-family: 'Tajawal', sans-serif;
                  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                }

                .btn-primary {
                  background-color: var(--primary-color);
                  color: white;
                }

                .btn-primary:hover {
                  background-color: #1b3f61;
                  transform: translateY(-3px);
                  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
                }

                .btn-secondary {
                  background-color: var(--secondary-color);
                  color: white;
                }

                .btn-secondary:hover {
                  background-color: #e09e3d;
                  transform: translateY(-3px);
                  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
                }

                /* نظام البطاقات */
                .program-schedule {
                  display: grid;
                  grid-template-columns: 1fr;
                  gap: 20px;
                }

                .day-card {
                  background: white;
                  border-radius: var(--border-radius);
                  overflow: hidden;
                  box-shadow: var(--box-shadow);
                  transition: var(--transition);
                }

                .day-card:hover {
                  transform: translateY(-5px);
                  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
                }

                .day-header {
                  background-color: var(--primary-color);
                  color: white;
                  padding: 15px 25px;
                  font-weight: 700;
                  font-size: 1.3rem;
                  display: flex;
                  align-items: center;
                  gap: 10px;
                }

                .day-header i {
                  font-size: 1.2rem;
                }

                .sessions-container {
                  padding: 0;
                }

                .session-item {
                  display: grid;
                  grid-template-columns: 150px 1fr;
                  border-bottom: 1px solid #eee;
                  transition: var(--transition);
                }

                .session-item:last-child {
                  border-bottom: none;
                }

                .session-item:hover {
                  background-color: rgba(244, 179, 80, 0.08);
                }

                .session-time {
                  padding: 20px;
                  background-color: rgba(244, 179, 80, 0.08);
                  border-right: 2px solid rgba(244, 179, 80, 0.3);
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  flex-direction: column;
                  gap: 5px;
                  font-weight: 600;
                  color: var(--primary-color);
                  text-align: center;
                }

                .session-time i {
                  color: var(--secondary-color);
                  font-size: 1.1rem;
                }

                .session-details {
                  padding: 20px;
                }

                .session-title {
                  display: flex;
                  align-items: center;
                  gap: 10px;
                  font-size: 1.2rem;
                  font-weight: 700;
                  color: var(--primary-color);
                  margin-bottom: 10px;
                }

                .session-title i {
                  color: var(--secondary-color);
                }

                .session-type {
                  display: inline-block;
                  padding: 5px 12px;
                  border-radius: 20px;
                  font-size: 0.85rem;
                  font-weight: 600;
                  margin-bottom: 12px;
                  background-color: var(--secondary-color);
                  color: white;
                }

                .session-content {
                  margin-top: 10px;
                }

                .session-content ul {
                  padding-right: 20px;
                  list-style-type: none;
                }

                .session-content li {
                  margin-bottom: 8px;
                  position: relative;
                  padding-right: 25px;
                }

                .session-content li::before {
                  content: "\f054";
                  font-family: "Font Awesome 6 Free";
                  font-weight: 900;
                  color: var(--secondary-color);
                  position: absolute;
                  right: 0;
                  top: 3px;
                  font-size: 12px;
                }

                .speaker-info {
                  background-color: rgba(244, 179, 80, 0.1);
                  padding: 10px 15px;
                  border-radius: 6px;
                  margin: 12px 0;
                  border-right: 3px solid var(--secondary-color);
                  display: flex;
                  align-items: center;
                  gap: 8px;
                }

                .speaker-info i {
                  color: var(--primary-color);
                }

                .special-session {
                  display: flex;
                  align-items: center;
                  gap: 10px;
                  font-weight: 600;
                  color: var(--primary-color);
                  margin-top: 10px;
                }

                .special-session i {
                  color: var(--secondary-color);
                  font-size: 1.1rem;
                }

                .discussion-session {
                  color: var(--accent-color);
                }

                .discussion-session i {
                  color: var(--accent-color);
                }

                /* تصميم الهاتف */
                @media (max-width: 768px) {
                  .program-title {
                    font-size: 1.8rem;
                  }

                  .program-actions {
                    flex-direction: column;
                    align-items: center;
                  }

                  .btn {
                    width: 100%;
                    max-width: 300px;
                    justify-content: center;
                  }

                  .session-item {
                    grid-template-columns: 1fr;
                  }

                  .session-time {
                    border-right: none;
                    border-bottom: 2px solid rgba(244, 179, 80, 0.3);
                    flex-direction: row;
                    justify-content: flex-start;
                    padding: 15px;
                  }

                  .session-details {
                    padding: 15px;
                  }

                  .session-title {
                    font-size: 1.1rem;
                  }
                }

                /* تأثيرات إضافية */
                @media (min-width: 992px) {
                  .day-card {
                    position: relative;
                    overflow: visible;
                  }

                  .day-card::before {
                    content: "";
                    position: absolute;
                    top: 0;
                    right: 0;
                    width: 6px;
                    height: 100%;
                    background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
                    border-radius: 0 var(--border-radius) var(--border-radius) 0;
                  }
                }

                /* رسوم متحركة */
                @keyframes fadeIn {
                  from {
                    opacity: 0;
                    transform: translateY(20px);
                  }

                  to {
                    opacity: 1;
                    transform: translateY(0);
                  }
                }

                .day-card {
                  animation: fadeIn 0.5s ease forwards;
                  opacity: 0;
                }

                .day-card:nth-child(1) {
                  animation-delay: 0.1s;
                }

                .day-card:nth-child(2) {
                  animation-delay: 0.3s;
                }

                .day-card:nth-child(3) {
                  animation-delay: 0.5s;
                }
</style>
   