<script setup lang="ts">
import { reactive } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()

const form = reactive({
  name: '',
  email: '',
  password: '',
  role_id: 2
})

const saveUser = async () => {
  try {

    const token = localStorage.getItem('token')

    await axios.post(
      'http://localhost:8000/api/users',
      form,
      {
        headers: {
          Authorization: `Bearer ${token}`
        }
      }
    )

    alert('Usuario creado correctamente')

    router.push('/admin/usuarios')

  } catch (error) {
    console.error(error)
    alert('Error al crear usuario')
  }
}
</script>

<template>
  <div>

    <h1 class="text-3xl font-bold mb-6">
      Nuevo Usuario
    </h1>

    <div class="bg-white p-6 rounded-xl shadow">

      <form
        @submit.prevent="saveUser"
        class="space-y-4"
      >

        <div>
          <label class="block mb-1">Nombre</label>

          <input
            v-model="form.name"
            class="w-full border rounded-lg p-2"
          >
        </div>

        <div>
          <label class="block mb-1">Correo</label>

          <input
            v-model="form.email"
            type="email"
            class="w-full border rounded-lg p-2"
          >
        </div>

        <div>
          <label class="block mb-1">Contraseña</label>

          <input
            v-model="form.password"
            type="password"
            class="w-full border rounded-lg p-2"
          >
        </div>

        <div>
          <label class="block mb-1">Rol</label>

          <select
            v-model="form.role_id"
            class="w-full border rounded-lg p-2"
          >
            <option :value="1">
              Administrador
            </option>

            <option :value="2">
              Vendedor
            </option>
          </select>
        </div>

        <div class="flex gap-3">

          <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg"
          >
            Guardar Usuario
          </button>

          <button
            type="button"
            @click="$router.back()"
            class="bg-gray-500 text-white px-4 py-2 rounded-lg"
          >
            Cancelar
          </button>

        </div>

      </form>

    </div>

  </div>
</template>