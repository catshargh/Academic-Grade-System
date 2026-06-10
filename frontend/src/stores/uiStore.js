import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { translations } from '../i18n/messages.js'

const supportedLanguages = ['en', 'th']
const supportedThemes = ['light', 'dark']
const languageOptions = Object.freeze([
  { code: 'en', label: 'English', shortLabel: 'EN' },
  { code: 'th', label: 'Thai', shortLabel: 'ไทย' },
])

const themeOptions = Object.freeze([
  { code: 'light', label: 'Light' },
  { code: 'dark', label: 'Dark' },
])

function getStoredLanguage() {
  if (typeof window === 'undefined') {
    return 'en'
  }

  try {
    const storedLanguage = window.localStorage.getItem('language')
    return supportedLanguages.includes(storedLanguage) ? storedLanguage : 'en'
  } catch {
    return 'en'
  }
}

function getStoredTheme() {
  if (typeof window === 'undefined') {
    return 'light'
  }

  try {
    const storedTheme = window.localStorage.getItem('color_theme')
    if (supportedThemes.includes(storedTheme)) {
      return storedTheme
    }
  } catch {
    return 'light'
  }

  return 'light'
}

function syncDocumentLanguage(value) {
  if (typeof document !== 'undefined') {
    document.documentElement.lang = value
  }
}

function syncDocumentTheme(value) {
  if (typeof document !== 'undefined') {
    document.documentElement.dataset.theme = value
    document.documentElement.style.colorScheme = value
  }
}

export const useUiStore = defineStore('ui', () => {
  const sidebarOpen = ref(false)
  const manualLoading = ref(false)
  const routeLoading = ref(false)
  const requestLoadingCount = ref(0)
  const loading = computed(() => manualLoading.value || routeLoading.value || requestLoadingCount.value > 0)
  const alert = ref(null)
  const language = ref(getStoredLanguage())
  const theme = ref(getStoredTheme())

  syncDocumentLanguage(language.value)
  syncDocumentTheme(theme.value)

  function openSidebar() {
    sidebarOpen.value = true
  }

  function closeSidebar() {
    sidebarOpen.value = false
  }

  function toggleSidebar() {
    sidebarOpen.value = !sidebarOpen.value
  }

  function setLoading(value) {
    manualLoading.value = Boolean(value)
  }

  function setRouteLoading(value) {
    routeLoading.value = Boolean(value)
  }

  function beginRequestLoading() {
    requestLoadingCount.value += 1
  }

  function endRequestLoading() {
    requestLoadingCount.value = Math.max(0, requestLoadingCount.value - 1)
  }

  function showAlert(message, type = 'info', errors = {}) {
    alert.value = { message, type, errors }
  }

  function clearAlert() {
    alert.value = null
  }

  function setLanguage(value) {
    if (!supportedLanguages.includes(value)) {
      return
    }

    language.value = value
    syncDocumentLanguage(value)

    if (typeof window !== 'undefined') {
      try {
        window.localStorage.setItem('language', value)
      } catch {
        return
      }
    }
  }

  function setTheme(value) {
    if (!supportedThemes.includes(value)) {
      return
    }

    theme.value = value
    syncDocumentTheme(value)

    if (typeof window !== 'undefined') {
      try {
        window.localStorage.setItem('color_theme', value)
      } catch {
        return
      }
    }
  }

  function toggleTheme() {
    setTheme(theme.value === 'dark' ? 'light' : 'dark')
  }

  function t(key, replacements = {}) {
    const fallback = key === null || key === undefined ? '' : String(key)
    let message = translations[language.value]?.[fallback] ?? translations.en[fallback] ?? fallback

    Object.entries(replacements).forEach(([name, value]) => {
      message = message.replaceAll(`{${name}}`, value === null || value === undefined ? '' : String(value))
    })

    return message
  }

  return {
    sidebarOpen,
    loading,
    alert,
    language,
    languageOptions,
    theme,
    themeOptions,
    openSidebar,
    closeSidebar,
    toggleSidebar,
    setLoading,
    setRouteLoading,
    beginRequestLoading,
    endRequestLoading,
    showAlert,
    clearAlert,
    setLanguage,
    setTheme,
    toggleTheme,
    t,
  }
})
