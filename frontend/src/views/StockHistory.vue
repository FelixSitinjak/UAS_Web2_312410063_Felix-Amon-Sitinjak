<template>
  <Layout>
    <!-- Header Actions -->
    <div class="flex justify-between items-center mb-6">
      <button
        @click="showModal = true"
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition flex items-center"
      >
        <span class="mr-2">➕</span>
        Catat Transaksi
      </button>
    </div>

    <!-- Stock History Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gray-50">
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Produk</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">SKU</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Tipe</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Jumlah</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Referensi</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Catatan</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in stockHistory" :key="item.id" class="border-b hover:bg-gray-50">
              <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ item.product_name }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ item.sku }}</td>
              <td class="px-6 py-4">
                <span
                  :class="item.type === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                  class="px-2 py-1 rounded-full text-xs font-semibold"
                >
                  {{ item.type === 'in' ? 'Masuk' : 'Keluar' }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-800 font-semibold">{{ item.quantity }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ item.reference || '-' }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ item.notes || '-' }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ formatDate(item.created_at) }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-if="stockHistory.length === 0" class="text-center py-8 text-gray-500">
        Belum ada riwayat transaksi stok
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">
          Catat Transaksi Stok
        </h3>
        
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Produk</label>
            <select
              v-model="form.product_id"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
              <option value="">Pilih Produk</option>
              <option v-for="product in products" :key="product.id" :value="product.id">
                {{ product.name }} (Stok: {{ product.stock }})
              </option>
            </select>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Transaksi</label>
            <select
              v-model="form.type"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
              <option value="in">Stok Masuk</option>
              <option value="out">Stok Keluar</option>
            </select>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
            <input
              v-model.number="form.quantity"
              type="number"
              required
              min="1"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Referensi</label>
            <input
              v-model="form.reference"
              type="text"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="Contoh: PO-001, SO-001"
            />
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
            <textarea
              v-model="form.notes"
              rows="2"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            ></textarea>
          </div>
          
          <div class="flex justify-end space-x-4 pt-4">
            <button
              type="button"
              @click="closeModal"
              class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition"
            >
              Batal
            </button>
            <button
              type="submit"
              class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
            >
              Simpan
            </button>
          </div>
        </form>
      </div>
    </div>
  </Layout>
</template>

<script>
import api from '../utils/axios'
import Layout from '../components/Layout.vue'

export default {
  name: 'StockHistory',
  components: {
    Layout
  },
  data() {
    return {
      stockHistory: [],
      products: [],
      showModal: false,
      form: {
        product_id: '',
        type: 'in',
        quantity: 1,
        reference: '',
        notes: ''
      }
    }
  },
  async mounted() {
    await this.fetchStockHistory()
    await this.fetchProducts()
  },
  methods: {
    async fetchStockHistory() {
      try {
        const response = await api.get('/stock-history')
        if (response.data.status === 'success') {
          this.stockHistory = response.data.data
        }
      } catch (err) {
        console.error('Failed to fetch stock history')
      }
    },
    async fetchProducts() {
      try {
        const response = await api.get('/products')
        if (response.data.status === 'success') {
          this.products = response.data.data
        }
      } catch (err) {
        console.error('Failed to fetch products')
      }
    },
    async handleSubmit() {
      try {
        await api.post('/stock-history', this.form)
        this.closeModal()
        await this.fetchStockHistory()
        await this.fetchProducts()
      } catch (err) {
        console.error('Failed to save stock history')
        alert('Gagal menyimpan transaksi. Pastikan stok mencukupi untuk transaksi keluar.')
      }
    },
    closeModal() {
      this.showModal = false
      this.form = {
        product_id: '',
        type: 'in',
        quantity: 1,
        reference: '',
        notes: ''
      }
    },
    formatDate(dateString) {
      return new Date(dateString).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    }
  }
}
</script>
