<template>
  <div class="flex flex-col min-h-screen">
    <RouterView class="flex-grow" />
    <Footer />
  </div>
</template>

<script setup lang="ts">
import { RouterView } from "vue-router";
import Footer from "./components/Footer/Footer.vue";
</script>
