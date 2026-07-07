<template>
  <div class="max-w-5xl mx-auto bg-white rounded-xl shadow p-8">

    <h1 class="text-3xl font-bold mb-8">
      Registrar Producto
    </h1>

    <form
      class="space-y-6"
      @submit.prevent="saveProduct"
    >

      <!-- Categoría y Marca -->
      <div class="grid md:grid-cols-2 gap-6">

        <div>
          <label class="block mb-2 font-medium">
            Categoría
          </label>

          <select
            v-model="form.category_id"
            class="w-full border rounded-lg p-3"
          >
            <option value="">
              Seleccione categoría
            </option>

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
            <option value="">
              Seleccione marca
            </option>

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

      <!-- Nombre -->
      <div>

        <label class="block mb-2 font-medium">
          Nombre del Producto
        </label>

        <input
          v-model="form.name"
          type="text"
          class="w-full border rounded-lg p-3"
          placeholder="Samsung Galaxy S24"
        >

      </div>

      <!-- Descripción -->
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

      <!-- Proveedor y Lote -->
      <div class="grid md:grid-cols-2 gap-6">

        <div>
          <label class="block mb-2 font-medium">
            Proveedor
          </label>

          <input
            v-model="form.supplier"
            type="text"
            class="w-full border rounded-lg p-3"
            placeholder="Importadora Bolivia SRL"
          >
        </div>

        <div>
          <label class="block mb-2 font-medium">
            Número de Lote
          </label>

          <input
            v-model="form.batch_number"
            type="text"
            class="w-full border rounded-lg p-3"
            placeholder="SAM-2026-001"
          >
        </div>

      </div>

      <!-- Precios -->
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

      <!-- Stock -->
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

      <!-- Color y Garantía -->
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

      <!-- Solo dispositivos -->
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
            placeholder="8 GB"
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
            placeholder="256 GB"
          >
        </div>

      </div>

      <!-- Imagen -->
      <div>

        <label class="block mb-2 font-medium">
          URL Imagen
        </label>

        <input
          v-model="form.image"
          type="text"
          class="w-full border rounded-lg p-3"
          placeholder="https://..."
        >

      </div>

      <div class="flex justify-end">

        <button
          type="submit"
          class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg"
        >
          Guardar Producto
        </button>

      </div>

    </form>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'

import api from '@/services/api'
import { useAuditStore } from '@/stores/audit'

const router = useRouter()
const auditStore = useAuditStore()

const categories = ref<any[]>([])
const brands = ref<any[]>([])

const form = ref({
  category_id: '',
  brand_id: '',

  name: '',
  description: '',

  supplier: '',
  batch_number: '',

  purchase_price: 0,
  sale_price: 0,

  stock: 1,
  minimum_stock: 1,

  imei: '',
  storage: '',
  ram: '',

  color: '',
  warranty_months: 12,

  image: '',
})

const isDevice = computed(() => {

  const category = categories.value.find(
    c => c.id == form.value.category_id
  )

  return [
    'Celulares',
    'Smartwatch'
  ].includes(category?.name)

})

async function loadData() {

  try {

    const categoriesResponse =
      await api.get('/categories')

    const brandsResponse =
      await api.get('/brands')

    categories.value =
      categoriesResponse.data

    brands.value =
      brandsResponse.data

  } catch (error) {

    console.error(error)

  }

}

async function saveProduct() {

  try {

    await api.post('/products', {

      ...form.value,

      code: Date.now().toString(),

      status: true,

    })

    auditStore.addLog(
      `Creó producto ${form.value.name}`,
      'Productos'
    )

    alert('Producto registrado correctamente')

    router.push('/admin/productos')

  } catch (error) {

    console.error(error)

    alert('Error al registrar producto')

  }

}

onMounted(() => {
  loadData()
})
</script>