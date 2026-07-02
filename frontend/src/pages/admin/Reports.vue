<template>
  <div>

    <h1 class="text-3xl font-bold mb-8">
      Reportes
    </h1>

    <!-- Ventas -->

    <div class="bg-white rounded-xl shadow p-6 mb-8">

      <h2 class="text-xl font-bold mb-4">
        Historial de Ventas
      </h2>

      <table class="w-full">

        <thead>
          <tr class="border-b">
            <th class="text-left p-2">Factura</th>
            <th class="text-left p-2">Cliente</th>
            <th class="text-left p-2">Fecha</th>
            <th class="text-left p-2">Total</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="sale in sales"
            :key="sale.id"
          >
            <td class="p-2">
              {{ sale.invoice_number }}
            </td>

            <td class="p-2">
              {{ sale.customer?.first_name }}
              {{ sale.customer?.last_name }}
            </td>

            <td class="p-2">
              {{ formatDate(sale.sale_date) }}
            </td>

            <td class="p-2 font-bold">
              Bs {{ sale.total }}
            </td>
          </tr>
        </tbody>

      </table>

    </div>

    <!-- Stock Bajo -->

    <div class="bg-white rounded-xl shadow p-6">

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

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import api from '@/services/api'

const sales = ref<any[]>([])
const lowStockProducts = ref<any[]>([])

function formatDate(date: string) {
  return new Date(date).toLocaleDateString()
}

async function loadReports() {

  try {

    const salesResponse =
      await api.get('/sales')

    sales.value = salesResponse.data

    const productsResponse =
      await api.get('/products')

    lowStockProducts.value =
      productsResponse.data.filter(
        (product: any) =>
          product.stock <= product.minimum_stock
      )

  } catch (error) {
    console.error(error)
  }

}

onMounted(loadReports)
</script>