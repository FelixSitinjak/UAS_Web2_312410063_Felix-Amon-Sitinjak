<template>
  <Layout>
    <!-- Header Actions -->
    <div class="flex justify-between items-center mb-6">
      <button
        @click="showModal = true"
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition flex items-center"
      >
        <span class="mr-2">➕</span>
        Tambah Supplier
      </button>
    </div>

    <!-- Suppliers Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gray-50">
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Nama Supplier</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Kontak Person</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Telepon</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Email</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="supplier in suppliers" :key="supplier.id" class="border-b hover:bg-gray-50">
              <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ supplier.name }}</td>
              <td class="px-6 py-4 text-sm text-gray-800">{{ supplier.contact_person || '-' }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ supplier.phone || '-' }}</td>
              <td class="px-6 py-4 text-sm text-gray-600">{{ supplier.email || '-' }}</td>
              <td class="px-6 py-4">
                <div class="flex space-x-2">
                  <button
                    @click="editSupplier(supplier)"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition"
                  >
                    Edit
                  </button>
                  <button
                    @click="deleteSupplier(supplier.id)"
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
      <div v-if="suppliers.length === 0" class="text-center py-8 text-gray-500">
        Tidak ada data supplier
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">
          {{ isEditing ? 'Edit Supplier' : 'Tambah Supplier' }}
        </h3>
        
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Nama Supplier</label>
              <input
                v-model="form.name"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Kontak Person</label>
              <input
                v-model="form.contact_person"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
          </div>
          
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
              <input
                v-model="form.phone"
                type="text"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
              <input
                v-model="form.email"
                type="email"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
            </div>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
            <textarea
              v-model="form.address"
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
  name: 'Suppliers',
  components: {
    Layout
  },
  data() {
    return {
      suppliers: [],
      showModal: false,
      isEditing: false,
      form: {
        id: null,
        name: '',
        contact_person: '',
        phone: '',
        email: '',
        address: ''
      }
    }
  },
  async mounted() {
    await this.fetchSuppliers()
  },
  methods: {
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
          await api.put(`/suppliers/${this.form.id}`, this.form)
        } else {
          await api.post('/suppliers', this.form)
        }
        this.closeModal()
        await this.fetchSuppliers()
      } catch (err) {
        console.error('Failed to save supplier')
      }
    },
    editSupplier(supplier) {
      this.form = { ...supplier }
      this.isEditing = true
      this.showModal = true
    },
    async deleteSupplier(id) {
      if (confirm('Apakah Anda yakin ingin menghapus supplier ini?')) {
        try {
          await api.delete(`/suppliers/${id}`)
          await this.fetchSuppliers()
        } catch (err) {
          console.error('Failed to delete supplier')
        }
      }
    },
    closeModal() {
      this.showModal = false
      this.isEditing = false
      this.form = {
        id: null,
        name: '',
        contact_person: '',
        phone: '',
        email: '',
        address: ''
      }
    }
  }
}
</script>
