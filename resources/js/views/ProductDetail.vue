<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow">
      <nav class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center text-gray-900 dark:text-white">
        <router-link to="/" class="text-2xl font-bold hover:text-gray-600">E-Commerce</router-link>
        <div class="flex gap-4">
          <router-link to="/" class="hover:text-blue-600">Home</router-link>
          <router-link v-if="!isAuthenticated" to="/login" class="hover:text-blue-600">Login</router-link>
          <router-link v-if="isAuthenticated" to="/admin" class="hover:text-blue-600">Admin</router-link>
          <button v-if="isAuthenticated" @click="handleLogout" class="hover:text-red-600">Logout</button>
        </div>
      </nav>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 py-8">
      <div v-if="loading" class="text-center text-xl">Cargando...</div>
      
      <div v-else-if="product" class="bg-white rounded-lg shadow p-8">
        <button @click="$router.back()" class="text-blue-600 hover:underline mb-4">← Volver</button>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div>
            <img 
              v-if="product.image_path"
              :src="product.image_path" 
              :alt="product.slug"
              class="w-full rounded-lg"
            />
            <div v-else class="w-full bg-gray-200 rounded-lg flex items-center justify-center h-96">
              <span class="text-gray-400">Sin imagen</span>
            </div>
          </div>
          
          <div>
            <h1 class="text-4xl font-bold mb-4">{{ product.slug }}</h1>
            <p class="text-gray-600 mb-6 text-lg">{{ product.description }}</p>
            
            <div class="mb-6">
              <span class="text-5xl font-bold text-blue-600">${{ product.price }}</span>
            </div>
            
            <div class="mb-6">
              <span v-if="product.stock > 0" class="text-green-600 text-lg font-semibold">
                Stock disponible: {{ product.stock }}
              </span>
              <span v-else class="text-red-600 text-lg font-semibold">
                Producto agotado
              </span>
            </div>
            
            <button 
              v-if="product.stock > 0"
              class="bg-blue-600 text-white px-8 py-3 rounded-lg text-lg font-semibold hover:bg-blue-700 w-full"
              @click="addToCart"
            >
              Agregar al carrito
            </button>
          </div>
        </div>
      </div>
      
      <div v-else class="text-center text-gray-600">
        Producto no encontrado
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useAuth } from '../composables/useAuth';
import { useRouter, useRoute } from 'vue-router';

interface Product {
  slug: string;
  description: string;
  price: number;
  stock: number;
  image_path: string | null;
}

const route = useRoute();
const router = useRouter();
const { isAuthenticated, logout } = useAuth();

const product = ref<Product | null>(null);
const loading = ref(true);

onMounted(async () => {
  try {
    const slug = route.params.slug;
    const response = await axios.get(`/products/${slug}`);
    product.value = response.data;
  } catch (error) {
    console.error('Error loading product:', error);
  } finally {
    loading.value = false;
  }
});

const addToCart = () => {
  alert('Función de carrito por implementar');
};

const handleLogout = async () => {
  await logout();
  router.push({ name: 'home' });
};
</script>
