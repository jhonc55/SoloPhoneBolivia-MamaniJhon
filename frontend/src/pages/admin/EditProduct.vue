<template>
  <div class="max-w-5xl mx-auto bg-white rounded-xl shadow p-8">

    <h1 class="text-3xl font-bold mb-8">
      Editar Producto
    </h1>

    <form
      class="space-y-6"
      @submit.prevent="saveChanges"
    >

      <div class="grid md:grid-cols-2 gap-6">

        <div>
          <label class="block mb-2 font-medium">
            Categoría
          </label>

          <select
            v-model="form.category_id"
            class="w-full border rounded-lg p-3"
          >
            <option
              v-for="category in categories"
              :key="category.id"
              :value="category.id"
            >
              {{ category.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block mb-2 font-medium">
            Marca
          </label>

          <select
            v-model="form.brand_id"
            class="w-full border rounded-lg p-3"
          >
            <option
              v-for="brand in brands"
              :key="brand.id"
              :value="brand.id"
            >
              {{ brand.name }}
            </option>
          </select>
        </div>

      </div>

      <div>
        <label class="block mb-2 font-medium">
          Nombre
        </label>

        <input
          v-model="form.name"
          type="text"
          class="w-full border rounded-lg p-3"
        >
      </div>

      <div>
        <label class="block mb-2 font-medium">
          Descripción
        </label>

        <textarea
          v-model="form.description"
          rows="4"
          class="w-full border rounded-lg p-3"
        />
      </div>

      <div class="grid md:grid-cols-2 gap-6">

        <div>
          <label class="block mb-2 font-medium">
            Precio Compra
          </label>

          <input
            v-model="form.purchase_price"
            type="number"
            class="w-full border rounded-lg p-3"
          >
        </div>

        <div>
          <label class="block mb-2 font-medium">
            Precio Venta
          </label>

          <input
            v-model="form.sale_price"
            type="number"
            class="w-full border rounded-lg p-3"
          >
        </div>

      </div>

      <div class="grid md:grid-cols-2 gap-6">

        <div>
          <label class="block mb-2 font-medium">
            Stock
          </label>

          <input
            v-model="form.stock"
            type="number"
            class="w-full border rounded-lg p-3"
          >
        </div>

        <div>
          <label class="block mb-2 font-medium">
            Stock Mínimo
          </label>

          <input
            v-model="form.minimum_stock"
            type="number"
            class="w-full border rounded-lg p-3"
          >
        </div>

      </div>

      <div class="grid md:grid-cols-2 gap-6">

        <div>
          <label class="block mb-2 font-medium">
            Color
          </label>

          <input
            v-model="form.color"
            type="text"
            class="w-full border rounded-lg p-3"
          >
        </div>

        <div>
          <label class="block mb-2 font-medium">
            Garantía (Meses)
          </label>

          <input
            v-model="form.warranty_months"
            type="number"
            class="w-full border rounded-lg p-3"
          >
        </div>

      </div>

      <div
        v-if="isDevice"
        class="grid md:grid-cols-3 gap-6"
      >

        <div>
          <label class="block mb-2 font-medium">
            IMEI
          </label>

          <input
            v-model="form.imei"
            type="text"
            class="w-full border rounded-lg p-3"
          >
        </div>

        <div>
          <label class="block mb-2 font-medium">
            RAM
          </label>

          <input
            v-model="form.ram"
            type="text"
            class="w-full border rounded-lg p-3"
          >
        </div>

        <div>
          <label class="block mb-2 font-medium">
            Almacenamiento
          </label>

          <input
            v-model="form.storage"
            type="text"
            class="w-full border rounded-lg p-3"
          >
        </div>

      </div>

      <div>
        <label class="block mb-2 font-medium">
          URL Imagen
        </label>

        <input
          v-model="form.image"
          type="text"
          class="w-full border rounded-lg p-3"
        >
      </div>

      <div class="flex justify-end">

        <button
          type="submit"
          class="bg-blue-600 text-white px-6 py-3 rounded-lg"
        >
          Guardar Cambios
        </button>

      </div>

    </form>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '@/services/api'
import { useAuditStore } from '@/stores/audit'

const route = useRoute()
const router = useRouter()
const auditStore = useAuditStore()

const categories = ref([])
const brands = ref([])

const form = ref<any>({})

const isDevice = computed(() => {

  const category = categories.value.find(
    (c:any) => c.id == form.value.category_id
  )

  return [
    'Celulares',
    'Smartwatch'
  ].includes(category?.name)

})

async function loadData() {

  const categoriesResponse =
    await api.get('/categories')

  const brandsResponse =
    await api.get('/brands')

  categories.value =
    categoriesResponse.data

  brands.value =
    brandsResponse.data

}

async function loadProduct() {

  const response =
    await api.get(`/products/${route.params.id}`)

  form.value =
    response.data

}

async function saveChanges() {

  try {

    await api.put(
      `/products/${route.params.id}`,
      form.value
    )

    auditStore.addLog(
      `Editó producto ${form.value.name}`,
      'Productos'
    )

    alert('Producto actualizado')

    router.push('/admin/productos')

  } catch (error) {

    console.error(error)

    alert('Error al actualizar')

  }

}

onMounted(async () => {

  await loadData()

  await loadProduct()

})
</script>