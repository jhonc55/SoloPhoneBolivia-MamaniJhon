<template>
  <div>

    <h1 class="text-3xl font-bold mb-6">
      Marcas
    </h1>

    <div class="bg-white p-4 rounded-xl shadow mb-6">

      <div class="grid md:grid-cols-3 gap-4">

        <input
          v-model="form.name"
          placeholder="Nombre de marca"
          class="border rounded-lg p-3"
        >

        <input
          v-model="form.country"
          placeholder="País"
          class="border rounded-lg p-3"
        >

        <button
          @click="saveBrand"
          class="bg-blue-600 text-white rounded-lg"
        >
          {{ editing ? 'Actualizar' : 'Guardar' }}
        </button>

      </div>

    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

      <table class="w-full">

        <thead class="bg-gray-100">

          <tr>
            <th class="p-4 text-left">ID</th>
            <th class="p-4 text-left">Marca</th>
            <th class="p-4 text-left">País</th>
            <th class="p-4 text-left">Estado</th>
            <th class="p-4 text-left">Acciones</th>
          </tr>

        </thead>

        <tbody>

          <tr
            v-for="brand in brands"
            :key="brand.id"
            class="border-t"
          >

            <td class="p-4">
              {{ brand.id }}
            </td>

            <td class="p-4">
              {{ brand.name }}
            </td>

            <td class="p-4">
              {{ brand.country || '-' }}
            </td>

            <td class="p-4">

              <span
                class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700"
              >
                Activa
              </span>

            </td>

            <td class="p-4">

              <button
                @click="editBrand(brand)"
                class="bg-yellow-500 text-white px-3 py-1 rounded mr-2"
              >
                Editar
              </button>

              <button
                @click="deleteBrand(brand.id)"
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

const brands = ref([])

const form = ref({
  name: '',
  country: ''
})

const editing = ref(false)
const editingId = ref<number | null>(null)

async function loadBrands() {

  const { data } = await api.get('/brands')

  brands.value = data

}

async function saveBrand() {

  try {

    if (editing.value) {

      await api.put(
        `/brands/${editingId.value}`,
        form.value
      )

    } else {

      await api.post(
        '/brands',
        form.value
      )

    }

    resetForm()

    loadBrands()

  } catch (error) {

    console.error(error)

  }

}

function editBrand(brand: any) {

  form.value = {
    name: brand.name,
    country: brand.country || ''
  }

  editing.value = true
  editingId.value = brand.id

}

async function deleteBrand(id: number) {

  if (!confirm('¿Eliminar marca?'))
    return

  try {

    await api.delete(`/brands/${id}`)

    loadBrands()

  } catch (error) {

    console.error(error)

  }

}

function resetForm() {

  form.value = {
    name: '',
    country: ''
  }

  editing.value = false
  editingId.value = null

}

onMounted(loadBrands)
</script>