<template>
  <Line
    :data="chartData"
    :options="chartOptions"
  />
</template>

<script setup lang="ts">
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend
} from 'chart.js'

import { Line } from 'vue-chartjs'
import { ref, onMounted } from 'vue'
import api from '@/services/api'

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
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

const months = [
  '',
  'Ene',
  'Feb',
  'Mar',
  'Abr',
  'May',
  'Jun',
  'Jul',
  'Ago',
  'Sep',
  'Oct',
  'Nov',
  'Dic'
]

async function loadChart() {

  const response =
    await api.get('/sales/monthly-chart')

  chartData.value = {
    labels: response.data.map(
      (item:any) => months[item.month]
    ),

    datasets: [
      {
        label: 'Ingresos Bs',
        data: response.data.map(
          (item:any) => item.total
        )
      }
    ]
  }

}

onMounted(loadChart)
</script>