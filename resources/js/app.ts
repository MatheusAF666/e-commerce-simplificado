import '../css/app.css';
import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import axios from 'axios';
import { useAuth } from './composables/useAuth';

import App from './App.vue';

// ============================================
// Configuración de Axios
// ============================================

axios.defaults.baseURL = '/api';
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.withCredentials = true;
axios.defaults.headers.common['Accept'] = 'application/json';

const getCsrfToken = () => {
    const token = document.querySelector('meta[name="csrf-token"]');
    return token ? token.getAttribute('content') : null;
};

const csrfToken = getCsrfToken();
if (csrfToken) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
}

axios.interceptors.request.use(function (config) {
    const token = getCsrfToken();
    if (token) {
        config.headers['X-CSRF-TOKEN'] = token;
    }
    return config;
}, function (error) {
    return Promise.reject(error);
});

axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response?.status === 419) {
            console.error('CSRF token mismatch, reloading page...');
            window.location.reload();
        } else if (error.response?.status === 401) {
            console.error('Unauthorized - authentication failed');
        }
        return Promise.reject(error);
    }
);

// ============================================
// Definición de Rutas
// ============================================

const routes = [
  {
    path: '/',
    name: 'home',
    component: () => import('./views/Home.vue')
  },
  {
    path: '/login',
    name: 'login',
    component: () => import('./views/auth/Login.vue')
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('./views/auth/Register.vue')
  },
  {
    path: '/products/:slug',
    name: 'product',
    component: () => import('./views/ProductDetail.vue')
  },
  {
    path: '/admin',
    name: 'admin.products',
    component: () => import('./views/Admin/Products.vue'),
    meta: { requiresAuth: true }
  },
];

// ============================================
// Configuración del Router
// ============================================

const router = createRouter({
  history: createWebHistory(),
  routes
});

router.beforeEach(async (to, from, next) => {
  const { isAuthenticated, checkAuth } = useAuth();
  
  if (to.meta.requiresAuth) {
    await checkAuth();
    
    if (!isAuthenticated.value) {
      next({ name: 'login', query: { redirect: to.fullPath } });
      return;
    }
  }
  
  next();
});

// ============================================
// Creación e Inicialización de la Aplicación
// ============================================

const app = createApp(App);

app.config.globalProperties.$http = axios;

app.use(router);

const { checkAuth } = useAuth();
checkAuth().then(() => {
  app.mount('#app');
});
