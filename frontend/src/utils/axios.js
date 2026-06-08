import axios from 'axios'

const api = axios.create({
  baseURL: 'http://localhost/Sistem%20Manajemen%20Inventaris%20Barang/backend/api/auth.php',
  headers: {
    'Content-Type': 'application/json'
  }
})

// Request Interceptor - Inject token
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response Interceptor - Handle 401 errors
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response && error.response.status === 401) {
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      localStorage.removeItem('isLoggedIn')
      alert('Sesi Anda telah habis. Silakan login kembali.')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

export default api
