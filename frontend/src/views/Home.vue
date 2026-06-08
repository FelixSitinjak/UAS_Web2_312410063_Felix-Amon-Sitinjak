<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-600 to-purple-700">
    <!-- Navbar -->
    <nav class="bg-white/10 backdrop-blur-md border-b border-white/20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <h1 class="text-2xl font-bold text-white">E-Inventory</h1>
          </div>
          <div>
            <router-link
              to="/login"
              class="bg-white text-indigo-600 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition"
            >
              Login
            </router-link>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
      <div class="text-center">
        <h1 class="text-5xl font-bold text-white mb-6">
          Sistem Manajemen Inventaris Barang
        </h1>
        <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
          Kelola stok barang, kategori, supplier, dan riwayat transaksi dengan mudah dan efisien
        </p>
        <div class="flex justify-center gap-4">
          <router-link
            to="/login"
            class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition text-lg"
          >
            Mulai Sekarang
          </router-link>
        </div>
      </div>

      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16">
        <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
          <div class="text-center">
            <div class="text-4xl font-bold text-white mb-2">{{ statistics.total_products || 0 }}</div>
            <div class="text-white/80">Total Produk</div>
          </div>
        </div>
        <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
          <div class="text-center">
            <div class="text-4xl font-bold text-white mb-2">{{ statistics.total_stock || 0 }}</div>
            <div class="text-white/80">Total Stok</div>
          </div>
        </div>
        <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
          <div class="text-center">
            <div class="text-4xl font-bold text-white mb-2">{{ statistics.low_stock || 0 }}</div>
            <div class="text-white/80">Stok Rendah</div>
          </div>
        </div>
      </div>

      <!-- Features -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16">
        <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
          <div class="text-3xl mb-4">📦</div>
          <h3 class="text-xl font-semibold text-white mb-2">Manajemen Produk</h3>
          <p class="text-white/80">Kelola data produk dengan lengkap termasuk kategori dan supplier</p>
        </div>
        <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
          <div class="text-3xl mb-4">📊</div>
          <h3 class="text-xl font-semibold text-white mb-2">Tracking Stok</h3>
          <p class="text-white/80">Pantau pergerakan stok masuk dan keluar secara real-time</p>
        </div>
        <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
          <div class="text-3xl mb-4">🔒</div>
          <h3 class="text-xl font-semibold text-white mb-2">Keamanan Terjamin</h3>
          <p class="text-white/80">Sistem autentikasi token untuk keamanan data</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../utils/axios'

export default {
  name: 'Home',
  data() {
    return {
      statistics: {
        total_products: 0,
        total_stock: 0,
        low_stock: 0
      }
    }
  },
  async mounted() {
    try {
      const response = await api.get('/statistics')
      if (response.data.status === 'success') {
        this.statistics = response.data.data
      }
    } catch (err) {
      console.error('Failed to fetch statistics')
    }
  }
}
</script>
