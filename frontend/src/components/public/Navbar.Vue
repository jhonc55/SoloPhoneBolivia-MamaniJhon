<template>
  <header class="bg-black text-white shadow-lg">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">

      <h1 class="text-2xl font-bold">
        SoloPhones
      </h1>

      <nav class="hidden md:flex gap-6">
        <RouterLink to="/">Inicio</RouterLink>
        <RouterLink to="/catalogo">Catálogo</RouterLink>
        <RouterLink to="/login">Administración</RouterLink>
      </nav>

    </div>
  </header>
</template>