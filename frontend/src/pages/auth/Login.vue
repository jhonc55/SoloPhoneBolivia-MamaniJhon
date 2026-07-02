<template>
  <div class="min-h-screen bg-gradient-to-r from-blue-700 to-blue-500 flex items-center justify-center">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-10">

      <div class="text-center mb-8">

        <div class="text-6xl mb-3">
          📱
        </div>

        <h1 class="text-4xl font-bold text-gray-800">
          SoloPhones
        </h1>

        <p class="text-gray-500 mt-2">
          Panel de Administración
        </p>

      </div>

      <form @submit.prevent="login">

        <div class="mb-5">

          <label class="block mb-2 font-semibold text-gray-700">
            Correo electrónico
          </label>

          <input
            v-model="email"
            type="email"
            placeholder="admin@solophones.com"
            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none"
          >

        </div>

        <div class="mb-6">

          <label class="block mb-2 font-semibold text-gray-700">
            Contraseña
          </label>

          <input
            v-model="password"
            type="password"
            placeholder="********"
            class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none"
          >

        </div>

        <button
          type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition"
        >
          Iniciar Sesión
        </button>

        <p
          v-if="error"
          class="mt-4 text-center text-red-500"
        >
          {{ error }}
        </p>

      </form>

      <div class="mt-8 text-center text-sm text-gray-500">
        SoloPhones Bolivia © 2026
      </div>

    </div>

  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { authService } from '@/services/authService'

const router = useRouter()

const email = ref('')
const password = ref('')
const error = ref('')

async function login() {

  try {

    const response = await authService.login({
      email: email.value,
      password: password.value
    })

    localStorage.setItem(
      'token',
      response.data.token
    )

    localStorage.setItem(
      'user',
      JSON.stringify(response.data.user)
    )

    router.push('/admin/dashboard')

  } catch (err) {

    console.error(err)

    error.value =
      'Correo o contraseña incorrectos'

  }

}
</script>