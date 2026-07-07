<template>
  <div>

    <div class="flex justify-between items-center mb-6">

      <h1 class="text-3xl font-bold">
        Categorías
      </h1>

      <div class="bg-white p-4 rounded-xl shadow mb-6">

        <div class="flex gap-4">

            <input
            v-model="form.name"
            placeholder="Nombre de categoría"
            class="flex-1 border rounded-lg p-3"
            >

            <button
            @click="saveCategory"
            class="bg-blue-600 text-white px-6 rounded-lg"
            >
            {{ editing ? 'Actualizar' : 'Guardar' }}
            </button>

        </div>

        </div>

    </div>

    <div class="bg-white rounded-xl shadow">

      <table class="w-full">

        <thead>
          <tr class="border-b">
            <th class="text-left p-4">ID</th>
            <th class="text-left p-4">Nombre</th>
            <th class="text-left p-4">Acciones</th>
          </tr>
        </thead>

        <tbody>

          <tr
            v-for="category in categories"
            :key="category.id"
            class="border-b"
          >
            <td class="p-4">
              {{ category.id }}
            </td>

            <td class="p-4">
              {{ category.name }}
            </td>

            <td class="p-4">

              <button
                @click="editCategory(category)"
                class="bg-yellow-500 text-white px-3 py-1 rounded mr-2"
                >
                Editar
                </button>

              <button
                @click="deleteCategory(category.id)"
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

const categories = ref([])
const form = ref({
  name: ''
})

const editing = ref(false)
const editingId = ref<number | null>(null)

async function loadCategories() {

  const { data } =
    await api.get('/categories')

  categories.value = data

}

async function saveCategory() {

  try {

    if (editing.value) {

      await api.put(
        `/categories/${editingId.value}`,
        form.value
      )

    } else {

      await api.post(
        '/categories',
        form.value
      )

    }

    resetForm()
    loadCategories()

  } catch (error) {

    console.error(error)

  }

}

function editCategory(category: any) {

  form.value = {
    name: category.name
  }

  editing.value = true
  editingId.value = category.id

}

async function deleteCategory(id: number) {

  if (!confirm('¿Eliminar categoría?'))
    return

  try {

    await api.delete(`/categories/${id}`)

    loadCategories()

  } catch (error) {

    console.error(error)

  }

}

function resetForm() {

  form.value = {
    name: ''
  }

  editing.value = false
  editingId.value = null

}

onMounted(loadCategories)
</script>