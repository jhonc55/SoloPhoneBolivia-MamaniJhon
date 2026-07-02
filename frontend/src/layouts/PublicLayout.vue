<template>
  <div class="min-h-screen bg-gray-50">

    <Navbar />

    <main>
      <RouterView />
    </main>

    <Footer />

  </div>
</template>

<script setup lang="ts">
import Navbar from '@/components/public/Navbar.vue'
import Footer from '@/components/public/Footer.vue'
</script>