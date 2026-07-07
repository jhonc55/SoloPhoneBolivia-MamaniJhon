    <template>

    <div class="flex justify-between mb-6">

      <h1 class="text-3xl font-bold">
        Productos
      </h1>

      <button
        @click="loadProducts"
        class="bg-green-600 text-white px-4 py-2 rounded"
      >
        Actualizar
      </button>

      <RouterLink
        to="/admin/productos/crear"
        class="bg-blue-600 text-white px-4 py-2 rounded"
      >
        Nuevo Producto
      </RouterLink>

    </div>

    <div class="mb-6 flex justify-between">

      <input
        v-model="search"
        type="text"
        placeholder="Buscar por marca o modelo..."
        class="border rounded-lg p-3 w-80"
      >
      <select
        v-model="statusFilter"
        class="border rounded-lg p-3"
      >
        <option>Todos</option>
        <option>Nuevo</option>
        <option>Reacondicionado</option>
      </select>

    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

      <table class="w-full">

        <thead class="bg-gray-100">

          <tr>

            <th class="p-4 text-left">
              ID
            </th>

            <th class="p-4 text-left">
              Imagen
            </th>

            <th class="p-4 text-left">
              Producto
            </th>

            <th class="p-4 text-left">
              Marca
            </th>

            <th class="p-4 text-left">
              Proveedor
            </th>

            <th class="p-4 text-left">
              Lote
            </th>

            <th class="p-4 text-left">
              Stock
            </th>

            <th class="p-4 text-left">
              Precio
            </th>

            <th class="p-4 text-left">
              Estado
            </th>

            <th class="p-4 text-left">
              Acciones
            </th>

          </tr>

        </thead>

        <tbody>

          <tr
            v-for="item in filteredProducts"
            :key="item.id"
            class="border-t"
          >

            <td class="p-4">
              {{ item.id }}
            </td>

            <td class="p-4">

              <img
                :src="item.image || 'https://via.placeholder.com/80'"
                alt="Producto"
                class="w-16 h-16 object-cover rounded"
              >

            </td>

            <td class="p-4 font-medium">
              {{ item.name }}
            </td>

            <td class="p-4">
              {{ item.brand?.name }}
            </td>

            <td class="p-4">
              {{ item.supplier || '-' }}
            </td>

            <td class="p-4">
              {{ item.batch_number || '-' }}
            </td>

            <td class="p-4">
              {{ item.stock }}
            </td>

            <td class="p-4">
              Bs. {{ item.sale_price }}
            </td>

            <td class="p-4">

              <span
                class="px-3 py-1 rounded-full text-white"
                :class="
                  item.status === 'Nuevo'
                    ? 'bg-green-600'
                    : 'bg-yellow-500'
                "
              >
                {{ item.status ? 'Activo' : 'Inactivo' }}
              </span>

            </td>

            <td class="p-4 flex gap-2">

              <RouterLink
                :to="`/admin/productos/${item.id}/editar`"
                class="bg-yellow-500 text-white px-3 py-1 rounded"
              >
                Editar
              </RouterLink>

              <button
                @click="removeProduct(item.id)"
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
import { useAuditStore } from '@/stores/audit'
import { onMounted, ref, computed } from 'vue'
import api from '@/services/api'

const auditStore = useAuditStore()
const search = ref('')
const products = ref<any[]>([])
const statusFilter = ref('Todos')

const filteredProducts = computed(() => {
  return products.value.filter(product => {

    const matchesSearch =
      (product.brand?.name ?? '')
        .toLowerCase()
        .includes(search.value.toLowerCase()) ||

      (product.name ?? '')
        .toLowerCase()
        .includes(search.value.toLowerCase()) ||

      (product.supplier ?? '')
        .toLowerCase()
        .includes(search.value.toLowerCase()) ||

      (product.batch_number ?? '')
        .toLowerCase()
        .includes(search.value.toLowerCase())

    const matchesStatus =
      statusFilter.value === 'Todos' ||

      (statusFilter.value === 'Activo' && product.status) ||

      (statusFilter.value === 'Inactivo' && !product.status)

    return matchesSearch && matchesStatus
  })
})

async function loadProducts() {
  try {
    const response = await api.get('/products')
    products.value = response.data
  } catch (error) {
    console.error(error)
  }
}

onMounted(() => {
  loadProducts()
})

async function removeProduct(id: number) {
  const confirmed = confirm('¿Desea eliminar este producto?')

  if (!confirmed) return

  try {

    await api.delete(`/products/${id}`)

    auditStore.addLog(
      `Eliminó el producto ${id}`,
      'Productos'
    )

    await loadProducts()

    alert('Producto eliminado correctamente')

  } catch (error) {

    console.error(error)

    alert('No se pudo eliminar el producto')

  }
}
</script>