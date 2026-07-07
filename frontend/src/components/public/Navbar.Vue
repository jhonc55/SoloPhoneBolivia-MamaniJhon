<template>
  <header
    class="sticky top-0 z-50 backdrop-blur-md bg-slate-950/90 border-b border-slate-800"
  >
    <div
      class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center"
    >

      <!-- Logo -->
      <RouterLink
        to="/"
        class="flex items-center gap-3"
      >
        <div
          class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center font-bold"
        >
          S
        </div>

        <div>
          <h1 class="text-white text-2xl font-bold">
            SoloPhones
          </h1>

          <p
            class="text-xs text-gray-400"
          >
            Bolivia
          </p>
        </div>
      </RouterLink>

      <!-- Menú -->
      <nav
        class="hidden md:flex items-center gap-8"
      >
        <RouterLink
          to="/"
          class="text-gray-300 hover:text-white transition"
        >
          Inicio
        </RouterLink>

        <RouterLink
          to="/catalogo"
          class="text-gray-300 hover:text-white transition"
        >
          Catálogo
        </RouterLink>

        <RouterLink
          to="/login"
          class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl font-semibold transition"
        >
          Iniciar Sesión
        </RouterLink>
      </nav>

    </div>
  </header>
</template>