<template>
  <div>

    <h1 class="text-3xl font-bold mb-6">
      Clientes
    </h1>

    <div class="bg-white p-4 rounded-xl shadow mb-6">

      <div class="grid md:grid-cols-5 gap-4">

        <input
          v-model="form.first_name"
          placeholder="Nombre"
          class="border rounded-lg p-3"
        >

        <input
          v-model="form.last_name"
          placeholder="Apellido"
          class="border rounded-lg p-3"
        >

        <input
          v-model="form.ci"
          placeholder="CI"
          class="border rounded-lg p-3"
        >

        <input
          v-model="form.phone"
          placeholder="Teléfono"
          class="border rounded-lg p-3"
        >

        <input
          v-model="form.email"
          placeholder="Correo"
          class="border rounded-lg p-3"
        >

      </div>

      <button
        @click="saveCustomer"
        class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg"
      >
        {{ editing ? 'Actualizar' : 'Guardar' }}
      </button>

    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

      <table class="w-full">

        <thead class="bg-gray-100">
          <tr>
            <th class="p-4 text-left">ID</th>
            <th class="p-4 text-left">Nombre</th>
            <th class="p-4 text-left">CI</th>
            <th class="p-4 text-left">Teléfono</th>
            <th class="p-4 text-left">Correo</th>
            <th class="p-4 text-left">Acciones</th>
          </tr>
        </thead>

        <tbody>

          <tr
            v-for="customer in customers"
            :key="customer.id"
            class="border-t"
          >
            <td class="p-4">{{ customer.id }}</td>

            <td class="p-4">
              {{ customer.first_name }} {{ customer.last_name }}
            </td>

            <td class="p-4">{{ customer.ci }}</td>

            <td class="p-4">
              {{ customer.phone || '-' }}
            </td>

            <td class="p-4">
              {{ customer.email || '-' }}
            </td>

            <td class="p-4">

              <button
                @click="editCustomer(customer)"
                class="bg-yellow-500 text-white px-3 py-1 rounded mr-2"
              >
                Editar
              </button>

              <button
                @click="deleteCustomer(customer.id)"
                class="bg-red-600 text-white px-3 py-1 rounded"
              >
                Eliminar
              </button>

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

const customers = ref([])

const form = ref({
  first_name: '',
  last_name: '',
  ci: '',
  phone: '',
  email: ''
})

const editing = ref(false)
const editingId = ref<number | null>(null)

async function loadCustomers() {

  const { data } = await api.get('/customers')

  customers.value = data

}

async function saveCustomer() {

  try {

    if (editing.value) {

      await api.put(
        `/customers/${editingId.value}`,
        form.value
      )

    } else {

      await api.post(
        '/customers',
        form.value
      )

    }

    resetForm()
    loadCustomers()

  } catch (error) {

    console.error(error)

  }

}

function editCustomer(customer: any) {

  form.value = {
    first_name: customer.first_name,
    last_name: customer.last_name,
    ci: customer.ci,
    phone: customer.phone || '',
    email: customer.email || ''
  }

  editing.value = true
  editingId.value = customer.id

}

async function deleteCustomer(id: number) {

  if (!confirm('¿Eliminar cliente?'))
    return

  try {

    await api.delete(`/customers/${id}`)

    loadCustomers()

  } catch (error) {

    console.error(error)

  }

}

function resetForm() {

  form.value = {
    first_name: '',
    last_name: '',
    ci: '',
    phone: '',
    email: ''
  }

  editing.value = false
  editingId.value = null

}

onMounted(loadCustomers)
</script>