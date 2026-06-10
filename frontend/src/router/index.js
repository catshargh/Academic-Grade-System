import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/authStore'
import { useUiStore } from '../stores/uiStore'

const routes = [
  {
    path: '/',
    redirect: '/login',
  },
  {
    path: '/',
    component: () => import('../layouts/AuthLayout.vue'),
    meta: { guestOnly: true },
    children: [
      { path: 'login', name: 'login', component: () => import('../pages/auth/LoginPage.vue') },
      { path: 'register', name: 'register', component: () => import('../pages/auth/RegisterPage.vue') },
    ],
  },
  {
    path: '/admin',
    component: () => import('../layouts/AdminLayout.vue'),
    meta: { requiresAuth: true, role: 'admin' },
    children: [
      { path: '', redirect: '/admin/dashboard' },
      { path: 'dashboard', component: () => import('../pages/admin/AdminDashboard.vue') },
      { path: 'users', component: () => import('../pages/admin/AdminUsers.vue') },
      { path: 'academic-years', component: () => import('../pages/admin/AdminAcademicYears.vue') },
      { path: 'semesters', component: () => import('../pages/admin/AdminSemesters.vue') },
      { path: 'courses', component: () => import('../pages/admin/AdminCourses.vue') },
      { path: 'course-sections', component: () => import('../pages/admin/AdminCourseSections.vue') },
      { path: 'grade-scales', component: () => import('../pages/admin/AdminGradeScales.vue') },
      { path: 'curriculum', component: () => import('../pages/admin/AdminCurriculum.vue') },
      { path: 'reports', component: () => import('../pages/admin/AdminReports.vue') },
    ],
  },
  {
    path: '/teacher',
    component: () => import('../layouts/TeacherLayout.vue'),
    meta: { requiresAuth: true, role: 'teacher' },
    children: [
      { path: '', redirect: '/teacher/dashboard' },
      { path: 'dashboard', component: () => import('../pages/teacher/TeacherDashboard.vue') },
      { path: 'course-sections', component: () => import('../pages/teacher/TeacherCourseSections.vue') },
      { path: 'course-sections/:id', component: () => import('../pages/teacher/TeacherCourseSectionDetail.vue') },
      { path: 'course-sections/:id/components', component: () => import('../pages/teacher/TeacherScoreComponents.vue') },
      { path: 'course-sections/:id/grade-criteria', component: () => import('../pages/teacher/TeacherGradeCriteria.vue') },
      { path: 'course-sections/:id/score-grid', component: () => import('../pages/teacher/TeacherScoreGrid.vue') },
      { path: 'course-sections/:id/submit-grades', component: () => import('../pages/teacher/TeacherSubmitGrades.vue') },
    ],
  },
  {
    path: '/student',
    component: () => import('../layouts/StudentLayout.vue'),
    meta: { requiresAuth: true, role: 'student' },
    children: [
      { path: '', redirect: '/student/dashboard' },
      { path: 'dashboard', component: () => import('../pages/student/StudentDashboard.vue') },
      { path: 'courses', component: () => import('../pages/student/StudentCourses.vue') },
      { path: 'courses/:enrollmentId/scores', component: () => import('../pages/student/StudentCourseScores.vue') },
      { path: 'semester-transcript', component: () => import('../pages/student/StudentSemesterTranscript.vue') },
      { path: 'full-transcript', component: () => import('../pages/student/StudentFullTranscript.vue') },
      { path: 'gpa-summary', component: () => import('../pages/student/StudentGpaSummary.vue') },
    ],
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/login',
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

router.beforeEach(async (to) => {
  const authStore = useAuthStore()
  const uiStore = useUiStore()

  uiStore.setRouteLoading(true)

  if (authStore.token && !authStore.user) {
    try {
      await authStore.fetchMe()
    } catch {
      authStore.clear()
      return '/login'
    }
  }

  if (to.meta.guestOnly && authStore.isAuthenticated) {
    return authStore.dashboardPath()
  }

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    return { path: '/login', query: { redirect: to.fullPath } }
  }

  if (to.meta.role && authStore.role !== to.meta.role) {
    return authStore.dashboardPath()
  }

  return true
})

router.afterEach(() => {
  const uiStore = useUiStore()
  uiStore.setRouteLoading(false)
})

router.onError(() => {
  const uiStore = useUiStore()
  uiStore.setRouteLoading(false)
})

export default router
