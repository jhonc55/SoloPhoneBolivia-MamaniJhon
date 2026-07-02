<template>
  <section class="py-16 bg-gray-100">

    <div class="max-w-7xl mx-auto px-6">

      <h2 class="text-4xl font-bold text-center mb-12">
        Productos Destacados
      </h2>

      <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-8">

        <div
          v-for="product in featuredProducts"
          :key="product.id"
          class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition"
        >

          <img
            :src="product.image || 'https://picsum.photos/600/600'"
            class="w-full h-64 object-cover"
            :alt="product.name"
          >

          <div class="p-5">

            <p class="text-sm text-gray-500">
              {{ product.brand?.name }}
            </p>

            <h3 class="text-xl font-bold mt-2">
              {{ product.name }}
            </h3>

            <p class="text-gray-600 mt-2">
              {{ product.storage }}
            </p>

            <p class="text-green-600 text-2xl font-bold mt-4">
              Bs. {{ product.sale_price }}
            </p>

          </div>

        </div>

      </div>

    </div>

  </section>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import api from '@/services/api'

const featuredProducts = ref<any[]>([])

async function loadProducts() {
  try {

    const response = await api.get('/products')

    featuredProducts.value = response.data.slice(0, 8)

  } catch (error) {

    console.error(error)

  }
}

onMounted(() => {
  loadProducts()
})
</script>