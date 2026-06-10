<script setup>
import { useRouter } from 'vue-router'
import Sidebar from '../components/common/Sidebar.vue'
import Topbar from '../components/common/Topbar.vue'
import { useAuthStore } from '../stores/authStore'
import { useUiStore } from '../stores/uiStore'

const router = useRouter()
const authStore = useAuthStore()
const uiStore = useUiStore()

const menu = [
  { label: 'Dashboard', path: '/teacher/dashboard', exact: true },
  { label: 'My Course Sections', path: '/teacher/course-sections', exact: true },
  { label: 'Score Entry', path: '/teacher/course-sections', activeIncludes: '/score-grid' },
  { label: 'Grade Submission', path: '/teacher/course-sections', activeIncludes: '/submit-grades' },
]

async function logout() {
  await authStore.logout()
  router.push('/login')
}
</script>

<template>
  <div class="flex min-h-screen bg-slate-100">
    <Sidebar title="Teacher Portal" :menu="menu" :open="uiStore.sidebarOpen" @close="uiStore.closeSidebar" />
    <div class="min-w-0 flex-1 lg:pl-72">
      <Topbar :user="authStore.user" @toggle-sidebar="uiStore.toggleSidebar" @logout="logout" />
      <main class="p-4 lg:p-6">
        <RouterView />
      </main>
    </div>
  </div>
</template>
