<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow">
      <nav class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center text-gray-900 dark:text-white">
        <router-link to="/" class="text-2xl font-bold hover:text-gray-600">E-Commerce</router-link>
        <div class="flex gap-4">
          <router-link to="/" class="hover:text-blue-600">Home</router-link>
          <router-link v-if="!isAuthenticated" to="/login" class="hover:text-blue-600">Login</router-link>
          <router-link v-if="!isAuthenticated" to="/register" class="hover:text-blue-600">Register</router-link>
          <router-link v-if="isAuthenticated" to="/admin" class="hover:text-blue-600">Admin</router-link>
          <button v-if="isAuthenticated" @click="handleLogout" class="hover:text-red-600">Logout</button>
        </div>
      </nav>
    </header>

    <div class="flex items-center justify-center py-16">
      <div class="bg-white rounded-lg shadow-lg p-8 max-w-md w-full text-gray-900 dark:text-gray-900">
      <h1 class="text-3xl font-bold mb-6 text-center">Crear Cuenta</h1>
      
      <form @submit.prevent="handleRegister">
        <div class="mb-4">
          <label class="block text-gray-700 font-semibold mb-2">Nombre</label>
          <input 
            v-model="form.name"
            type="text" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 placeholder-gray-400 dark:placeholder-gray-500"
            placeholder="Tu nombre"
            required
          />
        </div>
        
        <fieldset class="mb-4">
          <legend class="block text-gray-700 font-semibold mb-2">Dirección</legend>

          <div class="mb-2">
            <input
              v-model="form.street"
              type="text"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 placeholder-gray-400 dark:placeholder-gray-500"
              placeholder="Calle y número"
              required
            />
          </div>

          <div class="mb-2">
            <input
              v-model="form.city"
              type="text"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 placeholder-gray-400 dark:placeholder-gray-500"
              placeholder="Ciudad"
              required
            />
          </div>

          <div>
            <input
              v-model="form.postal_code"
              type="text"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 placeholder-gray-400 dark:placeholder-gray-500"
              placeholder="Código postal"
              required
            />
          </div>
        </fieldset>
        
        <div class="mb-4">
          <label class="block text-gray-700 font-semibold mb-2">Email</label>
          <input 
            v-model="form.email"
            type="email" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 placeholder-gray-400 dark:placeholder-gray-500"
            placeholder="tu@email.com"
            required
          />
        </div>
        
        <div class="mb-4">
          <label class="block text-gray-700 font-semibold mb-2">Contraseña</label>
          <input 
            v-model="form.password"
            type="password" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
            placeholder="••••••••"
            required
          />
        </div>
        
        <div class="mb-6">
          <label class="block text-gray-700 font-semibold mb-2">Confirmar Contraseña</label>
          <input 
            v-model="form.password_confirmation"
            type="password" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600"
            placeholder="••••••••"
            required
          />
        </div>
        
        <div v-if="error" class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
          {{ error }}
        </div>
        
        <button 
          type="submit"
          :disabled="loading"
          class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50"
        >
          {{ loading ? 'Cargando...' : 'Registrarse' }}
        </button>
      </form>
      
      <p class="text-center mt-6 text-gray-600">
        ¿Ya tienes cuenta? 
        <router-link to="/login" class="text-blue-600 hover:underline font-semibold">
          Inicia sesión
        </router-link>
      </p>
    </div>
  </div>
</div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuth } from '../../composables/useAuth';

const router = useRouter();
const { register, loading, isAuthenticated, logout } = useAuth();

const handleLogout = async () => {
  await logout();
  router.push({ name: 'home' });
};

const form = ref({
  name: '',
  street: '',
  city: '',
  postal_code: '',
  email: '',
  password: '',
  password_confirmation: '',
});

const error = ref('');

const handleRegister = async () => {
  error.value = '';
  
  if (form.value.password !== form.value.password_confirmation) {
    error.value = 'Las contraseñas no coinciden';
    return;
  }
  
  // ensure all address parts are provided
  if (!form.value.street || !form.value.city || !form.value.postal_code) {
    error.value = 'La dirección debe incluir calle, ciudad y código postal';
    return;
  }
  
  // combine into single string if backend expects one field
  const payload = {
    ...form.value,
    address: `${form.value.street}, ${form.value.city}, ${form.value.postal_code}`,
  };

  const result = await register(payload);
  
  if (result.success) {
    router.push({ name: 'home' });
  } else {
    error.value = result.message || 'Error al registrarse';
  }
};
</script>
