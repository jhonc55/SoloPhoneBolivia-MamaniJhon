<template>
  <div class="container mx-auto p-8">

    <div class="flex justify-between items-center mb-6">

      <h1 class="text-4xl font-bold">
        Catálogo de Productos
      </h1>

      <span class="text-gray-500">
        {{ filteredProducts.length }} productos encontrados
      </span>

    </div>

    <div class="grid md:grid-cols-3 gap-4 mb-8">

      <input
        v-model="search"
        placeholder="🔍 Buscar iPhone, Samsung, Xiaomi..."
        class="border border-gray-300 rounded-xl p-4 shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
      />

      <select
        v-model="selectedCategory"
        class="border rounded p-3"
      >
        <option value="">
          Todas las categorías
        </option>

        <option
          v-for="category in categories"
          :key="category.id"
          :value="category.id"
        >
          {{ category.name }}
        </option>

      </select>

      <select
        v-model="selectedBrand"
        class="border rounded p-3"
      >
        <option value="">
          Todas las marcas
        </option>

        <option
          v-for="brand in brands"
          :key="brand.id"
          :value="brand.id"
        >
          {{ brand.name }}
        </option>

      </select>

    </div>

    <div class="grid md:grid-cols-3 gap-6">

      <RouterLink
        v-for="product in filteredProducts"
        :key="product.id"
        :to="`/producto/${product.id}`"
        class="bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-2 transition duration-300 block"
      >
      <div class="relative">

        <span
          v-if="product.stock > 10"
          class="absolute top-3 left-3 bg-green-600 text-white text-xs px-3 py-1 rounded-full z-10"
        >
          Disponible
        </span>

        <span
          v-else
          class="absolute top-3 left-3 bg-orange-500 text-white text-xs px-3 py-1 rounded-full z-10"
        >
          Últimas unidades
        </span>

        <img
          :src="product.image || 'https://placehold.co/400x300'"
          class="w-full h-72 object-contain p-6 bg-white"
          :alt="product.name"
        >

      </div>

      <div class="p-6">

        <h2 class="font-bold text-xl">
          {{ product.name }}
        </h2>

        <p class="text-gray-600">
          {{ product.brand?.name }}
        </p>

        <p class="text-gray-500">
          {{ product.storage }}
        </p>

        <div class="mt-3">

          <span
            class="text-gray-400 line-through mr-2"
          >
            Bs. {{ (product.sale_price * 1.15).toFixed(0) }}
          </span>

          <span
            class="text-green-600 font-bold text-2xl"
          >
            Bs. {{ product.sale_price }}
          </span>

        </div>

        <p class="text-sm mt-2">
          Stock: {{ product.stock }}
        </p>

      </div>

        <RouterLink
          :to="`/producto/${product.id}`"
          class="block mt-4 bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700"
        >
          Ver detalles
        </RouterLink>

      </RouterLink>

    </div>

    <div
      v-if="filteredProducts.length === 0"
      class="text-center py-16"
    >
      <h3 class="text-2xl font-bold text-gray-600">
        No se encontraron productos
      </h3>

      <p class="text-gray-500 mt-2">
        Intenta cambiar los filtros de búsqueda.
      </p>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import api from '@/services/api'
import { RouterLink } from 'vue-router'
import { useRoute } from 'vue-router'

const route = useRoute()

const products = ref<any[]>([])
const filteredProducts = ref<any[]>([])

const categories = ref<any[]>([])
const brands = ref<any[]>([])

const search = ref('')
const selectedCategory = ref('')
const selectedBrand = ref('')


async function loadData() {

  try {

    const productsResponse =
      await api.get('/public/products')

    const categoriesResponse =
      await api.get('/public/categories')

    const brandsResponse =
      await api.get('/public/brands')

    products.value =
      productsResponse.data

    filteredProducts.value =
      productsResponse.data

    categories.value =
      categoriesResponse.data

    brands.value =
      brandsResponse.data

  } catch (error) {

    console.error(error)

  }

}

function filterProducts() {

  filteredProducts.value =
    products.value.filter(product => {

      const matchesSearch =
        product.name
          .toLowerCase()
          .includes(
            search.value.toLowerCase()
          )

      const matchesCategory =
        !selectedCategory.value ||
        product.category_id ==
        selectedCategory.value

      const matchesBrand =
        !selectedBrand.value ||
        product.brand_id ==
        selectedBrand.value

      return (
        matchesSearch &&
        matchesCategory &&
        matchesBrand
      )

    })

}

import { watch } from 'vue'

watch(
  [
    search,
    selectedCategory,
    selectedBrand
  ],
  filterProducts
)

onMounted(async () => {

  await loadData()

  if (route.query.q) {

    search.value =
      String(route.query.q)

    filterProducts()

  }

})
</script>