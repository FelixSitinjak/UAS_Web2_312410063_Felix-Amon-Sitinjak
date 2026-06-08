<template>
  <Layout>
    <!-- Header Actions -->
    <div class="flex justify-between items-center mb-6">
      <button
        @click="showModal = true"
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition flex items-center"
      >
        <span class="mr-2">➕</span>
        Tambah Kategori
      </button>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gray-50">
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">ID</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Nama Kategori</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Deskripsi</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Tanggal Dibuat</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="category in categories" :key="category.id" class="border-b hover:bg-gray-50">
              <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ category.id }}</td>
              <td class="px-6 py-4 text-sm text-gray-800">{{ category.name }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ category.description || '-' }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ formatDate(category.created_at) }}</td>
              <td class="px-6 py-4">
                <div class="flex space-x-2">
                  <button
                    @click="editCategory(category)"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition"
                  >
                    Edit
                  </button>
                  <button
                    @click="deleteCategory(category.id)"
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
      <div v-if="categories.length === 0" class="text-center py-8 text-gray-500">
        Tidak ada data kategori
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">
          {{ isEditing ? 'Edit Kategori' : 'Tambah Kategori' }}
        </h3>
        
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori</label>
            <input
              v-model="form.name"
              type="text"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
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
  name: 'Categories',
  components: {
    Layout
  },
  data() {
    return {
      categories: [],
      showModal: false,
      isEditing: false,
      form: {
        id: null,
        name: '',
        description: ''
      }
    }
  },
  async mounted() {
    await this.fetchCategories()
  },
  methods: {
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
    async handleSubmit() {
      try {
        if (this.isEditing) {
          await api.put(`/categories/${this.form.id}`, this.form)
        } else {
          await api.post('/categories', this.form)
        }
        this.closeModal()
        await this.fetchCategories()
      } catch (err) {
        console.error('Failed to save category')
      }
    },
    editCategory(category) {
      this.form = { ...category }
      this.isEditing = true
      this.showModal = true
    },
    async deleteCategory(id) {
      if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
        try {
          await api.delete(`/categories/${id}`)
          await this.fetchCategories()
        } catch (err) {
          console.error('Failed to delete category')
        }
      }
    },
    closeModal() {
      this.showModal = false
      this.isEditing = false
      this.form = {
        id: null,
        name: '',
        description: ''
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
