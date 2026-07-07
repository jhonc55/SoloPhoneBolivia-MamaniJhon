<template>
  <section
    class="bg-gradient-to-r from-slate-950 via-blue-950 to-indigo-950 text-white"
  >
    <div
      class="container mx-auto px-6 py-20 grid md:grid-cols-2 gap-10 items-center"
    >
      <!-- Texto -->
      <div>

        

        <span
          class="bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-semibold"
        >
          BIENVENIDO A
        </span>

        <h1
          class="text-5xl md:text-6xl font-bold mt-6 mb-4 leading-tight"
        >
          SoloPhones Bolivia
        </h1>

        <p
          class="text-xl text-gray-300 mb-8"
        >
          Los mejores celulares nuevos y reacondicionados
          al mejor precio del mercado.
        </p>

        <div class="mt-8 flex max-w-xl">

          <input
            v-model="search"
            @keyup.enter="searchProducts"
            type="text"
            placeholder="Buscar iPhone, Samsung, Xiaomi..."
            class="flex-1 px-5 py-4 rounded-l-xl bg-white text-black placeholder-gray-500"
          >

          <button
            @click="searchProducts"
            class="bg-blue-600 hover:bg-blue-700 px-8 rounded-r-xl font-semibold text-white"
          >
            Buscar
          </button>

        </div> <br>

        <!-- Beneficios -->
        <div
          class="grid grid-cols-2 gap-4 mb-8"
        >
          <div class="flex items-center gap-2">
            🛡️
            <span>Garantía oficial</span>
          </div>

          <div class="flex items-center gap-2">
            🚚
            <span>Envíos a Bolivia</span>
          </div>

          <div class="flex items-center gap-2">
            💳
            <span>Pago QR y efectivo</span>
          </div>

          <div class="flex items-center gap-2">
            🎧
            <span>Soporte al cliente</span>
          </div>
        </div>

        <RouterLink
          to="/catalogo"
          class="bg-blue-600 hover:bg-blue-700 transition px-8 py-4 rounded-xl font-bold inline-block"
        >
          Ver Catálogo →
        </RouterLink>

        <!-- Clientes -->
        <div class="mt-8">
          <p class="text-gray-300">
            ⭐⭐⭐⭐⭐ +2500 clientes satisfechos
          </p>
        </div>

      </div>

      <!-- Imagen -->
      <div class="relative flex justify-center">

        <div
          class="absolute w-80 h-80 rounded-full bg-blue-500/30 blur-3xl"
        ></div>

        <img
          src="/products/imgpng.png"
          alt="iPhone 16 Pro"
        >

        <!-- Oferta -->
        <div
          class="absolute right-0 top-10 bg-slate-900 p-6 rounded-2xl shadow-2xl border border-blue-500"
        >
          <p
            class="text-sm text-gray-400"
          >
            OFERTAS ESPECIALES
          </p>

          <h2
            class="text-5xl font-bold text-red-500"
          >
            20%
          </h2>

          <p class="mb-4">
            OFF
          </p>

          <button
            class="bg-white text-black px-4 py-2 rounded-lg font-semibold"
          >
            Ver ofertas
          </button>

        </div>

      </div>

    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const search = ref('')

function searchProducts() {
  if (!search.value.trim()) return

  router.push(`/catalogo?q=${search.value}`)
}
</script>