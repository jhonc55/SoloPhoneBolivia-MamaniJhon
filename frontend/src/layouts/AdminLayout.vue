<template>
  <div class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    <aside
      class="fixed left-0 top-0 h-screen w-64 bg-slate-900 text-white overflow-y-auto"
    >

      <div class="p-6 border-b border-slate-700">
        <h1 class="text-xl font-bold">
          SoloPhones
        </h1>
      </div>

      <div class="p-6 border-b border-slate-700">

        <div class="flex items-center gap-3">

            <div
              class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-lg"
            >
              {{ user?.name?.charAt(0) }}
            </div>

            <div>

              <h2 class="font-bold text-lg text-white">
                {{ user?.name }}
              </h2>

              <span
                class="inline-block mt-1 px-3 py-1 text-xs rounded-full bg-green-600 text-white"
              >
                {{ user?.role?.name }}
              </span>

            </div>

          </div>

        </div>

      <nav class="p-4 space-y-2">

        <RouterLink
          to="/admin/dashboard"
          class="block p-3 rounded hover:bg-slate-700"
        >
          Dashboard
        </RouterLink>

        <RouterLink
          to="/admin/productos"
          class="block p-3 rounded hover:bg-slate-700"
        >
          Productos
        </RouterLink>

        <RouterLink
          to="/admin/ventas"
          class="block p-3 rounded hover:bg-slate-700"
        >
          Ventas
        </RouterLink>

        <RouterLink
          to="/admin/clientes"
          class="block p-3 rounded hover:bg-slate-700"
        >
          Clientes
        </RouterLink>

        <RouterLink
          v-if="user.role?.name === 'Administrador'"
          to="/admin/categorias"
          class="block p-3 rounded hover:bg-slate-700"
        >
          Categorías
        </RouterLink>

        <RouterLink
          v-if="user.role?.name === 'Administrador'"
          to="/admin/marcas"
          class="block p-3 rounded hover:bg-slate-700"
        >
          Marcas
        </RouterLink>

        <RouterLink
          v-if="user.role?.name === 'Administrador'"
          to="/admin/usuarios"
          class="block p-3 rounded hover:bg-slate-700"
        >
          Usuarios
        </RouterLink>

        <RouterLink
          v-if="user.role?.name === 'Administrador'"
          to="/admin/auditoria"
          class="block p-3 rounded hover:bg-slate-700"
        >
          Auditoría
        </RouterLink>

        <RouterLink
          to="/admin/reportes"
          class="block p-3 rounded hover:bg-slate-700"
        >
          Reportes
        </RouterLink>

        <button
          @click="logout"
          class="w-full text-left p-3 rounded hover:bg-red-600 mt-6"
        >
          Cerrar Sesión
        </button>

      </nav>

    </aside>

    <!-- Contenido -->
    <main class="flex-1 ml-64 p-8">
      <RouterView />
    </main>

  </div>
</template>

<script setup lang="ts">
import { authService } from '@/services/authService'

import { computed } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const user = computed(() =>
  JSON.parse(localStorage.getItem('user') || '{}')
)

async function logout() {

  try {

    await authService.logout()

  } catch (error) {
    console.error(error)
  }

  localStorage.removeItem('token')
  localStorage.removeItem('user')

  router.push('/login')

}
</script>