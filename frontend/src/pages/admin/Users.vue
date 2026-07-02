<template>

    <div class="flex justify-between items-center mb-6">

      <h1 class="text-3xl font-bold">
        Usuarios
      </h1>

      <RouterLink
        to="/admin/usuarios/crear"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg"
      >
        Nuevo Usuario
      </RouterLink>

    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

      <table class="w-full">

        <thead class="bg-gray-100">

          <tr>
            <th class="p-4 text-left">ID</th>
            <th class="p-4 text-left">Nombre</th>
            <th class="p-4 text-left">Correo</th>
            <th class="p-4 text-left">Rol</th>
            <th class="p-4 text-left">Estado</th>
            <th class="p-4 text-left">Acciones</th>
          </tr>

        </thead>

        <tbody>

          <tr
            v-for="user in users"
            :key="user.id"
            class="border-t"
          >

            <td class="p-4">{{ user.id }}</td>

            <td class="p-4">
              {{ user.name }} {{ user.lastname }}
            </td>

            <td class="p-4">
              {{ user.email }}
            </td>

            <td class="p-4">
              {{ user.role?.name }}
            </td>

            <td class="p-4">

              <span
                class="px-3 py-1 rounded-full text-white"
                :class="user.status ? 'bg-green-600' : 'bg-red-600'"
              >
                {{ user.status ? 'Activo' : 'Inactivo' }}
              </span>

            </td>

            <td class="p-4 flex gap-2">

              <button
                class="bg-yellow-500 text-white px-3 py-1 rounded"
              >
                Editar
              </button>

              <button
                class="bg-red-600 text-white px-3 py-1 rounded"
              >
                Eliminar
              </button>

            </td>

          </tr>

        </tbody>

      </table>

    </div>

</template>

<script setup lang="ts">
import { ref } from 'vue'

const users = ref([
  {
    id: 1,
    name: 'Calixto',
    lastname: 'Mamani',
    email: 'admin@solophones.com',
    role: {
      name: 'Administrador'
    },
    status: true
  },
  {
    id: 2,
    name: 'Juan',
    lastname: 'Pérez',
    email: 'juan@solophones.com',
    role: {
      name: 'Vendedor'
    },
    status: true
  },
  {
    id: 3,
    name: 'María',
    lastname: 'López',
    email: 'maria@solophones.com',
    role: {
      name: 'Vendedor'
    },
    status: false
  },
  {
    id: 4,
    name: 'Carlos',
    lastname: 'Flores',
    email: 'carlos@solophones.com',
    role: {
      name: 'Vendedor'
    },
    status: true
  },
  {
    id: 5,
    name: 'Ana',
    lastname: 'Quispe',
    email: 'ana@solophones.com',
    role: {
      name: 'Administrador'
    },
    status: true
  }
])
</script>