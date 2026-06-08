<template>
  <Layout>
    <!-- Header Actions -->
    <div class="flex justify-between items-center mb-6">
      <button
        @click="showModal = true"
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition flex items-center"
      >
        <span class="mr-2">➕</span>
        Tambah Produk
      </button>
      <input
        v-model="searchQuery"
        type="text"
        placeholder="Cari produk..."
        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
      />
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gray-50">
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">SKU</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Nama Produk</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Kategori</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Supplier</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Stok</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Harga</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in filteredProducts" :key="product.id" class="border-b hover:bg-gray-50">
              <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ product.sku }}</td>
              <td class="px-6 py-4 text-sm text-gray-800">{{ product.name }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ product.category_name || '-' }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ product.supplier_name || '-' }}</td>
              <td class="px-6 py-4">
                <span
                  :class="product.stock <= product.min_stock ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'"
                  class="px-2 py-1 rounded-full text-xs font-semibold"
                >
                  {{ product.stock }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-800">Rp {{ formatPrice(product.price) }}</td>
              <td class="px-6 py-4">
                <div class="flex space-x-2">
                  <button
                    @click="editProduct(product)"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition"
                  >
                    Edit
                  </button>
                  <button
                    @click="deleteProduct(product.id)"
                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition"
                  >
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-if="filteredProducts.length === 0" class="text-center py-8 text-gray-500">
        Tidak ada data produk
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">
          {{ isEditing ? 'Edit Produk' : 'Tambah Produk' }}
        </h3>
        
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">SKU</label>
              <input
                v-model="form.sku"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
              <input
                v-model="form.name"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
          </div>
          
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
              <select
                v-model="form.category_id"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              >
                <option value="">Pilih Kategori</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Supplier</label>
              <select
                v-model="form.supplier_id"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              >
                <option value="">Pilih Supplier</option>
                <option v-for="sup in suppliers" :key="sup.id" :value="sup.id">{{ sup.name }}</option>
              </select>
            </div>
          </div>
          
          <div class="grid grid-cols-3 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
              <input
                v-model.number="form.stock"
                type="number"
                required
                min="0"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Min Stok</label>
              <input
                v-model.number="form.min_stock"
                type="number"
                required
                min="0"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
              <input
                v-model.number="form.price"
                type="number"
                required
                min="0"
                step="0.01"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
            <textarea
              v-model="form.description"
              rows="3"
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
              {{ isEditing ? 'Update' : 'Simpan' }}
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
  name: 'Products',
  components: {
    Layout
  },
  data() {
    return {
      products: [],
      categories: [],
      suppliers: [],
      showModal: false,
      isEditing: false,
      searchQuery: '',
      form: {
        id: null,
        sku: '',
        name: '',
        category_id: '',
        supplier_id: '',
        stock: 0,
        min_stock: 5,
        price: 0,
        description: ''
      }
    }
  },
  computed: {
    filteredProducts() {
      if (!this.searchQuery) return this.products
      return this.products.filter(p => 
        p.name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
        p.sku.toLowerCase().includes(this.searchQuery.toLowerCase())
      )
    }
  },
  async mounted() {
    await this.fetchProducts()
    await this.fetchCategories()
    await this.fetchSuppliers()
  },
  methods: {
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
    async fetchCategories() {
      try {
        const response = await api.get('/categories')
        if (response.data.status === 'success') {
          this.categories = response.data.data
        }
      } catch (err) {
        console.error('Failed to fetch categories')
      }
    },
    async fetchSuppliers() {
      try {
        const response = await api.get('/suppliers')
        if (response.data.status === 'success') {
          this.suppliers = response.data.data
        }
      } catch (err) {
        console.error('Failed to fetch suppliers')
      }
    },
    async handleSubmit() {
      try {
        if (this.isEditing) {
          await api.put(`/products/${this.form.id}`, this.form)
        } else {
          await api.post('/products', this.form)
        }
        this.closeModal()
        await this.fetchProducts()
      } catch (err) {
        console.error('Failed to save product')
      }
    },
    editProduct(product) {
      this.form = { ...product }
      this.isEditing = true
      this.showModal = true
    },
    async deleteProduct(id) {
      if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
        try {
          await api.delete(`/products/${id}`)
          await this.fetchProducts()
        } catch (err) {
          console.error('Failed to delete product')
        }
      }
    },
    closeModal() {
      this.showModal = false
      this.isEditing = false
      this.form = {
        id: null,
        sku: '',
        name: '',
        category_id: '',
        supplier_id: '',
        stock: 0,
        min_stock: 5,
        price: 0,
        description: ''
      }
    },
    formatPrice(price) {
      return Number(price).toLocaleString('id-ID')
    }
  }
}
</script>
