<template>
  <div class="container mx-auto p-8">

    <h1 class="text-4xl font-bold mb-8">
      Catálogo de Productos
    </h1>

    <div class="grid md:grid-cols-3 gap-4 mb-8">

      <input
        v-model="search"
        placeholder="Buscar producto..."
        class="border rounded p-3"
      >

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

      <div
        v-for="product in filteredProducts"
        :key="product.id"
        class="border rounded-lg p-4 shadow"
      >
        <img
          :src="product.image || 'https://placehold.co/400x300'"
          class="rounded w-full h-56 object-cover"
          :alt="product.name"
        >

        <h2 class="font-bold mt-4 text-xl">
          {{ product.name }}
        </h2>

        <p class="text-gray-600">
          {{ product.brand?.name }}
        </p>

        <p class="text-gray-500">
          {{ product.storage }}
        </p>

        <p class="text-green-600 font-bold text-xl mt-3">
          Bs. {{ product.sale_price }}
        </p>

        <p class="text-sm mt-2">
          Stock: {{ product.stock }}
        </p>

      </div>

    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import api from '@/services/api'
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
      await api.get('/products')

    const categoriesResponse =
      await api.get('/categories')

    const brandsResponse =
      await api.get('/brands')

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

onMounted(() => {
  loadData()
})
</script>