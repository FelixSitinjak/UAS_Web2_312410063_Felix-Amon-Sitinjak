<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Sidebar -->
    <div class="fixed left-0 top-0 h-full w-64 bg-gray-900 text-white shadow-lg">
      <div class="p-6">
        <h1 class="text-2xl font-bold">E-Inventory</h1>
        <p class="text-gray-400 text-sm mt-1">Manajemen Inventaris</p>
      </div>
      
      <nav class="mt-6">
        <router-link
          to="/dashboard"
          class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition"
          :class="{ 'bg-gray-800 text-white': $route.name === 'Dashboard' }"
        >
          <span class="mr-3">📊</span>
          Dashboard
        </router-link>
        <router-link
          to="/products"
          class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition"
          :class="{ 'bg-gray-800 text-white': $route.name === 'Products' }"
        >
          <span class="mr-3">📦</span>
          Produk
        </router-link>
        <router-link
          to="/categories"
          class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition"
          :class="{ 'bg-gray-800 text-white': $route.name === 'Categories' }"
        >
          <span class="mr-3">🏷️</span>
          Kategori
        </router-link>
        <router-link
          to="/suppliers"
          class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition"
          :class="{ 'bg-gray-800 text-white': $route.name === 'Suppliers' }"
        >
          <span class="mr-3">🏢</span>
          Supplier
        </router-link>
        <router-link
          to="/stock-history"
          class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-800 hover:text-white transition"
          :class="{ 'bg-gray-800 text-white': $route.name === 'StockHistory' }"
        >
          <span class="mr-3">📜</span>
          Riwayat Stok
        </router-link>
      </nav>
      
      <div class="absolute bottom-0 left-0 right-0 p-6">
        <button
          @click="handleLogout"
          class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg transition flex items-center justify-center"
        >
          <span class="mr-2">🚪</span>
          Logout
        </button>
      </div>
    </div>

    <!-- Main Content -->
    <div class="ml-64">
      <!-- Top Bar -->
      <div class="bg-white shadow-sm px-8 py-4 flex justify-between items-center">
        <h2 class="text-2xl font-semibold text-gray-800">{{ pageTitle }}</h2>
        <div class="flex items-center">
          <span class="text-gray-600">Halo, {{ user?.full_name || 'Admin' }}</span>
        </div>
      </div>

      <!-- Page Content -->
      <div class="p-8">
        <slot />
      </div>
    </div>
  </div>
</template>

<script>
import api from '../utils/axios'

export default {
  name: 'Layout',
  computed: {
    pageTitle() {
      const titles = {
        Dashboard: 'Dashboard',
        Products: 'Manajemen Produk',
        Categories: 'Manajemen Kategori',
        Suppliers: 'Manajemen Supplier',
        StockHistory: 'Riwayat Stok'
      }
      return titles[this.$route.name] || 'Dashboard'
    },
    user() {
      const userStr = localStorage.getItem('user')
      return userStr ? JSON.parse(userStr) : null
    }
  },
  methods: {
    async handleLogout() {
      try {
        await api.post('/auth/logout')
      } catch (err) {
        console.error('Logout error:', err)
      } finally {
        localStorage.removeItem('token')
        localStorage.removeItem('user')
        localStorage.removeItem('isLoggedIn')
        this.$router.push('/login')
      }
    }
  }
}
</script>
