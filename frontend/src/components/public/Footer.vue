<template>
  <footer class="bg-slate-950 text-white mt-20">

    <div
      class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-4 gap-10"
    >

      <!-- Logo -->
      <div>

        <div class="flex items-center gap-3 mb-4">

          <div
            class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center font-bold"
          >
            S
          </div>

          <div>

            <h2 class="text-2xl font-bold">
              SoloPhones
            </h2>

            <p class="text-sm text-gray-400">
              Bolivia
            </p>

          </div>

        </div>

        <p class="text-gray-400">
          Tu tienda tecnológica de confianza para smartphones,
          accesorios y dispositivos electrónicos.
        </p>

      </div>

      <!-- Enlaces -->
      <div>

        <h3 class="font-bold text-lg mb-4">
          Enlaces Rápidos
        </h3>

        <ul class="space-y-2 text-gray-400">

          <li>
            <RouterLink
              to="/"
              class="hover:text-white"
            >
              Inicio
            </RouterLink>
          </li>

          <li>
            <RouterLink
              to="/catalogo"
              class="hover:text-white"
            >
              Catálogo
            </RouterLink>
          </li>

          <li>
            <RouterLink
              to="/login"
              class="hover:text-white"
            >
              Iniciar Sesión
            </RouterLink>
          </li>

        </ul>

      </div>

      <!-- Información -->
      <div>

        <h3 class="font-bold text-lg mb-4">
          Información
        </h3>

        <ul class="space-y-2 text-gray-400">

          <li>Garantía Oficial</li>
          <li>Envíos Nacionales</li>
          <li>Soporte Técnico</li>
          <li>Compras Seguras</li>

        </ul>

      </div>

      <!-- Contacto -->
      <div>

        <h3 class="font-bold text-lg mb-4">
          Contacto
        </h3>

        <ul class="space-y-2 text-gray-400">

          <li>📍 Potosí, Bolivia</li>
          <li>📞 +591 70000000</li>
          <li>✉ ventas@solophones.com</li>

        </ul>

      </div>

    </div>

    <div
      class="border-t border-slate-800 py-6 text-center text-gray-500"
    >
      © 2026 SoloPhones Bolivia. Todos los derechos reservados.
    </div>

  </footer>
</template>