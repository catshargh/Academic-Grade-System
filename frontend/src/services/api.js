import axios from 'axios'
import { useUiStore } from '../stores/uiStore'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

function updateGlobalLoading(action) {
  try {
    const uiStore = useUiStore()
    uiStore[action]()
  } catch {
    return
  }
}

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')

  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }

  if (config.showGlobalLoading !== false) {
    config.showGlobalLoading = true
    updateGlobalLoading('beginRequestLoading')
  }

  return config
})

api.interceptors.response.use(
  (response) => {
    if (response.config.showGlobalLoading) {
      updateGlobalLoading('endRequestLoading')
    }

    return response
  },
  (error) => {
    if (error.config?.showGlobalLoading) {
      updateGlobalLoading('endRequestLoading')
    }

    if (error.response?.status === 401) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('auth_user')

      if (window.location.pathname !== '/login') {
        window.location.assign('/login')
      }
    }

    return Promise.reject(error)
  },
)

export default api
