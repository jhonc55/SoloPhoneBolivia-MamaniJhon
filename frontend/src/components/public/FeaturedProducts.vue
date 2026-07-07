<template>
  <section class="py-20 bg-gray-50">

    <div class="max-w-7xl mx-auto px-6">

      <div class="text-center mb-12">

        <div
          class="w-16 h-1 bg-blue-600 mx-auto mb-4 rounded-full"
        ></div>

        <h2
          class="text-5xl font-bold"
        >
          Productos Destacados
        </h2>

        <p
          class="text-gray-500 mt-3"
        >
          Los más vendidos y recomendados para ti
        </p>

      </div>

      <div
        class="grid md:grid-cols-2 lg:grid-cols-4 gap-8"
      >

        <div
          v-for="(product,index) in featuredProducts"
          :key="product.id"
          class="bg-white rounded-3xl shadow-lg overflow-hidden hover:-translate-y-2 hover:shadow-2xl transition duration-300"
        >

          <div class="relative">

            <span
              v-if="index % 2 === 0"
              class="absolute top-4 left-4 bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-bold z-10"
            >
              Nuevo
            </span>

            <span
              v-else
              class="absolute top-4 left-4 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-bold z-10"
            >
              Oferta
            </span>

            <img
              :src="product.image || 'https://picsum.photos/600/600'"
              class="w-full h-72 object-contain p-4"
              :alt="product.name"
            >

          </div>

          <div class="p-6">

            <p
              class="text-sm text-gray-500"
            >
              {{ product.brand?.name }}
            </p>

            <h3
              class="text-2xl font-bold mt-2"
            >
              {{ product.name }}
            </h3>

            <p
              class="text-gray-500 mt-2"
            >
              {{ product.storage }}
            </p>

            <div
              class="mt-4"
            >

              <span
                class="text-gray-400 line-through mr-2"
              >
                Bs. {{ (product.sale_price * 1.15).toFixed(2) }}
              </span>

              <span
                class="text-green-600 text-3xl font-bold"
              >
                Bs. {{ product.sale_price }}
              </span>

            </div>

            <RouterLink
              :to="`/producto/${product.id}`"
              class="mt-6 block text-center bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition"
            >
              Ver Detalles
            </RouterLink>

          </div>

        </div>

      </div>

      <div class="text-center mt-12">

        <RouterLink
          to="/catalogo"
          class="inline-flex items-center gap-2 bg-white shadow-lg hover:shadow-xl px-8 py-4 rounded-xl font-semibold text-blue-600"
        >
          Ver todos los productos
        </RouterLink>

      </div>

    </div>

  </section>
</template>

<script setup lang="ts">
import { RouterLink } from 'vue-router'
import { ref, onMounted } from 'vue'
import api from '@/services/api'

const featuredProducts = ref<any[]>([])

async function loadProducts() {
  try {

    const response = await api.get('/public/products')

    featuredProducts.value = response.data.slice(0, 8)

  } catch (error) {

    console.error(error)

  }
}

onMounted(() => {
  loadProducts()
})
</script>