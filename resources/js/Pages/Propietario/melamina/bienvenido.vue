<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold">Dashboard Principal</h1>
    <p class="mt-4">Bienvenido, {{ user.name }}</p>
    <p class="text-gray-600">Rol: {{ user.role }}</p>
    
    <!-- Menú según rol -->
    <div class="mt-6">
      <div v-if="user.role === 'propietario'">
        <h2 class="text-xl font-semibold mb-4">Menú Propietario</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <a v-if="user.propietario && user.propietario.especialidad_propietario && user.propietario.especialidad_propietario.includes('Melamina')" 
             :href="route('dashboard.melamina')"
             class="block p-6 bg-blue-100 rounded-lg hover:bg-blue-200 transition duration-200">
            <h3 class="text-lg font-semibold text-blue-800">Módulo Melamina</h3>
            <p class="text-blue-600 mt-2">Gestionar productos de melamina</p>
          </a>
          
          <a v-if="user.propietario && user.propietario.especialidad_propietario && user.propietario.especialidad_propietario.includes('Construcción')"
             :href="route('dashboard.construccion')"
             class="block p-6 bg-green-100 rounded-lg hover:bg-green-200 transition duration-200">
            <h3 class="text-lg font-semibold text-green-800">Módulo Construcción</h3>
            <p class="text-green-600 mt-2">Gestionar proyectos de construcción</p>
          </a>
        </div>
      </div>

      <div v-else-if="user.role === 'cliente'">
        <h2 class="text-xl font-semibold mb-4">Menú Cliente</h2>
        <a :href="route('dashboard.cliente')"
           class="block p-6 bg-yellow-100 rounded-lg hover:bg-yellow-200 transition duration-200">
          <h3 class="text-lg font-semibold text-yellow-800">Mi Panel de Cliente</h3>
          <p class="text-yellow-600 mt-2">Ver mis proyectos y comunicaciones</p>
        </a>
      </div>

      <div v-else-if="user.role === 'trabajador'">
        <h2 class="text-xl font-semibold mb-4">Menú Trabajador</h2>
        <a :href="route('dashboard.trabajador')"
           class="block p-6 bg-purple-100 rounded-lg hover:bg-purple-200 transition duration-200">
          <h3 class="text-lg font-semibold text-purple-800">Mi Panel de Trabajador</h3>
          <p class="text-purple-600 mt-2">Gestionar mis actividades y proyectos</p>
        </a>
      </div>
    </div>

    <!-- Botón de logout -->
    <form @submit.prevent="logout" class="mt-8">
      <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
        Cerrar Sesión
      </button>
    </form>
  </div>
</template>

<script>
import { router } from '@inertiajs/vue3'

export default {
  props: {
    user: Object
  },

  methods: {
    logout() {
      router.post('/logout')
    }
  }
}
</script>