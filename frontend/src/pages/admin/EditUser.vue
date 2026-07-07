<script setup lang="ts">
import { reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const router = useRouter()

const form = reactive({
  name: '',
  email: '',
  password: '',
  role_id: 2
})

const loadUser = async () => {

  const token = localStorage.getItem('token')

  const { data } = await axios.get(
    `http://localhost:8000/api/users/${route.params.id}`,
    {
      headers: {
        Authorization: `Bearer ${token}`
      }
    }
  )

  form.name = data.name
  form.email = data.email
  form.role_id = data.role_id
}

const updateUser = async () => {

  try {

    const token = localStorage.getItem('token')

    const payload: any = {
      name: form.name,
      email: form.email,
      role_id: form.role_id
    }

    if (form.password) {
      payload.password = form.password
    }

    await axios.put(
      `http://localhost:8000/api/users/${route.params.id}`,
      payload,
      {
        headers: {
          Authorization: `Bearer ${token}`
        }
      }
    )

    alert('Usuario actualizado')

    router.push('/admin/usuarios')

  } catch (error) {
    console.error(error)
  }
}

onMounted(loadUser)
</script>

<template>

<div>

<h1 class="text-3xl font-bold mb-6">
Editar Usuario
</h1>

<div class="bg-white p-6 rounded-xl shadow">

<form
  @submit.prevent="updateUser"
  class="space-y-4"
>

<div>
<label>Nombre</label>

<input
v-model="form.name"
class="w-full border rounded-lg p-2"
/>
</div>

<div>
<label>Correo</label>

<input
v-model="form.email"
type="email"
class="w-full border rounded-lg p-2"
/>
</div>

<div>
<label>Nueva contraseña (opcional)</label>

<input
v-model="form.password"
type="password"
class="w-full border rounded-lg p-2"
/>
</div>

<div>
<label>Rol</label>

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
class="bg-green-600 text-white px-4 py-2 rounded-lg"
>
Actualizar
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