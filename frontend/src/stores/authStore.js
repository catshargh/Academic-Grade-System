import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { authService } from '../services/authService'

const storedUser = localStorage.getItem('auth_user')

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('auth_token'))
  const user = ref(storedUser ? JSON.parse(storedUser) : null)

  const role = computed(() => user.value?.role ?? null)
  const isAuthenticated = computed(() => Boolean(token.value && user.value))

  function persist(authPayload) {
    token.value = authPayload.token
    user.value = authPayload.user
    localStorage.setItem('auth_token', authPayload.token)
    localStorage.setItem('auth_user', JSON.stringify(authPayload.user))
  }

  function clear() {
    token.value = null
    user.value = null
    localStorage.removeItem('auth_token')
    localStorage.removeItem('auth_user')
  }

  async function login(credentials) {
    const payload = await authService.login(credentials)
    persist(payload.data)
    return payload
  }

  async function register(form) {
    return authService.register(form)
  }

  async function logout() {
    try {
      if (token.value) {
        await authService.logout()
      }
    } finally {
      clear()
    }
  }

  async function fetchMe() {
    if (!token.value) {
      return null
    }

    const payload = await authService.me()
    user.value = payload.data
    localStorage.setItem('auth_user', JSON.stringify(payload.data))
    return payload.data
  }

  function dashboardPath() {
    if (role.value === 'admin') return '/admin/dashboard'
    if (role.value === 'teacher') return '/teacher/dashboard'
    if (role.value === 'student') return '/student/dashboard'
    return '/login'
  }

  return {
    token,
    user,
    role,
    isAuthenticated,
    login,
    register,
    logout,
    fetchMe,
    clear,
    dashboardPath,
  }
})
