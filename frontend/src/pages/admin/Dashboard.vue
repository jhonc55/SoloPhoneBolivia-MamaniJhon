<template>
  <div>

    <h1 class="text-3xl font-bold mb-8">
      Dashboard
    </h1>

    <div class="grid md:grid-cols-5 gap-6">

      <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-gray-500">
          Productos
        </h2>

        <p class="text-3xl font-bold mt-2">
          {{ stats.products }}
        </p>
      </div>

      <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-gray-500">
          Clientes
        </h2>

        <p class="text-3xl font-bold mt-2">
          {{ stats.customers }}
        </p>
      </div>

      <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-gray-500">
          Ventas
        </h2>

        <p class="text-3xl font-bold mt-2">
          {{ stats.sales }}
        </p>
      </div>

      <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-gray-500">
          Ingresos
        </h2>

        <p class="text-3xl font-bold mt-2">
          Bs {{ stats.revenue }}
        </p>
      </div>

      <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-gray-500">
          Stock Bajo
        </h2>

        <p class="text-3xl font-bold mt-2 text-red-600">
          {{ stats.low_stock }}
        </p>
      </div>

    </div>

    <div
      class="mt-8 bg-white rounded-xl shadow p-6"
      v-if="lowStockProducts.length"
    >
      <h2 class="text-xl font-bold mb-4">
        Productos con Stock Bajo
      </h2>

      <table class="w-full">
        <thead>
          <tr class="border-b">
            <th class="text-left p-2">Producto</th>
            <th class="text-left p-2">Stock</th>
            <th class="text-left p-2">Mínimo</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="product in lowStockProducts"
            :key="product.id"
          >
            <td class="p-2">
              {{ product.name }}
            </td>

            <td class="p-2 text-red-600 font-bold">
              {{ product.stock }}
            </td>

            <td class="p-2">
              {{ product.minimum_stock }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="mt-8 bg-white rounded-xl shadow p-6">

      <h2 class="text-xl font-bold mb-4">
        Productos Más Vendidos
      </h2>

      <SalesChart />

    </div>
        <div class="mt-8 bg-white rounded-xl shadow p-6">

      <h2 class="text-xl font-bold mb-4">
        Ventas por Mes
      </h2>

      <MonthlySalesChart />

    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import api from '@/services/api'
import SalesChart from '@/components/SalesChart.vue'
import MonthlySalesChart
from '@/components/MonthlySalesChart.vue'

const stats = ref({
  products: 0,
  customers: 0,
  sales: 0,
  revenue: 0,
  low_stock: 0,
})

const lowStockProducts = ref<any[]>([])

async function loadDashboard() {
  try {

    const statsResponse =
      await api.get('/products/statistics')

    stats.value = statsResponse.data

    const productsResponse =
      await api.get('/products')

    lowStockProducts.value =
      productsResponse.data.filter(
        (p: any) =>
          p.stock <= p.minimum_stock
      )

  } catch (error) {
    console.error(error)
  }
}

onMounted(loadDashboard)
</script>