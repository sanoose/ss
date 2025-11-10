<script setup>
import Loading from '@/Layouts/Loading.vue';  
import Navbar from '@/Layouts/WebSiteLayout/Navbar.vue';
import HeroSecsion from '@/Layouts/WebSiteLayout/HeroSecsion.vue';
import AboutWebsite from '@/Layouts/WebSiteLayout/AboutWebsite.vue';
import CompaniesSection from '@/Layouts/WebSiteLayout/CompaniesSection.vue';
import Footer from '@/Layouts/WebSiteLayout/Footer.vue';

import { usePage } from '@inertiajs/vue3'
import * as constants from "@/JsFiles/constants.js";
import { Head } from '@inertiajs/vue3';
 
const page = usePage()
const props = defineProps([ "companies"]);
</script>

<template>
  <Head :title="  'الرئيسية'  "  />

  <div class="min-h-screen bg-gradient-to-br from-[#1a1205] via-[#b98a1f] to-[#e3b337]">
    <Loading /> 
    <Navbar :user="page.props.auth?.user" :constants="constants"  />

    <!-- المحتوى الرئيسي -->
    <main class="pt-24" style="padding-top: 89px;"> <!-- padding-top لتعويض النافبار الثابت -->
       <HeroSecsion />
        <AboutWebsite />  
      <CompaniesSection :companies="companies" />

    </main>

    <Footer />
  </div>
</template>