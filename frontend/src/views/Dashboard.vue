<template>
  <Layout>
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-500 text-sm">Total Produk</p>
            <p class="text-3xl font-bold text-gray-800">{{ statistics.total_products }}</p>
          </div>
          <div class="text-4xl">📦</div>
        </div>
      </div>
      
      <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-500 text-sm">Total Stok</p>
            <p class="text-3xl font-bold text-gray-800">{{ statistics.total_stock }}</p>
          </div>
          <div class="text-4xl">📊</div>
        </div>
      </div>
      
      <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-500 text-sm">Stok Rendah</p>
            <p class="text-3xl font-bold text-gray-800">{{ statistics.low_stock }}</p>
          </div>
          <div class="text-4xl">⚠️</div>
        </div>
      </div>
      
      <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-500 text-sm">Total Kategori</p>
            <p class="text-3xl font-bold text-gray-800">{{ totalCategories }}</p>
          </div>
          <div class="text-4xl">🏷️</div>
        </div>
      </div>
    </div>

    <!-- Recent Stock History -->
    <div class="bg-white rounded-xl shadow-md p-6">
      <h3 class="text-xl font-semibold text-gray-800 mb-4">Riwayat Stok Terbaru</h3>
      <div v-if="recentHistory.length === 0" class="text-gray-500 text-center py-8">
        Belum ada riwayat stok
      </div>
      <div v-else class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gray-50">
              <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Produk</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Tipe</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Jumlah</th>
              <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in recentHistory.slice(0, 5)" :key="item.id" class="border-b hover:bg-gray-50">
              <td class="px-4 py-3 text-sm text-gray-800">{{ item.product_name }}</td>
              <td class="px-4 py-3">
                <span
                  :class="item.type === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                  class="px-2 py-1 rounded-full text-xs font-semibold"
                >
                  {{ item.type === 'in' ? 'Masuk' : 'Keluar' }}
                </span>
              </td>
              <td class="px-4 py-3 text-sm text-gray-800">{{ item.quantity }}</td>
              <td class="px-4 py-3 text-sm text-gray-600">{{ formatDate(item.created_at) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </Layout>
</template>

<script>
import api from '../utils/axios'
import Layout from '../components/Layout.vue'

export default {
  name: 'Dashboard',
  components: {
    Layout
  },
  data() {
    return {
      statistics: {
        total_products: 0,
        total_stock: 0,
        low_stock: 0
      },
      recentHistory: [],
      totalCategories: 0
    }
  },
  async mounted() {
    await this.fetchStatistics()
    await this.fetchRecentHistory()
    await this.fetchCategories()
  },
  methods: {
    async fetchStatistics() {
      try {
        const response = await api.get('/statistics')
        if (response.data.status === 'success') {
          this.statistics = response.data.data
        }
      } catch (err) {
        console.error('Failed to fetch statistics')
      }
    },
    async fetchRecentHistory() {
      try {
        const response = await api.get('/stock-history')
        if (response.data.status === 'success') {
          this.recentHistory = response.data.data
        }
      } catch (err) {
        console.error('Failed to fetch stock history')
      }
    },
    async fetchCategories() {
      try {
        const response = await api.get('/categories')
        if (response.data.status === 'success') {
          this.totalCategories = response.data.data.length
        }
      } catch (err) {
        console.error('Failed to fetch categories')
      }
    },
    formatDate(dateString) {
      return new Date(dateString).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      })
    }
  }
}
</script>
