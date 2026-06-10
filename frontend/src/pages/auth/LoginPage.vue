<script setup>
import { reactive, ref } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import BaseInput from '../../components/forms/BaseInput.vue'
import { useAuthStore } from '../../stores/authStore'
import { useUiStore } from '../../stores/uiStore'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()
const uiStore = useUiStore()

const form = reactive({
  email: '',
  password: '',
})

const loading = ref(false)
const alert = ref(null)

async function submit() {
  loading.value = true
  alert.value = null

  try {
    await authStore.login(form)
    router.push(route.query.redirect || authStore.dashboardPath())
  } catch (error) {
    alert.value = {
      type: 'error',
      message: error.response?.data?.message ?? uiStore.t('loginFailed'),
      errors: error.response?.data?.errors ?? {},
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <form class="space-y-4" @submit.prevent="submit">
    <AlertMessage v-if="alert" :type="alert.type" :message="alert.message" :errors="alert.errors" />
    <BaseInput v-model="form.email" :label="uiStore.t('emailOrUsername')" type="text" autocomplete="username" required />
    <BaseInput
      v-model="form.password"
      :label="uiStore.t('password')"
      type="password"
      autocomplete="current-password"
      toggle-password
      required
    />
    <BaseButton class="w-full" type="submit" :loading="loading">{{ uiStore.t('login') }}</BaseButton>
    <p class="text-center text-sm text-slate-600">
      <RouterLink class="font-medium text-blue-700 hover:text-blue-800" to="/register">
        {{ uiStore.t('createAccount') }}
      </RouterLink>
    </p>
  </form>
</template>
