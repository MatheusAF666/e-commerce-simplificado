<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-900">
    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow">
      <nav class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center text-gray-900 dark:text-white">
        <router-link to="/" class="text-2xl font-bold hover:text-gray-600">E-Commerce</router-link>
        <div class="flex gap-4">
          <router-link to="/" class="hover:text-blue-600">Home</router-link>
          <button @click="handleLogout" class="hover:text-red-600">Logout</button>
        </div>
      </nav>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
      <h1 class="text-2xl font-bold mb-4">Gestión de productos</h1>

      <button
        class="bg-blue-500 text-white px-4 py-2 rounded mb-4"
        @click="openForm()"ñ
      >
        Nuevo producto
      </button>

      <div v-if="loading" class="text-center">Cargando...</div>

      <table v-else class="w-full table-auto bg-white rounded shadow text-gray-900 dark:text-gray-900">
        <thead>
          <tr class="bg-gray-200">
            <th class="px-4 py-2 text-left">ID</th>
            <th class="px-4 py-2 text-left">Slug</th>
            <th class="px-4 py-2 text-left">Precio</th>
            <th class="px-4 py-2 text-left">Stock</th>
            <th class="px-4 py-2 text-left">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in products" :key="p.id" class="border-t hover:bg-gray-50">
            <td class="px-4 py-2">{{ p.id }}</td>
            <td class="px-4 py-2">{{ p.slug }}</td>
            <td class="px-4 py-2">${{ p.price }}</td>
            <td class="px-4 py-2">{{ p.stock }}</td>
            <td class="px-4 py-2">
              <button
                class="text-blue-600 mr-2 hover:underline"
                @click="openForm(p)"
              >Editar</button>
              <button
                class="text-red-600 hover:underline"
                @click="remove(p.id)"
              >Eliminar</button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Modal de formulario -->
      <div v-if="showForm" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
          <h2 class="text-xl mb-4 font-bold">
            {{ editing ? 'Editar producto' : 'Nuevo producto' }}
          </h2>
          <form @submit.prevent="submit" class="space-y-6">
            <h2 class="text-xl font-semibold mb-4">
              {{ editing ? 'Editar producto' : 'Nuevo producto' }}
            </h2>
            <div v-if="formErrors.general" class="mb-4 p-2 bg-red-100 text-red-700 rounded">
              {{ formErrors.general }}
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block mb-1 font-semibold">Slug</label>
                <input
                  v-model="form.slug"
                  required
                  class="border rounded w-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
                <p v-if="formErrors.slug" class="text-sm text-red-600 mt-1">
                  {{ formErrors.slug[0] }}
                </p>
              </div>

              <div>
                <label class="block mb-1 font-semibold">Precio</label>
                <input
                  type="number"
                  step="0.01"
                  v-model.number="form.price"
                  required
                  class="border rounded w-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block mb-1 font-semibold">Stock</label>
                <input
                  type="number"
                  v-model.number="form.stock"
                  required
                  class="border rounded w-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>

              <div>
                <label class="block mb-1 font-semibold">Imagen</label>
                <input
                  type="file"
                  @change="onFileChange"
                  accept="image/*"
                  class="border rounded w-full px-4 py-2"
                />
                <div v-if="form.image_preview" class="mt-2">
                  <img :src="form.image_preview" class="h-32 object-cover rounded" />
                </div>
              </div>
            </div>

            <div>
              <label class="block mb-1 font-semibold">Descripción</label>
              <textarea
                v-model="form.description"
                class="border rounded w-full px-4 py-2 h-32 focus:outline-none focus:ring-2 focus:ring-blue-500"
              ></textarea>
            </div>

            <div class="flex gap-2">
              <button
                type="submit"
                class="flex-1 bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600"
              >
                {{ editing ? 'Actualizar' : 'Guardar' }}
              </button>
              <button
                type="button"
                class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400"
                @click="cancel"
              >
                Cancelar
              </button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      products: [],
      showForm: false,
      editing: false,
      form: {
        id: null,
        slug: '',
        description: '',
        price: 0,
        stock: 0,
        image_path: '',
        image_file: null,
        image_preview: ''
      },
      formErrors: {}
    };
  },
  mounted() {
    this.load();
  },
  methods: {
    load() {
      axios.get('/admin/products/list').then((res) => {
        this.products = res.data;
      });
    },
    openForm(product = null) {
      if (product) {
        this.editing = true;
        this.form = { ...product };
      } else {
        this.editing = false;
        this.form = {
          id: null,
          slug: '',
          description: '',
          price: 0,
          stock: 0,
          image_path: ''
        };
      }
      this.showForm = true;
    },
    cancel() {
      this.showForm = false;
    },
    onFileChange(event) {
      const file = event.target.files[0];
      if (file) {
        this.form.image_file = file;
        this.form.image_preview = URL.createObjectURL(file);
      }
    },
    submit() {
      this.formErrors = {};
      const payload = new FormData();
      payload.append('slug', this.form.slug);
      payload.append('description', this.form.description || '');
      payload.append('price', this.form.price);
      payload.append('stock', this.form.stock);
      if (this.form.image_file) {
        payload.append('image', this.form.image_file);
      }

      let request;
      if (this.editing) {
        // use PUT directly
        request = axios.put(
          `/admin/products/${this.form.id}`,
          payload,
          { headers: { 'Content-Type': 'multipart/form-data' } }
        );
      } else {
        request = axios.post('/admin/products', payload, {
          headers: { 'Content-Type': 'multipart/form-data' }
        });
      }

      request.then(() => {
        this.load();
        this.showForm = false;
      }).catch(error => {
        if (error.response && error.response.data) {
          // collect validation messages
          this.formErrors = error.response.data.errors || {general: error.response.data.message};
        } else {
          this.formErrors = {general: 'Ocurrió un error'};
        }
      });
    },
    remove(id) {
      if (confirm('¿Eliminar este producto?')) {
        axios.delete(`/admin/products/${id}`).then(() => {
          this.load();
        });
      }
    }
  }
};
</script>

<style scoped>
/* estilos opcionales */
</style>
