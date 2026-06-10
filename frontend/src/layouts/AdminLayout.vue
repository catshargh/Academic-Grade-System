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
  { label: 'Dashboard', path: '/admin/dashboard' },
  { label: 'Users', path: '/admin/users' },
  { label: 'Academic Years', path: '/admin/academic-years' },
  { label: 'Semesters', path: '/admin/semesters' },
  { label: 'Courses', path: '/admin/courses' },
  { label: 'Course Sections', path: '/admin/course-sections' },
  { label: 'Grade Scales', path: '/admin/grade-scales' },
  { label: 'Curriculum', path: '/admin/curriculum' },
  { label: 'Reports', path: '/admin/reports' },
]

async function logout() {
  await authStore.logout()
  router.push('/login')
}
</script>

<template>
  <div class="flex min-h-screen bg-slate-100">
    <Sidebar :menu="menu" :open="uiStore.sidebarOpen" @close="uiStore.closeSidebar" />
    <div class="min-w-0 flex-1 lg:pl-72">
      <Topbar :user="authStore.user" @toggle-sidebar="uiStore.toggleSidebar" @logout="logout" />
      <main class="p-4 lg:p-6">
        <RouterView />
      </main>
    </div>
  </div>
</template>
