<template>
  <div>
    <h1 class="text-3xl font-bold mb-6">Ventas</h1>

    <div class="bg-white p-6 rounded shadow">

      <div class="grid grid-cols-3 gap-4 mb-4">

        <div>
          <label class="block mb-2 font-semibold">
            Cliente
          </label>

          <select
            v-model="selectedCustomer"
            class="w-full border rounded p-2"
          >
            <option :value="null">Seleccione...</option>

            <option
              v-for="customer in customers"
              :key="customer.id"
              :value="customer"
            >
              {{ customer.first_name }} {{ customer.last_name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block mb-2 font-semibold">
            Producto
          </label>

          <select
            v-model="selectedProduct"
            class="w-full border rounded p-2"
          >
            <option :value="null">Seleccione...</option>

            <option
              v-for="product in products"
              :key="product.id"
              :value="product"
            >
              {{ product.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block mb-2 font-semibold">
            Cantidad
          </label>

          <input
            v-model.number="quantity"
            type="number"
            min="1"
            class="w-full border rounded p-2"
          />
        </div>

      </div>

      <button
        @click="addItem"
        class="bg-blue-600 text-white px-4 py-2 rounded"
      >
        Agregar
      </button>

    </div>

    <div
      v-if="items.length"
      class="bg-white mt-6 p-6 rounded shadow"
    >

      <table class="w-full">

        <thead>
          <tr class="border-b">
            <th class="text-left p-2">Producto</th>
            <th class="text-left p-2">Cantidad</th>
            <th class="text-left p-2">Precio</th>
            <th class="text-left p-2">Subtotal</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="(item,index) in items"
            :key="index"
          >
            <td class="p-2">{{ item.product.name }}</td>
            <td class="p-2">{{ item.quantity }}</td>
            <td class="p-2">Bs {{ item.unit_price }}</td>
            <td class="p-2">Bs {{ item.subtotal }}</td>
          </tr>
        </tbody>

      </table><br>

      <div>
        <label class="block mb-2 font-medium">
          Método de Pago
        </label>

        <select
          v-model="paymentMethod"
          class="w-full border rounded p-3"
        >
          <option value="EFECTIVO">
            Efectivo
          </option>

          <option value="QR">
            QR
          </option>
        </select>
      </div>


      <div v-if="paymentMethod === 'QR'">

        <img
          src="/qr/QR.jpg"
          class="w-64 mx-auto mt-4"
        >

        <p class="text-center mt-2">
          Escanee el QR para realizar el pago
        </p>

      </div><br>

      <div class="mt-4 text-right text-xl font-bold">
        Total: Bs {{ total }}
      </div>

      <div class="mt-4 text-right">
        <button
          @click="saveSale"
          class="bg-green-600 text-white px-6 py-2 rounded"
        >
          Registrar Venta
        </button>
      </div>


    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import api from '@/services/api'
import { saleService } from '@/services/saleService'

const customers = ref<any[]>([])
const products = ref<any[]>([])

const selectedCustomer = ref<any>(null)
const selectedProduct = ref<any>(null)

const quantity = ref(1)

const items = ref<any[]>([])
const paymentMethod = ref('EFECTIVO')

const total = computed(() =>
  items.value.reduce(
    (sum, item) => sum + item.subtotal,
    0
  )
)

const loadData = async () => {
  const customersRes = await api.get('/customers')
  const productsRes = await api.get('/products')

  customers.value = customersRes.data
  products.value = productsRes.data
}

const addItem = () => {

  if (!selectedProduct.value) return

  const subtotal =
    quantity.value *
    Number(selectedProduct.value.sale_price)

  items.value.push({
    product: selectedProduct.value,
    product_id: selectedProduct.value.id,
    quantity: quantity.value,
    unit_price: Number(selectedProduct.value.sale_price),
    subtotal
  })

  quantity.value = 1
}

const saveSale = async () => {

  if (!selectedCustomer.value) {
    alert('Seleccione un cliente')
    return
  }

  const payload = {
    customer_id: selectedCustomer.value.id,
    user_id: 1,
    total: total.value,
    payment_method: paymentMethod.value,

    details: items.value.map(item => ({
      product_id: item.product_id,  
      quantity: item.quantity,
      unit_price: item.unit_price,
      subtotal: item.subtotal
    }))
  }

  await saleService.create(payload)

  alert('Venta registrada correctamente')

  items.value = []
}

onMounted(loadData)
</script>