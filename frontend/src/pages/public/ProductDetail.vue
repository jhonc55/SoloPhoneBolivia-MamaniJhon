<template>
  <div class="max-w-6xl mx-auto px-6 py-10">

    <div
      v-if="loading"
      class="text-center py-20"
    >
      Cargando producto...
    </div>

    <div
      v-else-if="product"
      class="grid md:grid-cols-2 gap-10 bg-white rounded-3xl shadow-lg p-8"
    >

      <!-- Imagen -->
      <div class="flex items-center justify-center">

        <img
          :src="product.image"
          :alt="product.name"
          class="w-full h-[500px] object-contain bg-white rounded-2xl p-6"
        >

      </div>

      <!-- Información -->
      <div>

        <!-- Estado -->
        <div class="mb-4">

          <span
            v-if="product.stock > 10"
            class="bg-green-600 text-white px-4 py-2 rounded-full text-sm font-semibold"
          >
            Disponible
          </span>

          <span
            v-else
            class="bg-orange-500 text-white px-4 py-2 rounded-full text-sm font-semibold"
          >
            Últimas unidades
          </span>

        </div>

        <!-- Nombre -->
        <h1 class="text-4xl font-bold mb-4">
          {{ product.name }}
        </h1>

        <!-- Descripción -->
        <p class="text-gray-600 text-lg mb-6">
          {{ product.description }}
        </p>

        <!-- Información básica -->
        <div class="space-y-3 mb-6">

          <p>
            <strong>Marca:</strong>
            {{ product.brand?.name }}
          </p>

          <p>
            <strong>Categoría:</strong>
            {{ product.category?.name }}
          </p>

        </div>

        <!-- Especificaciones -->
        <div class="grid grid-cols-2 gap-4">

          <div class="bg-gray-100 rounded-xl p-4">
            <p class="text-gray-500 text-sm">
              RAM
            </p>

            <p class="font-bold text-lg">
              {{ product.ram }}
            </p>
          </div>

          <div class="bg-gray-100 rounded-xl p-4">
            <p class="text-gray-500 text-sm">
              Almacenamiento
            </p>

            <p class="font-bold text-lg">
              {{ product.storage }}
            </p>
          </div>

          <div class="bg-gray-100 rounded-xl p-4">
            <p class="text-gray-500 text-sm">
              Color
            </p>

            <p class="font-bold text-lg">
              {{ product.color }}
            </p>
          </div>

          <div class="bg-gray-100 rounded-xl p-4">
            <p class="text-gray-500 text-sm">
              Garantía
            </p>

            <p class="font-bold text-lg">
              {{ product.warranty_months }} meses
            </p>
          </div>

        </div>

        <!-- Precio -->
        <div class="mt-8">

          <p class="text-gray-400 line-through text-2xl">
            Bs. {{ (product.sale_price * 1.15).toFixed(0) }}
          </p>

          <h2 class="text-5xl font-bold text-green-600">
            Bs. {{ product.sale_price }}
          </h2>

          <p class="text-green-700 font-medium mt-2">
            Ahorra 15%
          </p>

        </div>

        <!-- Stock -->
        <div class="mt-6">

          <p class="text-gray-600">
            Stock disponible:
            <span class="font-bold">
              {{ product.stock }}
            </span>
          </p>

        </div>

        <!-- Botones -->
        <div class="flex gap-4 mt-8">

          <button
            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-xl font-bold transition"
          >
            Comprar Ahora
          </button>

          <button
            class="px-6 border border-gray-300 rounded-xl hover:bg-gray-100 transition"
          >
            ❤️
          </button>

        </div>

      </div>

    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/services/api'

const route = useRoute()

const product = ref(null)
const loading = ref(true)

async function loadProduct() {
  try {

    const { data } =
      await api.get(
        `/public/products/${route.params.id}`
      )

    product.value = data

  } catch (error) {

    console.error(error)

  } finally {

    loading.value = false

  }
}

onMounted(loadProduct)
</script>