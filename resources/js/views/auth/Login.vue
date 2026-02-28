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
      <h1 class="text-3xl font-bold mb-6 text-center">Iniciar Sesión</h1>
      
      <form @submit.prevent="handleLogin">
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
        
        <div class="mb-6">
          <label class="block text-gray-700 font-semibold mb-2">Contraseña</label>
          <input 
            v-model="form.password"
            type="password" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 placeholder-gray-400 dark:placeholder-gray-500"
            placeholder="••••••••"
            required
          />
        </div>
        
        <div class="mb-4">
          <label class="flex items-center">
            <input 
              v-model="form.remember"
              type="checkbox" 
              class="h-4 w-4"
            />
            <span class="ml-2 text-gray-700">Recuérdame</span>
          </label>
        </div>
        
        <div v-if="error" class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
          {{ error }}
        </div>
        
        <button 
          type="submit"
          :disabled="loading"
          class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50"
        >
          {{ loading ? 'Cargando...' : 'Iniciar Sesión' }}
        </button>
      </form>
      
      <p class="text-center mt-6 text-gray-600">
        ¿No tienes cuenta? 
        <router-link to="/register" class="text-blue-600 hover:underline font-semibold">
          Regístrate aquí
        </router-link>
      </p>
    </div>
  </div>
</div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuth } from '../../composables/useAuth';

const router = useRouter();
const route = useRoute();
const { login, loading, isAuthenticated, logout } = useAuth();

const handleLogout = async () => {
  await logout();
  router.push({ name: 'home' });
};

const form = ref({
  email: '',
  password: '',
  remember: false,
});

const error = ref('');

const handleLogin = async () => {
  error.value = '';
  const result = await login(form.value);
  
  if (result.success) {
    const redirect = route.query.redirect as string || '/';
    router.push(redirect);
  } else {
    error.value = result.message || 'Error al iniciar sesión';
  }
};
</script>
