<template>
  <div>

    <h1 class="text-3xl font-bold mb-8">
      Reportes
    </h1>

    <div class="bg-white rounded-xl shadow p-6 mb-8">

      <h2 class="text-xl font-bold mb-4">
        Reportes de Ventas
      </h2>

      <div class="flex gap-4 mb-6">

        <button
          @click="loadReport('daily')"
          class="bg-blue-600 text-white px-4 py-2 rounded"
        >
          Diario
        </button>

        <button
          @click="loadReport('weekly')"
          class="bg-green-600 text-white px-4 py-2 rounded"
        >
          Semanal
        </button>

        <button
          @click="loadReport('monthly')"
          class="bg-purple-600 text-white px-4 py-2 rounded"
        >
          Mensual
        </button>

        <button
          @click="downloadCsv('daily')"
          class="bg-emerald-600 text-white px-4 py-2 rounded"
        >
          CSV Diario
        </button>

        <button
          @click="downloadCsv('weekly')"
          class="bg-emerald-600 text-white px-4 py-2 rounded"
        >
          CSV Semanal
        </button>

        <button
          @click="downloadCsv('monthly')"
          class="bg-emerald-600 text-white px-4 py-2 rounded"
        >
          CSV Mensual
        </button>

      </div>

      <div
        v-if="reportLoaded"
        class="grid md:grid-cols-2 gap-4"
      >

        <div class="bg-blue-50 p-4 rounded-lg">
          <p class="text-gray-600">
            Cantidad de Ventas
          </p>

          <p class="text-3xl font-bold">
            {{ report.total_sales }}
          </p>
        </div>

        <div class="bg-green-50 p-4 rounded-lg">
          <p class="text-gray-600">
            Ingresos Totales
          </p>

          <p class="text-3xl font-bold text-green-700">
            Bs {{ Number(report.revenue).toLocaleString() }}
          </p>
        </div>

      </div>

    </div>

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
            <th class="text-left p-2">Método Pago</th>
            <th class="text-left p-2">Total</th>
            <th class="text-left p-2">Recibo</th>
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
            
            <td class="p-2">
              {{ sale.payment_method }}
            </td>

            <td class="p-2 font-bold">
              Bs {{ sale.total }}
            </td>

            <td class="p-2">
              <button
                @click="downloadReceipt(sale.id)"
                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded"
              >
                PDF
              </button>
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
const reportLoaded = ref(false)

const report = ref({
  total_sales: 0,
  revenue: 0,
  sales: []
})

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

async function loadReport(type: string) {

  try {

    const { data } =
      await api.get(`/reports/${type}`)

    report.value = data

    reportLoaded.value = true

  } catch (error) {

    console.error(error)

  }

}

async function downloadReceipt(saleId: number) {

  try {

    const response = await api.get(
      `/sales/${saleId}/receipt`,
      {
        responseType: 'blob'
      }
    )

    const pdfBlob = new Blob(
      [response.data],
      {
        type: 'application/pdf'
      }
    )

    const pdfUrl =
      URL.createObjectURL(pdfBlob)

    window.open(
      pdfUrl,
      '_blank'
    )

  } catch (error) {

    console.error(error)

  }

}

async function downloadCsv(type: string) {

  try {

    const response = await api.get(
      `/reports/${type}/csv`,
      {
        responseType: 'blob'
      }
    )

    const url = window.URL.createObjectURL(
      new Blob([response.data])
    )

    const link =
      document.createElement('a')

    link.href = url

    link.download =
      `reporte_${type}.csv`

    document.body.appendChild(link)

    link.click()

    document.body.removeChild(link)

  } catch (error) {

    console.error(error)

  }

}

onMounted(loadReports)
</script>