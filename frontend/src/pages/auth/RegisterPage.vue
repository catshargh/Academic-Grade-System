<script setup>
import { computed, reactive, ref } from 'vue'
import { RouterLink } from 'vue-router'
import AlertMessage from '../../components/common/AlertMessage.vue'
import BaseButton from '../../components/common/BaseButton.vue'
import BaseInput from '../../components/forms/BaseInput.vue'
import BaseSelect from '../../components/forms/BaseSelect.vue'
import { useAuthStore } from '../../stores/authStore'
import { useUiStore } from '../../stores/uiStore'

const authStore = useAuthStore()
const uiStore = useUiStore()

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  role: 'student',
  student_code: '',
  faculty: '',
  major: '',
  curriculum_year: '',
  teacher_code: '',
  department: '',
})

const loading = ref(false)
const alert = ref(null)
const roleOptions = computed(() => [
  { label: uiStore.t('student'), value: 'student' },
  { label: uiStore.t('teacher'), value: 'teacher' },
])

async function submit() {
  loading.value = true
  alert.value = null

  try {
    await authStore.register(form)
    alert.value = {
      type: 'success',
      message: uiStore.t('registrationSubmitted'),
      errors: {},
    }
  } catch (error) {
    alert.value = {
      type: 'error',
      message: error.response?.data?.message ?? uiStore.t('registrationFailed'),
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
    <BaseInput v-model="form.name" :label="uiStore.t('name')" required />
    <BaseInput v-model="form.email" :label="uiStore.t('email')" type="email" required />
    <BaseInput v-model="form.password" :label="uiStore.t('password')" type="password" required />
    <BaseInput v-model="form.password_confirmation" :label="uiStore.t('confirmPassword')" type="password" required />
    <BaseSelect v-model="form.role" :label="uiStore.t('role')" :options="roleOptions" />
    <div v-if="form.role === 'student'" class="grid gap-4 sm:grid-cols-2">
      <BaseInput v-model="form.student_code" :label="uiStore.t('studentCode')" required />
      <BaseInput v-model="form.curriculum_year" :label="uiStore.t('curriculumYear')" required />
      <BaseInput v-model="form.faculty" :label="uiStore.t('faculty')" required />
      <BaseInput v-model="form.major" :label="uiStore.t('major')" required />
    </div>
    <div v-if="form.role === 'teacher'" class="grid gap-4 sm:grid-cols-2">
      <BaseInput v-model="form.teacher_code" :label="uiStore.t('teacherCode')" required />
      <BaseInput v-model="form.department" :label="uiStore.t('department')" required />
    </div>
    <BaseButton class="w-full" type="submit" :loading="loading">{{ uiStore.t('register') }}</BaseButton>
    <p class="text-center text-sm text-slate-600">
      <RouterLink class="font-medium text-blue-700 hover:text-blue-800" to="/login">
        {{ uiStore.t('backToLogin') }}
      </RouterLink>
    </p>
  </form>
</template>
