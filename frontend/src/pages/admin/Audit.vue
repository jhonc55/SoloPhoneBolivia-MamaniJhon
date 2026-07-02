<template>

    <div class="flex justify-between items-center mb-8">

      <div>

        <h1 class="text-4xl font-bold text-gray-800">
          Auditoría del Sistema
        </h1>

        <p class="text-gray-500 mt-2">
          Historial de todas las acciones realizadas por los usuarios.
        </p>

      </div>

      <button
        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg shadow"
      >
        Exportar PDF
      </button>

    </div>

    <!-- Tarjetas resumen -->

    <div class="grid md:grid-cols-4 gap-6 mb-8">

      <div class="bg-white rounded-xl shadow p-6">

        <p class="text-gray-500">
          Total Eventos
        </p>

        <h2 class="text-4xl font-bold mt-2">
          {{ auditStore.logs.length }}
        </h2>

      </div>

      <div class="bg-white rounded-xl shadow p-6">

        <p class="text-gray-500">
          Productos
        </p>

        <h2 class="text-4xl font-bold mt-2">
          {{ auditStore.logs.filter(l=>l.module==='Productos').length }}
        </h2>

      </div>

      <div class="bg-white rounded-xl shadow p-6">

        <p class="text-gray-500">
          Usuarios
        </p>

        <h2 class="text-4xl font-bold mt-2">
          {{ auditStore.logs.filter(l=>l.module==='Usuarios').length }}
        </h2>

      </div>

      <div class="bg-white rounded-xl shadow p-6">

        <p class="text-gray-500">
          Ventas
        </p>

        <h2 class="text-4xl font-bold mt-2">
          {{ auditStore.logs.filter(l=>l.module==='Ventas').length }}
        </h2>

      </div>

    </div>

    <!-- Tabla -->

    <div class="bg-white rounded-xl shadow overflow-hidden">

      <table class="w-full">

        <thead class="bg-blue-600 text-white">

          <tr>

            <th class="p-4 text-left">Fecha</th>

            <th class="p-4 text-left">Usuario</th>

            <th class="p-4 text-left">Módulo</th>

            <th class="p-4 text-left">Acción</th>

            <th class="p-4 text-center">Estado</th>

          </tr>

        </thead>

        <tbody>

          <tr
            v-for="log in auditStore.logs"
            :key="log.id"
            class="border-b hover:bg-gray-50 transition"
          >

            <td class="p-4">
              {{ log.date }}
            </td>

            <td class="p-4 font-medium">
              {{ log.user }}
            </td>

            <td class="p-4">

              <span
                class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm"
              >
                {{ log.module }}
              </span>

            </td>

            <td class="p-4">
              {{ log.action }}
            </td>

            <td class="text-center">

              <span
                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm"
              >
                Registrado
              </span>

            </td>

          </tr>

        </tbody>

      </table>

    </div>

</template>

<script setup lang="ts">
import { useAuditStore } from '@/stores/audit'

const auditStore = useAuditStore()
</script>