<template>
  <Bar
    :data="chartData"
    :options="chartOptions"
  />
</template>

<script setup lang="ts">
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend
} from 'chart.js'

import { Bar } from 'vue-chartjs'
import { ref, onMounted } from 'vue'
import api from '@/services/api'

ChartJS.register(
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend
)

const chartData = ref({
  labels: [],
  datasets: []
})

const chartOptions = {
  responsive: true
}

async function loadChart() {

  const response =
    await api.get('/products/sales-chart')

  chartData.value = {
    labels: response.data.map(
      (item: any) => item.name
    ),

    datasets: [
      {
        label: 'Ventas',
        data: response.data.map(
          (item: any) => item.quantity
        )
      }
    ]
  }

}

onMounted(loadChart)
</script>