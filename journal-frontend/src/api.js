import axios from 'axios'

// Instance axios configurée
const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  withCredentials: true,
  headers: {
    Accept: 'application/json',
  },
})

// Interceptor pour ajouter le token Bearer
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  // Pour FormData, ne pas forcer Content-Type (axios le gérera)
  if (config.data instanceof FormData) {
    delete config.headers['Content-Type']
  }
  return config
}, (error) => Promise.reject(error))

//  Obtenir le cookie CSRF avant toute requête protégée
export const ensureCsrfCookie = async () => {
  await api.get('/sanctum/csrf-cookie')
}

// Wrapper GET avec CSRF
export const get = async (url, config = {}) => {
  await ensureCsrfCookie()
  return api.get(url, config)
}

// Wrapper POST avec CSRF
export const post = async (url, data = {}, config = {}) => {
  await ensureCsrfCookie()
  return api.post(url, data, config)
}

// Wrapper PUT avec CSRF
export const put = async (url, data = {}, config = {}) => {
  await ensureCsrfCookie()
  return api.put(url, data, config)
}

// Wrapper DELETE avec CSRF
export const del = async (url, config = {}) => {
  await ensureCsrfCookie()
  return api.delete(url, config)
}

export default api
