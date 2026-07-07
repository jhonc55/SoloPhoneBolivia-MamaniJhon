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

            <td class="p-4 flex gap-2">

              <RouterLink
                :to="`/admin/usuarios/${user.id}/editar`"
                class="bg-yellow-500 text-white px-3 py-1 rounded"
              >
                Editar
              </RouterLink>

              <button
                @click="deleteUser(user.id)"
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
import { ref, onMounted } from 'vue'
import axios from 'axios'

const users = ref([])

const fetchUsers = async () => {
  try {
    const token = localStorage.getItem('token')

    const response = await axios.get(
      'http://localhost:8000/api/users',
      {
        headers: {
          Authorization: `Bearer ${token}`
        }
      }
    )

    users.value = response.data
  } catch (error) {
    console.error(error)
  }
}

const deleteUser = async (id:number) => {

  if (!confirm('¿Eliminar usuario?')) {
    return
  }

  const token = localStorage.getItem('token')

  await axios.delete(
    `http://localhost:8000/api/users/${id}`,
    {
      headers:{
        Authorization:`Bearer ${token}`
      }
    }
  )

  await fetchUsers()
}

onMounted(() => {
  fetchUsers()
})
</script>