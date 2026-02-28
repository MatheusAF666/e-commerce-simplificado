<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow">
      <nav class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center text-gray-900 dark:text-white">
        <div class="text-2xl font-bold">E-Commerce</div>
        <div class="flex gap-4">
          <router-link to="/" class="hover:text-blue-600">Home</router-link>
          <router-link v-if="!isAuthenticated" to="/login" class="hover:text-blue-600">Login</router-link>
          <router-link v-if="!isAuthenticated" to="/register" class="hover:text-blue-600">Register</router-link>
          <router-link v-if="isAuthenticated" to="/admin" class="hover:text-blue-600">Admin</router-link>
          <button v-if="isAuthenticated" @click="handleLogout" class="hover:text-red-600">Logout</button>
        </div>
      </nav>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
      <h1 class="text-4xl font-bold mb-8">Productos</h1>
      
      <div v-if="loading" class="text-center">Cargando...</div>
      
      <div v-else-if="products.length === 0" class="text-center text-gray-600">
        No hay productos disponibles
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div 
          v-for="product in products" 
          :key="product.id"
          class="bg-white rounded-lg shadow p-4 hover:shadow-lg cursor-pointer"
          @click="$router.push({ name: 'product', params: { slug: product.slug } })"
        >
          <img 
            v-if="product.image_path"
            :src="product.image_path" 
            :alt="product.slug"
            class="w-full h-48 object-cover rounded mb-4"
          />
          <div v-else class="w-full h-48 bg-gray-200 rounded mb-4 flex items-center justify-center">
            <span class="text-gray-400">Sin imagen</span>
          </div>
          <h2 class="text-xl font-semibold mb-2">{{ product.slug }}</h2>
          <p class="text-gray-600 mb-4 line-clamp-2">{{ product.description }}</p>
          <div class="flex justify-between items-center">
            <span class="text-2xl font-bold text-blue-600">${{ product.price }}</span>
            <span class="text-sm" :class="product.stock > 0 ? 'text-green-600' : 'text-red-600'">
              {{ product.stock > 0 ? `Stock: ${product.stock}` : 'Agotado' }}
            </span>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useAuth } from '../composables/useAuth';
import { useRouter } from 'vue-router';

interface Product {
  id: number;
  slug: string;
  description: string;
  price: number;
  stock: number;
  image_path?: string;
}

const router = useRouter();
const { isAuthenticated, logout } = useAuth();

const products = ref<Product[]>([]);
const loading = ref(true);

onMounted(async () => {
  try {
    const response = await axios.get('/products');
    products.value = response.data;
  } catch (error) {
    console.error('Error loading products:', error);
  } finally {
    loading.value = false;
  }
});

const handleLogout = async () => {
  await logout();
  router.push({ name: 'home' });
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
